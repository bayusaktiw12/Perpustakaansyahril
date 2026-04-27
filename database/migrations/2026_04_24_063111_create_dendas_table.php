<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dendas', function (Blueprint $table) {
           $table->id();
           $table->foreignId('peminjaman_id')->constrained('peminjaman')->cascadeOnDelete();
           $table->integer('hari_terlambat')->default(0);
           $table->integer('jumlah_denda')->default(0);
           $table->enum('status', ['belum_lunas', 'lunas'])->default('belum_lunas');
           $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dendas');
    }
};
