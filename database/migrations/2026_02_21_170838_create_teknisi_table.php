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
Schema::create('teknisi', function (Blueprint $table) {
    $table->id();
    $table->string('nama_teknisi');
    $table->string('image')->nullable();
    $table->string('status', 20);
    $table->string('no_hp');
    $table->string('workzone')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teknisi');
    }
};
