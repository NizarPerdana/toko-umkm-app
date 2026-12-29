<?php

// Tujuan file: membuat tabel store_performance_stats - statistik performa toko, diisi Scheduler.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Buat tabel. */
    public function up(): void
    {
        Schema::create('store_performance_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->enum('period', ['monthly', 'alltime']);
            $table->unsignedInteger('total_orders')->default(0);
            $table->decimal('total_revenue', 16, 2)->default(0);
            $table->decimal('completion_rate', 5, 2)->default(0);
            $table->decimal('avg_rating', 3, 2)->default(0);
            $table->timestamps();

            $table->unique(['store_id', 'period']);
        });
    }

    /** Hapus tabel. */
    public function down(): void
    {
        Schema::dropIfExists('store_performance_stats');
    }
};
