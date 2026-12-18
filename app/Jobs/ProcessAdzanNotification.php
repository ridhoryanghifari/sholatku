<?php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\AdzanNotification;
use App\Services\PushService;
use Illuminate\Support\Facades\Log;

class ProcessAdzanNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public AdzanNotification $notification;

    public function __construct(AdzanNotification $notification)
    {
        $this->notification = $notification;
    }

    public function handle(): void
    {
        try {
            $payload = [
                'title' => 'Waktu Sholat',
                'body' => "Waktu {$this->notification->prayer_name} telah tiba",
                'meta' => $this->notification->payload ?? []
            ];
            PushService::sendToAll($payload);

            $this->notification->update(['status' => 'processed']);
        } catch (\Exception $e) {
            Log::error('ProcessAdzanNotification error: ' . $e->getMessage());
            $this->notification->update(['status' => 'failed']);
        }
    }
}
