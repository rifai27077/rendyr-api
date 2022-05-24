<?php

namespace App\Http\Controllers;

use App\Models\Outlet;
use App\Helpers\BillingHelper;
use App\Mail\SuccessActivationEmail;
use App\Models\Company;
use App\Models\CompanyReferal;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use Intervention\Image\ImageManagerStatic as Image;

class CompanyController extends Controller
{

    // outlet validation
    public function outletValidation(Request $req, $id = null)
    {
        // validation
        $rules = [
            'company_id' => 'required|numeric|exists:App\Models\Company,id',
            'name' => 'required|min:3',
            'store_type' => 'required',
            'phone' => 'required|numeric',
            'address' => 'required|min:3',
            'image' => 'nullable|mimes:jpeg,jpg,png|max:5120',
            'description' => 'nullable',
            'outlet_pin' => 'required|numeric|digits:6|confirmed'
        ];
        if ($id != null) {
            $rules['outlet_pin'] = 'nullable';
        }
        $validator = Validator::make($req->all(), $rules, [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'min' => 'Kolom :attribute minimal 3 digit',
            'numeric' => 'Kolom :attribute harus berupa angka',
            'mimes' => 'gambar harus berformat JPEG, JPG, PNG',
            'image.max' => 'Ukuran maksimal :attribute 5Mb',
            'digits' => ':attribute harus memiliki panjang 6 karakter',
            'confirmed' => 'Konfirmasi :attribute Tidak Sesuai'
        ], [
            'name' => 'Nama',
            'phone' => 'Telepon',
            'address' => 'Alamat',
            'store_type' => 'Jenis Usaha',
            'image' => 'Gambar',
            'outlet_pin' => 'Pin outlet'
        ]);
        return $validator;
    }

