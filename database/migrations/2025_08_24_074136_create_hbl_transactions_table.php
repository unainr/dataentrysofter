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
        Schema::create('hbl_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('rider_id');
            $table->string('rider_name')->nullable();
            $table->string('city')->nullable();
            $table->decimal('current_amount', 10, 2)->default(0);
            $table->decimal('deducted_amount', 10, 2);
            $table->decimal('remaining_amount', 10, 2)->default(0);
            $table->string('transaction_id')->unique();
            $table->enum('transaction_status', ['pending', 'success', 'failed'])->default('pending');
            $table->json('inquiry_response')->nullable();
            $table->json('payment_response')->nullable();
            $table->timestamps();
            
            $table->index('rider_id');
            $table->index('transaction_id');
            $table->index('transaction_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hbl_transactions');
    }
};