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
    Schema::create('lot_status_logs', function (Blueprint $table) {
        $table->id();

        $table->foreignId('parking_lot_id')
              ->constrained('parking_lots')
              ->restrictOnDelete();

        $table->foreignId('changed_by')
              ->nullable()
              ->constrained('users')
              ->nullOnDelete();

        $table->enum('old_status', [
            'AVAILABLE',
            'OCCUPIED',
            'PENDING_CLEAR',
            'OUT_OF_SERVICE'
        ]);

        $table->enum('new_status', [
            'AVAILABLE',
            'OCCUPIED',
            'PENDING_CLEAR',
            'OUT_OF_SERVICE'
        ]);

        $table->text('remarks')->nullable();

        $table->dateTime('changed_at');

        $table->timestamps();

        $table->index(['parking_lot_id', 'changed_at']);
    });
}

public function down(): void
{
    Schema::dropIfExists('lot_status_logs');
}

};
