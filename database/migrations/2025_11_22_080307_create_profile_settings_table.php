<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
public function up()
{
Schema::create('profile_settings', function (Blueprint $table) {
$table->id();
$table->unsignedBigInteger('user_id')->nullable()->index();
$table->string('location_label')->nullable();
$table->decimal('location_lat', 10, 7)->nullable();
$table->decimal('location_lon', 10, 7)->nullable();


$table->string('adzan_audio')->nullable();
$table->tinyInteger('adzan_volume')->default(80);
$table->boolean('adzan_auto')->default(true);


$table->json('notifications')->nullable();


$table->string('theme')->default('auto'); // auto|dark|light


$table->string('calculation_method')->default('kemenag');
$table->string('madhab')->default('syafii'); // syafii|hanafi


$table->string('language')->default('id');


$table->timestamps();


$table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
});
}


public function down()
{
Schema::dropIfExists('profile_settings');
}
};