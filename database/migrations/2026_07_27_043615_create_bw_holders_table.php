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
        Schema::create('bw_holders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('character_id')->constrained('characters')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('bw_painting_id')->constrained('bw_paintings')->cascadeOnUpdate()->restrictOnDelete();
            $table->text('description')->nullable();
            $table->date('obtained_date')->nullable();
            $table->date('lost_date')->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('updated_by')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('accesses_id')->constrained('accesses')->cascadeOnUpdate()->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bw_holders');
    }
};
