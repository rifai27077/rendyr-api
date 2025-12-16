<?php

namespace App\Helpers;

use App\Models\User;
use App\Helpers\BillingHelper;
use App\Http\Requests\NewRegisterRequest;
use App\Models\Company;
use App\Models\EmailActivationCode;
use App\Models\Mode;
use App\Models\OrderType;
use App\Models\Outlet;
use App\Models\UserXRole;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthHelper
{

    // sign in
    public static function signIn(Request $req, $email, $password, $firstTime = true)
    {
        $expired = false;
        $user = User::where('email', $email)->first();
        if (!$user)
            return response()->json([
                'title' => 'error',
                'message' => 'Email tidak terdaftar',
            ], 422);
        $outlet = Outlet::with(
            'company:id,name',
            'company.outlets:id,company_id',
            'mode:id,name,image,description',
            'paidBilling',
            'paidBilling.subscriptionPackage:id,name',
            'pendingBilling'
        )
            ->find($user->outlet_id);

        \Log::info("get outlet");
        // set fcm token
        if ($req->has('fcm_token') && $req->fcm_token != "" && $req->fcm_token != $user->fcm_token)
            AuthHelper::setFcmToken($req->fcm_token ?? "", $user);

        \Log::info("get auth helper");
        // get subscribe status
        $subscriptionStatus = BillingHelper::outletStatus($user->outlet_id, $outlet);
        \Log::info("get billing helper");
        $dayDiff = $subscriptionStatus['day_diff'];
        // check is account active
        if ($user->is_active == 0)
            return response()->json([
                'title' => 'error',
                'message' => 'Akun Belum Diaktivasi',
            ], 422);
        // verify password
        if (!Hash::check($password, $user->password))
            return response()->json([
                'title' => 'error',
                'message' => 'Password tidak valid',
            ], 422);
        if ($dayDiff < 0) $expired = true;
        $activePeriod = -1;
        \Log::info("before create token");
        // generate token
        $token = $user->createToken('KasairToken')->accessToken;
        if ($firstTime == Constant::$AUTH_LOGIN) {
            \Log::info("before product rate");
            // update product rate
            // ProductHelper::rated($user->outlet_id);
            \Log::info("after product rate");
            // decrease voucher usage
            UsageHelper::decreaseSubscribeVoucher($user);
            if ($user->role_id != Constant::$ROLE_OWNER && $user->role_id != Constant::$ROLE_VENDOR)
                $activePeriod = BillingHelper::getEndDate($outlet->id, $outlet);

            \Log::info("after billing helper");
        }
        \Log::info("after create token");
        $modes = Mode::select('id', 'name', 'image')->get();
        \Log::info("after mode");
        $orderTypes = OrderType::select('id', 'name', 'order', 'icon');
        if ($outlet->mode_id > 2)
            $orderTypes = $orderTypes->whereHas('modeXOrderTypes', function (Builder $query) use ($outlet) {
                $query->where('mode_id', $outlet->mode_id);
            });

        \Log::info("after order type");
        $orderTypes = $orderTypes->get();
        $accessableMenuDir = MenuHelper::getAccessableMenuDir($user->userXRole->role_id, $user->outlet_id);
        $sidebarMenu = MenuHelper::getSidebar($user->userXRole->role_id, $user->outlet_id, null, $outlet->mode_id);
        $navbarMenu = MenuHelper::getNavbar($user->userXRole->role_id, $user->outlet_id);
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Sign In Berhasil',
            'outlet_count' => $outlet->company->outlets->count(),
            'pending_billing_count' => $outlet->pendingBilling->count(),
            'token' => $token,
            'user_id' => $user->id,
            'user_image' => $user->profile_image,
            'user_name' => explode(" ", $user->name)[0],
            'user_email' => $user->email,
            'user_role_id' => $user->userXRole->role_id,
            'user_role_name' => $user->userXRole->role->name,
            'outlet_id' => $user->outlet_id,
            'outlet_name' => rawurlencode($outlet->name),
            'outlet_phone' => $outlet->phone,
            'outlet_address' => rawurlencode($outlet->address),
            'outlet_qr_code_url' => $outlet->qr_code_url,
            'struct_id' => $outlet->struct_id,
            'struct_image' => $outlet->struct_image,
            'tax' => $outlet->enable_tax,
            'tax_amount' => $outlet->tax_amount,
            'back_office_tax' => $outlet->back_office_enable_tax,
            'back_office_tax_amount' => $outlet->back_office_tax_amount,
            'membership_discount' => $outlet->membership_discount,
            'is_open' => $outlet->is_open,
            'end_date' => $outlet->end_date,
            'company_id' => $outlet->company_id,
            'expired' => $expired,
            'active_period' => $activePeriod,
            'feature_setting' => $outlet->feature_setting,
            'feature_preset' => $outlet->feature_preset ?? 1,
            'outlet' => $outlet,
            'mode' => $outlet->mode,
            'product_order_by' => $outlet->product_order_by,
            'product_order_by_name' => $outlet->product_order_by == "name" ? "Nama" : ($outlet->product_order_by == "created_at" ? "Terbaru" : "Harga"),
            'product_sort_by' => $outlet->product_sort_by,
            'product_sort_by_name' => $outlet->product_sort_by == "asc" ? "A - Z" : "Z - A",
            'auto_print_is_disabled' => $outlet->auto_print_is_disabled,
            'modes' => $modes,
            'order_types' => $orderTypes,
            'navbar_menu' => json_encode($navbarMenu ? $navbarMenu : []),
            'sidebar_menu' => json_encode($sidebarMenu ? $sidebarMenu : []),
            'accessable_menu_dir' => json_encode($accessableMenuDir ? $accessableMenuDir : []),
            'status' => $subscriptionStatus['status'],
            'subscribe_message' => $subscriptionStatus['message'],
            'package_name' => isset($subscriptionStatus['package']) ? rawurlencode($subscriptionStatus['package']['name']) : '',
        ]);
    }

    // new register
    public static function newRegister(NewRegisterRequest $req, $email)
    {
        return DB::transaction(function () use ($req, $email) {
            if ($email == null) {
                $company = new Company();
                $outlet = new Outlet();
                $user = new User;
                $userXRole = new UserXRole();
                $activation = new EmailActivationCode();
            } else {
                $outlet = Outlet::find($email->outlet_id);
                $company = Company::find($outlet->company_id);
                $user = $email;
                $userXRole = UserXRole::where('user_id', $email->id)->first();
                $activation = EmailActivationCode::where('user_id', $user->id)->first();
            }
            // create company
            $company->name = '';
            $company->description = '';
            if (!$email) $company->owner_referal_code = EmailActivationHelper::generateCompanyReferalCode();
            $company->save();
            // create outlet
            $dateStart = date('Y-m-d');
            $dateEnd = date("Y-m-d", strtotime("-1 day"));
            $outlet->company_id = $company->id;
            $outlet->struct_id = 1;
            $outlet->name = "";
            $outlet->description = "";
            $outlet->store_type = "";
            if (!$email) {
                $outlet->code = '00001';
                $outlet->outlet_pin = Crypt::encrypt(Str::random(6));
            }
            $outlet->is_open = 1;
            $outlet->phone = $req->phone;
            $outlet->start_date = $dateStart;
            $outlet->end_date = $dateEnd;
            $outlet->marque = "";
            $outlet->website_image = EmailActivationHelper::setWebsiteImages();
            $outlet->feature_setting = EmailActivationHelper::setfeatureSettings();
            $outlet->feature_preset = 1;
            $outlet->active_period = -1;
            $outlet->register_source = $req->has('register_source') ? $req->register_source : null;
            $outlet->save();
            // create outlet menu access
            EmailActivationHelper::setOutletMenuAccess($outlet);
            // create expense categories
            ExpenseCategoryHelper::insertPredefinedData($outlet->id);
            // create outlet x uom
            OutletXUomHelper::insertPredefinedData($outlet->id);
            // create user, owner account
            if (!$email) {
                $user->password = Hash::make($req->password);
                $user->profile_image = 'kasair/image/profile/default-profile.svg';
            }
            $user->is_owner = 1;
            $user->is_active = 1;
            $user->absence_pin = random_int(100000, 999999);
            $user->outlet_id = $outlet->id;
            $user->name = $req->name;
            $user->email = $req->email;
            $user->phone = $req->phone;
            $user->description = 'Akun ' . $req->name;
            $user->save();
            // create account role
            $userXRole->outlet_id = $outlet->id;
            $userXRole->user_id = $user->id;
            $userXRole->role_id = 1;
            $userXRole->save();
            // create activation code
            $time = date('Y-m-d H:i');
            $expiredAt = date('Y-m-d H:i', strtotime($time .  ' + 60 minutes'));
            $activation->email = $req->email;
            $activation->company_id = $company->id;
            $activation->outlet_id = $outlet->id;
            $activation->user_id = $user->id;
            $activation->expired_at = $expiredAt;
            $activation->token = Str::random(12);
            $activation->code = Str::random(6);
            $activation->save();
            // set other required data
            $token = $user->createToken('KasairToken')->accessToken;
            $modes = Mode::select('id', 'name', 'image')->get();
            $orderTypes = OrderType::select('id', 'name', 'order', 'icon');
            if ($outlet->mode_id > 2)
                $orderTypes = $orderTypes->whereHas('modeXOrderTypes', function (Builder $query) use ($outlet) {
                    $query->where('mode_id', $outlet->mode_id);
                });
            $orderTypes = $orderTypes->get();
            $accessableMenuDir = MenuHelper::getAccessableMenuDir($user->userXRole->role_id, $user->outlet_id);
            $sidebarMenu = MenuHelper::getSidebar($user->userXRole->role_id, $user->outlet_id, null, $outlet->mode_id);
            $navbarMenu = MenuHelper::getNavbar($user->userXRole->role_id, $user->outlet_id);
            // get subscribe status
            $subscriptionStatus = BillingHelper::outletStatus($user->outlet_id);
            // send wa
            AlatWaHelper::newSendWaAfterRegister($user, $outlet);
            // return response
            return response()->json([
                'title' => 'success',
                'message' => 'Sign In Berhasil',
                'token' => $token,
                'outlet_count' => 1,
                'pending_billing_count' => BillingHelper::getPendingBillingCount($user->outlet_id),
                'user_id' => $user->id,
                'user_image' => $user->profile_image,
                'user_name' => explode(" ", $user->name)[0],
                'user_email' => $user->email,
                'user_role_id' => $user->userXRole->role_id,
                'user_role_name' => $user->userXRole->role->name,
                'outlet_id' => $user->outlet_id,
                'outlet_name' => rawurlencode($outlet->name),
                'outlet_phone' => $outlet->phone,
                'outlet_address' => rawurlencode($outlet->address),
                'outlet_qr_code_url' => $outlet->qr_code_url,
                'struct_id' => $outlet->struct_id,
                'struct_image' => $outlet->struct_image,
                'struct_text' => $outlet->struct_text,
                'tax' => $outlet->enable_tax,
                'tax_amount' => $outlet->tax_amount,
                'back_office_tax' => $outlet->back_office_enable_tax,
                'back_office_tax_amount' => $outlet->back_office_tax_amount,
                'membership_discount' => $outlet->membership_discount,
                'is_open' => $outlet->is_open,
                'end_date' => $outlet->end_date,
                'company_id' => $outlet->company_id,
                'expired' => false,
                'active_period' => -1,
                'feature_setting' => $outlet->feature_setting,
                'feature_preset' => $outlet->feature_preset ?? 1,
                'outlet' => $outlet,
                'mode' => $outlet->mode,
                'modes' => $modes,
                'order_types' => $orderTypes,
                'navbar_menu' => json_encode($navbarMenu ? $navbarMenu : []),
                'sidebar_menu' => json_encode($sidebarMenu ? $sidebarMenu : []),
                'accessable_menu_dir' => json_encode($accessableMenuDir ? $accessableMenuDir : []),
                'status' => $subscriptionStatus['status'],
                'subscribe_message' => $subscriptionStatus['message'],
                'package_name' => isset($subscriptionStatus['package']) ? rawurlencode($subscriptionStatus['package']['name']) : '',
            ]);
        });
    }

    // set user fcm_token
    public static function setFcmToken($fcmToken, User $user)
    {
        $user->fcm_token = $fcmToken;
        $user->save();
    }
}
