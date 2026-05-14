<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('absensis', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')->constrained();

            $table->date('tanggal');

            $table->time('jam_masuk')->nullable();
            $table->time('jam_keluar')->nullable();

            // GPS
            $table->double('latitude')->nullable();
            $table->double('longitude')->nullable();

            // foto selfie
            $table->string('foto')->nullable();

            // jarak meter
            $table->double('jarak')->nullable();

            $table->enum('status', [
                'hadir',
                'telat',
                'izin'
            ])->default('hadir');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};
