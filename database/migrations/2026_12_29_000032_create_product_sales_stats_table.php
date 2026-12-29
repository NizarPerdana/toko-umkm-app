<?php

// Tujuan file: membuat tabel product_sales_stats - statistik penjualan produk, diisi Scheduler.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Buat tabel. */
    public function up(): void
    {
        Schema::create('product_sales_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->enum('period', ['monthly', 'alltime']);
            $table->unsignedInteger('total_sold')->default(0);
            $table->decimal('total_revenue', 16, 2)->default(0);
            $table->decimal('avg_rating', 3, 2)->default(0);
            $table->unsignedInteger('review_count')->default(0);
            $table->timestamps();

            $table->unique(['product_id', 'period']);
        });
    }

    /** Hapus tabel. */
    public function down(): void
    {
        Schema::dropIfExists('product_sales_stats');
    }
};
