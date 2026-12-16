
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE reminder_notifications
            MODIFY COLUMN type ENUM(
                'EXTENSION_WINDOW_OPEN',
                'EXPIRY_30_MINUTES',
                'EXPIRY_10_MINUTES',
                'SESSION_EXPIRED',
                'EXTENSION_APPROVED',
                'EXTENSION_REJECTED'
            ) NOT NULL
        ");

        Schema::table('reminder_notifications', function (Blueprint $table) {
            $table->index(['status', 'scheduled_at']);
        });
    }

    public function down(): void
    {
        Schema::table('reminder_notifications', function (Blueprint $table) {
            $table->dropIndex(['status', 'scheduled_at']);
        });

        DB::statement("
            ALTER TABLE reminder_notifications
            MODIFY COLUMN type ENUM(
                'EXPIRY_30_MINUTES',
                'EXPIRY_10_MINUTES',
                'SESSION_EXPIRED',
                'EXTENSION_APPROVED',
                'EXTENSION_REJECTED'
            ) NOT NULL
        ");
    }
};
