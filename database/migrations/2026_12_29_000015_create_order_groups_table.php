<?php

// Tujuan file: membuat tabel order_groups - satu kali checkout; dipecah menjadi beberapa pesanan per toko.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Buat tabel. */
    public function up(): void
    {
        Schema::create('order_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('group_code', 30)->unique();
            $table->foreignId('platform_voucher_id')->nullable()->constrained('vouchers')->nullOnDelete();
            $table->decimal('products_total', 14, 2);
            $table->decimal('shipping_total', 14, 2);
            $table->decimal('store_discount_total', 14, 2)->default(0);
            $table->decimal('platform_discount', 14, 2)->default(0);
            $table->decimal('grand_total', 14, 2);
            $table->timestamps();
        });
    }

    /** Hapus tabel. */
    public function down(): void
    {
        Schema::dropIfExists('order_groups');
    }
};
