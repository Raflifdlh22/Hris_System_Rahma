<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensis', function (Blueprint $table) {

            $table->id();



            // USER
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');



            // TANGGAL
            $table->date('tanggal');



            // JAM MASUK
            $table->time('jam_masuk')->nullable();



            // GPS
            $table->double('latitude')->nullable();

            $table->double('longitude')->nullable();



            // FOTO SELFIE
            $table->string('foto')->nullable();



            // STATUS
            $table->enum('status', [

                'hadir',

                'terlambat',

                'izin',

                'cuti',

                'alpha'

            ])->default('hadir');



            $table->timestamps();
        });
    }



    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};
