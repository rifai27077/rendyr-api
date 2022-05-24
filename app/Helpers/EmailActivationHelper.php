<?php

namespace App\Helpers;

use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use App\Models\EmailActivationCode;
use App\Models\UserXRole;
use Illuminate\Support\Str;
use App\Models\Outlet;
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

    // create user, company, and their outlet
    public static function createCompleteUserAccount($req)
    {
        $data = DB::transaction(function () use ($req) {
            $company = new Company;
            $outlet = new Outlet;
            $user = new User;
            $userXRole = new UserXRole;
            // create company
            $company->name = $req->company_name;
            $company->description = 'Usaha ' . $req->name;
            $company->owner_referal_code = EmailActivationHelper::generateCompanyReferalCode();
            $company->save();
            $dateStart = date('Y-m-d');
            $dateEnd = date('Y-m-d', strtotime($dateStart . ' - 1 days'));
            $websiteImage = [];
            $a = 1;
            while ($a <= 8) {
                array_push($websiteImage, 'kasair/image/resources/default-slider.svg');
                $a++;
            }
            $featureSetting = [];
            $a = 1;
            while ($a <= 8) {
                array_push($featureSetting, 1);
                $a++;
            }
            // create outlet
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
            $outlet->code = '00001';
            $outlet->is_open = 1;
            $outlet->phone = $req->phone;
            $outlet->start_date = $dateStart;
            $outlet->end_date = $dateEnd;
            $outlet->outlet_pin = Crypt::encrypt(Str::random(6));
            $outlet->marque = $outlet->name;
            $outlet->website_image = json_encode($websiteImage);
            $outlet->feature_setting = json_encode($featureSetting);
            $outlet->feature_preset = 1;
            $outlet->save();

            // create user, owner account
            $user->is_owner = 1;
            $user->absence_pin = random_int(100000, 999999);
            $user->outlet_id = $outlet->id;
            $user->name = $req->name;
            $user->email = $req->email;
            $user->phone = $req->phone;
            $user->profile_image = 'kasair/image/profile/default-profile.svg';
            $user->password = "";
            $user->description = 'Akun ' . $req->name;
            $user->save();

            // create account role
            $userXRole->outlet_id = $outlet->id;
            $userXRole->user_id = $user->id;
            $userXRole->role_id = 1;
            $userXRole->save();

            // create activation code
            $activation = new EmailActivationCode;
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
        return $data;
    }

    // continue to fulfill existing data
    public static function continueCompleteUserAccount($req, User $email = null)
    {
        $data = DB::transaction(function () use ($req, $email) {
            // create company
            if ($email == null) {
                $company = new Company;
                $outlet = new Outlet;
                $user = new User;
                $userXRole = new UserXRole;
            } else {
                $outlet = Outlet::find($email->outlet_id);
                $company = Company::find($outlet->company_id);
                $user = $email;
                $userXRole = UserXRole::where('user_id', $email->id)->first();
            }
            $company->name = $req->company_name;
            $company->description = 'Usaha ' . $req->name;
            $company->save();
            $dateStart = date('Y-m-d');
            // $dateEnd = date('Y-m-d', strtotime($dateStart . ' - 1 days'));
            $dateEnd = date('Y-m-d', strtotime($dateStart . ' + 14 days'));
            $websiteImage = [];
            $a = 1;
            while ($a <= 8) {
                array_push($websiteImage, 'kasair/image/outlet-website/default-slider.svg');
                $a++;
            }
            $featureSetting = [];
            $a = 1;
            while ($a <= 8) {
                array_push($featureSetting, 1);
                $a++;
            }
            // create outlet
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
            $outlet->is_open = 1;
            $outlet->phone = $req->phone;
            $outlet->start_date = $dateStart;
            $outlet->end_date = $dateEnd;
            $outlet->marque = $outlet->name;
            $outlet->website_image = json_encode($websiteImage);
            $outlet->feature_setting = json_encode($featureSetting);
            $outlet->feature_preset = 1;
            $outlet->active_period = 0;
            $outlet->save();

            // create user, owner account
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
            $activation = EmailActivationCode::where('user_id', $user->id)->first();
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
        return $data;
    }

    // completely delete account data and its related
    public static function deleteAccountData($data)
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
        });
    }

}
