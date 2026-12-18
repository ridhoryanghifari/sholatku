<?php


namespace App\Models;


use Illuminate\Database\Eloquent\Model;


class ProfileSetting extends Model
{
protected $fillable = [
'user_id','location_label','location_lat','location_lon',
'adzan_audio','adzan_volume','adzan_auto',
'notifications','theme','calculation_method','madhab','language'
];


protected $casts = [
'notifications' => 'array',
'adzan_auto' => 'boolean',
];


public function user(){
return $this->belongsTo(User::class);
}
}