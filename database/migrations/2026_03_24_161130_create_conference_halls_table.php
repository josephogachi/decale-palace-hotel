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
    Schema::create('conference_halls', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('image_url');
        $table->integer('capacity');
       $table->text('description')->nullable();
        $table->json('features')->nullable(); // This stores our bullet points
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conference_halls');
    }
};
