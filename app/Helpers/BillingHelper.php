<?php

namespace App\Helpers;

use App\Models\Billing;
use App\Models\SubscriptionPackage;
use App\Models\Outlet;

class BillingHelper
{

    // public static function checkIsSubscribed($outlet_id)
    // {
    //     $response = [];

    //     // Check is Outlet been subscribe
    //     $isSubscribe = Billing::where([
    //         ['outlet_id', $outlet_id],
    //     ])->whereHas('outlet', function (Builder $query) {
    //         $query->where('end_date', '>', date('Y-m-d'));
    //     });

    //     $isSubscribe->count() != 0 ? $subscribe = true : $subscribe = false;

    //     if ($subscribe) {      // if subscribed
    //         $outletEndDate = Outlet::whereId($outlet_id)->first()->end_date;
    //         $compareDate = strtotime($outletEndDate) - strtotime(date('Y-m-d'));
    //         $dayDiff = round($compareDate / (60 * 60 * 24));
    //         if ($isSubscribe->first()->workstate_id == 12) {
    //             // $compareDate = strtotime($isSubscribe->first()->end_date) - strtotime(date('Y-m-d'));
    //             $response = [
    //                 'status' => 'unpaid',
    //                 'message' => 'Anda Memiliki Tagihan Untuk Dibayar',
    //                 'day_diff' => $dayDiff,
    //                 'billing_id' => $isSubscribe->first()->id,
    //                 'package' => SubscriptionPackage::whereId($isSubscribe->first()->subscription_package_id)->first()
    //             ];
    //         } else if ($isSubscribe->first()->workstate_id == 13) {
    //             $response = [
    //                 'status' => 'paid',
    //                 'message' => 'Harap Tunggu Admin Kasair Konfirmasi Pembayaran Anda',
    //                 'day_diff' => $dayDiff,
    //                 'package' => SubscriptionPackage::whereId($isSubscribe->first()->subscription_package_id)->first()
    //             ];
    //         } else if ($isSubscribe->first()->workstate_id == 14) {
    //             $response = [
    //                 'status' => 'confirmed',
    //                 'day_diff' => $dayDiff,
    //                 'message' => 'Pembayaran Sudah Dikonfirmasi Oleh Admin, Selamat Menikmati Layanan Kasair',
    //                 'package' => SubscriptionPackage::whereId($isSubscribe->first()->subscription_package_id)->first()
    //             ];
    //         }
    //     } else {        // if not Subscribed yet
    //         $response = BillingHelper::checkIsSuspended($outlet_id);
    //     }

    //     return $response;
    // }


    // public static function checkIsSuspended($outlet_id)
    // {
    //     $response = [];

    //     // Check is Outlet suspended or not
    //     $isSuspended = Billing::where('outlet_id', $outlet_id)->whereHas('outlet', function (Builder $query) {
    //         $query->where('end_date', '<', date('Y-m-d'));
    //     });

    //     $isSuspended->count() != 0 ? $suspend = true : $suspend = false;

    //     $outletEndDate = Outlet::whereId($outlet_id)->first()->end_date;
    //     $compareDate = strtotime($outletEndDate) - strtotime(date('Y-m-d'));
    //     $dayDiff = round($compareDate / (60 * 60 * 24));

    //     if ($suspend) {      // if suspended
    //         $dayDiff += 14;
    //         if ($dayDiff == 0) {
    //             $message = 'Masa Berlangganan Anda Akan Berakhir Hari Ini';
    //         } else {
    //             $message = 'Masa Berlangganan Anda Sudah Berakhir, Sisa Masa Toleransi ' . $dayDiff . ' Hari';
    //         }
    //         $response = [
    //             'status' => 'ended',
    //             'day_diff' => $dayDiff,
    //             'message' => $message
    //         ];
    //     } else {            // if NOT suspended
    //         if ($dayDiff == 0) {
    //             $message = 'Mode Gratis Akan Berakhir Hari Ini';
    //         } else if ($dayDiff < 0) {
    //             $message = 'Mode Gratis Sudah Berakhir';
    //         } else {
    //             $message = 'Anda Menggunakan Mode Gratis Selama ' . $dayDiff . ' Hari';
    //         }
    //         $response = [
    //             'status' => 'free trial',
    //             'day_diff' => $dayDiff,
    //             'message' => $message
    //         ];
    //     }

