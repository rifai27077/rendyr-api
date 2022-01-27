<?php

namespace App\Http\Controllers;

use App\Models\Outlet;
use App\Rules\OutletPin;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use App\Mail\DailyReportEmail;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use App\Helpers\SellingReportHelper;
use Illuminate\Validation\Rule;
use App\Mail\SuccessActivationEmail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Intervention\Image\ImageManagerStatic as Image;

class OutletController extends Controller
{

    public function changeStatusValidation(Request $req, $id)
    {
        $rules = ['password' => ['required', new OutletPin($id)]];
        $attr = [
            'actual_cash' => 'Total tunai aktual',
            'password' => 'Password'
        ];
        if ($req->status == 0) {
            $rules['actual_cash'] = 'required';
        }
        return Validator::make($req->all(), $rules, ['required' => ':attribute harus diisi'], $attr);
    }

    // Construktor
    public function __construct()
    {
        try {

            // Query Data
            $data = Product::has('productCategory')->where('selling_type_id', 1)->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($data) {
                    $url = 'product';
                    return view('component.action_column', compact('data', 'url'))->render();
                })
                ->addColumn('category_name', function ($data) {
                    return $data->productCategory->name;
                })
                ->addColumn('product_image', function ($data) {
                    return view('component.image_column', compact('data'));
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->editColumn('sales_price', function ($data) {
                    return 'Rp ' . number_format($data->sales_price);
                })

                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get All Data
    public function index(Request $req)
    {
        try {
            // Query data
            $data = Outlet::with('company')->whereId($req->outlet_id)->get()->transform(function ($item) {
                $ownerEmail = User::where([
                    ['is_owner', 1],
                    ['outlet_id', $item->id]
                ])->first();
                $item['owner_email'] = $ownerEmail->email ?? '';
                return $item;
            });

            // Response
            return response()->json($data[0]);
        } catch (\Exception $e) {

            // return error
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get QR Code
    public function getQrCode(Request $req, $id)
    {
        try {
            $outletQrUrl = Outlet::find($id)->qr_code_url ?? 'http://kasair.id';
            $qrCode = base64_encode(QrCode::format('png')->size(230)->generate($outletQrUrl));
            return response()->json([
                'qr_code' => $qrCode
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }


    // Set QR Code
    public function setQrCode(Request $req, $id)
    {
        $validator = Validator::make($req->all(), [
            'url' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        try {
            $outlet = Outlet::find($id);
            $outlet->qr_code_url = $req->url;
            $outlet->save();
            $qrCode = base64_encode(QrCode::format('png')->size(230)->generate($outlet->qr_code_url));
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Pengaturan berhasil, silakan mencoba scan kode QR!',
                'qr_code' => $qrCode
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get Data
    public function fetch()
    {
        try {

            // Query Data
            $data = Outlet::all();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get 1 Data
    public function get($id, Request $req)
    {
        try {
            // Query Data
            $data = Outlet::whereId($id)->first();
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // store
    public function store(Request $req)
    {
        // validation
        $validator = Validator::make($req->all(), [
            'company_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'name' => 'required|min:3',
            'store_type' => 'required',
            'phone' => 'required|numeric',
            'address' => 'required|min:3',
            'image' => 'nullable|mimes:jpeg,jpg,png|max:6000',
            'description' => 'nullable',
        ], [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'min' => 'Kolom :attribute minimal 3 digit',
            'numeric' => 'Kolom :attribute harus berupa angka',
            'mimes' => 'gambar harus berformat JPEG, JPG, PNG',
            'image.max' => 'Ukuran maksimal gambar 6Mb'
        ], [
            'name' => 'nama',
            'phone' => 'telepon',
            'address' => 'alamat',
            'store_type' => 'jenis usaha',
            'image' => 'gambar'
        ]);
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
            $imageName = 'dummy-img.png';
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
            $outlet->struct_id = 0;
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
            $outlet->outlet_pin = Crypt::encrypt(Str::random(6));
            $outlet->splash_screen = $filePath;
            $outlet->website_image = json_encode($websiteImage);
            $outlet->feature_setting = json_encode($featureSetting);
            $outlet->description = $req->description;
            $outlet->end_date = $dateEnd;
            $outlet->feature_preset = 1;
            $outlet->save();
            // Send E-mail
            $data = [
                'name' => $req->user_name,
                'purpose' => 'new-outlet',
                'outlet_pin' => Crypt::decrypt($outlet->first()->outlet_pin),
            ];
            Mail::to($req->user_email)->subject('Selamat, Akun KASAIR Anda telah aktif')->send(new SuccessActivationEmail($data));
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Outlet!, Pin Outlet Akan Dikirim ke Email kamu'
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // get printer
    public function getPrinterPreference(Request $req, $id)
    {
        try {
            $data = Outlet::select(
                'cashier_printer_name',
                'cashier_printer_type',
                'cashier_printer_address',
                'first_printer_name',
                'first_printer_type',
                'first_printer_address',
                'first_printer_is_disabled',
                'second_printer_name',
                'second_printer_type',
                'second_printer_address',
                'second_printer_is_disabled'
            )->whereId($id)->first();
            return response()->json($data, 200);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }


    // Set Printer
    public function setPrinter(Request $req, $id)
    {
        $validator = Validator::make($req->all(), [
            'cashier_printer_name' => 'nullable',
            'cashier_printer_type' => 'nullable',
            'cashier_printer_address' => 'nullable',
            'first_printer_name' => 'nullable',
            'first_printer_type' => 'nullable',
            'first_printer_address' => 'nullable',
            'second_printer_name' => 'nullable',
            'second_printer_type' => 'nullable',
            'second_printer_address' => 'nullable'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        try {
            $outlet = Outlet::find($id);
            $outlet->cashier_printer_name = $req->cashier_printer_name;
            $outlet->cashier_printer_type = $req->cashier_printer_type;
            $outlet->cashier_printer_address = $req->cashier_printer_address;
            $outlet->first_printer_is_disabled = $req->first_printer_is_disabled ?? 1;
            if ($outlet->first_printer_is_disabled == 0) {
                $outlet->first_printer_name = $req->first_printer_name;
                $outlet->first_printer_type = $req->first_printer_type;
                $outlet->first_printer_address = $req->first_printer_address;
            }
            $outlet->second_printer_is_disabled = $req->second_printer_is_disabled ?? 1;
            if ($outlet->second_printer_is_disabled == 0) {
                $outlet->second_printer_name = $req->second_printer_name;
                $outlet->second_printer_type = $req->second_printer_type;
                $outlet->second_printer_address = $req->second_printer_address;
            }
            $outlet->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menyimpan Pengaturan Printer!',
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }


    // Set Cashier Printer
    public function setCashierPrinter(Request $req, $id)
    {
        $validator = Validator::make($req->all(), [
            'cashier_printer_name' => 'required',
            'cashier_printer_type' => 'required',
            'cashier_printer_address' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        try {
            $outlet = Outlet::find($id);
            $outlet->cashier_printer_name = $req->cashier_printer_name;
            $outlet->cashier_printer_type = $req->cashier_printer_type;
            $outlet->cashier_printer_address = $req->cashier_printer_address;
            $outlet->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menyimpan Pengaturan!',
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Set First Printer Name
    public function setFirstPrinter(Request $req, $id)
    {
        $validator = Validator::make($req->all(), [
            'first_printer_name' => 'required',
            'first_printer_type' => 'required',
            'first_printer_address' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        try {
            $outlet = Outlet::find($id);
            $outlet->first_printer_name = $req->first_printer_name;
            $outlet->first_printer_type = $req->first_printer_type;
            $outlet->first_printer_address = $req->first_printer_address;
            $outlet->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menyimpan Printer Ruang 1!',
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Set Second Printer Name
    public function setSecondPrinterName(Request $req, $id)
    {
        $validator = Validator::make($req->all(), [
            'second_printer_name' => 'required',
            'second_printer_type' => 'required',
            'second_printer_address' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        try {
            $outlet = Outlet::find($id);
            $outlet->second_printer_name = $req->second_printer_name;
            $outlet->second_printer_type = $req->second_printer_type;
            $outlet->second_printer_address = $req->second_printer_address;
            $outlet->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menyimpan Printer Ruang 2!',
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function setLocation(Request $req, $id)
    {
        try {
            $outlet = Outlet::find($id);
            $outlet->latitude = $req->latitude ?? '';
            $outlet->longitude = $req->longitude ?? '';
            $outlet->save();
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Setel Lokasi!',
                'id' => $id
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }


    // update
    public function update(Request $req, $id)
    {
        // validation
        $validator = Validator::make($req->all(), [
            'company_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'name' => 'required|min:3',
            'phone' => 'required|numeric',
            'address' => 'required|min:3',
            'enable_tax' => 'nullable',
            'tax_name' => [Rule::requiredIf($req->enable_tax == 1), 'string'],
            'tax_amount' => [Rule::requiredIf($req->enable_tax == 1), 'numeric', 'min:5'],
            'membership_discount' => 'required',
            'image' => 'nullable|mimes:jpeg,jpg,png|max:6000',
            'description' => 'nullable',
        ], [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'min' => 'Kolom :attribute minimal 3 digit',
            'numeric' => 'Kolom :attribute harus berupa angka',
            'mimes' => 'gambar harus berformat JPEG, JPG, PNG',
            'image.max' => 'Ukuran maksimal gambar 6Mb'
        ], [
            'name' => 'nama',
            'phone' => 'telepon',
            'address' => 'alamat',
            'tax_name' => 'nama pajak',
            'tax_amount' => 'besar pajak',
            'membership_discount' => 'diskon member',
            'image' => 'gambar'
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            $outlet = Outlet::findOrFail($id);
            // upload image s3
            if ($req->hasFile('image')) {
                // delete old image
                if (!$outlet->image == 'kasair/image/outlet/dummy-img.png') {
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
                $compressedImg->encode('jpg', 50);
                $filePath = "kasair/" . $year . "/" . $month . "/images/outlet/" . $imageName;
                Storage::disk('s3')->put($filePath, $compressedImg);
                $outlet->image = $filePath;
                $outlet->splash_screen = $filePath;
            }

            // Set Default tax if null
            if ($req->enable_tax == null && $req->tax_name == null && $req->tax_amount == null) {
                $req->enable_tax = '0';
                $req->tax_name = 'Tidak Ada Pajak';
                $req->tax_amount = 0;
            }

            // Update outlet
            $outlet->company_id = $req->company_id;
            $outlet->name = $req->name;
            $outlet->phone = $req->phone;
            $outlet->address = $req->address;
            $outlet->tax_name = $req->tax_name;
            $outlet->tax_amount = $req->tax_amount;
            $outlet->enable_tax = $req->enable_tax;
            $outlet->description = $req->description;
            $outlet->membership_discount = $req->membership_discount;
            $outlet->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Info Outlet!',
                'outlet_id' => $outlet->id,
                'outlet_name' => $outlet->name,
                'tax' => $outlet->enable_tax,
                'tax_amount' => $outlet->tax_amount,
                'membership_discount' => $outlet->membership_discount
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Change Outlet Pin
    public function changePin(Request $req, $id)
    {
        // Validasi Data
        $validator = Validator::make($req->all(), [
            'old_password' => ['required', new OutletPin($id)],
            'new_password' => 'required|min:4|different:old_password|confirmed',
        ], [
            'required' => ':attribute tidak boleh kosong',
            'different' => 'pin baru tidak boleh sama dengan pin lama',
            'confirmed' => 'konfirmasi pin baru tidak sesuai'
        ], [
            'old_password' => 'pin lama',
            'new_password' => 'pin baru'
        ]);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        try {

            $outlet = Outlet::whereId($id)->first();

            // Update Outlet Data
            $outlet->outlet_pin = Crypt::encrypt($req->new_password);
            $outlet->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Pin Outlet!',
                'id' => $outlet->id
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Change Status Outlet
    public function changeStatus(Request $req, $id)
    {
        // Validasi Data
        $validator = $this->changeStatusValidation($req, $id);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            // Change Outlet Status
            $outlet = Outlet::find($id);
            $outlet->is_open = $req->status;
            $outlet->save();
            $reportData = [];
            if ($outlet->is_open == 1) {
                $message = 'Outlet Berhasil Di Buka';
                SellingReportHelper::insertOpeningReport($req, $id);
            } else {
                SellingReportHelper::insertClosingReport($req, $id);
                if ($req->print_report == 1) {
                    $reportData = SellingReportHelper::getClosingReport($id);
                }
                if ($req->send_report == 1) {
                    $order = SellingReportHelper::getTodaySelling($outlet->id);
                    $data = [
                        'outlet_name' => $outlet->name,
                        'orders' => $order,
                        'summary' => $order->sum('final_amount')
                    ];
                    Mail::to($req->email)->send(new DailyReportEmail($data));
                    $message = 'Outlet Berhasil Di Tutup, Laporan Penjualan Hari Ini Sudah Dikirim Ke E-mail Anda';
                } else {
                    $message = 'Outlet Berhasil Di Tutup';
                }
            }
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => $message,
                'report_data' => $reportData,
                'is_open' => $outlet->is_open
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Change Status Outlet
    public function getClosing($outletId, $closingId)
    {
        try {

            $reportData = [];
            $reportData = SellingReportHelper::getClosingData($outletId, $closingId);

            return response()->json([
                'report_data' => $reportData,
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Validate Pin
    public function validatePin(Request $req, $id)
    {
        $validator = Validator::make($req->all(), [
            'pin' => 'required'
        ], [
            'pin.required' => 'pin outlet tidak boleh kosong'
        ]);
        if ($validator->fails())  return response()->json($validator->errors(), 422);
        try {
            $message = false;
            $outlet = Outlet::find($id);
            if ($outlet && Crypt::decrypt($outlet->outlet_pin) == $req->pin) {
                $message = true;
            }
            // Return Success Message
            return response()->json([
                'message' => $message
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get Website Image
    public function getWebsiteImage(Request $req, $id)
    {
        try {
            $data = Outlet::whereId($id)->select('website_image', 'marque')->first();
            return response()->json($data, 200);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }


    // Set Website Marque
    public function setWebsiteMarque(Request $req, $id)
    {
        $validator = Validator::make($req->all(), [
            'marque' => 'required|max:255',
        ], [
            'marque.required' => 'Kolom ini harus diisi',
            'marque.max' => 'Maksimal 255 Karakter'
        ]);
        if ($validator->fails())  return response()->json($validator->errors(), 422);
        try {
            $outlet = Outlet::find($id);
            $outlet->marque = $req->marque;
            $outlet->save();
            // Return Response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menerapkan Teks Berjalan!',
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }


    // change website image
    public function changeWebsiteImage(Request $req, $id)
    {
        $validator = Validator::make($req->all(), [
            'image' => 'required|mimes:jpeg,jpg,png|max:4096',
        ], [
            'image.required' => 'Harap pilih gambar',
            'image.max' => 'Ukuran maksimal 4Mb',
            'image.mimes' => 'Gambar harus berformat JPEG, JPG, PNG'
        ]);
        if ($validator->fails())  return response()->json($validator->errors(), 422);
        try {
            $outlet = Outlet::find($id);
            $oldArray = json_decode($outlet->website_image, true);
            // upload image s3
            if ($req->hasFile('image')) {
                // delete old image
                if ($oldArray[$req->image_index] != 'kasair/image/outlet-website/default-slider.svg') {
                    if (Storage::disk('s3')->exists($oldArray[$req->image_index])) {
                        Storage::disk('s3')->delete($oldArray[$req->image_index]);
                    }
                }
                $dt = Carbon::now();
                $year = Carbon::parse($dt)->format('Y');
                $month = Carbon::parse($dt)->format('m');
                $image = $req->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $resizedImage = Image::make($image->getRealPath());
                $resizedImage->resize(1280, 720, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
                $filePath = "kasair/" . $year . "/" . $month . "/images/outlet-website/" . $imageName;
                Storage::disk('s3')->put($filePath, $resizedImage);
                $oldArray[$req->image_index] = $filePath;
                $outlet->website_image = json_encode($oldArray);
            }
            $outlet->save();
            // Return Response
            return response()->json([
                'title' => 'success',
                'message' => 'Upload Gambar Berhasil!',
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // delete website image
    public function deleteWebsiteImage(Request $req, $id)
    {
        try {
            $outlet = Outlet::find($id);
            $imageArr = json_decode($outlet->website_image, true);
            if ($imageArr[$req->image_index] != 'kasair/image/outlet-website/default-slider.svg') {
                if (Storage::disk('s3')->exists($imageArr[$req->image_index])) {
                    Storage::disk('s3')->delete($imageArr[$req->image_index]);
                }
            }
            $imageArr[$req->image_index] = 'kasair/image/outlet-website/default-slider.svg';
            $outlet->website_image = json_encode($imageArr);
            $outlet->save();
            // Return Response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Gambar!',
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // set feature
    public function setFeature(Request $req, $id)
    {
        try {
            $outlet = Outlet::find($id);
            $outlet->feature_setting = json_encode($req->checked);
            $outlet->feature_preset = $req->feature_preset;
            $outlet->save();
            // Return Response
            return response()->json([
                'feature_setting' => $outlet->feature_setting,
                'feature_preset' => $outlet->feature_preset
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // delete data
    public function delete($id)
    {
        try {
            // delete old image
            $old_image = Outlet::findOrFail($id);
            $image_name = $old_image->image;
            if (!$old_image == 'dummy-img.png') {
                unlink(public_path('image/outlet/' . $image_name));
            }
            // delete
            Outlet::whereId($id)->delete();
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!'
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }
}
