<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Billing;
use App\Models\Outlet;
use App\Models\User;
use App\Models\SubscriptionPackage;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Message;
use App\Mail\BillingConfirmEmail;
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


    // Get Unconfirmed Billing DataTable
    public function getUnpaidBilling(Request $req)
    {
        try {
            
            // Query Data
            $data = Billing::where([
                ['workstate_id', 12]
            ])->get();
            return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($data) use($req) {
                $url = 'invoice-outlet';
                $outlet_id = $req->outlet_id;
                return view('component.invoice_outlet_action_column', compact('data', 'url', 'outlet_id'))->render();
            })
            ->addColumn('company_name', function($data) {
                return $data->company->name;
            })
            ->addColumn('package_name', function($data) {
                return $data->subscriptionPackage->name;
            })
            ->addColumn('outlet_name', function($data) {
                return $data->outlet->name;
            })
            ->addColumn('outlet_address', function($data) {
                return $data->outlet->address;
            })
            ->editColumn('created_at', function($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->removeColumn('id')
            ->rawColumns(['action'])
            ->make(true);

        } catch (\Exception $e) {
            
            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Get Outlet Expired
    public function checkOutletSubscription(Request $req, $outlet_id)
    {
        try {
            
            // Query Data
            $data = Outlet::where([
                ['id', $outlet_id],
                ['end_date', '<', date('Y-m-d')]
            ])->first();

            $data != null ? $response = true : $response = false;

            // Return JSON
            return response()->json($response);

        } catch (\Exception $e) {
            
            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Outlet Do Subscribe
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
                'workstate_id' => 13,
                'workstate_name' => 'paid'
            ]);

            // Send Email To Outlet Owner
            $user = User::whereHas('userXRole', function(Builder $query) {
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

}