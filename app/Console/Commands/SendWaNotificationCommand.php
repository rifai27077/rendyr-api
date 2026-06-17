<?php

namespace App\Console\Commands;

use App\Jobs\SendWaNotificationJob;
use App\Models\Outlet;
use App\Models\User;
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
        $reminderDays = [15, 10, 5, 1];
        $targetDates = collect($reminderDays)
            ->mapWithKeys(function ($day) use ($today) {
                return [$today->copy()->addDays($day)->toDateString() => $day];
            });

        // Ambil satu outlet per company supaya reminder tidak dobel untuk company yang punya banyak outlet.
        $outlets = Outlet::whereIn('end_date', $targetDates->keys()->all())
            ->whereHas('billings', function ($q) {
                $q->where('workstate_name', 'Paid');
            })
            ->selectRaw('MIN(id) as id, company_id')
            ->groupBy('company_id')
            ->get()
            ->map(fn($outlet) => Outlet::find($outlet->id))
            ->filter();

        $index = 0;
        $sentCount = 0;
        $skippedCount = 0;

        foreach ($outlets as $outlet) {
            $hariTersisa = $targetDates->get(Carbon::parse($outlet->end_date)->toDateString());

            if ($hariTersisa === null) {
                $skippedCount++;
                continue;
            }

            $message = "Halo Kak! 😊\n\n" .
                "Masa langganan Aplikasi Kasair outlet *{$outlet->name}* akan berakhir dalam *{$hariTersisa} hari*. " .
                "Untuk tetap terus menikmati fitur-fitur eksklusif kami, silakan lakukan perpanjangan sebelum masa berlaku habis.\n\n" .
                "Salam Sehat & Sukses Selalu Untuk Bisnis Kakak 🙏✨\n\n" .
                "Terima kasih banyak!";

            // kasih jeda acak supaya tidak dikira spam/bot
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
                $skippedCount++;
                $index++;
                continue;
            }

            dispatch((new SendWaNotificationJob($ownerPhone, $message, config('app.alat_wa.device')))->delay($delay))->onQueue('expired-wa');

            $sentCount++;
            $index++;
        }

        Log::info('[Reminder Langganan] Notifikasi WA dijadwalkan', [
            'target_dates' => $targetDates->all(),
            'outlets' => $outlets->count(),
            'queued' => $sentCount,
            'skipped' => $skippedCount,
        ]);

        $this->info("Notifikasi WA berhasil dijadwalkan untuk {$sentCount} outlet. Skip: {$skippedCount}.");
    }
}
