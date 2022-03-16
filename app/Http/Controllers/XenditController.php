<?php

namespace App\Http\Controllers;

use App\Helpers\BillingHelper;
use App\Helpers\Constant;
use Xendit\Xendit;

// require 'vendor/autoload.php';
use App\Models\Billing;
use App\Models\Outlet;
use App\Models\SubscriptionPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class XenditController extends Controller
{

    // create invoice on xendit
    public function createInvoice(Request $req)
    {
        try {
            // Query Insert Data
            $package = SubscriptionPackage::whereId($req->package_id)->first();
            $referalDiscount = 0;
            $xenditReferalDiscount = 0;

            $data = new Billing;
            $data->company_id = $req->company_id;
            if ($req->has_referal_discount == 1 && $package->id != 1) {
                $referalDiscount = intval($package->price) * (Constant::$COMPANY_REFERAL_DISCOUNT / 100);
                $xenditReferalDiscount = $referalDiscount * $package->days;
                $data->is_referal_discount = 1;
                $data->referal_owner_company_id = $req->referal_owner_company_id;
            }
            $data->outlet_id = $req->outlet_id;
            $data->subscription_package_id = $package->id;
            $data->workstate_id = 12;
            $data->outlet_name = $req->outlet_name;
            $data->subscription_package_name = $package->name;
            $data->subscription_package_duration = $package->days;
            if ($package->feature == null && $package->feature == "") {
                $data->subscription_package_price = ($package->price * $package->days) + $req->ppn - $xenditReferalDiscount;
            } else {
                $data->subscription_package_price = $package->price + $req->ppn - $xenditReferalDiscount;
            }
            // $data->subscription_package_price = ($package->price*$package->days) - $referalDiscount;
            // $data->tax_amount = $req->ppn;
            $data->workstate_name = 'Unpaid';
            $data->save();


            // define xendit amount
            $amountXendit = 0;
            if (intVal($package->price_before) != 0) {
                // $amountXendit = ($package->price * $package->days) + $req->ppn - $xenditReferalDiscount;
                // $amountXendit = ($package->price * $package->days) + $req->ppn - $xenditReferalDiscount;
                $amountXendit = $data->subscription_package_price;
            } else {
                $amountXendit = $data->subscription_package_price;

                // $amountXendit = $package->price_before + $req->ppn - $xenditReferalDiscount;
            }

            // Query Data
            Xendit::setApiKey('xnd_production_TLdY5nxAanMFR3WQ3AK36O876w5glkdOfOmeHMFGp57EA0rY2Km43GFljnUY');

            $params = [
                'external_id' => env('XENDIT_INV') . strtotime($data->created_at),
                'payer_email' => $req->email,
                'description' => $package->name,
                'amount' => $amountXendit
                // 'amount' => 100
            ];

            $createInvoice = \Xendit\Invoice::create($params);

            // update billing
            $bill = Billing::find($data->id);
            $bill->xendit_invoice_id = $createInvoice['id'];
            $bill->invoice_id = env('XENDIT_INV') . strtotime($data->created_at);
            $bill->save();


            // Return JSON
            return response()->json([
                'xendit_id' => $bill->xendit_invoice_id,
                'id' => $bill->id
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // confirm payment from xendit
    public function paymentConfirm(Request $req)
    {
        if ($req->header('KSR-TOKEN') == "7n2ywmk8bh2fyzUtdSdbwzUKyltzIRTOkK9ITRA8K4nRUchN") {

            try {
                // get billing
                $bill = Billing::where('invoice_id', $req->invoice_id)->first();

                // Query Insert Data
                $subscription = SubscriptionPackage::whereId($bill->subscription_package_id)->first();
                $outlet = Outlet::whereId($bill->outlet_id)->first();

                // $endDate = date('Y-m-d', strtotime($outlet->end_date . ' + ' . $subscription->days . ' days'));
                if ($outlet->end_date <= Carbon::now()->format('Y-m-d')) {
                    $endDate = Carbon::now()->addDays($subscription->days)->format('Y-m-d');
                } else {
                    $now = Carbon::now();
                    $dateDiff = Carbon::parse($outlet->end_date)->diffInDays($now);
                    $endDate = Carbon::now()->addDays($subscription->days + $dateDiff + 1)->format('Y-m-d');
                }

                // Set Outlet End Date
                $newActivePeriod = $outlet->active_period;
                if ($newActivePeriod < 0) {
                    $newActivePeriod = 0;
                }
                $outlet->update([
                    'end_date' => $endDate,
                    'active_period' => $newActivePeriod + $subscription->days,
                    'is_suspended' => 0
                ]);

                // give fee to referal code owner - TODO
                if ($bill->subscription_package_id != 1) {
                    BillingHelper::addReferalFee($bill);
                }

                // Set Billing Status
                $bill->update([
                    'approved_at' => date('Y-m-d H:i:s'),
                    'paid_at' => Carbon::parse($req->paid_at)->format('Y-m-d H:i:s'),
                    'payment_method' => $req->payment_method,
                    'payment_bank' => $req->bank_code,
                    'adjusted_received_amount' => $req->adjusted_received_amount,
                    'payment_channel' => $req->payment_channel,
                    'workstate_id' => 14,
                    'workstate_name' => 'Paid'
                ]);
            } catch (\Exception $e) {

                // Return Exception Message
                return response()->json($e->getMessage(), 500);
            }
        }
    }
}
