<?php

use App\Models\Jadwal;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Dalam migration create_pemesanan_table
    public function up()
{
    Schema::create('pemesanan', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users');    // ⬅️ 'users'
        $table->foreignId('jadwal_id')->constrained('jadwal'); // ⬅️ 'jadwal'  
        $table->string('kode_pemesanan')->unique();
        $table->decimal('total_harga', 10, 2);
        $table->string('status', 20)->default('Menunggu');
        $table->timestamps();
    });
}

    public function down()
    {
        Schema::dropIfExists('pemesanan');
    }
};