<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('pelanggan', function (Blueprint $table) {
        $table->id('id_pelanggan');
        $table->unsignedBigInteger('teknisi_id')->nullable();
        $table->unsignedBigInteger('paket_id')->nullable();
        $table->string('nama_pelanggan');
        $table->text('alamat');
        $table->string('no_hp');
        $table->string('workzone');
        $table->string('product');
        $table->string('type');
        $table->double('latitude')->nullable();
        $table->double('longitude')->nullable();

        $table->foreign('teknisi_id')->references('id')->on('teknisi')->onDelete('set null');
$table->foreign('paket_id')->references('id')->on('paket')->onDelete('set null');
$table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelanggan');
    }
};
