<?php

namespace App\Helpers;

use App\Models\User;
use App\Helpers\BillingHelper;
use Illuminate\Support\Facades\Hash;

class AuthHelper
{

    // sign in
    public static function signIn($email, $password)
    {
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
            }
            if (Hash::check($password, $user->password)) {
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
                    'back_office_tax' => $user->outlet->back_office_enable_tax,
                    'back_office_tax_amount' => $user->outlet->back_office_tax_amount,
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
                'message' => 'Email atau Password Tidak Valid',
            ], 422);
        } else {
            return response()->json([
                'title' => 'error',
                'message' => 'Email atau Password Tidak Valid',
            ], 422);
        }
    }

    // set user fcm_token
    public static function setFcmToken($fcmToken, User $user)
    {
        $user->fcm_token = $fcmToken;
        $user->save();
    }

}
