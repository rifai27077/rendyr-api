<?php

namespace App\Http\Controllers;

use App\Helpers\CashflowHelper;
use App\Models\CashFlow;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use Intervention\Image\ImageManagerStatic as Image;

class CashFlowController extends Controller
{

    // form validation
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'name' => 'required|min:3',
            'description' => 'nullable',
            'is_debit' => 'required|numeric',
            'amount' => 'required|numeric',
            'transaction_date' => 'required|date',
            'image' => 'nullable|mimes:jpeg,jpg,png|max:3072'
        ], [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'min' => 'Kolom :attribute minimal 3 digit',
            'numeric' => 'Kolom :attribute harus berupa angka',
            'mimes' => 'Gambar harus berformat JPEG, JPG, PNG',
            'image.max' => 'Ukuran maksimal gambar 3Mb'
        ], [
            'name' => 'Keterangan',
            'is_debit' => 'Tipe Keterangan',
            'amount' => 'Jumlah Uang',
            'transaction_date' => 'Tanggal'
        ]);
    }

    // datatable
    public function index(Request $req)
    {
        try {
            // filter start date & end date
            if ($req->startDate && $req->endDate) {
                $data = CashflowHelper::getFilteredData($req->outlet_id, $req->startDate, $req->endDate);
            } else {
                $data = CashflowHelper::getFilteredData($req->outlet_id);
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('account_balance', function ($data) {
                    return 'Rp ' . number_format($data->account_balance);
                })
                ->editColumn('debit', function ($data) {
                    return 'Rp ' . number_format($data->debit);
                })
                ->editColumn('kredit', function ($data) {
                    return 'Rp ' . number_format($data->kredit);
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->editColumn('transaction_date', function ($data) {
                    return date('d-m-Y', strtotime($data->transaction_date));
                })
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // get
    public function get($id)
    {
        try {
            $data = CashFlow::find($id);
            if (!$data) {
                return response()->make('', 204);
            }
            $data->transaction_date = date('Y-m-d', strtotime($data->transaction_date));
            // response
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // store
    public function store(Request $req)
    {
        // validation
        $validator = $this->validation($req);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            $filePath = "kasair/image/cashflow/default-img.svg";
            // upload image s3
            $dt = Carbon::now();
            $year = Carbon::parse($dt)->format('Y');
            $month = Carbon::parse($dt)->format('m');
            if ($req->hasFile('image')) {
                $image = $req->file('image');
                $imageName = time() . '-' . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                $compressedImg = Image::make($image->getRealPath());
                $compressedImg->encode('jpg', 55);
                $filePath = "kasair/" . $year . "/" . $month . "/images/cashflow/" . $imageName;
                Storage::disk('s3')->put($filePath, $compressedImg);
            }
            // sum amount
            $oldAccountBalance = Cashflow::where('outlet_id', $req->outlet_id)->orderBy('id', 'desc');
            if ($oldAccountBalance->count() == 0) {
                $oldAccountBalance = 0;
            } else {
                $oldAccountBalance = $oldAccountBalance->first()->account_balance;
            }
            if ($req->is_debit == 1) {
                $newAccountBalance = $oldAccountBalance + str_replace(['.', ','], ['', ''], $req->amount);
            } else {
                $newAccountBalance = $oldAccountBalance - str_replace(['.', ','], ['', ''], $req->amount);
            }
            // insert data
            $cashflow = new CashFlow;
            $cashflow->name = $req->name;
            $cashflow->outlet_id = $req->outlet_id;
            $cashflow->description = $req->description;
            $cashflow->is_debit = $req->is_debit;
            $cashflow->amount = str_replace(['.', ','], ['', ''], $req->amount);
            $cashflow->account_balance = $newAccountBalance;
            $cashflow->transaction_date = $req->transaction_date;
            $cashflow->image = $filePath;
            $cashflow->save();
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data'
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // update
    public function update(Request $req, $id)
    {
        // validation
        $validator = $this->validation($req);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            DB::transaction(function () use ($req, $id) {
                $cashflow = CashFlow::find($id);
                // upload image s3
                if ($req->hasFile('image')) {
                    // delete old image
                    if (!$cashflow->image == 'kasair/image/cashflow/default-img.svg') {
                        if (Storage::disk('s3')->exists($cashflow->image)) {
                            Storage::disk('s3')->delete($cashflow->image);
                        }
                    }
                    $dt = Carbon::now();
                    $year = Carbon::parse($dt)->format('Y');
                    $month = Carbon::parse($dt)->format('m');
                    $image = $req->file('image');
                    $imageName = Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                    $compressedImg = Image::make($image->getRealPath());
                    $compressedImg->encode('jpg', 50);
                    $filePath = "kasair/" . $year . "/" . $month . "/images/cashflow/" . $imageName;
                    Storage::disk('s3')->put($filePath, $compressedImg);
                    $cashflow->image = $filePath;
                }
                // sum amount
                $oldAmount = $cashflow->amount;
                $oldIsDebit = $cashflow->is_debit;
                $oldBalance = $cashflow->account_balance;
                $cashflowBefore = Cashflow::where([
                    ['created_at', '<', date('Y-m-d H:i:s', strtotime($cashflow->created_at))],
                    ['outlet_id', $req->outlet_id]
                ])->orderBy('id', 'DESC')->first();
                $balanceBefore = 0;
                if ($cashflowBefore) {
                    $balanceBefore = $cashflowBefore->account_balance;
                }
                if ($req->is_debit == 0) {
                    if ($oldIsDebit == 0) {
                        $newBalance = $oldBalance + $oldAmount - str_replace(['.', ','], ['', ''], $req->amount);
                    } else if ($oldIsDebit == 1) {
                        $newBalance = $balanceBefore - str_replace(['.', ','], ['', ''], $req->amount);
                    }
                } else if ($req->is_debit == 1) {
                    if ($oldIsDebit == 1) {
                        $newBalance = $oldBalance - $oldAmount + str_replace(['.', ','], ['', ''], $req->amount);
                    } else if ($oldIsDebit == 0) {
                        $newBalance = $balanceBefore + str_replace(['.', ','], ['', ''], $req->amount);
                    }
                }
                // update data
                $cashflow->name = $req->name;
                $cashflow->outlet_id = $req->outlet_id;
                $cashflow->description = $req->description;
                $cashflow->is_debit = $req->is_debit;
                $cashflow->amount = str_replace(['.', ','], ['', ''], $req->amount);
                $cashflow->transaction_date = $req->transaction_date;
                $cashflow->account_balance = $newBalance;
                $cashflow->image = $imageName;
                $cashflow->save();
                // update all row below the updated data
                $cashflowAfter = CashFlow::where([
                    ['created_at', '>', date('Y-m-d H:i:s', strtotime($cashflow->created_at))],
                    ['outlet_id', $req->outlet_id]
                ])->get();
                foreach ($cashflowAfter as $after) {
                    if ($after->is_debit == 0) {
                        $after->account_balance = $newBalance -= $after->amount;
                    } else if ($after->is_debit == 1) {
                        $after->account_balance = $newBalance += $after->amount;
                    }
                    $after->save();
                }
            });
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data'
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // today summary report - UNUSED FOR NOW
    public function summary(Request $req)
    {
        try {
            $data = [];
            $kredit = CashFlow::where([
                ['is_debit', 0],
                ['outlet_id', $req->outlet_id]
            ])->whereBetween('created_at', [Carbon::now()->startOfDay()->format('Y-m-d H:i:s'), Carbon::now()->endOfDay()->format('Y-m-d H:i:s')])->selectRaw('SUM(amount) as sumAmountKredit')->get();
            $debit = CashFlow::where([
                ['is_debit', 1],
                ['outlet_id', $req->outlet_id]
            ])->whereBetween('created_at', [Carbon::now()->startOfDay()->format('Y-m-d H:i:s'), Carbon::now()->endOfDay()->format('Y-m-d H:i:s')])->selectRaw('SUM(amount) as sumAmountDebit')->get();
            array_push($data, $kredit[0], $debit[0]);
            if ($req->startDate && $req->endDate) {
                $data = [];
                $kredit = CashFlow::where([
                    ['is_debit', 0],
                    ['outlet_id', $req->outlet_id]
                ])->whereBetween('created_at', [$req->startDate, $req->endDate])->selectRaw('SUM(amount) as sumAmountKredit')->get();
                $debit = CashFlow::where([
                    ['is_debit', 1],
                    ['outlet_id', $req->outlet_id]
                ])->whereBetween('created_at', [$req->startDate, $req->endDate])->selectRaw('SUM(amount) as sumAmountDebit')->get();
                array_push($data, $kredit[0], $debit[0]);
            }
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get Chart Data
    public function getChartTimeSeries($outletId, Request $req)
    {
        try {
            $now = Carbon::now();
            $month = Carbon::now()->format('m');
            $year = Carbon::now()->format('Y');
            // $expenseCategories = ExpenseCategory::where('is_general', 1)->get();
            $categories = "";
            $cashflow = CashFlow::where('outlet_id', $outletId);
            // weekly
            if ($req->time_series == 'lastweek') {
                $categories = CarbonPeriod::create(Carbon::now()->subDays(5)->format('Y-m-d'), Carbon::now()->format('Y-m-d'));
                $categories = $categories->toArray();
                for ($a = 0; $a < count($categories); $a++) {
                    $categories[$a] = $categories[$a]->format('Y-m-d');
                }
                $cashflow = $cashflow->where('transaction_date', '>=', $now->subDays(7));
                $cashflow = $cashflow->selectRaw('SUM(amount) as total_amount, (DATE_FORMAT(transaction_date, "%Y-%m-%d")) as transaction_date')
                    ->groupBy('transaction_date');
            }
            // monthly
            if ($req->time_series == 'month') {
                $categories = CarbonPeriod::create(Carbon::now()->startOfMonth()->format('Y-m-d'), Carbon::now()->endOfMonth()->format('Y-m-d'));
                $categories = $categories->toArray();
                for ($a = 0; $a < count($categories); $a++) {
                    $categories[$a] = $categories[$a]->format('Y-m-d');
                }
                $cashflow = $cashflow->where('transaction_date', '>=', Carbon::now()->startOfMonth())
                    ->where('transaction_date', '<=', Carbon::now()->endOfMonth());
                $cashflow = $cashflow->selectRaw('SUM(amount) as total_amount, (DATE_FORMAT(transaction_date, "%Y-%m-%d")) as  transaction_date')
                    ->groupBy('transaction_date');
            }
            // annual
            if ($req->time_series == 'year') {
                $categories = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                $categories = $categories;
                $cashflow = $cashflow->where('transaction_date', '>=', Carbon::now()->startOfYear())
                    ->where('transaction_date', '<=', Carbon::now()->endOfYear());
                $cashflow = $cashflow->select(
                    "id",
                    DB::raw("(sum(amount)) as total_amount"),
                    DB::raw("(DATE_FORMAT(transaction_date, '%m')) as transaction_date")
                )
                    ->orderBy('transaction_date')
                    ->groupBy(DB::raw("DATE_FORMAT(transaction_date, '%m-%Y')"));
            }
            $cashflow = $cashflow->get();
            $monthNumber = ['01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12'];
            $monthNumber = $monthNumber;
            $data = ['value' => [], 'month_number' => $monthNumber, 'data' => $cashflow->pluck('total_amount', 'transaction_date'), 'categories' => $categories];
            // response
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // delete
    public function delete($id)
    {
        try {
            $cashflow = CashFlow::find($id);
            if ($cashflow) {
                return response()->make('', 204);
            }
            $cashflow->delete();
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data'
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

}
