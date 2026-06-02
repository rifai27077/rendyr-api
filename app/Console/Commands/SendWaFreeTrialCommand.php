<?php

namespace App\Console\Commands;

use App\Jobs\SendWaNotificationJob;
use App\Models\Outlet;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SendWaFreeTrialCommand extends Command
{
    protected $signature = 'notify:free-trial';
    protected $description = 'Kirim notifikasi WA ke outlet yang hari kelima belas belangganan';

    public function handle()
    {
        $today = Carbon::today();

        $targetDate = $today->copy()->subDays(2)->toDateString();

        $outlets = Outlet::whereDate('created_at', $targetDate)->where(function ($query) use ($targetDate) {
            $query->whereDoesntHave('billings')->orWhereHas('billings', function ($q) use ($targetDate) {
                $q->where('workstate_id', 12);
            });
        })->get();

        \Log::info("outlets free trial", ['data' => $outlets]);

        $index = 0;
        foreach ($outlets as $outlet) {

            $message = "Halo kak, Kami punya penawaran trial gratis selama 14 hari untuk coba semua fitur Kasair POS tanpa biaya dan tanpa dibatasi. ✨😊\n\n" .
                "Untuk mulai trialnya, Kakak bisa:\n" .
                "1️⃣ Bila belum pernah mendaftar, daftar dulu di sini: https://app.kasair.id/register.php atau Atau install aplikasi di Play Store: Kasair\n" .
                "2️⃣ Bila sudah pernah daftar, kabari kami/balas chat ini ya dengan menyebutkan alamat email yang terdaftar biar kami bantu aktifkan trial-nya\n" .
                "Terima kasih, ditunggu ya kak 🙏\n";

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

            dispatch((new SendWaNotificationJob($ownerPhone, $message, config('app.alat_wa.device')))->delay($delay))->onQueue('free-trial');

            $index++;
        }

        \Log::info("Notifikasi WA H15 berhasil dijadwalkan untuk " . count($outlets) . " outlet.");
    }
}
