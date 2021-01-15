<?php

namespace App\Helpers;

use Illuminate\Database\Eloquent\Builder;
use App\Models\Billing;
use App\Models\SubscriptionPackage;
use App\Models\Outlet;

class BillingHelper
{

    public static function checkIsSubscribed($req, $outlet_id)
    {
        $response = [];

        // Check is Outlet been subscribe
        $isSubscribe = Billing::where([
            ['outlet_id', $outlet_id],
        ])->whereHas('outlet', function(Builder $query) {
            $query->where('end_date', '>', date('Y-m-d'));
        });

        $isSubscribe->count() != 0 ? $subscribe = true : $subscribe = false;

        if ($subscribe) {      // if subscribed
            if ($isSubscribe->first()->workstate_id == 12) {
                // $compareDate = strtotime($isSubscribe->first()->end_date) - strtotime(date('Y-m-d'));
                $response = [
                    'status' => 'unpaid',
                    'message' => 'Anda Memiliki Tagihan Untuk Dibayar',
                    'billing_id' => $isSubscribe->first()->id,
                    'package' => SubscriptionPackage::whereId($isSubscribe->first()->subscription_package_id)->first()
                ];
            } else if ($isSubscribe->first()->workstate_id == 13) {
                $response = [
                    'status' => 'paid',
                    'message' => 'Harap Tunggu Admin Kasair Konfirmasi Pembayaran Anda',
                    'package' => SubscriptionPackage::whereId($isSubscribe->first()->subscription_package_id)->first()
                ];     
            } else if ($isSubscribe->first()->workstate_id == 14) {
                $outletEndDate = Outlet::whereId($outlet_id)->first()->end_date;
                $compareDate = strtotime($outletEndDate) - strtotime(date('Y-m-d'));
                $dayDiff = round($compareDate / (60 * 60 * 24)); 
                $response = [
                    'status' => 'confirmed',
                    'day_diff' => $dayDiff,
                    'message' => 'Pembayaran Sudah Dikonfirmasi Oleh Admin, Selamat Menikmati Layanan Kasair',
                    'package' => SubscriptionPackage::whereId($isSubscribe->first()->subscription_package_id)->first()
                ];
            }
        } else {        // if not Subscribed yet
            $response = BillingHelper::checkIsSuspended($req, $outlet_id);
        }

        return $response;
    }


    public static function checkIsSuspended($req, $outlet_id)
    {
        $response = [];

        // Check is Outlet suspended or not
        $isSuspended = Billing::where('outlet_id', $outlet_id)->whereHas('outlet', function(Builder $query) {
            $query->where('end_date', '<', date('Y-m-d'));
        });

        $isSuspended->count() != 0 ? $suspend = true : $suspend = false;

        if ($suspend) {      // if suspended
            $outletEndDate = Outlet::whereId($outlet_id)->first()->end_date;
            $compareDate = strtotime($outletEndDate) - strtotime(date('Y-m-d'));
            $dayDiff = round($compareDate / (60 * 60 * 24));
            $dayDiff += 14;
            if ($dayDiff == 0) {
                $message = 'Masa Berlangganan Anda Akan Berakhir Hari Ini';
            } else {
                $message = 'Masa Berlangganan Anda Sudah Berakhir, Sisa Masa Toleransi ' . $dayDiff . ' Hari';
            }
            $response = [
                'status' => 'ended',
                'day_diff' => $dayDiff,
                'message' => $message
            ];
        } else {            // if NOT suspended 
            $outletEndDate = Outlet::whereId($outlet_id)->first()->end_date;
            $compareDate = strtotime($outletEndDate) - strtotime(date('Y-m-d'));
            $dayDiff = round($compareDate / (60 * 60 * 24));
            if ($dayDiff == 0) {
                $message = 'Mode Percobaan Gratis Akan Berakhir Hari Ini';
            } else {
                $message = 'Anda Menggunakan Mode Percobaan Gratis Selama ' . $dayDiff . ' Hari';
            }
            $response = [
                'status' => 'free trial',
                'day_diff' => $dayDiff,
                'message' => $message
            ];
        }

        return $response;
    }

}