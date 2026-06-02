<?php

namespace App\Jobs;

use App\Helpers\AlatWaHelper;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendWaNotificationJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    /** Maksimal 3x percobaan jika gagal */
    public $tries = 3;

    /** Timeout per attempt (detik) */
    public $timeout = 30;

    protected $phone;
    protected $message;
    protected $device_id = null;

    /**
     * Create a new job instance.
     */
    public function __construct($phone, $message, $device_id = null)
    {
        $this->phone     = $phone;
        $this->message   = $message;
        $this->device_id = $device_id;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        AlatWaHelper::sendMessage($this->phone, $this->message, $this->device_id);
    }

    /**
     * Handle a job failure — dipanggil setelah semua percobaan habis.
     */
    public function failed(Throwable $exception): void
    {
        Log::error('[AlatWA] SendWaNotificationJob GAGAL setelah ' . $this->tries . 'x percobaan', [
            'phone'     => $this->phone,
            'device_id' => $this->device_id,
            'error'     => $exception->getMessage(),
        ]);
    }
}
