<?php

namespace App\Http\Controllers;

use App\Helpers\AlatWaHelper;
use App\Helpers\BillingHelper;
use App\Helpers\Constant;
use Xendit\Xendit;
use App\Models\Billing;
use App\Models\Outlet;
use App\Models\SubscriptionPackage;
use App\Models\XenditText;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\DB;

class XenditController extends Controller
{

    // create invoice on xendit
    public function createInvoice(Request $req)
    {
        try {
            // get subscription package
            $package = SubscriptionPackage::find($req->package_id);
            $referalDiscount = 0;
            $xenditReferalDiscount = 0;
            // create billing
            $data = new Billing;
            $data->company_id = $req->company_id;
            if ($req->has_referal_discount == 1 && $package->id != 1) {
                // $referalDiscount = intval($package->price) * (Constant::$COMPANY_REFERAL_DISCOUNT / 100);
                // $xenditReferalDiscount = $referalDiscount * $package->days;
                $data->is_referal_discount = 1;
                $data->referal_owner_company_id = $req->referal_owner_company_id;
            }
            $data->outlet_id = $req->outlet_id;
            $data->subscription_package_id = $package->id;
            $data->workstate_id = 12;
            $data->outlet_name = $req->outlet_name;
            $data->subscription_package_name = $package->name;
            $data->subscription_package_duration = $package->days;
            $method = "BANK_TRANSFER";
            if ($req->payment_method == 2) {
                $method = "RETAIL";
            } else if ($req->payment_method == 3) {
                $method = "E_WALLET";
            } else {
                $method = "BANK_TRANSFER";
            }
            $data->payment_method = $method;
            $data->payment_bank = $req->payment_bank;
            if ($package->feature == null && $package->feature == "") {
                // $data->subscription_package_price = ($package->price * $package->days) + $req->ppn - $xenditReferalDiscount;
                $data->subscription_package_price = $package->price_before + config('app.service_fee') - $xenditReferalDiscount;
            } else {
                $data->subscription_package_price = $package->price + config('app.service_fee') - $xenditReferalDiscount;
            }
            $data->tax_amount = config('app.service_fee');
            $data->workstate_name = 'Unpaid';
            $data->end_date = Carbon::now()->addDay(1)->format('Y-m-d H:i:s');
            $data->save();
            // define xendit amount
            $amountXendit = 0;
            if (intVal($package->price_before) != 0) {
                $amountXendit = $data->subscription_package_price;
            } else {
                $amountXendit = $data->subscription_package_price;
                // $amountXendit = $package->price_before + config('app.service_fee') - $xenditReferalDiscount;
            }
            // Query Data
            Xendit::setApiKey('xnd_production_TLdY5nxAanMFR3WQ3AK36O876w5glkdOfOmeHMFGp57EA0rY2Km43GFljnUY');
            $params = [
                'external_id' => env('XENDIT_INV') . strtotime($data->created_at),
                'payer_email' => $req->email,
                'description' => $package->name,
                'amount' => $amountXendit,
                // 'amount' => 100
            ];
            $createInvoice = \Xendit\Invoice::create($params);
            // update billing
            $bill = Billing::find($data->id);
            $bill->xendit_invoice_id = $createInvoice['id'];
            $bill->invoice_id = env('XENDIT_INV') . strtotime($data->created_at);
            $bill->save();
            // send wa
            AlatWaHelper::sendWaAfterCreateInvoice($bill->outlet_id, $package->id, $bill->id);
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

    // create invoice on xendit
    public function createInvoiceOnSpecialEvent(Request $req)
    {
        try {
            $response = DB::transaction(function () use ($req) {
                // get subscription package
                $package = SubscriptionPackage::find($req->package_id);

                $billHistory = Billing::where('outlet_id', $req->outlet_id)
                    ->where('subscription_package_id', $req->package_id)
                    ->first();

                if ($billHistory == null) {
                    // create billing
                    $data = new Billing;
                    $data->company_id = $req->company_id;
                    $data->outlet_id = $req->outlet_id;
                    $data->subscription_package_id = $package->id;
                    $data->workstate_id = 14;
                    $data->xendit_invoice_id = 14;
                    $data->invoice_id = env('XENDIT_INV') . Carbon::now()->timestamp;

                    $data->outlet_name = $req->outlet_name;
                    $data->subscription_package_name = $package->name;
                    $data->subscription_package_duration = $package->days;
                    $data->payment_method = "GRATIS";
                    $data->payment_bank = 0;
                    $data->subscription_package_price = 0;
                    $data->tax_amount = 0;
                    $data->workstate_name = 'Paid';
                    $data->end_date = Carbon::now()->addDay(1)->format('Y-m-d H:i:s');
                    $data->save();

                    // update duration
                    $outlet = Outlet::where('id', $data->outlet_id)->first();
                    $endDate = "";
                    if ($outlet->end_date <= Carbon::now()->format('Y-m-d')) {
                        $endDate = Carbon::now()->addDays($package->days)->format('Y-m-d');
                    } else {
                        $now = Carbon::now();
                        $dateDiff = Carbon::parse($outlet->end_date)->diffInDays($now);
                        $endDate = Carbon::now()->addDays($package->days + $dateDiff + 1)->format('Y-m-d');
                    }

                    // Set Outlet End Date
                    $newActivePeriod = $outlet->active_period;
                    if ($newActivePeriod < 0) {
                        $newActivePeriod = 0;
                    }

                    $outlet->update([
                        'end_date' => $endDate,
                        'active_period' => $newActivePeriod + $package->days,
                        'is_suspended' => 0
                    ]);

                    // send wa
                    AlatWaHelper::sendWaAfterRegisterOnSpecialEvent($data->outlet_id, $package->id, $data->id);

                    // Return JSON response for success
                    return [
                        'success' => true,
                        'response' => response()->json([
                            'message' => 'Subscription activated successfully',
                            'xendit_id' => $data->xendit_invoice_id,
                            'id' => $data->id
                        ])
                    ];
                } else {
                    // Return JSON response for duplicate
                    return [
                        'success' => false,
                        'response' => response()->json([
                            'error' => "Something went wrong",
                            'message' => "You already redeem this package"
                        ], 403)
                    ];
                }
            });

            return $response['response']; // Return the appropriate response
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // update invoice on xendit
    public function updateInvoice(Request $req, $billingId)
    {
        try {
            // get subscription package
            $package = SubscriptionPackage::find($req->package_id);
            $referalDiscount = 0;
            $xenditReferalDiscount = 0;
            // create billing
            $data = Billing::find($billingId);
            $data->company_id = $req->company_id;
            if ($req->has_referal_discount == 1 && $package->id != 1) {
                // $referalDiscount = intval($package->price) * (Constant::$COMPANY_REFERAL_DISCOUNT / 100);
                // $xenditReferalDiscount = $referalDiscount * $package->days;
                $data->is_referal_discount = 1;
                $data->referal_owner_company_id = $req->referal_owner_company_id;
            }
            $data->outlet_id = $req->outlet_id;
            $data->subscription_package_id = $package->id;
            $data->workstate_id = 12;
            $data->outlet_name = $req->outlet_name;
            $data->subscription_package_name = $package->name;
            $data->subscription_package_duration = $package->days;
            $method = "BANK_TRANSFER";
            if ($req->payment_method == 2) {
                $method = "RETAIL";
            } else if ($req->payment_method == 3) {
                $method = "E_WALLET";
            } else {
                $method = "BANK_TRANSFER";
            }
            $data->payment_method = $method;
            $data->payment_bank = $req->payment_bank;
            if ($package->feature == null && $package->feature == "") {
                // $data->subscription_package_price = ($package->price * $package->days) + $req->ppn - $xenditReferalDiscount;
                $data->subscription_package_price = $package->price_before + config('app.service_fee') - $xenditReferalDiscount;
            } else {
                $data->subscription_package_price = $package->price + config('app.service_fee') - $xenditReferalDiscount;
            }
            $data->tax_amount = config('app.service_fee');
            $data->workstate_name = 'Unpaid';
            $data->save();
            // define xendit amount
            $amountXendit = 0;
            if (intVal($package->price_before) != 0) {
                $amountXendit = $data->subscription_package_price;
            } else {
                $amountXendit = $data->subscription_package_price;
                // $amountXendit = $package->price_before + config('app.service_fee') - $xenditReferalDiscount;
            }
            // Query Data
            Xendit::setApiKey('xnd_production_TLdY5nxAanMFR3WQ3AK36O876w5glkdOfOmeHMFGp57EA0rY2Km43GFljnUY');
            $params = [
                'external_id' => env('XENDIT_INV') . strtotime($data->created_at),
                'payer_email' => $req->email,
                'description' => $package->name,
                'amount' => $amountXendit,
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

    // get invoice by id
    public function getInvoice(Request $req, $id)
    {
        $dataDisplay = [
            "code" => "",
            "name" => "",
            "amount" => 0,
            "type" => "",
            "tutorialATM" => [],
            "tutorialIBank" => [],
            "tutorialMBank" => [],
            "tutorialRetail" => [],
            "tutorialEwallet" => [],
        ];
        // get billing
        $bill = Billing::where('xendit_invoice_id', $id)->first();
        if ($bill->payment_method == "BANK_TRANSFER") {
            $tutor = XenditText::where('code', $bill->payment_bank)->get();
            // set text tutorial
            foreach ($tutor as $key => $val) {
                if ($val->type_payment == 1) {
                    array_push($dataDisplay['tutorialATM'], $val->text_display);
                } else if ($val->type_payment == 2) {
                    array_push($dataDisplay['tutorialIBank'], $val->text_display);
                } else {
                    array_push($dataDisplay['tutorialMBank'], $val->text_display);
                }
            }
        } else if ($bill->payment_method == "RETAIL") {
            $tutor = XenditText::where('code', 'ALFAMART')->get();
            foreach ($tutor as $key => $val) {
                array_push($dataDisplay['tutorialRetail'], $val->text_display);
            }
        } else {
            $dataDisplay['tutorialEwallet'] = [
                'Buka aplikasi dompet online atau E-wallet pada ponsel anda',
                'Pilih menu scan code QR',
                'kemudian, arahkan pada kode QR pembayaran diatas',
                'Pada layar ponsel anda akan ditampilkan nominal tagihan yang harus anda bayar',
                'Tekan tombol "BAYAR" untuk melakukan pembayaran',
                'Masukkan PIN anda',
                'Pembayaran anda telah selesai'
            ];
        }
        // get xendit
        Xendit::setApiKey('xnd_production_TLdY5nxAanMFR3WQ3AK36O876w5glkdOfOmeHMFGp57EA0rY2Km43GFljnUY');
        $data = \Xendit\Invoice::retrieve($id);
        if ($bill->code == null) {
            if ($bill->payment_method == "BANK_TRANSFER") {
                $params = [
                    'external_id' => $data['external_id'],
                    'bank_code' => $bill->payment_bank,
                    'name' => $data['merchant_name'],
                    'is_closed' => true,
                    'expected_amount' => $bill->subscription_package_price
                ];
                // create Virtual account
                $vaData = \Xendit\VirtualAccounts::create($params);
                $dataDisplay['code'] = $vaData['account_number'];
                $dataDisplay['name'] = $vaData['name'];
                $dataDisplay['amount'] = $vaData['expected_amount'];
                $dataDisplay['end_date'] = Carbon::now()->addDay(1)->format('d-m-Y H:i');
                $dataDisplay['bank'] = $bill->payment_bank;
                $dataDisplay['type'] = 1;
                $bill->code = $vaData['account_number'];
                if ($bill->end_date == null)
                    $bill->end_date = Carbon::now()->addDay(1)->format('Y-m-d H:i:s');
            } else if ($bill->payment_method == "RETAIL") {
                $params = [
                    'external_id' => $data['external_id'],
                    'retail_outlet_name' => $bill->payment_bank,
                    'name' => $data['merchant_name'],
                    'expected_amount' => $bill->subscription_package_price
                ];
                // create Virtual account
                $vaData = \Xendit\Retail::create($params);
                $dataDisplay['code'] = $vaData['payment_code'];
                $dataDisplay['name'] = $vaData['name'];
                $dataDisplay['amount'] = $vaData['expected_amount'];
                $dataDisplay['end_date'] = Carbon::now()->addDay(1)->format('d-m-Y H:i');
                $dataDisplay['bank'] = $bill->payment_bank;
                $dataDisplay['type'] = 2;
                $bill->code = $vaData['payment_code'];
                if ($bill->end_date == null)
                    $bill->end_date = Carbon::now()->addDay(1)->format('Y-m-d H:i:s');
            } else {
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, 'https://api.xendit.co/qr_codes');
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                curl_setopt($ch, CURLOPT_POST, 1);
                // curl_setopt($ch, CURLOPT_POSTFIELDS, "external_id=" . $data['external_id'] . "&amount=" . $bill->subscription_package_price . "&type=DYNAMIC&callback_url=https://payment-gateway.wellmagicmediadigital.com/api/xendit/invoice");
                curl_setopt($ch, CURLOPT_POSTFIELDS, "external_id=" . $data['external_id'] . "&amount=" . $bill->subscription_package_price . "&type=DYNAMIC&callback_url=https://payment.wellmagic.id/api/xendit/qris&channel_code=ID_LINKAJA");
                // curl_setopt($ch, CURLOPT_POSTFIELDS, "external_id=" . $data['external_id'] . "&amount=" . $bill->subscription_package_price . "&type=DYNAMIC");
                curl_setopt($ch, CURLOPT_USERPWD, 'xnd_production_TLdY5nxAanMFR3WQ3AK36O876w5glkdOfOmeHMFGp57EA0rY2Km43GFljnUY' . ':' . '');
                $headers = array();
                $headers[] = 'Content-Type: application/x-www-form-urlencoded';
                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                $valData = curl_exec($ch);
                $vaData = json_decode($valData, true);
                if (curl_errno($ch)) {
                    if ($ch['error_code'] == "DUPLICATE_ERROR") {
                        $dataDisplay['code'] = $bill->code;
                        $dataDisplay['name'] = $bill->invoice_id;
                        $dataDisplay['amount'] = $bill->subscription_package_price;
                        $dataDisplay['qr_encode'] = $bill->qris_encode;
                        $dataDisplay['end_date'] = Carbon::parse($bill->endDate)->format('d-m-Y H:i');
                        $dataDisplay['bank'] = $bill->payment_bank;
                        $dataDisplay['type'] = 3;
                    }
                } else {
                    $encode = base64_encode(QrCode::format('png')->size(400)->generate($vaData['qr_string']));
                    $dataDisplay['code'] = $vaData['qr_string'];
                    $dataDisplay['name'] = $vaData['external_id'];
                    $dataDisplay['amount'] = $vaData['amount'];
                    $dataDisplay['qr_encode'] = $encode;
                    $dataDisplay['end_date'] = Carbon::now()->addDay(1)->format('d-m-Y H:i');
                    $dataDisplay['bank'] = $bill->payment_bank;
                    $dataDisplay['type'] = 3;
                    $bill->code = $vaData['qr_string'];
                    if ($bill->end_date == null)
                        $bill->end_date = Carbon::now()->addDay(1)->format('Y-m-d H:i:s');
                    $bill->qris_encode = $encode;
                }
                curl_close($ch);
            }
            $bill->save();
        } else {
            $dataDisplay['code'] = $bill->code;
            $dataDisplay['name'] = "WELLMAGIC MEDIA DIGITAL";
            $dataDisplay['amount'] = $bill->subscription_package_price;
            $dataDisplay['bank'] = $bill->payment_bank;
            $dataDisplay['end_date'] = Carbon::parse($bill->end_date)->format('d-m-Y H:i');
            if ($bill->payment_method == "BANK_TRANSFER") {
                $dataDisplay['type'] = 1;
            } else if ($bill->payment_method == "RETAIL") {
                $dataDisplay['type'] = 2;
            } else {
                $dataDisplay['qr_encode'] = $bill->qris_encode;
                $dataDisplay['type'] = 3;
            }
        }
        $dataDisplay['payment_method_name'] = $bill->payment_bank;
        $paymentMethodImage = $bill->xenditPaymentMethod ? $bill->xenditPaymentMethod->url_image : '';
        $dataDisplay['payment_method_image'] = $paymentMethodImage;
        return response()->json($dataDisplay);
    }

    // confirm payment from xendit PLAN B (NOT USED)
    public function paymentConfirmFromXendit(Request $req)
    {

        $xCallbackToken = $req->header('X-CALLBACK-TOKEN');

        if ($xCallbackToken === config('app.xnd_callback_verification_token')) {

            $params = [
                'invoice_id' => $req->input('external_id'),
                'payment_method' => $req->input('payment_method'),
                'bank_code' => $req->input('bank_code'),
                'paid_at' => $req->input('paid_at'),
                'adjusted_received_amount' => $req->input('adjusted_received_amount'),
                'payment_channel' => $req->input('payment_channel')
            ];

            if ($req->input('status') === "PAID" || $req->input('status') === "SUCCEEDED" || $req->input('status') === "COMPLETED") {

                try {
                    // get billing
                    $bill = Billing::where('invoice_id', $params['invoice_id'])->first();

                    if ($bill != null) {

                        // Query Insert Data
                        $subscription = SubscriptionPackage::whereId($bill->subscription_package_id)->first();
                        $outlet = Outlet::whereId($bill->outlet_id)->first();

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

                        // give fee to referal code owner
                        if ($bill->subscription_package_id != 13)
                            BillingHelper::addReferalFee($bill);

                        // Set Billing Status
                        $bill->update([
                            'approved_at' => date('Y-m-d H:i:s'),
                            'paid_at' => Carbon::parse($params['paid_at'])->format('Y-m-d H:i:s') ?? Carbon::now()->format('Y-m-d H:i:s'),
                            'adjusted_received_amount' => $params['adjusted_received_amount'] ?? 0,
                            'payment_channel' => $params['payment_channel'] ?? '',
                            'workstate_id' => 14,
                            'workstate_name' => 'Paid'
                        ]);

                        // return
                        return response()->json("success", 200);
                    } else {
                        return response()->json("Data Invoice Undefined", 404);
                    }
                } catch (\Exception $e) {

                    // Return Exception Message
                    return response()->json($e->getMessage(), 500);
                }
            }
        } else {
            return response()->json('Forbidden', 403);
        }
    }

    // confirm payment from xendit PLAN A (USED)
    public function paymentConfirm(Request $req)
    {
        // \Log::info("request ", ['request header' => $req->header('KSR-TOKEN'), 'invoice_id' => $req->input('invoice_id')]);
        if ($req->header('KSR-TOKEN') == "7n2ywmk8bh2fyzUtdSdbwzUKyltzIRTOkK9ITRA8K4nRUchN") {
            try {


                if ($req->has('invoice_id') && $req->invoice_id != null) {
                    // get billing
                    $bill = Billing::where('invoice_id', $req->invoice_id)->first();
                    if ($bill) {
                        // \Log::info("Billing ID found: " . $bill->id);
                        // Query Insert Data
                        $subscription = SubscriptionPackage::find($bill->subscription_package_id);
                        $outlet = Outlet::whereId($bill->outlet_id)->first();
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

                        if ($bill->subscription_package_id != 13)
                            BillingHelper::addReferalFee($bill);

                        // Set Billing Status
                        $bill->update([
                            'approved_at' => date('Y-m-d H:i:s'),
                            'paid_at' => Carbon::parse($req->has('paid_at') ? $req->paid_at : date('Y-m-d H:i:s'))->format('Y-m-d H:i:s') ?? Carbon::now()->format('Y-m-d H:i:s'),
                            // 'payment_method' => $req->payment_method,
                            // 'payment_bank' => $req->bank_code,
                            'adjusted_received_amount' => $req->has('adjusted_received_amount') ? $req->adjusted_received_amount : 0,
                            'payment_channel' => $req->has('payment_channel') ? $req->payment_channel : '',
                            'workstate_id' => 14,
                            'workstate_name' => 'Paid'
                        ]);

                        // send wa payment confirmation success
                        AlatWaHelper::sendWaAfterInvoicePaid($bill->outlet_id, $bill->subscription_package_id, $bill->id);

                        return response()->json("success", 200); // success
                    } else {
                        return response()->json("Data Invoice Undefined", 404); // invoice undefined
                    }
                } else {
                    return response()->json("Invoice_id_null", 403); // invoice_id == null / undefined
                }
            } catch (\Exception $e) {

                // Return Exception Message
                return response()->json($e->getMessage(), 500);
            }
        } else {
            return response()->json('Forbidden', 403); // if KSR-TOKEN not send
        }
    }
}
