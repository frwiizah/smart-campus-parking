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
    Schema::create('parking_sessions', function (Blueprint $table) {
        $table->id();

        $table->foreignId('user_id')
              ->nullable()
              ->constrained('users')
              ->nullOnDelete();

        $table->foreignId('parking_lot_id')
              ->constrained('parking_lots')
              ->restrictOnDelete();

        $table->dateTime('check_in_at');

        $table->dateTime('expires_at');

        $table->dateTime('check_out_at')->nullable();

        $table->enum('status', [
            'ACTIVE',
            'COMPLETED',
            'EXPIRED',
            'CANCELLED'
        ])->default('ACTIVE');

        $table->unsignedInteger('total_extension_minutes')
              ->default(0);

        $table->timestamps();

        $table->index(['user_id', 'check_in_at']);

        $table->index(['parking_lot_id', 'check_out_at']);

        $table->index(['expires_at', 'status']);
    });
}

public function down(): void
{
    Schema::dropIfExists('parking_sessions');
}

};
