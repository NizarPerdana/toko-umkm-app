<?php

// Tujuan file: kategori global induk dan subkategori.

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /** Buat kategori dua tingkat. */
    public function run(): void
    {
        $tree = [
            'Pakaian & Fashion' => ['Batik & Sasirangan', 'Kaos & Kemeja'],
            'Makanan & Minuman' => ['Camilan', 'Kopi & Teh'],
            'Kerajinan Tangan' => ['Anyaman', 'Aksesori'],
            'Kecantikan & Perawatan' => ['Sabun & Lulur'],
            'Rumah & Taman' => ['Tanaman Hias', 'Dekorasi'],
        ];
        $order = 0;
        foreach ($tree as $parent => $children) {
            $root = Category::create(['name' => $parent, 'slug' => Str::slug(str_replace('&', '', $parent)), 'sort_order' => ++$order]);
            foreach ($children as $child) {
                $root->children()->create(['name' => $child, 'slug' => Str::slug(str_replace('&', '', $child)), 'sort_order' => ++$order]);
            }
        }
    }
}
