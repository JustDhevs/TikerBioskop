<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Dalam migration create_pembayaran_table  
public function up()
{
    Schema::create('pembayaran', function (Blueprint $table) {
        $table->id();
        $table->foreignId('pemesanan_id')->constrained('pemesanan')->onDelete('cascade');; 
        $table->string('metode_pembayaran');
        $table->dateTime('tanggal_bayar')->nullable();
        $table->decimal('jumlah_bayar', 10, 2);
        $table->string('status_pembayaran', 20)->default('pending');
        $table->string('kode_pembayaran')->unique();
        $table->string('bukti_pembayaran')->nullable();
        $table->foreignId('kasir_id')->nullable()->constrained('users'); 
        $table->text('alasan_penolakan')->nullable();
        $table->timestamps();
    });
}

    public function down()
    {
        Schema::dropIfExists('pembayaran');
    }
};