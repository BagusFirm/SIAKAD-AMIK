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
        Schema::create('grade_weights', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('default'); // bisa per program/semester jika perlu
            $table->decimal('uas',5,2)->default(40); // percent
            $table->decimal('uts',5,2)->default(30);
            $table->decimal('tugas',5,2)->default(10);
            $table->decimal('absensi',5,2)->default(20);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grade_weights');
    }
};
