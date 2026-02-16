<?php

namespace App\Http\Controllers;

use App\Helpers\BillingHelper;
use App\Models\Outlet;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use App\Mail\DailyReportEmail;
use Illuminate\Support\Facades\Validator;
use App\Helpers\SellingReportHelper;
use App\Models\User;
use App\Helpers\Constant;
use App\Helpers\StorageHelper;
use App\Http\Requests\ChangeOutletPinRequest;
use App\Http\Requests\ChangeOutletStatusRequest;
use App\Http\Requests\ChangeOutletWebsiteImageRequest;
use App\Http\Requests\DeleteOutletWebsiteImageRequest;
use App\Http\Requests\OutletRequest;
use App\Http\Requests\SetOutletFeatureRequest;
use App\Http\Requests\SetOutletLocationRequest;
use App\Http\Requests\SetOutletQrCodeRequest;
use App\Http\Requests\SetOutletTaxAndDiscountRequest;
use App\Http\Requests\SetOutletWebsiteMarqueRequest;
use App\Mail\ResendClosingReportEmail;
use App\Models\CashFlow;
use App\Models\ClosingReport;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Intervention\Image\ImageManagerStatic as Image;

class OutletController extends Controller
{

    protected $defaultWebsiteImage = 'kasair/image/resources/default-slider.svg';

    // get detailed data (avoid using this API, use getDetailedData instead)
    public function index(Request $req)
    {
        $data = Outlet::with('company')->whereId($req->outlet_id)->get()->transform(function ($item) {
            $ownerEmail = User::where([
                ['is_owner', 1],
                ['outlet_id', $item->id]
            ])->first();
            $item['owner_email'] = $ownerEmail->email ?? '';
            return $item;
        });
        // response
        return response()->json($data[0]);
    }

    // get qr code
    public function getQrCode(Request $req, $id)
    {
        $outletQrUrl = Outlet::find($id)->qr_code_url ?? Constant::$KASAIR_URL;
        $qrCode = base64_encode(QrCode::format('png')->size(230)->style('round')->generate($outletQrUrl));
        return response()->json(['qr_code' => $qrCode]);
    }

