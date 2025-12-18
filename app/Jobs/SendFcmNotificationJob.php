<?php

namespace App\Jobs;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Support\Carbon;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Kreait\Firebase\Messaging\AndroidConfig;

class SendFcmNotificationJob extends Job
{
    protected $announcementId;

    public function __construct($announcementId)
    {
        $this->announcementId = $announcementId;
    }

    public function handle()
    {
        $announcement = Announcement::find($this->announcementId);
        if (!$announcement) return;

        $messaging = app('firebase.messaging');
        $notification = Notification::create($announcement->title, $announcement->description);

        // Ambil token secara bertahap (chunk) agar memori tidak bengkak
        $query = User::whereNotNull('fcm_token')->where('fcm_token', '!=', '');

        if ($announcement->all_outlets != 1) {
            $outletIds = json_decode($announcement->outlets);
            $query->whereIn('outlet_id', $outletIds);
        }

        // Gunakan chunk untuk menangani ribuan data dengan aman
        $query->chunk(200, function ($users) use ($messaging, $notification, $announcement) {
            foreach ($users as $user) {
                try {
                    $message = CloudMessage::new()
                        ->withTarget('token', $user->fcm_token)
                        ->withNotification($notification)
                        ->withAndroidConfig(AndroidConfig::fromArray([
                            'priority' => 'high',
                        ]))
                        ->withData(['announcement_id' => (string) $announcement->id]);

                    $messaging->send($message);
                } catch (\Exception $e) {
                    \Log::warning("FCM Job Error for user {$user->id}: " . $e->getMessage());
                }
            }
        });

        // Update status setelah selesai semua
        $announcement->update([
            'status' => 2,
            'send_time' => Carbon::now()
        ]);
    }
}
