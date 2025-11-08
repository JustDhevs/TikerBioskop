<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('studios')) {
            Schema::create('studios', function (Blueprint $table) {
                $table->id();
                $table->string('nama_studio', 50);
                $table->enum('tipe_studio', ['REGULAR', 'VIP', 'IMAX', '4DX'])->default('REGULAR');
                $table->integer('kapasitas')->default(50);
                $table->text('fasilitas')->nullable();
                $table->text('layout_kursi')->nullable();
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('studios');
    }
};