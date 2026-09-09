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
        Schema::create('ships', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('captain')->constrained('characters')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('vice_captain')->constrained('characters')->cascadeOnUpdate()->restrictOnDelete();
            $table->dateTime('made_at');
            $table->string('location');
            $table->enum('status', ['Active', 'Inactive', 'Destroyed', 'Lost', 'Submerged', 'Under Repair'])->default('Active');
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
        Schema::dropIfExists('ships');
    }
};
