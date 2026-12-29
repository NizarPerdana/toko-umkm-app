<?php

// Tujuan file: membuat tabel carts - keranjang belanja (satu per pengguna).

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Buat tabel. */
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /** Hapus tabel. */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
