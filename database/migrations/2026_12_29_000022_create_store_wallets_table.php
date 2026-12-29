<?php

// Tujuan file: membuat tabel store_wallets - saldo toko: tertahan, tersedia, dan ditahan untuk pencairan.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Buat tabel. */
    public function up(): void
    {
        Schema::create('store_wallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->unique()->constrained()->cascadeOnDelete();
            $table->decimal('available_balance', 14, 2)->default(0);
            $table->decimal('pending_balance', 14, 2)->default(0);
            $table->decimal('held_withdrawal', 14, 2)->default(0);
            $table->timestamps();
        });
    }

    /** Hapus tabel. */
    public function down(): void
    {
        Schema::dropIfExists('store_wallets');
    }
};
