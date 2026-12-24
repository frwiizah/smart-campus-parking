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
    Schema::create('compounds', function (Blueprint $table) {
        $table->id();

        $table->foreignId('parking_session_id')
              ->constrained('parking_sessions')
              ->restrictOnDelete();

        $table->foreignId('compound_rate_id')
              ->nullable()
              ->constrained('compound_rates')
              ->nullOnDelete();

        $table->decimal('initial_fee', 10, 2);

        $table->decimal('additional_fee', 10, 2)
              ->default(0);

        $table->decimal('total_amount', 10, 2);

        $table->text('reason')->nullable();

        $table->enum('status', [
            'PENDING',
            'ISSUED',
            'PAID',
            'DISPUTED',
            'CANCELLED'
        ])->default('PENDING');

        $table->dateTime('issued_at')->nullable();

        $table->timestamps();

        $table->index(['parking_session_id', 'status']);
    });
}

public function down(): void
{
    Schema::dropIfExists('compounds');
}

};
