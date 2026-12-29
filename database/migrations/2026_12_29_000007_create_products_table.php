<?php

// Tujuan file: membuat tabel products - produk yang dijual toko.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Buat tabel. */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('name', 200);
            $table->string('slug', 220)->unique();
            $table->longText('description')->nullable();
            $table->enum('condition', ['baru', 'bekas'])->default('baru');
            $table->unsignedInteger('min_order')->default(1);
            $table->unsignedInteger('weight_gram');
            $table->decimal('base_price', 12, 2);
            $table->decimal('compare_price', 12, 2)->nullable();
            $table->decimal('cost_price', 12, 2)->nullable();
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('low_stock_threshold')->default(5);
            $table->boolean('has_variants')->default(false);
            $table->decimal('avg_rating', 3, 2)->default(0);
            $table->unsignedInteger('reviews_count')->default(0);
            $table->unsignedInteger('sold_count')->default(0);
            $table->enum('status', ['draft', 'active', 'archived', 'takedown'])->default('draft');
            $table->text('moderation_note')->nullable();
            $table->foreignId('moderated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('moderated_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'category_id']);
            $table->index(['store_id', 'status']);
            $table->index(['base_price']);
            $table->index(['sold_count']);
        });
    }

    /** Hapus tabel. */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
