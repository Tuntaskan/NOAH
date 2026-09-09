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
        Schema::create('characters', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('gender', ['Male', 'Female', 'Other', 'Unknown'])->default('Unknown');
            $table->integer('age')->nullable();
            $table->enum('status', ['Alive', 'Dead', 'Missing', 'Unknown'])->default('Alive');
            $table->string('birth_place');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->foreignId('threats_id')->constrained('threats')->cascadeOnUpdate()->restrictOnDelete();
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
        Schema::dropIfExists('characters');
    }
};
