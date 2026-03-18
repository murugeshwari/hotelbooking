<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('discounts', function (Blueprint $table) {
            $table->id();

            $table->enum('type', ['long_stay', 'last_minute']);

            $table->decimal('value', 5, 2); // percentage (e.g., 10.00 = 10%)

            // for long stay
            $table->unsignedInteger('min_days')->nullable();

            // for last minute
            $table->unsignedInteger('days_before_checkin')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discounts');
    }
};