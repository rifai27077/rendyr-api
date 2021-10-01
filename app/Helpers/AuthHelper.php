<?php

namespace App\Helpers;

use App\Models\User;
use App\Helpers\BillingHelper;
use Illuminate\Http\Request;
use App\Helpers\ProductHelper;
use Illuminate\Support\Facades\Hash;



class AuthHelper
{
    // Sign In Function
    public static function signIn($email,$password)
    {
        // // Validate
        // $validator = $this->signInvalidation($req);

        // // Fails
        // if ($validator->fails()) {
        //     return response()->json($validator->errors(), 422);
        // }

        // Success
        try {

            // Check User
            $expired = false;
            $user = User::where('email', $email)->first();
            if (!empty($user)) {
                $subscriptionStatus = BillingHelper::outletStatus($user->outlet_id);
                $dayDiff = $subscriptionStatus['day_diff'];
                if ($user->is_active == 0) {
                    return response()->json([
                        'title' => 'error',
                        'message' => 'Akun Belum Diaktivasi',
                    ], 422);
                }
                if ($dayDiff < 0) {
                    $expired = true;

                    // return response()->json([
                    //     'title' => 'error',
                    //     'message' => 'Outlet Disuspend Karena Menunggak Biaya Langganan Atau Percobaan Gratis Anda Sudah Habis, Segera Hubungi Customer Service Kami Untuk Bantuan',
                    // ], 422);
                }
                if (Hash::check($password, $user->password)) {

                    // ProductHelper::rated($user->outlet_id);
                    return response()->json([
                        'title' => 'success',
                        'message' => 'Sign In Berhasil',
                        'token' => $user->createToken('KasairToken')->accessToken,
                        'user_id' => $user->id,
                        'user_name' => explode(" ", $user->name)[0],
                        'user_email' => $user->email,
                        'user_role_id' => $user->userXRole->role_id,
                        'user_role_name' => $user->userXRole->role->name,
                        'outlet_id' => $user->outlet_id,
                        'outlet_name' => $user->outlet->name,
                        'outlet_phone' => $user->outlet->phone,
                        'tax' => $user->outlet->enable_tax,
                        'tax_amount' => $user->outlet->tax_amount,
                        'membership_discount' => $user->outlet->membership_discount,
                        'is_open' => $user->outlet->is_open,
                        'end_date' => $user->outlet->end_date,
                        'company_id' => $user->outlet->company_id,
                        'expired' => $expired,
                        'feature_setting' => $user->outlet->feature_setting,
                        'feature_preset' => $user->outlet->feature_preset ?? 1
                    ]);
                }
                return response()->json([
                    'title' => 'error',
                    'message' => 'E-mail atau Password Tidak Valid',
                ], 422);
            } else {
                return response()->json([
                    'title' => 'error',
                    'message' => 'E-mail atau Password Tidak Valid',
                ], 422);
            }
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

}
