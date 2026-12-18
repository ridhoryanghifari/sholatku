<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('adzan_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('prayer_name');
            $table->time('prayer_time')->nullable();
            $table->date('date')->nullable();
            $table->json('payload')->nullable();
            $table->string('status')->default('pending'); // pending, processed, failed
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adzan_notifications');
    }
};
