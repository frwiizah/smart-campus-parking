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
    Schema::create('parking_extensions', function (Blueprint $table) {
        $table->id();

        $table->foreignId('parking_session_id')
              ->constrained('parking_sessions')
              ->restrictOnDelete();

        $table->unsignedInteger('requested_minutes');

        $table->unsignedInteger('approved_minutes')
              ->default(0);

        $table->enum('status', [
            'PENDING',
            'APPROVED',
            'REJECTED'
        ])->default('PENDING');

        $table->dateTime('requested_at');

        $table->dateTime('reviewed_at')->nullable();

        $table->foreignId('reviewed_by')
              ->nullable()
              ->constrained('users')
              ->nullOnDelete();

        $table->text('remarks')->nullable();

        $table->timestamps();

        $table->index(['parking_session_id', 'status']);
    });
}

public function down(): void
{
    Schema::dropIfExists('parking_extensions');
}

};
