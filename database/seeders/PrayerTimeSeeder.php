<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PrayerTime;

class PrayerTimeSeeder extends Seeder
{
    public function run(): void
    {
        $times = [
            ['name' => 'fajr',  'label' => 'Subuh',   'time' => '05:08'],
            ['name' => 'dhuhr', 'label' => 'Dzuhur',  'time' => '12:18'],
            ['name' => 'asr',   'label' => 'Ashar',   'time' => '15:38'],
            ['name' => 'maghrib','label'=> 'Maghrib', 'time' => '18:15'],
            ['name' => 'isha',  'label' => 'Isya',    'time' => '19:26'],
        ];

        foreach ($times as $t) {
            PrayerTime::updateOrCreate(
                ['name' => $t['name'], 'date' => now()->toDateString()],
                ['label' => $t['label'], 'time' => $t['time'], 'location' => 'Default', 'completed' => false]
            );
        }
    }
}
