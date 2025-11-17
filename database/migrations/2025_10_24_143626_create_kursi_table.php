<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kursi', function (Blueprint $table) { // NAMA TABEL: kursi
            $table->id();
            $table->foreignId('jadwal_id')->constrained('jadwal')->onDelete('cascade');
            $table->string('kode_kursi');
            $table->enum('status', ['Tersedia', 'Dipesan', 'Terisi'])->default('Tersedia');
            $table->timestamps();
            
            $table->unique(['jadwal_id', 'kode_kursi']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('kursi'); // DROP kursi
    }
};