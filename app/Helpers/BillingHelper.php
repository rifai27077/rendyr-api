<?php

namespace App\Helpers;

use App\Models\Billing;
use App\Models\CompanyReferal;
use App\Models\SubscriptionPackage;
use App\Models\Outlet;
use Carbon\Carbon;

class BillingHelper
{

    // get pending billing count by outlet id
    public static function getPendingBillingCount($outletId)
    {
        return Billing::select('id', 'outlet_id', 'end_date', 'workstate_id')
            ->where([
                ['end_date', '>=', date('Y-m-d')],
                ['outlet_id', $outletId],
                ['workstate_id', 12],
            ])->count();
    }

    // Get day between now and outlet end_date
    public static function getEndDate($outlet_id, $subscribe)
    {
        $outlet = Outlet::whereId($outlet_id)->first();
        $outletEndDate = $outlet->end_date;
        if ($subscribe) {
            return $outlet->active_period;
        } else {
            $compareDate = strtotime($outletEndDate) - strtotime(Carbon::now()->format('Y-m-d'));
            $dayDiff = round($compareDate / (60 * 60 * 24));
            return $dayDiff;
        }
    }

    // outlet subscribe payment status
    public static function checkSubscribeStatus($outlet_id)
    {
        $outlet = Outlet::find($outlet_id);
        if ($outlet) {
            $isSubscribe = Billing::where('outlet_id', $outlet_id);
            if ($isSubscribe->count() != 0) {
                $isSubscribe = $isSubscribe->orderBy('created_at', 'DESC')->first();
                return response()->json([
                    'workstate_id' => $isSubscribe->workstate_id,
                    'end_date' => $outlet->end_date
                ], 200);
            } else {
                return response()->json(['workstate_id' => null], 200);
            }
        } else {
            return response()->json([
                'title' => 'outlet not found / invalid outlet_id',
                'message' => 'outlet tidak valid',
                'workstate_id' => null
            ], 204);
        }
    }

    // Outlet Subscription Status
    public static function outletStatus($outlet_id)
    {
        $response = [];
        $billing = Billing::where([
            ['outlet_id', $outlet_id],
            ['workstate_id', 14]
        ])->orderByDesc('created_at', 'DESC')->first();
        $billing ? $subscribe = true : $subscribe = false;
        // get day to outlet end_date
        $dayDiff = BillingHelper::getEndDate($outlet_id, $subscribe);
        if (!$subscribe) { // not subscribed
            if ($dayDiff == 0) {
                // $message = 'Masa coba gratis akan berakhir hari ini';
                $message = 'Anda belum berlangganan';
            } else if ($dayDiff < 0) {
                // $message = 'Masa coba gratis sudah berakhir';
                $message = 'Anda belum berlangganan';
            } else {
                // $message = 'Anda sedang dalam masa coba gratis dan tersisa ' . $dayDiff . ' Hari';
                $message = '';
            }
            $response = [
                'status' => 'not-subscribe',
                'day_diff' => $dayDiff,
                'message' => $message,
                'outlet_message' => 'Belum Berlangganan',
            ];
        } else if ($subscribe) { // has subscribed      
            if ($dayDiff > 0) {
                if ($billing->workstate_id == 12) { // has pending billing
                    $response = [
                        'status' => 'unpaid',
                        'message' => 'Anda Memiliki Tagihan Untuk Dibayar',
                        'day_diff' => $dayDiff,
                        'billing_id' => $billing->id,
                        'package' => SubscriptionPackage::whereId($billing->subscription_package_id)->first(),
                        'workstate_id' => $billing->workstate_id,
                        'outlet_message' => 'Belum Berlangganan',
                    ];
                } else if ($billing->workstate_id == 13) { // unused for now
                    $response = [
                        'status' => 'paid',
                        'message' => 'Harap Tunggu Admin Kasair Konfirmasi Pembayaran Anda',
                        'day_diff' => $dayDiff,
                        'package' => SubscriptionPackage::whereId($billing->subscription_package_id)->first(),
                        'workstate_id' => $billing->workstate_id,
                        'outlet_message' => 'Belum Berlangganan',
                    ];
                } else if ($billing->workstate_id == 14) { // subscribe done and running
                    $response = [
                        'status' => 'subscribe',
                        'message' => 'Voucher langganan anda tersisa ' . $dayDiff . ' hari',
                        'day_diff' => $dayDiff,
                        'package' => SubscriptionPackage::whereId($billing->subscription_package_id)->first(),
                        'workstate_id' => $billing->workstate_id,
                        'outlet_message' => 'Masa Berlangganan',
                    ];
                }
            } else {
                $response = [
                    'status' => 'ended',
                    'day_diff' => $dayDiff,
                    'message' => 'Masa Berlangganan Sudah Berakhir',
                    'outlet_message' => 'Belum Berlangganan',
                ];
                // if ($dayDiff == 0) {
                //     $response = [
                //         'status' => 'grace-period',
                //         'day_diff' => $dayDiff,
                //         'message' => 'Masa Toleransi Akan Berakhir Hari Ini',
                //         'outlet_message' => 'Masa Toleransi'
                //     ];
                // } else if ($dayDiff > 0) {
                //     $response = [
                //         'status' => 'grace-period',
                //         'day_diff' => $dayDiff,
                //         'message' => 'Masa Berlangganan Sudah Berakhir, Masa Toleransi Tersisa ' . $dayDiff . ' Hari',
                //         'outlet_message' => 'Masa Toleransi'
                //     ];
                // } else {
                //     $response = [
                //         'status' => 'ended',
                //         'day_diff' => $dayDiff,
                //         'message' => 'Masa Berlangganan Sudah Berakhir',
                //         'outlet_message' => 'Masa Berlangganan'
                //     ];
                // }
            }
        }
        // Return Response
        return $response;
    }

    // add fee to referal code owner
    public static function addReferalFee(Billing $bill)
    {
        if ($bill->referal_owner_company_id) {
            $latestTotalFee = 0;
            $latestData = CompanyReferal::where('company_id', $bill->company_id)->orderBy('id', 'DESC')->first();
            if ($latestData)
                $latestTotalFee = $latestData->total_fee;
            $data = new CompanyReferal();
            $data->company_id = $bill->referal_owner_company_id;
            $data->outlet_member_id = $bill->outlet_id;
            $data->fee = Constant::$COMPANY_REFERAL_FEE;
            $data->total_fee = ($latestTotalFee + $data->fee);
            $data->used_date = Carbon::now()->format('Y-m-d H:i:s');
            $data->save();
        }
    }
}
