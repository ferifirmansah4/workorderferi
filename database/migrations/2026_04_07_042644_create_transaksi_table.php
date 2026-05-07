<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('pelanggan_id');
            $table->unsignedBigInteger('paket_id');
            $table->unsignedBigInteger('teknisi_id');
            $table->unsignedBigInteger('laporan_id');

            $table->date('tanggal');
            $table->integer('total');
            $table->enum('status', ['proses','selesai'])->default('proses');

            $table->timestamps();

            // RELASI
            $table->foreign('laporan_id')->references('id')->on('laporan')->onDelete('cascade');
            $table->foreign('pelanggan_id')->references('id_pelanggan')->on('pelanggan');
            $table->foreign('paket_id')->references('id')->on('paket')->onDelete('cascade');
            $table->foreign('teknisi_id')->references('id')->on('teknisi')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
