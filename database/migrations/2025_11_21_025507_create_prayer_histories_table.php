<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('prayer_histories', function (Blueprint $table) {
            $table->id();
            $table->string('fajr_time')->nullable();
            $table->string('dhuhr_time')->nullable();
            $table->string('asr_time')->nullable();
            $table->string('maghrib_time')->nullable();
            $table->string('isha_time')->nullable();
            $table->string('location')->nullable();
            $table->timestamp('recorded_at')->useCurrent();
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('prayer_histories');
    }
};