    // set qr code
    public function setQrCode(SetOutletQrCodeRequest $req, $id)
    {
        $outlet = Outlet::find($id);
        $outlet->qr_code_url = $req->url;
        $outlet->save();
        $qrCode = base64_encode(QrCode::format('png')->size(230)->style('round')->generate($outlet->qr_code_url));
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Pengaturan berhasil, silakan mencoba scan kode QR!',
            'qr_code' => $qrCode,
            'qr_code_url' => $outlet->qr_code_url
        ]);
    }

    // fetch by company id
    public function fetchByCompanyId(Request $req, $companyId)
    {
        $data = Outlet::with(
            'company:id,name',
            'city:id,name',
            'province:id,name',
            'mode:id,name,image',
            'paidBilling',
            'paidBilling.subscriptionPackage:id,name',
            'latestBill:id,outlet_id,workstate_id'
        )->where('company_id', $companyId);
        // filter name
        if ($req->has('search') && $req->search != '')
            $data = $data->where('name', 'like', "%$req->search%");
        // get count
        $count = $data->count();
        // paginate
        if ($req->has('paginate') && $req->paginate == "true") {
            $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
            $data = $data->skip($skip)->take($req->limit)->get();
        } else
            $data = $data->get();
        $data = $data->transform(function (Outlet $item) {
            $subscriptionStatus = BillingHelper::outletStatus($item->id);
            $dayDiff = $subscriptionStatus['day_diff'];
            $item['day_diff'] = $dayDiff;
            $item['active_period'] = $dayDiff;
            $item['subscribe_message'] = $subscriptionStatus['message'];
            $item['subscribe_status'] = $subscriptionStatus['status'];
            $item['package_name'] = isset($subscriptionStatus['package']) ? $subscriptionStatus['package']['name'] : 'Belum berlangganan';
            $item['city_name'] = $item->city != null ? $item->city->name : '';
            $item['province_name'] = $item->province != null ? $item->province->name : '';
            $hasPendingBill = 0;
            if ($item->latestBill)
                $hasPendingBill = $item->latestBill->workstate_id == 12 ? 1 : 0;
            $item['has_pending_bill'] = $hasPendingBill;
            return $item;
        });
        // response
        return response()->json([
            'total_row' => $count,
            'data' => $data
        ]);
    }

    // fetch outlet
    public function fetch()
    {
        $data = Outlet::all();
        return response()->json($data);
    }

    // get detailed data
    public function getDetailedData(Request $req, $id)
    {
        $data = Outlet::with(
            'company',
            'city:id,name',
            'province:id,name',
        )->find($id);
        if (!$data)
            return response()->make('', 204);
        $ownerEmail = User::where([
            ['is_owner', 1],
            ['outlet_id', $id]
        ])->first();
        $data->owner_email = $ownerEmail;
        $data->city_name = $data->city != null ? $data->city->name : '';
        $data->province_name = $data->province != null ? $data->province->name : '';
        // response
        return response()->json($data);
    }

    // get outlet printers name
    public function getPrintersName($id)
    {
        $data = Outlet::select('first_printer_name', 'second_printer_name')->find($id);
        if (!$data)
            return response()->make('', 204);
        // response
        return response()->json($data);
    }

    // get image only
    public function getImage($id, Request $req)
    {
        $data = Outlet::select('image')->find($id);
        if (!$data)
            return response()->make('', 204);
        return response()->json($data);
    }

    // get base64 encoded image
    public function getBase64Image($id, Request $req)
    {
        $data = Outlet::select('image')->find($id);
        if (!$data)
            return response()->make('', 204);
        return response()->json([
            'image' => base64_encode(file_get_contents(env('AWS_ENDPOINT') . env('AWS_BUCKET') . '/' . $data->image))
        ]);
    }

    // get
    public function get($id, Request $req)
    {
        $data = Outlet::find($id);
        if (!$data)
            return response()->make('', 204);
        return response()->json($data);
    }

    // get printer preference
    public function getPrinterPreference(Request $req, $id)
    {
        $data = Outlet::select(
            'cashier_printer_name',
            'cashier_printer_type',
            'cashier_printer_address',
            'cashier_printer_width',
            'first_printer_name',
            'first_printer_type',
            'first_printer_address',
            'first_printer_width',
            'first_printer_is_disabled',
            'second_printer_name',
            'second_printer_type',
            'second_printer_address',
            'second_printer_width',
            'second_printer_is_disabled',
            'auto_print_is_disabled'
        )->find($id);
        if (!$data)
            return response()->make('', 204);
        return response()->json($data, 200);
    }

    // set printer - TODO
    public function setPrinter(Request $req, $id)
    {
        $validator = Validator::make($req->all(), [
            'cashier_printer_name' => 'required',
            'cashier_printer_type' => 'nullable',
            'cashier_printer_address' => 'nullable',
            'first_printer_name' => 'required',
            'first_printer_type' => 'nullable',
            'first_printer_address' => 'nullable',
            'second_printer_name' => 'required',
            'second_printer_type' => 'nullable',
            'second_printer_address' => 'nullable'
        ], [
            'required' => ':attribute tidak boleh kosong'
        ], [
            'cashier_printer_name' => 'Nama printer',
            'first_printer_name' => 'Nama printer',
            'second_printer_name' => 'Nama printer'
        ]);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        $outlet = Outlet::find($id);
        if (!$outlet)
            return response()->make('', 204);
        $outlet->cashier_printer_name = $req->cashier_printer_name;
        $outlet->cashier_printer_width = $req->cashier_printer_width;
        $outlet->cashier_printer_type = $req->cashier_printer_type;
        $outlet->cashier_printer_address = $req->cashier_printer_address;
        if ($req->has('first_printer_is_disabled'))
            $outlet->first_printer_is_disabled = $req->first_printer_is_disabled;
        if ($outlet->first_printer_is_disabled == 0) {
            $outlet->first_printer_name = $req->first_printer_name;
            $outlet->first_printer_width = $req->first_printer_width;
            $outlet->first_printer_type = $req->first_printer_type;
            $outlet->first_printer_address = $req->first_printer_address;
        }
        if ($req->has('second_printer_is_disabled'))
            $outlet->second_printer_is_disabled = $req->second_printer_is_disabled;
        if ($outlet->second_printer_is_disabled == 0) {
            $outlet->second_printer_name = $req->second_printer_name;
            $outlet->second_printer_width = $req->second_printer_width;
            $outlet->second_printer_type = $req->second_printer_type;
            $outlet->second_printer_address = $req->second_printer_address;
        }
        $outlet->auto_print_is_disabled = $req->has('auto_print_is_disabled') ? $req->auto_print_is_disabled : 1;
        $outlet->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menyimpan Pengaturan Printer!',
        ]);
    }

    // set location (latitude & longitude)
    public function setLocation(SetOutletLocationRequest $req, $id)
    {
        $outlet = Outlet::find($id);
        if (!$outlet)
            return response()->make('', 204);
        $outlet->latitude = $req->latitude;
        $outlet->longitude = $req->longitude;
        $outlet->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Setel Lokasi!',
            'id' => $id
        ]);
    }

    public function setMode(Request $req, $id)
    {
        $outlet = Outlet::find($id);
        if (!$outlet)
            return response()->make('', 204);
        $outlet->mode_id = $req->mode_id;
        $outlet->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'success'
        ]);
    }

    // update
    public function update(OutletRequest $req, $id)
    {
        $outlet = Outlet::find($id);
        if (!$outlet)
            return response()->make('', 204);
        if ($req->hasFile('image')) {
            // delete old image
            if (!$outlet->image == 'kasair/image/outlet/dummy-img.png') {
                if (Storage::disk('s3')->exists($outlet->image)) {
                    Storage::disk('s3')->delete($outlet->image);
                }
            }
            $image = $req->file('image');
            $imageName = time() . "-" . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
            $compressedImg = Image::make($image->getRealPath());
            $compressedImg->encode('jpg', 50);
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
            $outlet->splash_screen = $filePath;
        }
        $outlet->company_id = $req->company_id;
        $outlet->name = $req->name;
        $outlet->store_type = $req->store_type;
        $outlet->phone = $req->phone;
        $outlet->address = $req->address;
        $outlet->description = $req->description;
        $outlet->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Info Outlet!',
            'outlet_id' => $outlet->id,
            'outlet_name' => $outlet->name,
            'tax' => $outlet->enable_tax,
            'tax_amount' => $outlet->tax_amount,
            'membership_discount' => $outlet->membership_discount
        ]);
    }

    // change outlet pin
    public function changePin(ChangeOutletPinRequest $req, $id)
    {
        $outlet = Outlet::find($id);
        if (!$outlet)
            return response()->make('', 204);
        $outlet->outlet_pin = Crypt::encrypt($req->new_password);
        $outlet->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Pin Outlet!',
            'id' => $outlet->id
        ]);
    }

    // change outlet status
    public function changeStatus(ChangeOutletStatusRequest $req, $id)
    {
        $outlet = Outlet::find($id);
        if (!$outlet)
            return response()->make('', 204);
        $outlet->is_open = $req->status;
        $outlet->save();
        $reportData = [];
        if ($outlet->is_open == 1) {
            $message = 'Outlet Berhasil Di Buka';
            SellingReportHelper::insertOpeningReport($req, $id);
        } else {
            $savedReport = SellingReportHelper::insertClosingReport($req, $id);
            if ($req->has('print_report') && $req->print_report == 1) {
                $reportData = SellingReportHelper::getClosingReport($id, $savedReport);
            }
            // if ($req->has('send_report') && $req->send_report == 1) {
            //     $order = SellingReportHelper::getTodaySelling($outlet->id);
            //     // get owner email
            //     $firstOutlet = $outlet->company->firstOutlet();
            //     $owner = User::where([
            //         ['outlet_id', $firstOutlet->id],
            //     ])->whereHas('userXRole', function (Builder $query) {
            //         $query->where('role_id', Constant::$ROLE_OWNER);
            //     })->orderBy('created_at', 'ASC')->limit(1)->first();
            //     try {
            //         Mail::to($owner->email)->send(new DailyReportEmail([
            //             'outlet_name' => $outlet->name,
            //             'orders' => $order,
            //             'summary' => $order->sum('final_amount'),
            //             'kasair_logo' => env('KASAIR_LOGO')
            //         ]));

            //         if (count(Mail::failures()) > 0) {
            //             \Log::error('Email gagal dikirim ke: ' . $owner->email, Mail::failures());
            //         } else {
            //         }
            //     } catch (\Exception $e) {
            //         \Log::error('Gagal mengirim email. ke ' .  $owner->email . ' Error: ' . $e->getMessage());
            //     }

            //     $message = 'Outlet Berhasil Di Tutup, Laporan Penjualan Hari Ini Sudah Dikirim Ke Email Anda';
            // } else {
            //     $message = 'Outlet Berhasil Di Tutup';
            // }
            if ($req->has('send_report') && $req->send_report == 1) {
                dispatch(new \App\Jobs\SendDailyReportEmailJob($outlet->id));
                $message = 'Outlet Berhasil Di Tutup, Laporan akan segera dikirim ke email Anda';
            }
        }
        // response
        return response()->json([
            'title' => 'success',
            'message' => $message,
            'report_data' => $reportData,
            'is_open' => $outlet->is_open
        ]);
    }

    public function resendClosingReport(Request $req, $id)
    {
        $outlet = Outlet::find($id);
        if (!$outlet)
            return response()->make('', 204);

        $reportData = [];
        $savedReport = ClosingReport::where('outlet_id', $outlet->id)->where('id', $req->closing_report_id)->first();
        if ($req->has('print_report') && $req->print_report == 1) {
            $reportData = SellingReportHelper::getClosingReport($id, $savedReport);
        }
        if ($req->has('send_report') && $req->send_report == 1) {
            $order = SellingReportHelper::getSellingByClosingReport($outlet->id, $savedReport->time_open, $savedReport->time_close);
            // get owner email
            $firstOutlet = $outlet->company->firstOutlet();
            \Log::info("resend_email_debug", ['data' => $firstOutlet]);
            
            $owner = User::where([
                ['outlet_id', $firstOutlet->id],
            ])->whereHas('userXRole', function (Builder $query) {
                $query->where('role_id', Constant::$ROLE_OWNER);
            })->orderBy('created_at', 'ASC')->limit(1)->first();
            \Log::info("resend_email_debug", ['data' => $owner]);
            try {
                Mail::to($owner->email)->send(new ResendClosingReportEmail([
                    'outlet_name' => $outlet->name,
                    'orders' => $order,
                    'summary' => $order->sum('final_amount'),
                    'kasair_logo' => env('KASAIR_LOGO'),
                    'time_open' => date('Y-m-d H:i:s', strtotime($savedReport->time_open)),
                    'time_close' => date('Y-m-d H:i:s', strtotime($savedReport->time_close))
                ]));

                if (count(Mail::failures()) > 0) {
                    \Log::error('Email gagal dikirim ke: ' . $owner->email, Mail::failures());
                } else { }
            } catch (\Exception $e) {
                \Log::error('Gagal mengirim email. ke ' .  $owner->email . ' Error: ' . $e->getMessage());
            }

            $message = 'Laporan Tutup Toko Sudah dikirim ke Email Anda';
        }

        // response
        return response()->json([
            'title' => 'success',
            'message' => $message,
            'report_data' => $reportData
        ]);
    }

    // get closing report data
    public function getClosingDetail($outletId, $closingId)
    {
        $data = SellingReportHelper::getClosingData($outletId, $closingId);
        // $data = SellingReportHelper::getTodaySelling($outletId, $closingId);
        // dd($data);

        $data['details'] = $data['details']->transform(function ($item) {
            $item['code'] = $item->order->code ?? '';

            return $item;
        });
        $response = [
            'orders' => $data,
        ];
        return $response;
    }

    // get closing report preview before send to email
    public function getClosingPreview($outletId)
    {
        $data = SellingReportHelper::getClosingDataPreview($outletId);

        $data['details'] = $data['details']->transform(function ($item) {
            $item['code'] = $item->order->code ?? '';
            return $item;
        });

        $cashFlowDebit = 0;
        $cashFlow = CashFlow::where([
            ['outlet_id', $outletId],
        ])->whereDate('created_at', Carbon::now())->get();
        // $actualTotalAmount = $req->actual_cash != '' ? str_replace([',', '.'], ['', ''], $req->actual_cash) : 0;
        $cashFlowDebit = 0;
        $cashFlowKredit = 0;
        $cashFlowBalance = 0;
        $iterator = 1;
        foreach ($cashFlow as $value) {
            if ($value->is_debit == 1) $cashFlowDebit += $value->amount;
            else $cashFlowKredit += $value->amount;
            if (count($cashFlow) == $iterator) {
                $cashFlowBalance = $value->account_balance;
            }
            $iterator++;
        }

        $closing_data = $data['closing_data'];
        $totalCashSelling = SellingReportHelper::getTodayCashSelling($outletId, $closing_data->time_open);
        $totalNonCashSelling = SellingReportHelper::getTodayNonCashSelling($outletId, $closing_data->time_open);
        $refundAmount = SellingReportHelper::getTodayRefundAmount($outletId, $closing_data->time_open);

        $totalSystemAmount = $totalCashSelling + $closing_data->starting_report;
        // $difference = abs($totalSystemAmount -  0);


        $data['closing_data']->cash_flow_debit = $cashFlowDebit;
        $data['closing_data']->cash_flow_kredit = $cashFlowKredit;
        $data['closing_data']->cash_flow_balance = $cashFlowBalance;
        $data['closing_data']->total_cash_selling = $totalCashSelling;
        $data['closing_data']->total_non_cash_selling = $totalNonCashSelling;
        $data['closing_data']->total_cash_balance = $totalCashSelling + $closing_data->starting_report;
        $data['closing_data']->total_balance = $data['closing_data']->total_cash_balance + $totalNonCashSelling;
        $data['closing_data']->total_selling_amount = $totalCashSelling + $totalNonCashSelling;
        $data['closing_data']->refund_amount = $refundAmount;
        $data['closing_data']->void_count = SellingReportHelper::getTodayVoidCount($outletId, $closing_data->time_open);
        $data['closing_data']->paid_transaction_count = SellingReportHelper::getTodayPaidTransactionCount($outletId, $closing_data->time_open);
        $data['closing_data']->unpaid_transaction_count = SellingReportHelper::getTodayUnpaidTransactionCount($outletId, $closing_data->time_open);
        $data['closing_data']->unpaid_order_amount = SellingReportHelper::getTodayUnpaidOrderAmount($outletId, $closing_data->time_open);
        $data['closing_data']->system_total_amount = $totalSystemAmount;
        $data['closing_data']->actual_total_amount = 0;
        $data['closing_data']->difference = 0;

        $response = [
            'report_data' => $data,
            // 'summary' => $data
        ];
        return $response;
    }


    // get closing report data
    public function getClosing($outletId, $closingId)
    {
        $reportData = SellingReportHelper::getClosingData($outletId, $closingId);
        return response()->json([
            'report_data' => $reportData,
        ]);
    }

    // validate pin - TODO
    public function validatePin(Request $req, $id)
    {
        $validator = Validator::make($req->all(), [
            'pin' => 'required'
        ], [
            'pin.required' => 'pin outlet tidak boleh kosong'
        ]);
        if ($validator->fails())  return response()->json($validator->errors(), 422);
        $message = false;
        $outlet = Outlet::find($id);
        if ($outlet && Crypt::decrypt($outlet->outlet_pin) == $req->pin) {
            $message = true;
        }
        // $message = true;
        // response
        return response()->json([
            'message' => $message
        ]);
    }

    // get website images
    public function getWebsiteImage(Request $req, $id)
    {
        $data = Outlet::whereId($id)->select('website_image', 'marque')->first();
        return response()->json($data, 200);
    }

    // set website marque text
    public function setWebsiteMarque(SetOutletWebsiteMarqueRequest $req, $id)
    {
        $outlet = Outlet::find($id);
        if (!$outlet)
            return response()->make('', 204);
        $outlet->marque = $req->marque;
        $outlet->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menerapkan Teks Berjalan!',
        ]);
    }

    // change tax and discount setting
    public function taxAndDiscountSetting(SetOutletTaxAndDiscountRequest $req, $id)
    {
        $outlet = Outlet::find($id);
        if (!$outlet)
            return response()->make('', 204);
        $outlet->enable_tax = $req->enable_tax;
        $outlet->tax_amount = $req->tax_amount;
        $outlet->back_office_enable_tax = $req->back_office_enable_tax;
        $outlet->back_office_tax_amount = $req->back_office_tax_amount;
        // $outlet->membership_discount = $req->membership_discount_amount;
        $outlet->save();
        // return response
        return response()->json([
            'title' => 'success',
            'message' => 'Pengaturan berhasil disimpan!',
        ]);
    }

    // change website image
    public function changeWebsiteImage(ChangeOutletWebsiteImageRequest $req, $id)
    {
        $outlet = Outlet::find($id);
        if (!$outlet)
            return response()->make('', 204);
        $oldArray = json_decode($outlet->website_image, true);
        if ($req->hasFile('image')) {
            // delete old image
            if ($oldArray[$req->image_index] != $this->defaultWebsiteImage) {
                if (Storage::disk('s3')->exists($oldArray[$req->image_index])) {
                    Storage::disk('s3')->delete($oldArray[$req->image_index]);
                }
            }
            $image = $req->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $resizedImage = Image::make($image->getRealPath());
            $resizedImage->resize(1280, 720, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->encode('jpg', 100);
            try {
                // upload image s3
                $filePath = StorageHelper::store("/images/outlet-website/", $imageName, $resizedImage, true);
            } catch (\Exception $e) {
                return response()->json([
                    'title' => 'warning',
                    'message' => 'Proses upload gambar gagal, harap coba lagi atau hubungi developer',
                    'exception' => $e->getMessage()
                ], 422);
            }
            $oldArray[$req->image_index] = $filePath;
            $outlet->website_image = json_encode($oldArray);
        }
        $outlet->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Upload Gambar Berhasil!',
        ]);
    }

    // delete website image
    public function deleteWebsiteImage(DeleteOutletWebsiteImageRequest $req, $id)
    {
        $outlet = Outlet::find($id);
        if (!$outlet)
            return response()->make('', 204);
        $imageArr = json_decode($outlet->website_image, true);
        if ($imageArr[$req->image_index] == $this->defaultWebsiteImage)
            return response()->json([
                'title' => 'failed',
                'message' => 'gambar default tidak bisa dihapus',
                'exception' => 'error deleting image'
            ], 422);
        if (Storage::disk('s3')->exists($imageArr[$req->image_index])) {
            Storage::disk('s3')->delete($imageArr[$req->image_index]);
        }
        $imageArr[$req->image_index] = $this->defaultWebsiteImage;
        $outlet->website_image = json_encode($imageArr);
        $outlet->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menghapus Gambar!',
        ]);
    }

    // set feature
    public function setFeature(SetOutletFeatureRequest $req, $id)
    {
        $outlet = Outlet::find($id);
        if (!$outlet)
            return response()->make('', 204);
        $outlet->feature_setting = json_encode($req->checked);
        $outlet->feature_preset = $req->feature_preset;
        $outlet->save();
        // response
        return response()->json([
            'feature_setting' => $outlet->feature_setting,
            'feature_preset' => $outlet->feature_preset
        ]);
    }

    // delete data - UNUSED FOR NOW
    public function delete($id)
    {
        // delete
        $outlet = Outlet::find($id);
        if (!$outlet)
            return response()->make('', 204);
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menghapus Data!'
        ]);
    }

    // set cashier printer - UNUSED FOR NOW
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
        $outlet = Outlet::find($id);
        if (!$outlet)
            return response()->make('', 204);
        $outlet->cashier_printer_name = $req->cashier_printer_name;
        $outlet->cashier_printer_type = $req->cashier_printer_type;
        $outlet->cashier_printer_address = $req->cashier_printer_address;
        $outlet->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menyimpan Pengaturan!',
        ]);
    }

    // set first printer - UNUSED FOR NOW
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
        $outlet = Outlet::find($id);
        if (!$outlet)
            return response()->make('', 204);
        $outlet->first_printer_name = $req->first_printer_name;
        $outlet->first_printer_type = $req->first_printer_type;
        $outlet->first_printer_address = $req->first_printer_address;
        $outlet->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menyimpan Printer Ruang 1!',
        ]);
    }

    // set second printer - UNUSED FOR NOW
    public function setSecondPrinter(Request $req, $id)
    {
        $validator = Validator::make($req->all(), [
            'second_printer_name' => 'required',
            'second_printer_type' => 'required',
            'second_printer_address' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        $outlet = Outlet::find($id);
        if (!$outlet)
            return response()->make('', 204);
        $outlet->second_printer_name = $req->second_printer_name;
        $outlet->second_printer_type = $req->second_printer_type;
        $outlet->second_printer_address = $req->second_printer_address;
        $outlet->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menyimpan Printer Ruang 2!',
        ]);
    }

    public function setProductCashierProductOrder(Request $req, $id)
    {
        $validator = Validator::make($req->all(), [
            'product_order_by' => 'required',
            'product_sort_by' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        $outlet = Outlet::find($id);
        if (!$outlet)
            return response()->make('', 204);
        $outlet->product_order_by = $req->product_order_by;
        $outlet->product_sort_by = $req->product_sort_by;
        $outlet->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menyimpan Pengaturan Urutan Produk di Kasir!',
        ]);
    }
}
