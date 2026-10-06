<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_xx_xx_create_room_units_table.php
public function up()
{
    Schema::create('room_units', function (Blueprint $table) {
        $table->id();
        // Links to your existing 'rooms' table (which acts as the Category)
        $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
        $table->string('room_number'); // e.g., "201"
        $table->enum('status', ['available', 'maintenance', 'out_of_order'])->default('available');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_units');
    }
};
