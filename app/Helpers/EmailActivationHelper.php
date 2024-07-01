<?php

namespace App\Helpers;

use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use App\Models\EmailActivationCode;
use App\Models\MenuXRole;
use App\Models\UserXRole;
use Illuminate\Support\Str;
use App\Models\Outlet;
use App\Models\OutletMenuAccess;
use Illuminate\Support\Facades\DB;

class EmailActivationHelper
{

    // generate company referal code
    public static function generateCompanyReferalCode()
    {
        do {
            $random = Str::random(Constant::$COMPANY_REFERAL_LENGTH);
            $check = Company::where('owner_referal_code', $random);
        } while ($check->count() != 0);
        return Str::random(Constant::$COMPANY_REFERAL_LENGTH);
    }

    // set outlet website images
    public static function setWebsiteImages()
    {
        $websiteImage = [];
        $a = 1;
        while ($a <= 8) {
            array_push($websiteImage, 'kasair/image/resources/default-slider.svg');
            $a++;
        }
        return json_encode($websiteImage);
    }

    // set outlet default feature settings
    public static function setfeatureSettings()
    {
        // $featureSetting = [];
        // $a = 1;
        // while ($a <= 12) {
        //     array_push($featureSetting, [
        //         'menu_group_id' => $a
        //     ]);
        //     $a++;
        // }
        // return json_encode($featureSetting);
        return "[1,1,1,1,1,1,1,1]";
    }

    // set outlet default menu access
    public static function setOutletMenuAccess(Outlet $outlet)
    {
        $arr = [];
        $predefined = MenuXRole::whereNotIn('role_id', [4, 7])->get();
            foreach ($predefined as $value) {
                array_push($arr, [
                    'menu_id' => $value->menu_id,
                    'role_id' => $value->role_id,
                    'is_default' => $value->is_default
                ]);
            }
            $db = new OutletMenuAccess();
            $db->outlet_id = $outlet->id;
            $db->access = json_encode($arr);
            $db->save();
    }

    // create account data
    public static function createCompleteUserAccount($req, User $email = null)
    {
        return DB::transaction(function () use ($req, $email) {
            if ($email == null) {
                $company = new Company;
                $outlet = new Outlet;
                $user = new User;
                $userXRole = new UserXRole;
                $activation = new EmailActivationCode;
            } else {
                $outlet = Outlet::find($email->outlet_id);
                $company = Company::find($outlet->company_id);
                $user = $email;
                $userXRole = UserXRole::where('user_id', $email->id)->first();
                $activation = EmailActivationCode::where('user_id', $user->id)->first();
            }
            // create company
            $company->name = $req->company_name;
            $company->description = 'Usaha ' . $req->name;
            if (!$email) $company->owner_referal_code = EmailActivationHelper::generateCompanyReferalCode();
            $company->save();
            // create outlet
            $dateStart = date('Y-m-d');
            $dateEnd = date('Y-m-d', strtotime($dateStart . ' + 14 days'));
            $outlet->company_id = $company->id;
            $outlet->struct_id = 1;
            if ($req->store_type == 'else') {
                $outlet->name = $req->company_name;
                $outlet->description = $req->company_name;
                $outlet->store_type = 'Lainnya';
            } else {
                $outlet->name = $req->company_name;
                $outlet->description = $req->store_type . ' ' . $req->company_name;
                $outlet->store_type = $req->store_type;
            }
            if (!$email) {
                $outlet->code = '00001';
                $outlet->outlet_pin = Crypt::encrypt(Str::random(6));
            }
            $outlet->is_open = 1;
            $outlet->phone = $req->phone;
            $outlet->start_date = $dateStart;
            $outlet->end_date = $dateEnd;
            $outlet->marque = $outlet->name;
            $outlet->website_image = EmailActivationHelper::setWebsiteImages();
            $outlet->feature_setting = EmailActivationHelper::setfeatureSettings();
            $outlet->feature_preset = 1;
            $outlet->save();
            // create outlet menu access
            EmailActivationHelper::setOutletMenuAccess($outlet);
            // create expense categories
            ExpenseCategoryHelper::insertPredefinedData($outlet->id);
            // create outlet x uom
            OutletXUomHelper::insertPredefinedData($outlet->id);
            // create user, owner account
            if (!$email) {
                $user->password = "";
                $user->profile_image = 'kasair/image/profile/default-profile.svg';
            }
            $user->is_owner = 1;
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
            $data = [
                'user' => $user,
                'activation' => $activation,
            ];
            return $data;
        });
    }

    // completely delete account data and its related
    public static function deleteAccountData(EmailActivationCode $data)
    {
        DB::transaction(function () use ($data) {
            // company
            Company::whereId($data->company_id)->delete();
            // outlet
            Outlet::whereId($data->outlet_id)->delete();
            // user
            User::whereId($data->user_id)->delete();
            // user role
            UserXRole::where('user_id', $data->user_id)->delete();
            // outlet menu access
            OutletMenuAccess::where('outlet_id', $data->outlet_id)->delete();
        });
    }

}
