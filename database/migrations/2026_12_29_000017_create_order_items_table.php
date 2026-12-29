<?php

// Tujuan file: membuat tabel order_items - rincian produk pesanan (harga dan nama dibekukan).

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Buat tabel. */
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->foreignId('variant_id')->nullable()->constrained('product_variants')->nullOnDelete();
            $table->string('product_name_snapshot', 200);
            $table->string('variant_name_snapshot', 100)->nullable();
            $table->string('sku_snapshot', 60)->nullable();
            $table->decimal('unit_price', 12, 2);
            $table->decimal('unit_cost_price', 12, 2)->nullable();
            $table->unsignedInteger('weight_gram');
            $table->unsignedInteger('quantity');
            $table->decimal('subtotal', 14, 2);
            $table->timestamps();
        });
    }

    /** Hapus tabel. */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
