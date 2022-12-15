<?php

namespace App\Helpers;

use App\Models\User;
use App\Helpers\BillingHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthHelper
{

    // sign in
    public static function signIn(Request $req, $email, $password, $firstTime = true)
    {
        $expired = false;
        $user = User::where('email', $email)->first();
        if (!$user) {
            return response()->json([
                'title' => 'error',
                'message' => 'Email tidak terdaftar',
            ], 422);
        }
        // set fcm token
        if ($req->has('fcm_token') && $req->fcm_token != "" && $req->fcm_token != $user->fcm_token) {
            AuthHelper::setFcmToken($req->fcm_token ?? "", $user);
        }
        // get subscribe status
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
        // verify password
        if (Hash::check($password, $user->password)) {
            $activePeriod = 0;
            $token = $user->createToken('KasairToken');
            if ($firstTime == Constant::$AUTH_LOGIN) {
                // update product rate
                ProductHelper::rated($user->outlet_id);
                // decrease voucher usage
                UsageHelper::decreaseSubscribeVoucher($user);
                if ($user->role_id != Constant::$ROLE_OWNER && $user->role_id != Constant::$ROLE_VENDOR) {
                    $activePeriod = $user->outlet->active_period ?? 0;
                }
            }
            $accessableMenuDir = MenuHelper::getAccessableMenuDir($user->userXRole->role_id, $user->outlet_id);
            $sidebarMenu = MenuHelper::getSidebar($user->userXRole->role_id, $user->outlet_id);
            $navbarMenu = MenuHelper::getNavbar($user->userXRole->role_id, $user->outlet_id);
            return response()->json([
                'title' => 'success',
                'message' => 'Sign In Berhasil',
                'token' => $token->accessToken,
                'user_id' => $user->id,
                'user_image' => $user->profile_image,
                'user_name' => explode(" ", $user->name)[0],
                'user_email' => $user->email,
                'user_role_id' => $user->userXRole->role_id,
                'user_role_name' => $user->userXRole->role->name,
                'outlet_id' => $user->outlet_id,
                'outlet_name' => $user->outlet->name,
                'outlet_phone' => $user->outlet->phone,
                'outlet_address' => $user->outlet->address,
                'outlet_qr_code_url' => $user->outlet->qr_code_url,
                'struct_id' => $user->outlet->struct_id,
                'struct_image' => $user->outlet->struct_image,
                'tax' => $user->outlet->enable_tax,
                'tax_amount' => $user->outlet->tax_amount,
                'back_office_tax' => $user->outlet->back_office_enable_tax,
                'back_office_tax_amount' => $user->outlet->back_office_tax_amount,
                'membership_discount' => $user->outlet->membership_discount,
                'is_open' => $user->outlet->is_open,
                'end_date' => $user->outlet->end_date,
                'company_id' => $user->outlet->company_id,
                'expired' => $expired,
                'active_period' => $activePeriod,
                'feature_setting' => $user->outlet->feature_setting,
                'feature_preset' => $user->outlet->feature_preset ?? 1,
                'navbar_menu' => json_encode($navbarMenu ? $navbarMenu : []),
                'sidebar_menu' => json_encode($sidebarMenu ? $sidebarMenu : []),
                'accessable_menu_dir' => json_encode($accessableMenuDir ? $accessableMenuDir : []),
                'package_name' => isset($subscriptionStatus['package']) ? $subscriptionStatus['package']['name'] : 'Belum berlangganan'
            ]);
        }
        return response()->json([
            'title' => 'error',
            'message' => 'Password tidak valid',
        ], 422);
    }

    // set user fcm_token
    public static function setFcmToken($fcmToken, User $user)
    {
        $user->fcm_token = $fcmToken;
        $user->save();
    }

}
