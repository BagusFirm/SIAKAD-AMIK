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
        Schema::create('theses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('judul')->nullable();
            $table->foreignId('supervisor_id')->nullable()->constrained('lecturers')->nullOnDelete();
            $table->enum('status', ['pengajuan','dosen_setuju','admin_validasi','selesai','ditolak'])->default('pengajuan');
            $table->text('catatan')->nullable();
            $table->string('file_proposal')->nullable();
            $table->timestamps();
            $table->timestamp('approved_by_dosen_at')->nullable();
            $table->foreignId('approved_by_dosen')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_by_admin_at')->nullable();
            $table->foreignId('approved_by_admin')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('theses');
    }
};
