<?php

namespace App\Console\Commands;

use App\Jobs\SendWaNotificationJob;
use App\Models\Outlet;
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
            $q->where('workstate_id', 14)
                ->whereDate('paid_at', $targetDate);
        })->whereHas('company', function ($q) {
            $q->withCount('billings')->having('billings_count', '=', 1);
        })->get();
        // $outlets = Outlet::whereHas('billings', function ($q) use ($targetDate) {
        //     $q->where('workstate_id', 14)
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
            dispatch((new SendWaNotificationJob($outlet->phone, $message,config('app.alat_wa.device_2')))->delay($delay))->onQueue('qc-wa');
            // dispatch((new SendWaNotificationJob($outlet->phone, $message)))->onQueue('qc-wa');

            $index++;

        }


        // \Log::info("Notifikasi WA H1 berhasil dijadwalkan untuk " . count($outlets) . " outlet.");
    }
}
