<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PrayerTime;
use App\Models\AdzanNotification;
use App\Jobs\ProcessAdzanNotification;
use Illuminate\Support\Facades\Log;

class CheckPrayerTimes extends Command
{
    protected $signature = 'sholat:check';
    protected $description = 'Cek jadwal sholat hari ini dan buat notifikasi/adzan job';

    public function handle(): int
    {
        $now = now()->format('H:i');
        $today = now()->toDateString();

        $due = PrayerTime::where('date', $today)
            ->where('time', $now)
            ->get();

        foreach ($due as $p) {
            Log::info("Waktu sholat tiba: {$p->label} ({$p->time})");

            // Create adzan notification record
            $not = AdzanNotification::create([
                'prayer_name' => $p->label,
                'prayer_time' => $p->time,
                'date' => $p->date,
                'payload' => ['prayer_id' => $p->id],
                'status' => 'pending'
            ]);

            // Dispatch job to process (push/etc)
            ProcessAdzanNotification::dispatch($not);
        }

        return Command::SUCCESS;
    }
}
