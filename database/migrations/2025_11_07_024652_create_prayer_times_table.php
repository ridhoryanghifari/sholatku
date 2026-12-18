<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('prayer_times', function (Blueprint $table) {
        $table->id();
        $table->string('name');         // e.g. fajr, dhuhr
        $table->string('label')->nullable(); // e.g. Subuh, Dzuhur
        $table->time('time')->nullable();
        $table->date('date')->nullable(); // jika menyimpan per tanggal
        $table->string('location')->nullable();
        $table->boolean('completed')->default(false);
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prayer_times');
    }
};
