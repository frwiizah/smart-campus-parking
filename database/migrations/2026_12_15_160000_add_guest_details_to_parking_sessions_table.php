
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('parking_sessions', function (Blueprint $table) {

            $table->string('guest_name')->nullable();

            $table->string('guest_phone', 20)->nullable();

            $table->string('guest_ic_last4', 4)->nullable();

            $table->uuid('guest_token')->nullable();

            $table->index('guest_token');
        });
    }

    public function down(): void
    {
        Schema::table('parking_sessions', function (Blueprint $table) {

            $table->dropIndex(['guest_token']);

            $table->dropColumn([
                'guest_name',
                'guest_phone',
                'guest_ic_last4',
                'guest_token',
            ]);
        });
    }
};
