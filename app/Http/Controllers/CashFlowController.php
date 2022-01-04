<?php

namespace App\Http\Controllers;

use App\Models\CashFlow;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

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

    // filter date
    private function checkData($outlet_id, $startDate = null, $endDate = null)
    {
        if ($startDate == null && $endDate == null) {
            $startDate = date('Y-m-d');
            $endDate = date('Y-m-d');
        }
        $kredit = collect(CashFlow::where([
            ['is_debit', 0],
            ['outlet_id', $outlet_id]
        ])->whereDate('transaction_date', '>=', $startDate)->whereDate('transaction_date', '<=', $endDate)->get())->map(function ($item) {
            $item['kredit'] = $item->amount;
            $item['debit'] = 0;
            return $item;
        });
        $debit = collect(CashFlow::where([
            ['is_debit', 1],
            ['outlet_id', $outlet_id]
        ])->whereDate('transaction_date', '>=', $startDate)->whereDate('transaction_date', '<=', $endDate)->get())->map(function ($item) {
            $item['debit'] = $item->amount;
            $item['kredit'] = 0;
            return $item;
        });
        return $kredit->merge($debit);
    }

    // datatable
    public function index(Request $req)
    {
        try {
            // filter start date & end date
            if ($req->startDate && $req->endDate) {
                $data = $this->checkData($req->outlet_id, $req->startDate, $req->endDate);
            } else {
                $data = $this->checkData($req->outlet_id);
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'cashflow';
                    $outlet_id = $req->outlet_id;
                    return view('component.cashflow_action_column', compact('data', 'url', 'outlet_id'))->render();
                })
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
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get Summary
    public function summary(Request $req)
    {
        try {
            $data = [];
            // $data = $this->checkData($req->outlet_id)
            $kredit = CashFlow::where([
                ['is_debit', 0],
                ['outlet_id', $req->outlet_id]
            ])->whereBetween('created_at', [Carbon::now()->startOfDay()->format('Y-m-d H:i:s'), Carbon::now()->endOfDay()->format('Y-m-d H:i:s')])->selectRaw('SUM(amount) as sumAmountKredit')->get();
            $debit = CashFlow::where([
                ['is_debit', 1],
                ['outlet_id', $req->outlet_id]
            ])->whereBetween('created_at', [Carbon::now()->startOfDay()->format('Y-m-d H:i:s'), Carbon::now()->endOfDay()->format('Y-m-d H:i:s')])->selectRaw('SUM(amount) as sumAmountDebit')->get();
            array_push($data, $kredit[0], $debit[0]);
            // $data = $kredit->merge($debit)->sortDesc();

            // Filter start_date & end_date
            // $cashflow = Cashflow::where('outlet_id', $req->outlet_id);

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

    // Get Chart Data
    public function getChartTimeSeries($outletId, Request $req)
    {
        try {

            $now = Carbon::now();
            $month = Carbon::now()->format('m');
            $year = Carbon::now()->format('Y');

            // $expenseCategories = ExpenseCategory::where('is_general', 1)->get();

            // Query Data
            $categories = "";

            $cashflow = CashFlow::where('outlet_id', $outletId);

            if ($req->time_series == 'lastweek') {
                $categories = CarbonPeriod::create(Carbon::now()->subDays(5)->format('Y-m-d'), Carbon::now()->format('Y-m-d'));
                $categories = $categories->toArray();

                for ($a = 0; $a < count($categories); $a++) {
                    $categories[$a] = $categories[$a]->format('Y-m-d');
                }

                $cashflow = $cashflow->where('created_at', '>=', $now->subDays(7));
                $cashflow = $cashflow->selectRaw('SUM(amount) as total_amount, (DATE_FORMAT(transaction_date, "%Y-%m-%d")) as transaction_date')
                    ->groupBy('transaction_date');
            }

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
            // Return JSON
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
            $image_name = 'dummy-img.png';
            if ($req->hasFile('image')) {
                $image = $req->file('image');
                $image_name = time() . '-' . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('image/cashflow'), $image_name);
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
            $cashflow->image = $image_name;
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
                $imageName = $cashflow->image;
                // handle image
                if ($req->hasFile('image')) {
                    $oldImageName = CashFlow::findOrFail($id)->image;
                    if (!$oldImageName == 'dummy-img.png') {
                        unlink(public_path('image/cashflow/' . $oldImageName));
                    }
                    $image = $req->file('image');
                    $imageName = Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path('image/cashflow'), $imageName);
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

    // delete
    public function delete($id)
    {
        try {
            CashFlow::whereId($id)->delete();
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data'
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

}
