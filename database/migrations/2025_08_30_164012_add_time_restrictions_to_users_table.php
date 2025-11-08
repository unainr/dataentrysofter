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
            $table->time('login_start_time')->nullable()->comment('Start time when user can login (Pakistan time)');
            $table->time('login_end_time')->nullable()->comment('End time when user can login (Pakistan time)');
            $table->boolean('time_restriction_enabled')->default(false)->comment('Whether time restrictions are enabled for this user');
            $table->string('timezone')->default('Asia/Karachi')->comment('User timezone for login restrictions');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['login_start_time', 'login_end_time', 'time_restriction_enabled', 'timezone']);
        });
    }
};
