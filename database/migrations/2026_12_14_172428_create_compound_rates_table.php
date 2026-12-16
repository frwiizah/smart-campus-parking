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
    Schema::create('compound_rates', function (Blueprint $table) {
        $table->id();

        $table->string('name', 100);

        $table->decimal('initial_fee', 10, 2);

        $table->decimal('additional_hourly_fee', 10, 2)
              ->default(0);

        $table->unsignedInteger('grace_period_minutes')
              ->default(10);

        $table->boolean('is_active')->default(true);

        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('compound_rates');
}


};
