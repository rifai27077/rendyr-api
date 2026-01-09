<?php

namespace App\Jobs;

use App\Helpers\AlatWaHelper;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendWaNotificationJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    protected $phone;
    protected $message;
    protected $device_id = null;

    /**
     * Create a new job instance.
     */
    public function __construct($phone, $message, $device_id = null)
    {
        $this->phone   = $phone;
        $this->message = $message;
        $this->device_id = $device_id;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        AlatWaHelper::sendMessage($this->phone, $this->message, $this->device_id);
    }
}
