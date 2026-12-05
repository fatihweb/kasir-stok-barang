<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['nama' => 'Beras Premium 5kg', 'sku' => 'BRS-001', 'kategori' => 'Sembako', 'satuan' => 'karung', 'harga_jual' => 65000, 'harga_modal' => 58000, 'stok' => 20, 'stok_minimum' => 5],
            ['nama' => 'Mie Instan Goreng', 'sku' => 'MIE-001', 'kategori' => 'Makanan', 'satuan' => 'pcs', 'harga_jual' => 3500, 'harga_modal' => 2800, 'stok' => 48, 'stok_minimum' => 12],
            ['nama' => 'Gula Pasir 1kg', 'sku' => 'GUL-001', 'kategori' => 'Sembako', 'satuan' => 'kg', 'harga_jual' => 18000, 'harga_modal' => 15500, 'stok' => 15, 'stok_minimum' => 5],
            ['nama' => 'Minyak Goreng 2L', 'sku' => 'MYK-001', 'kategori' => 'Sembako', 'satuan' => 'botol', 'harga_jual' => 42000, 'harga_modal' => 37000, 'stok' => 12, 'stok_minimum' => 4],
            ['nama' => 'Kopi Bubuk 250g', 'sku' => 'KPI-001', 'kategori' => 'Minuman', 'satuan' => 'pcs', 'harga_jual' => 28000, 'harga_modal' => 22000, 'stok' => 10, 'stok_minimum' => 3],
            ['nama' => 'Teh Celup isi 25', 'sku' => 'TEH-001', 'kategori' => 'Minuman', 'satuan' => 'kotak', 'harga_jual' => 12000, 'harga_modal' => 9500, 'stok' => 25, 'stok_minimum' => 5],
            ['nama' => 'Telur Ayam 1kg', 'sku' => 'TLR-001', 'kategori' => 'Sembako', 'satuan' => 'kg', 'harga_jual' => 28000, 'harga_modal' => 24000, 'stok' => 4, 'stok_minimum' => 5],
            ['nama' => 'Sabun Mandi', 'sku' => 'SBN-001', 'kategori' => 'Perawatan', 'satuan' => 'pcs', 'harga_jual' => 5000, 'harga_modal' => 3800, 'stok' => 30, 'stok_minimum' => 10],
        ];

        foreach ($products as $data) {
            Product::create($data);
        }
    }
}
