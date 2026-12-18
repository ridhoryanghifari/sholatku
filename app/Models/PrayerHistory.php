<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrayerHistory extends Model {
  use HasFactory;
  protected $fillable = [
    'fajr_time','dhuhr_time','asr_time','maghrib_time','isha_time','location','recorded_at'
  ];
}
