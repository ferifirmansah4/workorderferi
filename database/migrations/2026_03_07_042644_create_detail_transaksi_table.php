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
Schema::create('detail_transaksi', function (Blueprint $table) {
    $table->string('id_detail',5)->primary();
    $table->string('id_transaksi',5);
    $table->string('nama_layanan',100);
    $table->decimal('harga',10,2);
    $table->integer('jumlah');
    $table->decimal('subtotal',10,2);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_transaksi');
    }
};
