<?php

namespace App\Helpers;

use App\Models\Billing;
use App\Models\CompanyReferal;
use App\Models\Outlet;
use Carbon\Carbon;

class BillingHelper
{
    // get pending billing count by outlet id
    public static function getPendingBillingCount($outletId)
    {
        return Billing::select('id')
            ->where([
                ['end_date', '>=', date('Y-m-d')],
                ['outlet_id', $outletId],
                ['workstate_id', 12],
            ])->count();
    }

    // Get day between now and outlet end_date
    public static function getEndDate($outletId, Outlet $outlet = null)
    {
        if (!$outlet)
            $outlet = Outlet::select('end_date', 'active_period')->find($outletId);
        $compareDate = strtotime($outlet->end_date) - strtotime(Carbon::now()->format('Y-m-d'));
        $dayDiff = round($compareDate / (60 * 60 * 24));
        return $dayDiff;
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
    public static function outletStatus($outletId, Outlet $outlet = null)
    {
        $response = [];
        if (!$outlet)
            $billing = Billing::select('id', 'workstate_id', 'subscription_package_id')
                ->where([
                    ['outlet_id', $outletId],
                    ['workstate_id', 14]
                ])
                ->orderByDesc('created_at', 'DESC')
                ->first();
        else
            $billing = $outlet->paidBilling->first();
        $billing ? $subscribe = true : $subscribe = false;
        $dayDiff = BillingHelper::getEndDate($outletId, $outlet);
        if (!$subscribe) {
            $message = '';
            if ($dayDiff <= 0)
                $message = 'Anda belum berlangganan';
            $response = [
                'status' => 'not-subscribe',
                'day_diff' => $dayDiff,
                'message' => $message,
                'outlet_message' => 'Belum Berlangganan',
            ];
        } else if ($subscribe) {
            if ($dayDiff > 0) {
                if ($billing->workstate_id == 12) {
                    $response = [
                        'status' => 'unpaid',
                        'message' => 'Anda memiliki tagihan untuk dibayar',
                        'day_diff' => $dayDiff,
                        'billing_id' => $billing->id,
                        'package' => $billing->subscriptionPackage,
                        'workstate_id' => $billing->workstate_id,
                        'outlet_message' => 'Belum Berlangganan',
                    ];
                } else if ($billing->workstate_id == 14) {
                    $response = [
                        'status' => 'subscribe',
                        'message' => 'Voucher langganan anda tersisa ' . $dayDiff . ' hari',
                        'day_diff' => $dayDiff,
                        'package' => $billing->subscriptionPackage,
                        'workstate_id' => $billing->workstate_id,
                        'outlet_message' => 'Masa Berlangganan',
                    ];
                }
            } else if ($dayDiff == 0) {
                $response = [
                    'status' => 'subscribe',
                    'message' => 'Masa berlangganan anda akan berakhir hari ini',
                    'day_diff' => $dayDiff,
                    'package' => $billing->subscriptionPackage,
                    'workstate_id' => $billing->workstate_id,
                    'outlet_message' => 'Masa Berlangganan',
                ];
            } else {
                $response = [
                    'status' => 'ended',
                    'day_diff' => $dayDiff,
                    'message' => 'Masa berlangganan sudah berakhir',
                    'outlet_message' => 'Belum Berlangganan',
                ];
            }
        }        
        return $response;
    }

    // add fee to referal code owner
    public static function addReferalFee(Billing $bill)
    {
        if ($bill->referal_owner_company_id) {
            $latestTotalFee = 0;
            $latestData = CompanyReferal::where('company_id', $bill->referal_owner_company_id)->orderBy('id', 'DESC')->first();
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
