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
    Schema::create('parking_lots', function (Blueprint $table) {
        $table->id();

        $table->foreignId('parking_zone_id')
              ->constrained('parking_zones')
              ->cascadeOnDelete();

        $table->string('lot_number', 20);
        
        $table->enum('status', [
            'AVAILABLE',
            'OCCUPIED',
            'PENDING_CLEAR',
            'OUT_OF_SERVICE'
        ])->default('AVAILABLE');

        $table->boolean('is_reserved')->default(false);

        $table->string('reserved_for_role', 20)->nullable();

        $table->timestamps();

        $table->unique(['parking_zone_id', 'lot_number']);
    });
}

public function down(): void
{
    Schema::dropIfExists('parking_lots');
}

};
