<?php

namespace App\Jobs;

use App\Helpers\Constant;
use App\Mail\DailyReportEmail;
use App\Models\Outlet;
use App\Models\User;
use App\Helpers\SellingReportHelper;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendDailyReportEmailJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    protected $outletId;

    public function __construct($outletId)
    {
        $this->outletId = $outletId;
    }

    public function handle()
    {
        $outlet = Outlet::find($this->outletId);
        if (!$outlet) return;

        $order = SellingReportHelper::getTodaySelling($outlet->id);

        $firstOutlet = $outlet->company->firstOutlet();
        $owner = User::where('outlet_id', $firstOutlet->id)
            ->whereHas('userXRole', function ($query) {
                $query->where('role_id', Constant::$ROLE_OWNER);
            })
            ->orderBy('created_at', 'ASC')
            ->first();

        if (!$owner) {
            Log::error("Job Gagal: Owner untuk outlet ID {$this->outletId} tidak ditemukan.");
            return;
        }

        try {
            Mail::to($owner->email)->send(new DailyReportEmail([
                'outlet_name' => $outlet->name,
                'orders'      => $order,
                'summary'     => $order->sum('final_amount'),
                'kasair_logo' => env('KASAIR_LOGO')
            ]));
        } catch (\Exception $e) {
            Log::error("Gagal mengirim email ke {$owner->email}. Error: " . $e->getMessage());
        }
    }
}
