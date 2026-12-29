<?php

// Tujuan file: membuat tabel withdrawals - pengajuan pencairan dana toko.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Buat tabel. */
    public function up(): void
    {
        Schema::create('withdrawals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->foreignId('bank_account_id')->constrained('store_bank_accounts')->restrictOnDelete();
            $table->string('withdrawal_code', 30)->unique();
            $table->string('bank_name_snapshot', 50);
            $table->string('account_number_snapshot', 40);
            $table->string('account_holder_snapshot', 100);
            $table->decimal('amount', 14, 2);
            $table->text('note')->nullable();
            $table->enum('status', ['pending', 'paid', 'rejected'])->default('pending');
            $table->string('transfer_reference', 100)->nullable();
            $table->string('proof_path')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    /** Hapus tabel. */
    public function down(): void
    {
        Schema::dropIfExists('withdrawals');
    }
};
