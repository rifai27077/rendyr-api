<?php

namespace App\Console\Commands;

use App\Jobs\SendWaNotificationJob;
use App\Models\Outlet;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SendWaH5Command extends Command
{
    protected $signature = 'notify:wa-h5';
    protected $description = 'Kirim notifikasi WA ke outlet yang hari kelima belangganan';

    public function handle()
    {
        $today = Carbon::today();

        $targetDate = $today->copy()->subDays(4)->toDateString();

        // Ambil satu outlet per company yang punya billing paid 4 hari lalu
        // (group by company_id agar tidak kirim duplikat jika satu company punya banyak outlet)
        $outlets = Outlet::whereHas('billings', function ($q) use ($targetDate) {
            $q->where('workstate_name', 'Paid')
                ->whereDate('paid_at', $targetDate);
        })
            ->selectRaw('MIN(id) as id, company_id')
            ->groupBy('company_id')
            ->get()
            ->map(fn($o) => Outlet::find($o->id));

        $index = 0;
        foreach ($outlets as $outlet) {

            $message = "Halo Kak! 👋\n\n" .
                "Mau konfirmasi sebentar ya. Setelah beberapa hari pakai Kasair POS, bagaimana pengalamannya?\n" .
                "Minta tolong dijawab misalnya sangat terbantu oleh Kasair, biasa saja, masih ada yang evaluasi internal kami dan juga perbaikan layanan ke pelanggan 🙏\n" .
                "Oya, untuk kendala dan panduan silahkan hubungi CS kami di nomor : 081260001247";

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

            dispatch((new SendWaNotificationJob($ownerPhone, $message, config('app.alat_wa.device_2')))->delay($delay))->onQueue('qc-wa');

            $index++;
        }


        // \Log::info("Notifikasi WA H5 berhasil dijadwalkan untuk " . count($outlets) . " outlet.");
    }
}
