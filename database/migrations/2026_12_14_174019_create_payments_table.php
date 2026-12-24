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
    Schema::create('payments', function (Blueprint $table) {
        $table->id();

        $table->foreignId('compound_id')
              ->constrained('compounds')
              ->restrictOnDelete();

        $table->decimal('amount', 10, 2);

        $table->enum('payment_method', [
            'CASH',
            'ONLINE_BANKING',
            'CARD',
            'E_WALLET'
        ]);

        $table->string('transaction_reference', 100)
              ->nullable()
              ->unique();

        $table->enum('status', [
            'PENDING',
            'SUCCESSFUL',
            'FAILED',
            'REFUNDED'
        ])->default('PENDING');

        $table->dateTime('paid_at')->nullable();

        $table->timestamps();

        $table->index(['compound_id', 'status']);
    });
}

public function down(): void
{
    Schema::dropIfExists('payments');
}

};
