<?php

// Tujuan file: membuat tabel payments - tagihan dan bukti transfer per checkout.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Buat tabel. */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_group_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('payment_method', 30)->default('bank_transfer');
            $table->decimal('amount', 14, 2);
            $table->string('sender_bank', 50)->nullable();
            $table->string('sender_account_name', 100)->nullable();
            $table->decimal('transferred_amount', 14, 2)->nullable();
            $table->timestamp('transferred_at')->nullable();
            $table->string('proof_path')->nullable();
            $table->enum('status', ['unpaid', 'pending', 'paid', 'expired', 'refunded'])->default('unpaid');
            $table->text('rejection_reason')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'expired_at']);
            $table->index(['created_at']);
        });
    }

    /** Hapus tabel. */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
