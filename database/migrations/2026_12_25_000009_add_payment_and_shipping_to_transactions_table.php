<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('shipping_address', 500)->nullable();
            $table->string('payment_proof')->nullable();
            $table->timestamp('proof_uploaded_at')->nullable();
            $table->string('payment_note')->nullable();
            $table->string('courier', 50)->nullable();
            $table->string('tracking_number', 60)->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('received_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['shipping_address', 'payment_proof', 'proof_uploaded_at', 'payment_note', 'courier', 'tracking_number', 'shipped_at', 'received_at']);
        });
    }
};
