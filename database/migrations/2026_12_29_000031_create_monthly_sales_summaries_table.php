<?php

// Tujuan file: membuat tabel monthly_sales_summaries - ringkasan penjualan bulanan per toko, diisi Scheduler.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Buat tabel. */
    public function up(): void
    {
        Schema::create('monthly_sales_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('year');
            $table->unsignedTinyInteger('month');
            $table->unsignedInteger('total_orders')->default(0);
            $table->decimal('total_revenue', 16, 2)->default(0);
            $table->decimal('total_commission', 16, 2)->default(0);
            $table->decimal('avg_order_value', 14, 2)->default(0);
            $table->timestamps();

            $table->unique(['store_id', 'year', 'month']);
        });
    }

    /** Hapus tabel. */
    public function down(): void
    {
        Schema::dropIfExists('monthly_sales_summaries');
    }
};