    //     return $response;
    // }


    // Get day between now and outlet end_date
    public static function getEndDate($outlet_id)
    {
        $outletEndDate = Outlet::whereId($outlet_id)->first()->end_date;
        $compareDate = strtotime($outletEndDate) - strtotime(date('Y-m-d'));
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
    public static function outletStatus($outlet_id)
    {
        $response = [];

        // day to outlet end_date
        $dayDiff = BillingHelper::getEndDate($outlet_id);

        // Check is Outlet been subscribe
        $isSubscribe = Billing::where([
            ['outlet_id', $outlet_id],
            ['workstate_id', 14]
        ]);
        $isSubscribe->count() != 0 ? $subscribe = true : $subscribe = false;

        if (!$subscribe) {      // Not Subscribed
            if ($dayDiff == 0) {
                $message = 'Mode Gratis Akan Berakhir Hari Ini';
            } else if ($dayDiff < 0) {
                $message = 'Mode Gratis Sudah Berakhir';
            } else {
                $message = 'Anda Menggunakan Mode Gratis Selama ' . $dayDiff . ' Hari';
            }
            $outletMessage = 'Mode Gratis';
            $response = [
                'status' => 'trial',
                'day_diff' => $dayDiff,
                'message' => $message,
                'outlet_message' => $outletMessage,
            ];
        } else if ($subscribe) {    // Subscribed
            $isSubscribe = $isSubscribe->orderByDesc('created_at', 'DESC')->first();
            if ($dayDiff > 0) {
                if ($isSubscribe->workstate_id == 12) {
                    $response = [
                        'status' => 'unpaid',
                        'message' => 'Anda Memiliki Tagihan Untuk Dibayar',
                        'day_diff' => $dayDiff,
                        'billing_id' => $isSubscribe->id,
                        'package' => SubscriptionPackage::whereId($isSubscribe->subscription_package_id)->first(),
                        'workstate_id' => $isSubscribe->workstate_id,
                        'outlet_message' => 'Mode Gratis'
                    ];
                } else if ($isSubscribe->workstate_id == 13) {
                    $response = [
                        'status' => 'paid',
                        'message' => 'Harap Tunggu Admin Kasair Konfirmasi Pembayaran Anda',
                        'day_diff' => $dayDiff,
                        'package' => SubscriptionPackage::whereId($isSubscribe->subscription_package_id)->first(),
                        'workstate_id' => $isSubscribe->workstate_id,
                        'outlet_message' => 'Mode Gratis'
                    ];
                } else if ($isSubscribe->workstate_id == 14) {
                    $response = [
                        'status' => 'confirmed',
                        'message' => 'Pembayaran Sudah Dikonfirmasi Oleh Admin, Selamat Menikmati Layanan Kasair',
                        'day_diff' => $dayDiff,
                        'package' => SubscriptionPackage::whereId($isSubscribe->subscription_package_id)->first(),
                        'workstate_id' => $isSubscribe->workstate_id,
                        'outlet_message' => 'Masa Berlangganan'
                    ];
                }
            } else {
                $dayDiff += 14;
                if ($dayDiff == 0) {
                    $response = [
                        'status' => 'grace-period',
                        'day_diff' => $dayDiff,
                        'message' => 'Masa Toleransi Akan Berakhir Hari Ini',
                        'outlet_message' => 'Masa Toleransi'
                    ];
                } else if ($dayDiff > 0) {
                    $response = [
                        'status' => 'grace-period',
                        'day_diff' => $dayDiff,
                        'message' => 'Masa Berlangganan Sudah Berakhir, Masa Toleransi Tersisa ' . $dayDiff . ' Hari',
                        'outlet_message' => 'Masa Toleransi'
                    ];
                } else {
                    $response = [
                        'status' => 'ended',
                        'day_diff' => $dayDiff,
                        'message' => 'Masa Berlangganan Sudah Berakhir',
                        'outlet_message' => 'Masa Berlangganan'
                    ];
                }
            }
        }
        // Return Response
        return $response;
    }
}
