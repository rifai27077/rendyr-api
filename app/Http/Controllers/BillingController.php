<?php

namespace App\Http\Controllers;

use App\Helpers\AlatWaHelper;
use App\Helpers\BillingHelper;
use Illuminate\Http\Request;
use App\Models\Billing;
use App\Models\Outlet;
use App\Models\User;
use App\Models\SubscriptionPackage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Message;
use App\Mail\BillingConfirmEmail;
use Illuminate\Support\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Mail;

class BillingController extends Controller
{

    // fetch
    public function fetch(Request $req)
    {
        $data = Billing::with('subscriptionPackage', 'referalOwnerCompany:id,owner_referal_code')
            ->where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0);
        // filter
        if ($req->has('workstate_id') && $req->workstate_id != '')
            $data = $data->where('workstate_id', $req->workstate_id);
        // count
        $count = $data->count();
        // paginate
        if ($req->has('paginate') && $req->paginate == "true") {
            $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
            $data = $data->orderBy('created_at', 'DESC')
                ->skip($skip)->take($req->limit)->get();
        } else {
            $data = $data->orderBy('created_at', 'DESC')
                ->get();
        }
        // response
        return response()->json([
            'total_row' => $count,
            'data' => $data
        ]);
    }

    // get by id
    public function getById(Request $req, $id)
    {
        $data = Billing::with('subscriptionPackage', 'referalOwnerCompany:id,owner_referal_code')->find($id);
        if (!$data)
            return response()->make('', 204);
        // response
        return response()->json($data);
    }

    // get recent bill 
    public function getRecentBill(Request $req)
    {
        $data = Billing::with('subscriptionPackage', 'outlet:id,active_period')
            ->where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0)
            ->orderBy('created_at', 'DESC')->first();
        if (!$data)
            return response()->make('', 204);
        // response
        return response()->json($data);
    }

    // get pending billing count by outlet id
    public function getPendingBillingCountByOutletId(Request $req)
    {
        $count = BillingHelper::getPendingBillingCount($req->has('outlet_id') ? $req->outlet_id : 0);
        return response()->json([
            'count' => $count
        ]);
    }

    // Get Billing Info for Outlet
    public function getDataBilling($xendit_id)
    {
        try {

            $data = Billing::where([
                ['xendit_invoice_id', $xendit_id],
            ])->first();

            // return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get Billing Info for Outlet
    public function getDataBillingById($id)
    {
        try {

            $data = Billing::where([
                ['id', $id],
            ])->with('xenditPaymentMethod')->first();

            // return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get Billing Info for Outlet
    public function getBillingInfo(Request $req, $outlet_id)
    {
        try {

            $data = Billing::where([
                ['outlet_id', $outlet_id],
            ])->with('subscriptionPackage')->first();

            // return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get Billing For Outlet
    public function getOutletBilling(Request $req, $outlet_id)
    {
        try {

            // $data = Billing::where('outlet_id', $outlet_id)->where('end_date' , ">", Carbon::now()->format('Y-m-d H:i:s'));
            $data = Billing::where('outlet_id', $outlet_id);

            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $data = $data->whereBetween('created_at', [$req->startDate, $req->endDate]);
            }

            // else{
            //     $data = $data->whereBetween('end_date', [Carbon::now()->subDay(7)->format('Y-m-d H:i:s'),Carbon::now()->addDay(1)->format('Y-m-d H:i:s')]);
            // }

            // Generate DataTable
            return DataTables::of($data->orderBy('end_date', 'DESC')->get())
                ->addIndexColumn()
                ->addColumn('package_name', function ($data) {
                    return $data->subscriptionPackage->name ?? '';
                })
                ->addColumn('isExpired', function ($data) {
                    if ($data->end_date < Carbon::now()->format('Y-m-d H:i:s') && $data->workstate_name != "Paid") {
                        return 1;
                    } else {
                        return 0;
                    }
                })
                ->addColumn('code', function ($data) {
                    return '#' . strtotime($data->created_at);
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->editColumn('price', function ($data) {
                    return $data['subscription_package_price'];
                })
                ->editColumn('workstate_name', function ($data) {
                    if ($data->workstate_name == 'Unpaid') {
                        return 'Menunggu Pembayaran';
                    } else if ($data->workstate_name == 'Paid') {
                        return 'Lunas';
                    } else if ($data->workstate_name == 'Confirmed') {
                        return 'Terkonfirmasi Lunas';
                    }
                })
                ->editColumn('confirmed_at', function ($data) {
                    return date('d-m-Y', strtotime($data->confirmed_at));
                })
                ->editColumn('approved_at', function ($data) {
                    return date('d-m-Y', strtotime($data->approved_at));
                })
                ->make(true);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get 1 Row Data
    public function getDetailOutletBilling(Request $req, $id)
    {
        try {

            // Query Data
            $data = Billing::whereId($id)->with('subscriptionPackage')->first();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get Billing DataTable for Vendor
    public function getVendorBilling(Request $req)
    {
        // return $req->all();
        try {
            $data = new Billing();

            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $data = $data->whereBetween('created_at', [Carbon::parse($req->startDate)->startOfDay()->format('Y-m-d H:i:s'), Carbon::parse($req->endDate)->endOfDay()->format('Y-m-d H:i:s')]);
            }
            if ($req->has('workstate_id') && $req->workstate_id != '') {
                if ($req->workstate_id == '13') {
                    $data = $data->whereIn('workstate_id', [13, 14])->where('subscription_package_price', '!=', 0);
                } else if ($req->workstate_id == 'bonus') {
                    $data = $data->where('subscription_package_price', 0);
                } else {
                    $data = $data->where('workstate_id', $req->workstate_id);
                }
            }


            if ($req->has('name') && $req->name != '') {
                $data = $data->whereHas('outlet', function (Builder $query) use ($req) {
                    $query->where('name', 'LIKE', "%$req->name%");
                });
            }

            if ($req->has('outlet_id') && $req->outlet_id != '') {
                $data = $data->where('outlet_id', $req->outlet_id);
            }
            $data = $data->orderBy('id', 'DESC');
            return DataTables::eloquent($data)
                ->addIndexColumn()
                ->addColumn('company_name', function ($data) {
                    return $data->company->name;
                })
                // ->addColumn('outlet_name', function ($data) {
                //     return $data->outlet->name;
                // })
                ->addColumn('package_name', function ($data) {
                    return $data->subscription_package_name;
                })
                ->addColumn('outlet_address', function ($data) {
                    return $data->outlet->address;
                })
                // ->addColumn('isExpired', function ($data) {
                //     if($data->end_date < Carbon::now()->format('Y-m-d H:i:s')){
                //         return 1;
                //     }else{
                //         return 0;
                //     }
                // })
                ->editColumn('workstate_name', function ($data) {
                    if ($data->workstate_name == 'Unpaid') {
                        return 'Menunggu Pembayaran';
                    } else if ($data->workstate_name == 'Paid') {
                        return 'Lunas';
                    } else if ($data->workstate_name == 'Confirmed' && $data->subscription_package_price != 0) {
                        return 'Terkonfirmasi Lunas';
                    } else if ($data->workstate_name == 'Confirmed' && $data->subscription_package_price == 0) {
                        return 'Bonus';
                    }
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y H:i:s', strtotime($data->created_at));
                })
                ->editColumn('paid_at', function ($data) {
                    return $data->paid_at == null || $data->paid_at == "0000-00-00 00:00:00" ? "" : date('d-m-Y H:i:s', strtotime($data->paid_at));
                })
                ->addColumn('owner_email', function ($data) {
                    $firstOutlet = Outlet::where('company_id', $data->company_id)->orderBy('id', 'ASC')->first();
                    $owner = User::where([
                        ['is_owner', 1],
                        ['outlet_id', $firstOutlet->id]
                    ])->first();
                    if ($owner) {
                        return $owner->email ?? '';
                    } else {
                        return '-';
                    }
                })
                ->addColumn('owner_phone', function ($data) {
                    $firstOutlet = Outlet::where('company_id', $data->company_id)->orderBy('id', 'ASC')->first();
                    $owner = User::where([
                        ['is_owner', 1],
                        ['outlet_id', $firstOutlet->id]
                    ])->first();
                    if ($owner) {
                        return $owner->phone == '' ? $firstOutlet->phone : $owner->phone;
                    } else {
                        return '-';
                    }
                })
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getVendorBillingCount(Request $req)
    {
        try {
            $data = new Billing();

            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $data = $data->whereBetween('created_at', [Carbon::parse($req->startDate)->startOfDay()->format('Y-m-d H:i:s'), Carbon::parse($req->endDate)->endOfDay()->format('Y-m-d H:i:s')]);
            }
            if ($req->has('outlet_name') && $req->outlet_name != '') {
                $data = $data->where('outlet_name', 'like', "%$req->outlet_name%");
            }
            if ($req->has('workstate_id') && $req->workstate_id != '') {
                if ($req->workstate_id == '13') {
                    $data = $data->whereIn('workstate_id', [13, 14])->where('subscription_package_price', '!=', 0);
                } else if ($req->workstate_id == 'bonus') {
                    $data = $data->where('subscription_package_price', 0);
                } else {
                    $data = $data->where('workstate_id', $req->workstate_id);
                }
            }

            // if ($req->has('outlet_id') && $req->outlet_id != '') {
            // $data = $data->where('outlet_id', $req->outlet_id);
            // }

            $data = $data->orderBy('created_at', 'DESC')->get();
            $totalPaid = $data->where('workstate_id', 14)->where('subscription_package_price', '!=', 0)->count();
            $totalUnPaid = $data->where('workstate_id', 12)->count();
            $totalUnBonus = $data->where('subscription_package_price', 0)->count();
            // $item['']
            return array('total_record' => $data->count(), 'total_paid' => $totalPaid, 'total_unpaid' => $totalUnPaid, 'total_bonus' => $totalUnBonus);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get Detail of Billing Vendor
    public function getDetailVendorBilling(Request $req, $id)
    {
        try {
            $data = Billing::whereId($id)->with('outlet')->first();
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function vendorSendMessage(Request $req, $outlet_id)
    {
        try {
            $outlet = Outlet::find($outlet_id);
            $owner = User::where([
                ['is_owner', 1],
                ['outlet_id', $outlet->id]
            ])->first();
            $subscriptionPackage = SubscriptionPackage::find($req->subscription_package_id);
            $billing = Billing::find($req->billing_id);


            $subscriptionPackageName = $subscriptionPackage->name ?? '';
            $subscriptionPackagePrice = $subscriptionPackage->price_before ? number_format(intval($subscriptionPackage->price_before), 0, ",", ".") : '';
            $ownerPhone = $owner->phone != "" ? $owner->phone : $outlet->phone;
            $ownerEmail = $owner->email ?? '';
            $paymentMethod = $billing->payment_method ?? '';

            $message = "Halo..Kakak👋 , Selangkah lagi kakak bisa menikmati fitur-fitur Kasair POS untuk mendukung operasional bisnis toko/outlet kakak.\n\nBerikut data yang terdaftar:\nEmail: *$ownerEmail*\nNo. HP: *$ownerPhone*\nPaket Langganan: *$subscriptionPackageName, Rp.$subscriptionPackagePrice*\nMetode bayar: *$paymentMethod*\n\n_*#PalingMurahUntukNusantara*_\nHanya *Rp.20 ribu/bulan* atau *Rp.500/hari*\n\nSilahkan lanjutkan ke pembayaran https://app.kasair.id , bisa bayar pakai qris, gopay, ovo shopee pay, link aja, dana, bca, mandiri, bri, bni dan alfamart.\n\nIngin tanya-tanya dulu tentang fitur Kasair POS? bisa langsung reply ke nomor whatsapp ini\nAtau gabung aja di webinar GRATIS Kasair POS setiap 🗓️ *Kamis*, 🕒 *15.00 - 16.30*  Via 🎦 *ZOOM*.\n\nLink ZOOM webinar:\nhttps://bit.ly/zoom_kasairpos\n\nBebas tanya-tanya seputar Kasair POS dan bisa request fitur jg lho.\n\nSalam Sukses & Sehat Selalu Kakak !\n\nwww.kasair.id\nlink bio ➡️ https://bit.ly/m/aplikasikasirmurah\n_*#UrusBisnisBisaSantai*_";


            $header = array(
                "Content-Type: application/json",
                "Authorization: " . env("ALATWA_API_KEY")
            );
            $data = array(
                "device" => env("ALATWA_DEVICE"),
                "type" => "text",
                "phone" => $outlet->phone,
                "message" => $message
            );

            // $convertPhone = "";
            // if(substr($outlet->phone, 0, 2) == "08" ){
            //     $convertPhone = "62" . substr($outlet->phone, 1);
            // }

            $param_post = json_encode($data, JSON_PRETTY_PRINT);
            $post        = curl_init("https://app.alatwa.com/api/send/message/text");
            curl_setopt($post, CURLOPT_HTTPHEADER, $header);
            curl_setopt($post, CURLOPT_POST, 1);
            curl_setopt($post, CURLOPT_POSTFIELDS, $param_post);
            curl_setopt($post, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($post, CURLOPT_CONNECTTIMEOUT, 0);
            curl_setopt($post, CURLOPT_TIMEOUT, 5);
            $response = curl_exec($post);
            curl_close($post);

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengirim Pesan!',
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function sendWaAfterInvoicePaid($outlet_id, $subscription_package_id, $billing_id)
    {
        try {
            $data = AlatWaHelper::sendWaAfterInvoicePaid($outlet_id, $subscription_package_id, $billing_id);
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengirim Pesan!'
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get Outlet Expired
    public function checkOutletSubscription(Request $req, $outlet_id)
    {
        try {

            $response = BillingHelper::outletStatus($outlet_id);

            // Return JSON
            return response()->json($response);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // check outlet subscribe payment status
    public function checkSubscribeStatus(Request $req, $outlet_id)
    {
        $response = BillingHelper::checkSubscribeStatus($outlet_id);
        return $response;
    }


    // Outlet Subscribe
    public function subscribe(Request $req, $outlet_id)
    {
        try {

            // Query Insert Data
            $package = SubscriptionPackage::whereId($req->subscription_package_id)->first();
            $outlet = Outlet::whereId($outlet_id)->first();

            $data = new Billing;
            $data->company_id = $outlet->company->id;
            $data->outlet_id = $outlet_id;
            $data->subscription_package_id = $package->id;
            $data->workstate_id = 12;
            $data->outlet_name = $outlet->name;
            $data->subscription_package_name = $package->name;
            $data->subscription_package_duration = $package->duration;
            $data->subscription_package_price = $package->price;
            $data->workstate_name = 'Unpaid';
            $data->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Silahkan Ikuti Instruksi Selanjutnya',
                'id' => $data->id
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Post Billing Image
    public function postBillingImage(Request $req, $id)
    {
        // Validation
        $validator = Validator::make($req->all(), [
            'billing_image' => 'required|mimes:jpeg,jpg,png|max:9124',
        ], [
            'required' => 'Upload Gambar Terlebih Dahulu'
        ]);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        try {

            // Upload Image
            $image = $req->file('billing_image');
            $imageName = $image->getClientOriginalName();
            $image->move(public_path('image/billing'), $imageName);

            // Update Data
            $data = Billing::whereId($id)->first();
            $data->update([
                'billing_image' => $imageName,
                'workstate_id' => 13,
                'confirmed_at' => date('Y-m-d H:i:s'),
                'workstate_name' => 'Paid'
            ]);

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Harap Tunggu Konfirmasi Dari Admin Ya, Terima Kasih!',
                'id' => $data->id
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Confirm Outlet Billing by Vendor
    public function confirmBilling(Request $req)
    {
        $subscription = SubscriptionPackage::whereId($req->subscription_package_id)->first();
        $outlet = Outlet::whereId($req->outlet_id)->first();
        $endDate = date('Y-m-d', strtotime($outlet->end_date . ' + ' . $subscription->duration . ' days'));
        // Set Outlet End Date
        $outlet->update([
            'end_date' => $endDate,
            'is_suspended' => 0
        ]);
        // Set Billing Status
        Billing::whereId($req->billing_id)->update([
            'approved_at' => date('Y-m-d H:i:s'),
            'workstate_id' => 14,
            'workstate_name' => 'Confirmed'
        ]);
        // Send Email To Outlet Owner
        $user = User::whereHas('userXRole', function (Builder $query) {
            $query->where('role_id', 1);
        })->where('outlet_id', $req->outlet_id)->first();
        Mail::to($user->email)->send(new BillingConfirmEmail([
            'user_name' => $user->name,
            'package_name' => $subscription->name,
            'package_duration' => $subscription->duration,
            'package_price' => number_format($subscription->price, 0, null, '.'),
            'outlet_name' => $outlet->name,
            'kasair_logo' => env('KASAIR_LOGO')
        ]));
        // Send Message To Outlet Owner
        $message = new Message;
        $message->outlet_id_from = 1;
        $message->outlet_id_to = $req->outlet_id;
        $message->from = $req->vendor_user_id;
        $message->to = $user->id;
        $message->message = 'Transaksi Langganan Kamu Berhasil';
        $message->is_read = 0;
        $message->save();
        // Return Success Message
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Konfirmasi Tagihan',
            'id' => $outlet->id
        ]);
    }

    // Outlet Cancel Billing
    public function cancelBilling(Request $req, $id)
    {
        try {

            Billing::whereId($id)->delete();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Pembatalan Berhasil!'
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get Chart
    public function chartBilling(Request $req)
    {
        try {
            // Query Data
            $outlet = new Billing();

            if ($req->has('workstate_id') && $req->workstate_id != '') {
                if ($req->workstate_id == '12') {
                    $outlet = $outlet->where('workstate_id', $req->workstate_id);
                } else {
                    $outlet = $outlet->where('workstate_id', 13)->orWhere('workstate_id', 14);
                }
            }

            $now = Carbon::now();
            $monthNumber = ['01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12'];

            if ($req->time_series == 'lastweek') {
                $categories = CarbonPeriod::create(Carbon::now()->subDays(6)->format('Y-m-d'), Carbon::now()->format('Y-m-d'));
                $categories = $categories->toArray();

                for ($a = 0; $a < count($categories); $a++) {
                    $categories[$a] = $categories[$a]->format('Y-m-d');
                }

                $outlet = $outlet->where('created_at', '>', $now->subDays(6));
                $outlet = $outlet->selectRaw('count(*) as total, (DATE_FORMAT(created_at, "%Y-%m-%d")) as register_date')
                    ->groupBy('register_date');
            } else if ($req->time_series == 'lastmonth') {
                // $categories = CarbonPeriod::create(Carbon::now()->startOfMonth()->format('Y-m-d'), Carbon::now()->endOfMonth()->format('Y-m-d'));
                // $categories = $categories->toArray();

                $categories = CarbonPeriod::create(Carbon::now()->subDays(29)->format('Y-m-d'), Carbon::now()->format('Y-m-d'));
                $categories = $categories->toArray();

                for ($a = 0; $a < count($categories); $a++) {
                    $categories[$a] = $categories[$a]->format('Y-m-d');
                }

                // $outlet = $outlet->where('created_at', '>=', Carbon::now()->startOfMonth())
                //     ->where('created_at', '<=', Carbon::now()->endOfMonth());
                $outlet = $outlet->where('created_at', '>', $now->subDays(29));
                $outlet = $outlet->selectRaw('count(*) as total, (DATE_FORMAT(created_at, "%Y-%m-%d")) as register_date')
                    ->groupBy('register_date');
            } else if ($req->time_series == 'lastyear') {
                $startMonth = Carbon::now()->subMonths(11)->format('Y-m-d');
                $endMonth = Carbon::now()->format('Y-m-d');

                // $categories = CarbonPeriod::create($startMonth, '1 month', $endMonth);
                // $categories = $categories->toArray();

                $categories = CarbonPeriod::create($startMonth, '1 month', $endMonth);
                $categories = $categories->toArray();
                $categories = $categories;

                $monthNumber = [];
                for ($a = 0; $a < count($categories); $a++) {
                    array_push($monthNumber, $categories[$a]->format('Y-m'));
                    if ($categories[$a]->format('F') == "January") {
                        $categories[$a] =  "Januari " . $categories[$a]->format('Y');
                    } else if ($categories[$a]->format('F') == "February") {
                        $categories[$a] =  "Februari " . $categories[$a]->format('Y');
                    } else if ($categories[$a]->format('F') == "March") {
                        $categories[$a] =  "Maret " . $categories[$a]->format('Y');
                    } else if ($categories[$a]->format('F') == "May") {
                        $categories[$a] =  "Mei " . $categories[$a]->format('Y');
                    } else if ($categories[$a]->format('F') == "June") {
                        $categories[$a] =  "Juni " . $categories[$a]->format('Y');
                    } else if ($categories[$a]->format('F') == "July") {
                        $categories[$a] =  "Juli " . $categories[$a]->format('Y');
                    } else if ($categories[$a]->format('F') == "August") {
                        $categories[$a] =  "Agustus " . $categories[$a]->format('Y');
                    } else if ($categories[$a]->format('F') == "October") {
                        $categories[$a] =  "Oktober " . $categories[$a]->format('Y');
                    } else if ($categories[$a]->format('F') == "December") {
                        $categories[$a] =  "Desember " . $categories[$a]->format('Y');
                    } else {
                        $categories[$a] =  $categories[$a]->format('F Y');
                    }
                }

                // $outlet = $outlet->where('created_at', '>=', Carbon::now()->startOfYear())
                //     ->where('created_at', '<=', Carbon::now()->endOfYear());
                $outlet = $outlet->where('created_at', '>', $now->subDays(364));

                $outlet = $outlet->selectRaw('count(*) as total, (DATE_FORMAT(created_at, "%Y-%m")) as register_date')
                    ->groupBy('register_date');
            }

            $monthNumber = $monthNumber;

            $outlet = $outlet->get();

            $data = ['value' => [], 'data' => $outlet->pluck('total', 'register_date'), 'categories' => $categories, 'month_number' => $monthNumber];
            return $data;
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function doubleChartBilling(Request $req)
    {
        // Query Data
        $billing = new Billing();
        $billing = $billing->whereIn('workstate_id', [12, 13, 14]);

        $now = Carbon::now();
        $monthNumber = ['01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12'];
        $categories = CarbonPeriod::create(Carbon::now()->subDays(6)->format('Y-m-d'), Carbon::now()->format('Y-m-d'));

        if ($req->timeseries == 'double_lastweek') {
            $categories = CarbonPeriod::create(Carbon::now()->subDays(6)->format('Y-m-d'), Carbon::now()->format('Y-m-d'));
            $categories = $categories->toArray();

            for ($a = 0; $a < count($categories); $a++) {
                $categories[$a] = $categories[$a]->format('Y-m-d');
            }

            $billing = $billing->where('created_at', '>', $now->subDays(6));
            // $billing = $billing->get();
            $billing = $billing->selectRaw('(DATE_FORMAT(created_at, "%Y-%m-%d")) as register_date, workstate_id, outlet_id, subscription_package_price');
            // $billing = $billing->groupBy('register_date');
        } else if ($req->timeseries == 'double_lastmonth') {
            $categories = CarbonPeriod::create(Carbon::now()->startOfMonth()->format('Y-m-d'), Carbon::now()->endOfMonth()->format('Y-m-d'));
            $categories = $categories->toArray();

            for ($a = 0; $a < count($categories); $a++) {
                $categories[$a] = $categories[$a]->format('Y-m-d');
            }

            // $billing = $billing->where('created_at', '>=', Carbon::now()->startOfMonth())
            //     ->where('created_at', '<=', Carbon::now()->endOfMonth());
            $billing = $billing->where('created_at', '>', $now->subDays(29));
            $billing = $billing->selectRaw('(DATE_FORMAT(created_at, "%Y-%m-%d")) as register_date, workstate_id, outlet_id, subscription_package_price');
        } else if ($req->timeseries == 'double_lastyear') {
            $startMonth = Carbon::now()->subMonths(11)->format('Y-m-d');
            $endMonth = Carbon::now()->format('Y-m-d');

            // $categories = CarbonPeriod::create($startMonth, '1 month', $endMonth);
            // $categories = $categories->toArray();

            $categories = CarbonPeriod::create($startMonth, '1 month', $endMonth);
            $categories = $categories->toArray();
            $categories = $categories;

            $monthNumber = [];
            for ($a = 0; $a < count($categories); $a++) {
                array_push($monthNumber, $categories[$a]->format('m'));
                if ($categories[$a]->format('F') == "January") {
                    $categories[$a] =  "Januari " . $categories[$a]->format('Y');
                } else if ($categories[$a]->format('F') == "February") {
                    $categories[$a] =  "Februari " . $categories[$a]->format('Y');
                } else if ($categories[$a]->format('F') == "March") {
                    $categories[$a] =  "Maret " . $categories[$a]->format('Y');
                } else if ($categories[$a]->format('F') == "May") {
                    $categories[$a] =  "Mei " . $categories[$a]->format('Y');
                } else if ($categories[$a]->format('F') == "June") {
                    $categories[$a] =  "Juni " . $categories[$a]->format('Y');
                } else if ($categories[$a]->format('F') == "July") {
                    $categories[$a] =  "Juli " . $categories[$a]->format('Y');
                } else if ($categories[$a]->format('F') == "August") {
                    $categories[$a] =  "Agustus " . $categories[$a]->format('Y');
                } else if ($categories[$a]->format('F') == "October") {
                    $categories[$a] =  "Oktober " . $categories[$a]->format('Y');
                } else if ($categories[$a]->format('F') == "December") {
                    $categories[$a] =  "Desember " . $categories[$a]->format('Y');
                } else {
                    $categories[$a] =  $categories[$a]->format('F Y');
                }
            }

            // $billing = $billing->where('created_at', '>=', Carbon::now()->startOfYear())
            //     ->where('created_at', '<=', Carbon::now()->endOfYear());
            $billing = $billing->where('created_at', '>', $now->subDays(364));

            $billing = $billing->selectRaw('(DATE_FORMAT(created_at, "%Y-%m")) as register_date, workstate_id, outlet_id, subscription_package_price, (DATE_FORMAT(created_at, "%m")) as month_number');
        }

        $monthNumber = $monthNumber;

        $billing = $billing->get()->transform(function ($item) {
            $workstate_name = "";
            if ($item->workstate_id == 12 && $item->subscription_package_price != 0) {
                $workstate_name = "Jml invoice";
            } else if (($item->workstate_id == 13 || $item->workstate_id == 14) && $item->subscription_package_price != 0) {
                $workstate_name = "Jml invoice terbayar";
            } else if ($item->subscription_package_price == 0) {
                // dd($item);
                $workstate_name = "Jml bonus";
                $item['workstate_id'] = 99;
            }

            $item['workstate_name'] = $workstate_name;

            return $item;
        });

        $data = ['data' => $billing, 'categories' => $categories, 'month_number' => $monthNumber];
        return $data;
    }
}
