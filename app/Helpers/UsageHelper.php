<?php

namespace App\Helpers;

use App\Models\Outlet;
use App\Models\Usage;
use App\Models\User;
use Carbon\Carbon;

class UsageHelper
{

    // decrease voucher usage
    public static function decreaseSubscribeVoucher(User $user)
    {
        // check if logged in today
        $today = Carbon::now()->format('Y-m-d');
        $outletLoginToday = Usage::where([
            ['outlet_id', $user->outlet_id],
            ['usage_date', $today],
        ])->first();
        if (!$outletLoginToday && $user->userXRole->role_id != Constant::$ROLE_OWNER) {
            // reduce active period
            $activePeriod = Outlet::find($user->outlet_id);
            if ($activePeriod->active_period >= 0) {
                $activePeriod->active_period = $activePeriod->active_period - 1;
                $activePeriod->save();
                // insert first person login
                $usage = new Usage();
                $usage->outlet_id = $user->outlet_id;
                $usage->user_id = $user->id;
                $usage->usage_date = $today;
                $usage->is_first_login = 1;
                $usage->save();
            }
        }
        $userLoginToday = Usage::where([
            ['outlet_id', $user->outlet_id],
            ['user_id', $user->id],
            ['usage_date', $today]
        ])->first();
        if (!$userLoginToday && $user->userXRole->role_id != Constant::$ROLE_OWNER) {
            $usage = new Usage();
            $usage->outlet_id = $user->outlet_id;
            $usage->user_id = $user->id;
            $usage->usage_date = $today;
            $usage->save();
        }
    }

}
