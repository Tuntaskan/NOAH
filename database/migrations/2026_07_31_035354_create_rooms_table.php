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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ship_id')->constrained('ships')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('name');
            $table->string('location');
            $table->string('facility');
            $table->enum('status', ['Open', 'Close', 'Repair', 'Reserved', 'Replaced', 'Available', 'Permanently Closed'])->default('Open');
            $table->enum('reservation', ['Reserved', 'Available', 'Cannot Be Reserved'])->default('Reserved');
            $table->string('image');
            $table->text('description');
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
        Schema::dropIfExists('rooms');
    }
};
