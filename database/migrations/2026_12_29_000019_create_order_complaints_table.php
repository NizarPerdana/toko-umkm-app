<?php

// Tujuan file: membuat tabel order_complaints - komplain/retur dan keputusan sengketa.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Buat tabel. */
    public function up(): void
    {
        Schema::create('order_complaints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('reason', 100);
            $table->text('description');
            $table->string('evidence_path')->nullable();
            $table->text('seller_response')->nullable();
            $table->string('seller_evidence_path')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->enum('status', ['open', 'waiting_admin', 'resolved_refund', 'resolved_release'])->default('open');
            $table->text('admin_decision')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['status']);
        });
    }

    /** Hapus tabel. */
    public function down(): void
    {
        Schema::dropIfExists('order_complaints');
    }
};
