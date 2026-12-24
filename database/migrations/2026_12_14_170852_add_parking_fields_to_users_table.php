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
    Schema::table('users', function (Blueprint $table) {
        $table->string('role', 20)->default('student');
        $table->string('phone', 20)->nullable();
        $table->string('ic_last4', 4)->nullable();
        $table->boolean('is_active')->default(true);
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn([
            'role',
            'phone',
            'ic_last4',
            'is_active'
        ]);
    });
}

};
