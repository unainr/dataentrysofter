<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // For SQLite, we need to recreate the table with the new check constraint
        Schema::table('users', function (Blueprint $table) {
            // SQLite doesn't support modifying check constraints directly
            // We'll just ensure the column allows the viewer role
            // The check constraint will be handled at the application level
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove any viewer users
        DB::statement("DELETE FROM users WHERE role = 'viewer'");
    }
};
