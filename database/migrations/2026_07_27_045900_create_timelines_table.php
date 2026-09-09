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
        Schema::create('timelines', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('event_date')->nullable();
            $table->string('location')->nullable();
            $table->enum('importance', ['Minor', 'Major', 'Critical', 'Disaster'])->default('Minor');
            $table->text('description')->nullable();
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
        Schema::dropIfExists('timelines');
    }
};
