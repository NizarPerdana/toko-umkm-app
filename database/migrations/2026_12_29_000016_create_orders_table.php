<?php

// Tujuan file: membuat tabel orders - pesanan per toko beserta snapshot transaksi.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Buat tabel. */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('store_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('invoice_no', 40)->unique();
            $table->string('store_name_snapshot', 100);
            $table->string('recipient_name', 100);
            $table->string('recipient_phone', 20);
            $table->text('shipping_address_snapshot');
            $table->string('destination_city', 100);
            $table->string('shipping_service', 50);
            $table->string('courier_name', 50)->nullable();
            $table->string('tracking_number', 60)->nullable();
            $table->unsignedInteger('total_weight_gram');
            $table->decimal('shipping_cost', 12, 2);
            $table->foreignId('store_voucher_id')->nullable()->constrained('vouchers')->nullOnDelete();
            $table->decimal('products_subtotal', 14, 2);
            $table->decimal('store_discount', 14, 2)->default(0);
            $table->decimal('commission_rate', 5, 2)->default(0);
            $table->decimal('commission_amount', 14, 2)->default(0);
            $table->decimal('total_amount', 14, 2);
            $table->decimal('seller_net_amount', 14, 2);
            $table->text('buyer_note')->nullable();
            $table->enum('status', ['menunggu_pembayaran', 'menunggu_verifikasi', 'diproses', 'dikemas', 'dikirim', 'selesai', 'dibatalkan', 'komplain', 'dikembalikan'])->default('menunggu_pembayaran');
            $table->string('cancelled_by', 20)->nullable();
            $table->text('cancel_reason')->nullable();
            $table->boolean('is_auto_completed')->default(false);
            $table->timestamp('packed_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('auto_complete_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['store_id', 'status', 'created_at']);
            $table->index(['user_id', 'status']);
            $table->index(['status', 'auto_complete_at']);
            $table->index(['status', 'created_at']);
            $table->index(['created_at']);
        });
    }

    /** Hapus tabel. */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
