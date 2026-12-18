<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrayerTime extends Model
{
    use HasFactory;

    protected $fillable = ['name','label','time','date','location','completed'];

    protected $casts = [
        'completed' => 'boolean',
        'date' => 'date',
    ];
}
