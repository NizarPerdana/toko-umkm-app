<?php

// Tujuan file: membuat tabel shipping_rates - tarif ongkir lokal per rute dan layanan.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Buat tabel. */
    public function up(): void
    {
        Schema::create('shipping_rates', function (Blueprint $table) {
            $table->id();
            $table->string('origin_city', 100);
            $table->string('destination_city', 100);
            $table->string('service_name', 50);
            $table->decimal('rate_per_kg', 12, 2);
            $table->string('etd_days', 20);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['origin_city', 'destination_city', 'service_name']);
        });
    }

    /** Hapus tabel. */
    public function down(): void
    {
        Schema::dropIfExists('shipping_rates');
    }
};
