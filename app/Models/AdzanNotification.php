<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdzanNotification extends Model
{
    protected $fillable = ['prayer_name','prayer_time','date','payload','status'];
    protected $casts = ['payload' => 'array'];
}
