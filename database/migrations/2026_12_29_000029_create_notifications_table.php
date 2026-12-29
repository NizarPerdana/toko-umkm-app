<?php

// Tujuan file: membuat tabel notifications - notifikasi dalam aplikasi (format bawaan Laravel).

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Buat tabel. */
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->json('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    /** Hapus tabel. */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
