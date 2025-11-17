<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pemesanan_kursi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemesanan_id')->constrained('pemesanan')->onDelete('cascade'); // REFER KE 'pemesanan'
            $table->foreignId('kursi_id')->constrained('kursi')->onDelete('cascade'); // REFER KE 'kursi'
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pemesanan_kursi');
    }
};