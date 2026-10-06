<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $blueprint) {
            // Adding the missing column as a nullable integer
            $blueprint->integer('previous_price_per_night')->nullable()->after('price_per_night');
        });
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $blueprint) {
            $blueprint->dropColumn('previous_price_per_night');
        });
    }
};