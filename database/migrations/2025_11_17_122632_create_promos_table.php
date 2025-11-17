<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promos', function (Blueprint $table) {
        $table->id();
        $table->string('nama_promo');
        $table->text('deskripsi')->nullable();
        $table->enum('tipe', ['percent','fixed']);
        $table->decimal('nilai', 10, 2);
        $table->string('gambar')->nullable();
        $table->boolean('status')->default(true);
        $table->date('berlaku_dari');
        $table->date('berlaku_sampai');
        $table->timestamps();
    });

    }

    public function down(): void
    {
        Schema::dropIfExists('promos');
    }
};
