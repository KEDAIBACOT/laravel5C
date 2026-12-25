<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Disimpan per transaksi supaya perubahan tarif tidak mengubah transaksi lama.
            $table->decimal('commission', 12, 2)->default(0)->after('final_price');
        });

        Schema::create('bank_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('bank_name', 50);
            $table->string('account_number', 30);
            $table->string('account_holder', 100);
            $table->timestamps();
        });

        Schema::create('payouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->restrictOnDelete();
            $table->decimal('amount', 12, 2);
            $table->string('bank_name', 50);
            $table->string('account_number', 30);
            $table->string('account_holder', 100);
            $table->enum('status', ['requested', 'transferred', 'declined'])->default('requested')->index();
            $table->string('note')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payouts');
        Schema::dropIfExists('bank_accounts');
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('commission');
        });
    }
};
