<?php

namespace App\Console\Commands;

use App\Jobs\SendWaNotificationJob;
use App\Models\Outlet;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SendWaH1Command extends Command
{
    protected $signature = 'notify:wa-h1';
    protected $description = 'Kirim notifikasi WA ke outlet yang hari pertama belangganan';

    public function handle()
    {
        $today = Carbon::today();

        // $targetDate = $today->copy()->toDateString();
        $targetDate = $today->copy()->subDays(1)->toDateString();

        $outlets = Outlet::whereHas('billings', function ($q) use ($targetDate) {
            $q->where('workstate_name', 'Paid')
                ->whereDate('paid_at', $targetDate);
        })->distinct()->get();
        // $outlets = Outlet::whereHas('billings', function ($q) use ($targetDate) {
        //     $q->where('workstate_name', 'Paid')
        //         ->whereDate('paid_at', $targetDate);
        // })->get();


        // $outlets = Outlet::where('id', '<', 6)->get();

        $index = 0;
        foreach ($outlets as $outlet) {

            $message = "Halo Kak! 👋\n\n" .
                "Saya Alia Adisti dari Tim Quality Control Kasair POS\n" .
                "Saya ditugaskan mendampingi pengguna baru, termasuk Kakak, untuk memastikan Kasair bisa membantu usaha Kakak. Saya juga akan sesekali share tips singkat dan menanyakan pengalaman Kakak menggunakan Kasair.\n\n" .
                "Boleh ya Kak? Kakak tinggal reply: \"Ya\" atau \"Siap\"";

            $rand = rand(2, 4);
            $delaySeconds = ($index * 60 * $rand) + rand(100, 200);
            $delay = Carbon::now()->addSeconds($delaySeconds);
            $primaryOutlet = Outlet::select('id', 'name')
                ->where('company_id', $outlet->company_id)
                ->first();
            $owner = null;
            if ($primaryOutlet) {
                $owner = User::where([
                    ['is_owner', 1],
                    ['outlet_id', $primaryOutlet->id]
                ])->first();
            }
            $ownerPhone = (!empty($owner) && !empty($owner->phone))
                ? $owner->phone
                : (!empty($outlet) && !empty($outlet->phone)
                    ? $outlet->phone
                    : '');
            
            if (empty($ownerPhone)) {
                $index++;
                continue;
            }

            dispatch((new SendWaNotificationJob($ownerPhone, $message,config('app.alat_wa.device_2'))))->delay($delay)->onQueue('qc-wa');
            // dispatch((new SendWaNotificationJob($ownerPhone, $message)))->onQueue('qc-wa');

            $index++;

        }


        // \Log::info("Notifikasi WA H1 berhasil dijadwalkan untuk " . count($outlets) . " outlet.");
    }
}
