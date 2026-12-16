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
    Schema::create('reminder_notifications', function (Blueprint $table) {
        $table->id();

        $table->foreignId('parking_session_id')
              ->constrained('parking_sessions')
              ->restrictOnDelete();

        $table->foreignId('user_id')
              ->nullable()
              ->constrained('users')
              ->nullOnDelete();

        $table->enum('type', [
            'EXPIRY_30_MINUTES',
            'EXPIRY_10_MINUTES',
            'SESSION_EXPIRED',
            'EXTENSION_APPROVED',
            'EXTENSION_REJECTED'
        ]);

        $table->string('title', 150);

        $table->text('message');

        $table->enum('status', [
            'PENDING',
            'SENT',
            'FAILED'
        ])->default('PENDING');

        $table->dateTime('scheduled_at')->nullable();

        $table->dateTime('sent_at')->nullable();

        $table->timestamps();

        $table->index(['user_id', 'status']);
        $table->index(['parking_session_id', 'type']);
    });
}

public function down(): void
{
    Schema::dropIfExists('reminder_notifications');
}

};
