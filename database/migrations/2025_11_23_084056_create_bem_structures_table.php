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
        Schema::create('bem_structures', function (Blueprint $table) {
            $table->id();
            $table->string('nama_period')->nullable(); // mis. "BEM 2025/2026"
            $table->year('periode_mulai')->nullable();
            $table->year('periode_selesai')->nullable();
            $table->foreignId('ketua_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('anggota')->nullable(); // array of user_ids with roles
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bem_structures');
    }
};
