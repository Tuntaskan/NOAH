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
        Schema::create('bw_paintings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('artist');
            $table->integer('year');
            $table->text('description')->nullable();
            $table->enum('status', ['Stored', 'Destroyed', 'Broken', 'Lost', 'Equipped'])->default('Stored');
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
        Schema::dropIfExists('bw_paintings');
    }
};
