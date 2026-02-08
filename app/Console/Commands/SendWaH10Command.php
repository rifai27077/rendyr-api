<?php

namespace App\Console\Commands;

use App\Jobs\SendWaNotificationJob;
use App\Models\Outlet;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SendWaH10Command extends Command
{
    protected $signature = 'notify:wa-h10';
    protected $description = 'Kirim notifikasi WA ke outlet yang hari kesepuluh belangganan';

    public function handle()
    {
        $today = Carbon::today();

        $targetDate = $today->copy()->subDays(9)->toDateString();

        $outlets = Outlet::whereHas('billings', function ($q) use ($targetDate) {
            $q->where('workstate_id', 14)
                ->whereDate('paid_at', $targetDate);
        })->whereHas('company', function ($q) {
            $q->withCount('billings')->having('billings_count', '=', 1);
        })->get();

        // $outlets = Outlet::where('id', 5)->get();
        // \Log::info('outlets', ['data' => $outlets, 'targetDate' => $targetDate]);

        $index = 0;
        foreach ($outlets as $outlet) {

            $message = "Halo Kak 😊\n\n" .
                "Dari pengalaman kami mendampingi para pelanggan, biasanya di awal ada 1 hal yang paling atau hal kecil yang perlu segera dibenahi atau disediakan. Kalau Kakak boleh cerita, bagian mana yang menurut Kakak paling butuh diperbaiki atau disediakan?\n" .
                "Contohnya: transaksi, laporan, pengaturan produk, atau hal lainnya. Jawaban singkat juga tidak apa-apa kok 👍\n" .
                "Oya, untuk kendala dan panduan silahkan hubungi CS kami di nomor : 081260001247";

            $rand = rand(2, 4);
            $delaySeconds = ($index * 60 * $rand) + rand(100, 200);
            $delay = Carbon::now()->addSeconds($delaySeconds);
            dispatch((new SendWaNotificationJob($outlet->phone, $message,config('app.alat_wa.device_2')))->delay($delay))->onQueue('qc-wa');

            $index++;

        }


        // \Log::info("Notifikasi WA H10 berhasil dijadwalkan untuk " . count($outlets) . " outlet.");
    }
}
