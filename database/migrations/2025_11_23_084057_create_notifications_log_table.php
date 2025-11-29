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
        Schema::create('notifications_log', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->text('title')->nullable();
            $table->text('body')->nullable();
            $table->json('recipients')->nullable(); // array of user_ids or emails
            $table->enum('channel', ['in_app','email','filament'])->default('in_app');
            $table->enum('status', ['pending','sent','failed'])->default('pending');
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications_log');
    }
};
