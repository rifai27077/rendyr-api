<?php

namespace App\Http\Controllers;

use App\Helpers\AlatWaHelper;
use App\Models\Outlet;
use App\Helpers\BillingHelper;
use App\Helpers\EmailActivationHelper;
use App\Helpers\ExpenseCategoryHelper;
use App\Helpers\OutletXUomHelper;
use App\Helpers\StorageHelper;
use App\Http\Requests\CompleteRegisterRequest;
use App\Http\Requests\CreateNewOutletRequest;
use App\Mail\SuccessActivationEmail;
use App\Models\Company;
use App\Models\CompanyReferal;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use Intervention\Image\ImageManagerStatic as Image;
use Ramsey\Uuid\Uuid;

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
    public function getOutletList(Request $req, $id)
    {
        $data = Outlet::with(
            'company:id,name',
            'mode:id,name,image',
            'city:id,name',
            'province:id,name',
            'paidBilling',
            'paidBilling.subscriptionPackage:id,name',
            'latestBill:id,outlet_id,workstate_id'
        )->where('company_id', $id);
        if ($req->has('except') && $req->except != '')
            $data = $data->whereNotIn('id', [$req->except]);
        $data = $data->get()->transform(function (Outlet $item) {
            $subscriptionStatus = BillingHelper::outletStatus($item->id);
            $dayDiff = $subscriptionStatus['day_diff'];
            $item['day_diff'] = $dayDiff;
            $item['tax'] = $item['enable_tax'];
            $item['back_office_tax'] = $item['back_office_enable_tax'];
            $item['active_period'] = $dayDiff;
            $item['subscribe_message'] = $subscriptionStatus['message'];
            $item['subscribe_status'] = $subscriptionStatus['status'];
            $item['city_name'] = $item->city != null ? $item->city->name : '';
            $item['province_name'] = $item->province != null ? $item->province->name : '';
            $hasPendingBill = 0;
            if ($item->latestBill)
                $hasPendingBill = $item->latestBill->workstate_id == 12 ? 1 : 0;
            $item['has_pending_bill'] = $hasPendingBill;
            return $item;
        });
        // response
        return response()->json($data);
    }

    // get referal code
    public function getReferalCode($id)
    {
        $referalCode = Company::find($id, ['owner_referal_code']);
        $latestTotalFee = CompanyReferal::select('total_fee')
            ->where('company_id', $id)
            ->orderBy('created_at', 'DESC')
            ->first()
            ->total_fee ?? 0;
        return response()->json([
            'referal_code' => $referalCode['owner_referal_code'],
            'total_fee' => $latestTotalFee
        ], 200);
    }

    // validate referal code
    public function validateReferalCode(Request $req)
    {
        if (!$req->has('referal_code'))
            return response()->json([
                'title' => 'exception',
                'message' => 'referal code required'
            ], 422);
        $company = Company::select('id', 'owner_referal_code')
            ->whereRaw("BINARY `owner_referal_code`= ?", [$req->referal_code])
            ->first();
        if (!$company || $company->owner_referal_code == "")
            return response()->make('', 204);
        // response
        return response()->json([
            'has_referal_discount' => 1,
            'referal_owner_company_id' => $company->id,
            'referal_code' => $company->owner_referal_code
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
        // response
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
            ->editColumn('claimed_at', function ($data) {
                return Carbon::parse($data->claimed_at)->format('d-m-Y H:i');
            })
            ->addColumn('outlet_name', function ($data) {
                if ($data->is_out == 0)
                    return "Outlet : " . $data->outletMember->name ?? '';
                else
                    return "Klaim Fee";
            })
            ->editColumn('fee', function ($data) {
                $fee = number_format($data->fee, 0, '.', '.');
                return $data->is_out == 0 ? "+ " . $fee : "- " . $fee;
            })
            ->editColumn('total_fee', function ($data) {
                return number_format($data->total_fee, 0, '.', '.');
            })
            ->make(true);
    }

    // complete register data
    public function completeRegister(CompleteRegisterRequest $req)
    {
        return DB::transaction(function () use ($req) {
            $company = Company::find($req->company_id);
            if (!$company)
                return response()->make('', 204);
            $outlet = Outlet::find($req->outlet_id);
            if (!$outlet)
                return response()->make('', 204);
            $user = User::find($req->user_id);
            $company->name = $req->name;
            if ($req->store_type == 'else') {
                $outlet->name = $req->name;
                $outlet->description = $req->name;
                $outlet->store_type = 'Lainnya';
            } else {
                $outlet->name = $req->name;
                $outlet->description = $req->store_type . ' ' . $req->name;
                $outlet->store_type = $req->store_type;
            }
            $outlet->outlet_pin = Crypt::encrypt($req->outlet_pin);
            $outlet->address = $req->address;
            $outlet->province_id = $req->province_id;
            $outlet->city_id = $req->city_id;
            $company->address = $req->address;
            $outlet->save();
            $company->save();
            try {
                // inform user via email
                // Mail::to($user->email)->send(new SuccessActivationEmail([
                //     'name' => $user->name,
                //     'purpose' => 'new-account',
                //     'outlet_pin' => Crypt::decrypt($outlet->outlet_pin ?? '112233'),
                //     'absence_pin' => $user->absence_pin,
                //     'kasair_logo' => env('KASAIR_LOGO')
                // ]));
                $message = "Hai $user->name \n\nSelamat Anda berhasil mengaktifkan akun *KASAIR - Aplikasi Kasir Online Andalan UMKM* Saatnya mengelola toko dan bisnis Anda jadi lebih mudah dan optimal.\n\nBerikut PIN absensi kamu: *$user->absence_pin*\nBerikut PIN outlet kamu: *" . Crypt::decrypt($outlet->outlet_pin ?? '112233') . "*\n\nPIN absensi digunakan untuk melakukan absensi kehadiran di halaman *Absensi Pegawai*\nPIN outlet digunakan untuk menjalankan fitur*Buka / Tutup* Toko\nPIN outlet dapat diubah didalam menu outlet\n";
                AlatWaHelper::sendMessage($outlet->phone, $message);
            } catch (\Exception $e) {
                // TODO send email to cronjob
            }
            $activate = $company->activationCode;
            if ($activate)
                // delete activation code
                $activate->delete();
            $subscriptionStatus = BillingHelper::outletStatus($outlet->id, $outlet);
            // response
            return response()->json([
                'expired' => false,
                'outlet_name' => $outlet->name,
                'active_period' => $subscriptionStatus['day_diff'],
                'status' => $subscriptionStatus['status'],
                'subscribe_message' => $subscriptionStatus['message'],
            ]);
        });
    }

    // add new outlet
    public function storeOutlet(CreateNewOutletRequest $req)
    {
        return DB::transaction(function () use ($req) {
            $filePath = 'kasair/image/outlet/dummy-img.png';
            if ($req->hasFile('image')) {
                $image = $req->file('image');
                $imageName = time() . "-" . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                $compressedImg = Image::make($image->getRealPath());
                $compressedImg->orientate();
                $compressedImg->stream('jpg', 50);
                try {
                    // upload image s3
                    $filePath = StorageHelper::store("/images/outlet/", $imageName, $compressedImg, true);
                } catch (\Exception $e) {
                    return response()->json([
                        'title' => 'warning',
                        'message' => 'Proses upload gambar gagal, harap coba lagi atau hubungi developer',
                        'exception' => $e->getMessage()
                    ], 422);
                }
            }

            if ((!$req->has('enable_tax') || $req->enable_tax == '') && (!$req->has('tax_name') || $req->tax_name == '') && (!$req->has('tax_amount') || $req->tax_amount == ''))
                $req->merge([
                    'enable_tax' => '0',
                    'tax_name' => 'Tidak Ada Pajak',
                    'tax_amount' => 0
                ]);
            $oldCode = Outlet::where('company_id', $req->company_id)->orderBy('created_at', 'DESC');
            if ($oldCode->count() != 0) {
                $oldCode = $oldCode->first()->code;
                $oldCode = intVal(substr($oldCode, -5));
                $oldCode += 1;
                $newCode = str_pad($oldCode, 5, 0, STR_PAD_LEFT);
                if (strlen($newCode) > 6) {
                    $newCode = substr($newCode, strlen($newCode) - 6);
                }
            } else
                $newCode = '00001';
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
            $outlet->province_id = $req->province_id;
            $outlet->city_id = $req->city_id;
            $outlet->tax_name = $req->tax_name;
            $outlet->tax_amount = $req->tax_amount;
            $outlet->enable_tax = $req->enable_tax;
            $outlet->image = $filePath;
            $outlet->outlet_pin = Crypt::encrypt($req->outlet_pin);
            $outlet->splash_screen = $filePath;
            $outlet->website_image = EmailActivationHelper::setWebsiteImages();
            $outlet->feature_setting = EmailActivationHelper::setfeatureSettings();
            $outlet->description = $req->has('description') ? $req->description : '';
            $outlet->start_date = $startDate;
            $outlet->end_date = $dateEnd;
            $outlet->feature_preset = 1;
            $outlet->active_period = -1;
            $outlet->save();

            $filePathStruct = $outlet->struct_image;
            if ($req->hasFile('struct_image') || $req->hasFile('structImage')) {
                // delete old image
                if ($outlet->struct_image != 'kasair/image/struct-logo/logo-placeholder.png') {
                    if (Storage::disk('s3')->exists($outlet->struct_image)) {
                        Storage::disk('s3')->delete($outlet->struct_image);
                    }
                }
                $dt = Carbon::now();
                $year = Carbon::parse($dt)->format('Y');
                $month = Carbon::parse($dt)->format('m');
                $uuid = Uuid::uuid4();
                $structImage = $req->file('struct_image') ?? $req->file('structImage');
                $imageName = $uuid->toString() . '_' . $structImage->getClientOriginalName();
                $resizedImage = Image::make($structImage->getRealPath());
                $resizedImage->resize(null, 211, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })->encode('jpg', 80);
                $filePathStruct = "kasair/" . $year . "/" . $month . "/images/struct-logo/" . $imageName;
                Storage::disk('s3')->put($filePathStruct, $resizedImage);
                $outlet->struct_image = $filePathStruct;
            }
            $outlet->save();
            // create outlet menu access
            EmailActivationHelper::setOutletMenuAccess($outlet);
            // create expense categories
            ExpenseCategoryHelper::insertPredefinedData($outlet->id);
            // create outlet x uom
            OutletXUomHelper::insertPredefinedData($outlet->id);
            try {
                // send email
                // Mail::to($req->user_email)->send(new SuccessActivationEmail([
                //     'name' => $req->user_name,
                //     'purpose' => 'new-outlet',
                //     'outlet_pin' => Crypt::decrypt($outlet->outlet_pin),
                //     'absence_pin' => '',
                //     'kasair_logo' => env('KASAIR_LOGO')
                // ]));
                $message = "Hai $req->user_name \n\nSelamat Anda berhasil mengaktifkan akun *KASAIR - Aplikasi Kasir Online Andalan UMKM* Saatnya mengelola toko dan bisnis Anda jadi lebih mudah dan optimal.\n\n Berikut PIN outlet kamu: *" . Crypt::decrypt($outlet->outlet_pin ?? '112233') . "*\n\nPIN absensi digunakan untuk melakukan absensi kehadiran di halaman *Absensi Pegawai*\nPIN outlet digunakan untuk menjalankan fitur*Buka / Tutup* Toko\nPIN outlet dapat diubah didalam menu outlet\n";
                AlatWaHelper::sendMessage($outlet->phone, $message);
            } catch (\Exception $e) {
                // TODO cronjob to resend email
            }
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Outlet!'
            ]);
        });
    }

    // update outlet
    public function updateOutlet(CreateNewOutletRequest $req, $outlet_id)
    {
        $outlet = Outlet::find($outlet_id);
        if (!$outlet)
            return response()->make('', 204);
        $filePath = 'kasair/image/outlet/dummy-img.png';
        if ($req->hasFile('image')) {
            // delete old image
            if ($outlet->image != $filePath) {
                if (Storage::disk('s3')->exists($outlet->image)) {
                    Storage::disk('s3')->delete($outlet->image);
                }
            }
            $image = $req->file('image');
            $imageName = time() . "-" . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
            $compressedImg = Image::make($image->getRealPath());
            $compressedImg->orientate();
            $compressedImg->stream('jpg', 50);
            try {
                // upload image s3
                $filePath = StorageHelper::store("/images/outlet/", $imageName, $compressedImg, true);
            } catch (\Exception $e) {
                return response()->json([
                    'title' => 'warning',
                    'message' => 'Proses upload gambar gagal, harap coba lagi atau hubungi developer',
                    'exception' => $e->getMessage()
                ], 422);
            }
            $outlet->image = $filePath;
        }

        $filePathStruct = $outlet->struct_image;
        if ($req->hasFile('struct_image') || $req->hasFile('structImage')) {
            // delete old image
            if ($outlet->struct_image != 'kasair/image/struct-logo/logo-placeholder.png') {
                if (Storage::disk('s3')->exists($outlet->struct_image)) {
                    Storage::disk('s3')->delete($outlet->struct_image);
                }
            }
            $dt = Carbon::now();
            $year = Carbon::parse($dt)->format('Y');
            $month = Carbon::parse($dt)->format('m');
            $uuid = Uuid::uuid4();
            $structImage = $req->file('struct_image') ?? $req->file('structImage');
            $imageName = $uuid->toString() . '_' . $structImage->getClientOriginalName();
            $resizedImage = Image::make($structImage->getRealPath());
            $resizedImage->resize(null, 211, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->encode('jpg', 80);
            $filePathStruct = "kasair/" . $year . "/" . $month . "/images/struct-logo/" . $imageName;
            Storage::disk('s3')->put($filePathStruct, $resizedImage);
            $outlet->struct_image = $filePathStruct;
        }

        $outlet->name = $req->name;
        $outlet->address = $req->address;
        $outlet->province_id = $req->province_id;
        $outlet->city_id = $req->city_id;
        $outlet->phone = $req->phone;
        $outlet->store_type = $req->store_type;
        $outlet->description = $req->has('description') ? $req->description : '';
        $outlet->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Outlet'
        ]);
    }
}
