<?php

// Tujuan file: 50 produk UMKM beserta varian, gambar, dan stok awal.

namespace Database\Seeders;

use App\Enums\ProductStatus;
use App\Enums\StockMovementType;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Services\InventoryService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /** Buat katalog; stok awal dicatat lewat InventoryService agar buku besar stok lengkap. */
    public function run(InventoryService $inventory): void
    {
        $categories = Category::pluck('id', 'slug');
        $catalog = [ // nama, harga, kategori, gambar, berat (gram), varian
            'sasirangan-banua' => [
                ['Kain Sasirangan Motif Gigi Haruan', 185000, 'batik-sasirangan', 'batik', 350, ''],
                ['Kemeja Sasirangan Pria Lengan Pendek', 235000, 'batik-sasirangan', 'batik', 350, 'S,M,L,XL'],
                ['Tunik Sasirangan Bayam Raja', 245000, 'batik-sasirangan', 'batik', 350, 'M,L,XL'],
                ['Kain Sasirangan Naga Balimbur', 210000, 'batik-sasirangan', 'batik', 350, ''],
                ['Outer Sasirangan Warna Alam', 275000, 'batik-sasirangan', 'batik', 350, ''],
                ['Syal Sasirangan Katun', 65000, 'batik-sasirangan', 'batik', 350, ''],
                ['Kaos Lukis Jukung', 95000, 'kaos-kemeja', 'kaos', 250, 'S,M,L,XL'],
                ['Kaos Pasar Terapung', 89000, 'kaos-kemeja', 'kaos', 250, 'M,L,XL'],
                ['Masker Kain Sasirangan Isi 3', 30000, 'aksesori', 'batik', 350, ''],
                ['Tas Selempang Sasirangan', 120000, 'aksesori', 'kerajinan', 450, ''],
            ],
            'dapur-acil-noor' => [
                ['Amplang Ikan Pipih 200gr', 32000, 'camilan', 'camilan', 300, ''],
                ['Keripik Singkong Balado 250gr', 18500, 'camilan', 'camilan', 300, ''],
                ['Rimpi Pisang Manis 250gr', 25000, 'camilan', 'camilan', 300, ''],
                ['Dodol Kandangan Original 500gr', 40000, 'camilan', 'camilan', 300, ''],
                ['Kacang Jaruk Khas Banjar 250gr', 22000, 'camilan', 'camilan', 300, ''],
                ['Kerupuk Haruan Mentah 500gr', 48000, 'camilan', 'camilan', 300, ''],
                ['Sambal Acan Botol 150ml', 27500, 'camilan', 'camilan', 300, 'Sedang,Pedas'],
                ['Abon Haruan 100gr', 45000, 'camilan', 'camilan', 300, ''],
                ['Kue Semprong Wijen 300gr', 28000, 'camilan', 'camilan', 300, ''],
                ['Paket Oleh-oleh Banjar', 125000, 'camilan', 'camilan', 300, ''],
            ],
            'anyaman-purun' => [
                ['Tas Purun Bordir Bunga', 85000, 'anyaman', 'kerajinan', 450, ''],
                ['Tikar Purun Ukuran 1x2 m', 110000, 'anyaman', 'kerajinan', 450, ''],
                ['Topi Purun Pantai', 45000, 'anyaman', 'kerajinan', 450, ''],
                ['Keranjang Rotan Serbaguna', 98000, 'anyaman', 'kerajinan', 450, 'Kecil,Besar'],
                ['Dompet Purun Mini', 35000, 'anyaman', 'kerajinan', 450, ''],
                ['Tatakan Gelas Rotan Isi 6', 42000, 'dekorasi', 'kerajinan', 450, ''],
                ['Kap Lampu Rotan', 165000, 'dekorasi', 'kerajinan', 450, ''],
                ['Gelang Batu Martapura', 55000, 'aksesori', 'kerajinan', 450, ''],
                ['Kotak Tisu Anyaman', 58000, 'dekorasi', 'kerajinan', 450, ''],
                ['Tas Belanja Purun Polos', 50000, 'anyaman', 'kerajinan', 450, ''],
            ],
            'kopi-tepian' => [
                ['Kopi Robusta Dampit', 72000, 'kopi-teh', 'minuman', 300, '250 gr,500 gr'],
                ['Kopi Arabika Gayo', 98000, 'kopi-teh', 'minuman', 300, '250 gr,500 gr'],
                ['Kopi Bajawa Medium Roast 200gr', 68000, 'kopi-teh', 'minuman', 300, ''],
                ['Drip Bag Kopi Isi 7', 49000, 'kopi-teh', 'minuman', 300, ''],
                ['Teh Melati Celup Isi 25', 21000, 'kopi-teh', 'minuman', 300, ''],
                ['Teh Bunga Telang 50gr', 28000, 'kopi-teh', 'minuman', 300, ''],
                ['Wedang Uwuh Isi 10', 35000, 'kopi-teh', 'minuman', 300, ''],
                ['Gula Aren Bubuk 500gr', 38000, 'camilan', 'minuman', 300, ''],
                ['Cokelat Bubuk Lokal 250gr', 52000, 'kopi-teh', 'minuman', 300, ''],
                ['Paket Kopi Nusantara', 155000, 'kopi-teh', 'minuman', 300, ''],
            ],
            'rumah-hijau' => [
                ['Monstera Deliciosa Pot 15cm', 85000, 'tanaman-hias', 'rumah', 900, ''],
                ['Kaktus Mini Isi 3', 45000, 'tanaman-hias', 'rumah', 900, ''],
                ['Sansevieria Laurentii', 60000, 'tanaman-hias', 'rumah', 900, ''],
                ['Pot Tanah Liat Lukis', 38000, 'dekorasi', 'rumah', 900, 'Kecil,Sedang,Besar'],
                ['Media Tanam Siap Pakai 5kg', 25000, 'tanaman-hias', 'rumah', 900, ''],
                ['Sabun Batang Kopi Alami', 23000, 'sabun-lulur', 'kecantikan', 250, ''],
                ['Lulur Rempah Tradisional 200gr', 42000, 'sabun-lulur', 'kecantikan', 250, ''],
                ['Sabun Cair Serai 250ml', 36000, 'sabun-lulur', 'kecantikan', 250, ''],
                ['Lilin Aromaterapi Melati', 55000, 'dekorasi', 'kecantikan', 250, ''],
                ['Rak Tanaman Kayu 3 Susun', 245000, 'dekorasi', 'rumah', 900, ''],
            ],
        ];

        foreach ($catalog as $slug => $products) {
            $store = Store::firstWhere('slug', $slug);
            Carbon::setTestNow($store->verified_at->copy()->addHours(3));

            foreach ($products as $i => [$name, $price, $category, $image, $weight, $variants]) {
                $product = $store->products()->create([
                    'category_id' => $categories[$category], 'name' => $name, 'slug' => Str::slug($name), 'base_price' => $price, 'cost_price' => round($price * 0.62, -2),
                    'compare_price' => $i % 4 === 0 ? round($price * 1.2, -3) : null, 'weight_gram' => $weight, 'low_stock_threshold' => 8, 'status' => ProductStatus::ACTIVE,
                    'description' => "{$name} dari {$store->name}, {$store->city}.\n\nDibuat oleh pelaku UMKM lokal dan diperiksa sebelum dikirim. Tanyakan ketersediaan untuk pembelian jumlah besar.",
                ]);
                $product->images()->create(['image_path' => "images/products/{$image}.svg", 'is_primary' => true]);

                $names = array_filter(explode(',', $variants));
                foreach ($names as $n => $variant) {
                    $variantPrice = in_array($variant, ['S', 'M', 'L', 'XL', 'Sedang', 'Pedas'], true) && $category !== 'dekorasi' ? $price : $price * (1 + $n * 0.6);
                    $item = $product->variants()->create([
                        'name' => $variant, 'sku' => Str::upper(Str::substr($store->slug, 0, 3).'-'.$product->id.'-'.Str::slug($variant)), 'price' => round($variantPrice, -2),
                        'cost_price' => round($variantPrice * 0.62, -2), 'weight_gram' => $weight, 'low_stock_threshold' => 5,
                    ]);
                    $inventory->adjustManual($store->owner, $item, StockMovementType::IN, mt_rand(45, 90), 'Stok awal');
                }
                if (! $names) {
                    $inventory->adjustManual($store->owner, $product, StockMovementType::IN, mt_rand(70, 160), 'Stok awal');
                }
            }
        }
        Carbon::setTestNow();
    }
}
