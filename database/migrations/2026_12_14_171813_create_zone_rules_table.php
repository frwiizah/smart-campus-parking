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
    Schema::create('zone_rules', function (Blueprint $table) {
        $table->id();

        $table->foreignId('parking_zone_id')
              ->constrained('parking_zones')
              ->restrictOnDelete();

        $table->string('allowed_role', 20);

        $table->unsignedInteger('max_duration_minutes');

        $table->unsignedInteger('grace_period_minutes')
              ->default(10);

        $table->unsignedInteger('max_extension_minutes')
              ->default(0);

        $table->boolean('is_active')->default(true);

        $table->timestamps();

        $table->unique(
            ['parking_zone_id', 'allowed_role'],
            'zone_rules_zone_role_unique'
        );
    });
}

public function down(): void
{
    Schema::dropIfExists('zone_rules');
}

};
