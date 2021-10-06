<?php

namespace App\Http\Controllers;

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
use Illuminate\Support\Facades\Mail;

class BillingController extends Controller
{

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

            $data = Billing::where('outlet_id', $outlet_id);

            if ($req->startDate && $req->endDate) {
                $data->whereBetween('created_at', [$req->startDate, $req->endDate]);
            }

            // Generate DataTable
            return DataTables::of($data->orderBy('created_at', 'DESC')->get())
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'billing';
                    $outlet_id = $req->outlet_id;
                    $role_id = $req->role_id;
                    return view('component.billing_action_column', compact('data', 'url', 'outlet_id', 'role_id'))->render();
                })
                ->addColumn('package_name', function ($data) {
                    return $data->subscriptionPackage->name ?? '';
                })
                ->addColumn('code', function ($data) {
                    return '#' . strtotime($data->created_at);
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->editColumn('price', function ($data) {

                    if($data->subscription_package_id <  4){
                        $price  = $data['subscription_package_price']*$data['subscription_package_duration'];
                        return $price;
                    }else if($data->subscription_package_id >= 4){
                        $price  = $data['subscription_package_price'];
                        return $price;
                    }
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

                ->rawColumns(['action'])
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
            $data = Billing::whereId($id)->first();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get Unconfirmed Billing DataTable for Vendor
    public function getVendorBilling(Request $req)
    {
        try {

            // Query Data
            // dd($req);
            $data = Billing::orderBy('workstate_id')->whereBetween('created_at',[Carbon::parse($req->startDate)->startOfDay()->format('Y-m-d H:i:s'),Carbon::parse($req->endDate)->endOfDay()->format('Y-m-d H:i:s')])->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'invoice';
                    $outlet_id = $req->outlet_id;
                    $role_id = $req->role_id;
                    return view('component.billing_action_column', compact('data', 'url', 'outlet_id', 'role_id'))->render();
                })
                ->addColumn('company_name', function ($data) {
                    return $data->company->name;
                })
                ->addColumn('package_name', function ($data) {
                    return $data->subscription_package_name;
                })
                ->addColumn('outlet_name', function ($data) {
                    return $data->outlet->name;
                })
                ->addColumn('outlet_address', function ($data) {
                    return $data->outlet->address;
                })
                ->editColumn('workstate_name', function ($data) {
                    if ($data->workstate_id == 14) {
                        return 'Lunas';
                    } else{
                        return 'Menunggu Pembayaran';
                    }
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })

                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get Detail of Billing Vendor
    public function getDetailVendorBilling(Request $req, $id)
    {
        try {

            // Query Data
            $data = Billing::whereId($id)->with('outlet')->first();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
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
    public function checkSubscribeStatus(Request $req, $outlet_id) {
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
        try {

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
            $data = [
                'user_name' => $user->name,
                'package_name' => $subscription->name,
                'package_duration' => $subscription->duration,
                'package_price' => number_format($subscription->price, null, null, '.'),
                'outlet_name' => $outlet->name
            ];
            Mail::to($user->email)->send(new BillingConfirmEmail($data));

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
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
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
}
