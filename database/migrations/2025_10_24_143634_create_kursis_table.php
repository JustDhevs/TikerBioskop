<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kursi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kursi', 10);
            $table->enum('status', ['Tersedia', 'Dipesan'])->default('Tersedia');
            $table->foreignId('jadwal_id')->constrained('jadwal');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('kursi');
    }
};