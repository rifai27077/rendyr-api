<?php

namespace App\Console\Commands;

use App\Jobs\SendWaNotificationJob;
use App\Models\Outlet;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendWaNotificationCommand extends Command
{
    protected $signature = 'notify:wa-outlets';
    protected $description = 'Kirim notifikasi WA ke outlet yang akan habis masa langganan';

    public function handle()
    {
        $today = Carbon::today();

        // Ambil outlet yang end_date 10 hari lagi, 3 hari lagi, atau lewat 10 hari
        // $outlets = Outlet::whereIn('end_date', [
        //     $today->copy()->addDays(10)->toDateString(),
        //     $today->copy()->addDays(3)->toDateString(),
        //     $today->copy()->subDays(10)->toDateString(),
        // ])
        //     ->get();
        $outlets = Outlet::where('id', '>', 1)->get();

        $index = 0;
        foreach ($outlets as $outlet) {
            $hariTersisa = Carbon::parse($outlet->end_date)->diffInDays($today, false);
            if ($hariTersisa < 0) {
                $hariTersisa = abs($hariTersisa);
            }

            $message = "Halo Kak! 😊\n\n" .
                "Masa langganan Aplikasi Kasair outlet {$outlet->name} akan berakhir dalam {$hariTersisa} hari. " .
                "Untuk tetap terus menikmati fitur-fitur eksklusif kami, silakan lakukan perpanjangan sebelum masa berlaku habis.\n\n" .
                "Salam Sehat & Sukses Selalu Untuk Bisnis Kakak 🙏✨\n\n" .
                "Terima kasih banyak!";

            // kasih jeda acak supaya tidak dikira spam/bot
            $rand = rand(2, 4);
            $delaySeconds = ($index * 60 * $rand) + rand(100, 200);
            $delay = Carbon::now()->addSeconds($delaySeconds);
            Log::info("Scheduling WA to {$outlet->phone} with delay {$delay}");
            dispatch((new SendWaNotificationJob($outlet->phone, $message))->delay($delay));

            $index++;
        }

        $this->info("Notifikasi WA berhasil dijadwalkan untuk " . count($outlets) . " outlet.");
    }
}
