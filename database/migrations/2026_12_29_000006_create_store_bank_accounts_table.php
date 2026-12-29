<?php

// Tujuan file: membuat tabel store_bank_accounts - rekening bank tujuan pencairan dana toko.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Buat tabel. */
    public function up(): void
    {
        Schema::create('store_bank_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->string('bank_name', 50);
            $table->string('account_number', 40);
            $table->string('account_holder_name', 100);
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /** Hapus tabel. */
    public function down(): void
    {
        Schema::dropIfExists('store_bank_accounts');
    }
};
