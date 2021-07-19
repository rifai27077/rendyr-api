<?php

namespace App\Helpers;

use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use App\Models\EmailActivationCode;
use App\Models\UserXRole;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Outlet;
use Illuminate\Support\Facades\DB;

class EmailActivationHelper
{

    public static function createCompleteUserAccount($req)
    {
        $data = DB::transaction(function () use ($req) {
            // Create Company
            $company = new Company;
            $company->name = $req->company_name;
            $company->description = 'Usaha ' . $req->name;
            $company->save();

            $dateStart = date('Y-m-d');
            $dateEnd = date('Y-m-d', strtotime($dateStart . ' + 14 days'));
            $websiteImage = [];
            $a = 1;
            while ($a <= 8) {
                array_push($websiteImage, 'default-slider.svg');
                $a++;
            }
            $featureSetting = [];
            $a = 1;
            while ($a <= 8) {
                array_push($featureSetting, 1);
                $a++;
            }

            // Create Outlet
            $outlet = new Outlet;
            $outlet->company_id = $company->id;
            $outlet->struct_id = 1;
            if ($req->store_type == 'else') {
                $outlet->name = 'Toko ' . explode(' ', $req->company_name)[0];
                $outlet->description = 'Toko ' . $req->company_name;
                $outlet->store_type = 'Lainnya';
            } else {
                $outlet->name = $req->store_type . ' ' . $req->company_name;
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

            // Create Owner Account
            $user = new User;
            $user->is_owner = 1;
            $user->outlet_id = $outlet->id;
            $user->name = $req->name;
            $user->email = $req->email;
            $user->phone = $req->phone;
            $user->profile_image = 'default-profile.svg';
            // $user->password = Hash::make($req->password);
            $user->password = '';
            $user->description = 'Akun ' . $req->name;
            $user->save();

            // Create Account Role
            $userXRole = new UserXRole;
            $userXRole->outlet_id = $outlet->id;
            $userXRole->user_id = $user->id;
            $userXRole->role_id = 1;
            $userXRole->save();

            // Create Activation Code
            $time = date('Y-m-d H:i');
            $expiredAt = date('Y-m-d H:i', strtotime($time .  ' + 60 minutes'));
            $activation = new EmailActivationCode;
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

    public static function deleteAccountData($data)
    {
        DB::transaction(function () use ($data) {
            // Delete Company
            Company::whereId($data->company_id)->delete();

            // Outlet
            Outlet::whereId($data->outlet_id)->delete();

            // Delete User
            User::whereId($data->user_id)->delete();

            // Delete User Role
            UserXRole::where('user_id', $data->user_id)->delete();
        });
    }

}
