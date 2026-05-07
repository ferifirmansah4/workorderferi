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
        Schema::create('admin', function (Blueprint $table) {
            $table->string('id_admin', 5)->primary();
            $table->string('username', 50)->unique();
            $table->string('password', 255);
            $table->string('nama', 100);

            // 🔥 TAMBAHAN PENTING
            $table->enum('role', ['admin', 'pelanggan', 'teknisi'])->default('admin');

            // opsional tapi bagus
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin');
    }
};