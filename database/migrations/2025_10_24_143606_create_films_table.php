<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('films', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('sinopsis');
            $table->string('genre');
            $table->integer('durasi');
            $table->enum('status', ['Play Now', 'Coming Soon', 'History']);
            $table->string('poster')->nullable();
            $table->foreignId('harga_id')->constrained('harga');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('films');
    }
};