<?php

namespace App\Console\Commands;

use App\Helpers\AlatWaHelper;
use App\Jobs\SendWaNotificationJob;
use App\Models\Outlet;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SendNewSubscriberCommand extends Command
{
    protected $signature = 'notify:new-subscriber';
    protected $description = 'Kirim notifikasi WA ke outlet yang hari kelima belas belangganan';

    public function handle()
    {
        $today = Carbon::today();


        // Jika 1 Company
        // $outlets = Outlet::whereHas('billings', function ($q) use ($targetDate) {
        //     $q->where('workstate_id', 14)
        //         ->whereDate('paid_at', $targetDate);
        // })->whereHas('company', function ($q) {
        //     $q->withCount('billings')->having('billings_count', '=', 1);
        // })->get();

        $targetDate = $today->copy()->subDays(1)->toDateString();

        $outlets = Outlet::whereHas('billings', function ($q) {
            $q->where('workstate_name', 'Paid');
        })
            ->whereRaw('
        (
            SELECT MIN(DATE(paid_at))
            FROM billings
            WHERE billings.outlet_id = outlets.id
              AND billings.workstate_name = ?
        ) = ?
    ', ['Paid', $targetDate])
            ->get();


        $yesterdayTargetDate = $today->copy()->subDays(2)->toDateString();

        $yesterdayOutlets = $today->copy()->subDays(1)->toDateString();

        $outlets = Outlet::whereHas('billings', function ($q) {
            $q->where('workstate_name', 'Paid');
        })
            ->whereRaw('
        (
            SELECT MIN(DATE(paid_at))
            FROM billings
            WHERE billings.outlet_id = outlets.id
              AND billings.workstate_name = ?
        ) = ?
    ', ['Paid', $yesterdayTargetDate])
            ->get();


        $index = 0;
        $message = "Daftar Outlet yang baru berlangganan pada tanggal " . date('d-m-Y', strtotime($targetDate)) . ":\n\n";
        foreach ($outlets as $outlet) {
            $city_name = $outlet->city->name ?? 'Kota belum diisi';
            $message .= "$outlet->phone | $outlet->name | $city_name\n";
        }

        $message .= "\n\nTotal Outlet: " . count($outlets) . "\n";
        $compare = count($outlets) - count($yesterdayOutlets);

        $message .= ($compare >= 0 ? "+" : "") . $compare . " outlet dibandingkan dengan hari sebelumnya.";

        // AlatWaHelper::sendMessage("081211114701", $message);
        // AlatWaHelper::sendMessage("081383322124", $message);
        AlatWaHelper::sendMessage("085173180492", $message);

        \Log::info("Notifikasi Pelanggan baru berhasil dikirim");
    }
}