    // get outlet list
    public function getOutletList($id)
    {
        try {
            // Get Outlet
            $data = Outlet::where('company_id', $id)->get();
            $data->transform(function (Outlet $item) {
                $subscriptionStatus = BillingHelper::outletStatus($item->id);
                $dayDiff = $subscriptionStatus['day_diff'];
                $item['day_diff'] = $dayDiff;
                $item['subscribe_status'] = $subscriptionStatus['status'];
                $hasPendingBill = 0;
                if ($item->latestBill) {
                    $hasPendingBill = $item->latestBill->workstate_id == 12 ? 1 : 0;
                }
                $item['has_pending_bill'] = $hasPendingBill;
                return $item;
            });
            // Return Response
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // get outlet list except
    public function getOutletListExcept(Request $req, $id)
    {
        try {
            // Get Outlet
            $data = Outlet::where('company_id', $id);
            if($req->except){
                $data = $data->whereNotIn('id', [$req->except]);
            }
            $data = $data->get();
            $data->transform(function (Outlet $item) {
                $subscriptionStatus = BillingHelper::outletStatus($item->id);
                $dayDiff = $subscriptionStatus['day_diff'];
                $item['day_diff'] = $dayDiff;
                $hasPendingBill = 0;
                if ($item->latestBill) {
                    $hasPendingBill = $item->latestBill->workstate_id == 12 ? 1 : 0;
                }
                $item['has_pending_bill'] = $hasPendingBill;
                return $item;
            });
            // Return Response
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // get referal code
    public function getReferalCode($id)
    {
        $referalCode = Company::find($id, ['owner_referal_code']);
        $latestTotalFee = CompanyReferal::select('total_fee')->where('company_id', $id)->orderBy('created_at', 'DESC')->first()->total_fee ?? 0;
        return response()->json([
            'referal_code' => $referalCode['owner_referal_code'],
            'total_fee' => $latestTotalFee
        ], 200);
    }

    // check has referal discount
    public function getHasReferalDiscount($id, $outletId)
    {
        $hasReferalDiscount = 0;
        $referalOwnerCompanyId = null;
        $referalCode = Company::find($id, ['referal_code']);
        $outlet = Outlet::find($outletId);
        if ($referalCode->referal_code != "" && $outlet->latestBill == null) {
            $hasReferalDiscount = 1;
            $referalOwnerCompanyId = Company::where('owner_referal_code', $referalCode['referal_code'])->first()->id ?? null;
        }
        return response()->json([
            'has_referal_discount' => $hasReferalDiscount,
            'referal_owner_company_id' => $referalOwnerCompanyId
        ], 200);
    }

    // get referal fee history
    public function getReferalFeeHistory(Request $req, $id)
    {
        $data = CompanyReferal::where('company_id', $id);
        return DataTables::of($data->get())
            ->addIndexColumn()
            ->editColumn('used_date', function ($data) {
                return date('d-m-Y H:i', strtotime($data->used_date));
            })
            ->addColumn('outlet_name', function ($data) {
                return $data->outletMembers->name ?? '';
            })
            ->editColumn('fee', function ($data) {
                return number_format($data->fee, 0, '.', '.');
            })
            ->editColumn('total_fee', function ($data) {
                return number_format($data->total_fee, 0, '.', '.');
            })
            ->make(true);
    }

    // add new outlet
    public function storeOutlet(Request $req)
    {
        // validation
        $validator = $this->outletValidation($req);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            $websiteImage = [];
            $a = 1;
            while ($a <= 8) {
                array_push($websiteImage, 'kasair/image/outlet-website/default-slider.svg');
                $a++;
            }
            $featureSetting = [];
            $a = 1;
            while ($a <= 8) {
                array_push($featureSetting, 1);
                $a++;
            }
            $filePath = 'kasair/image/outlet/dummy-img.png';
            // upload image s3
            $dt = Carbon::now();
            $year = Carbon::parse($dt)->format('Y');
            $month = Carbon::parse($dt)->format('m');
            if ($req->hasFile('image')) {
                $image = $req->file('image');
                $imageName = time() . "-" . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                $compressedImg = Image::make($image->getRealPath());
                $compressedImg->encode('jpg', 50);
                $filePath = "kasair/" . $year . "/" . $month . "/images/outlet/" . $imageName;
                Storage::disk('s3')->put($filePath, $compressedImg);
            }
            // Set Default tax if null
            if ($req->enable_tax == null && $req->tax_name == null && $req->tax_amount == null) {
                $req->enable_tax = '0';
                $req->tax_name = 'Tidak Ada Pajak';
                $req->tax_amount = 0;
            }
            $oldCode = Outlet::where('company_id', $req->company_id)->orderBy('created_at', 'DESC');
            if ($oldCode->count() != 0) {
                $oldCode = $oldCode->first()->code;
                $oldCode = intVal(substr($oldCode, -5));
                $oldCode += 1;
                $newCode = str_pad($oldCode, 5, 0, STR_PAD_LEFT);
                if (strlen($newCode) > 6) {
                    $newCode = substr($newCode, strlen($newCode) - 6);
                }
            } else {
                $newCode = '00001';
            }
            $startDate = date('Y-m-d');
            $dateEnd = date('Y-m-d', strtotime($startDate . ' - 1 days'));
            $outlet = new Outlet;
            $outlet->struct_id = 1;
            $outlet->phone = $req->phone;
            $outlet->store_type = $req->store_type;
            $outlet->company_id = $req->company_id;
            $outlet->name = $req->name;
            $outlet->marque = $outlet->name;
            $outlet->code = $newCode;
            $outlet->address = $req->address;
            $outlet->tax_name = $req->tax_name;
            $outlet->tax_amount = $req->tax_amount;
            $outlet->enable_tax = $req->enable_tax;
            $outlet->image = $filePath;
            $outlet->outlet_pin = Crypt::encrypt($req->outlet_pin);
            $outlet->splash_screen = $filePath;
            $outlet->website_image = json_encode($websiteImage);
            $outlet->feature_setting = json_encode($featureSetting);
            $outlet->description = $req->description;
            $outlet->start_date = $startDate;
            $outlet->end_date = $dateEnd;
            $outlet->feature_preset = 1;
            $outlet->active_period = -1;
            $outlet->save();
            // Send E-mail
            $data = [
                'name' => $req->user_name,
                'purpose' => 'new-outlet',
                'outlet_pin' => Crypt::decrypt($outlet->outlet_pin),
                'absence_pin' => ''
            ];
            Mail::to($req->user_email)->send(new SuccessActivationEmail($data));
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Outlet!'
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // update outlet
    public function updateOutlet(Request $req, $outlet_id)
    {
        $validator = $this->outletValidation($req, $outlet_id);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            $outlet = Outlet::find($outlet_id);
            if (!$outlet) {
                return response()->make('', 204);
            }
            $filePath = 'kasair/image/outlet/dummy-img.png';
            // upload image s3
            if ($req->hasFile('image')) {
                // delete old image
                if ($outlet->image != $filePath) {
                    if (Storage::disk('s3')->exists($outlet->image)) {
                        Storage::disk('s3')->delete($outlet->image);
                    }
                }
                $dt = Carbon::now();
                $year = Carbon::parse($dt)->format('Y');
                $month = Carbon::parse($dt)->format('m');
                $image = $req->file('image');
                $imageName = time() . "-" . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                $compressedImg = Image::make($image->getRealPath());
                $compressedImg->encode('jpg', 70);
                $filePath = "kasair/" . $year . "/" . $month . "/images/outlet/" . $imageName;
                Storage::disk('s3')->put($filePath, $compressedImg);
                $outlet->image = $filePath;
            }
            $outlet->name = $req->name;
            $outlet->address = $req->address;
            $outlet->phone = $req->phone;
            $outlet->description = $req->description;
            $outlet->save();
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Outlet'
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

}
