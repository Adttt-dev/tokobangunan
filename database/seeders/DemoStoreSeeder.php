<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\StoreContact;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoStoreSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            'Semen & Material' => [
                ['Semen Portland 50 Kg', 68000, 80, 'sak'],
                ['Semen Tiga Roda 50 Kg', 71000, 65, 'sak'],
                ['Pasir Bangunan', 250000, 30, 'm³'],
                ['Batu Bata Merah', 850, 3000, 'pcs'],
                ['Batu Split 1/2', 285000, 25, 'm³'],
                ['Kerikil Cor', 275000, 22, 'm³'],
            ],
            'Besi & Baja' => [
                ['Besi Beton 10 mm', 72000, 120, 'batang'],
                ['Besi Beton 8 mm', 48500, 150, 'batang'],
                ['Besi Hollow Galvanis 4x4', 91000, 48, 'batang'],
                ['Kawat Bendrat 1 Kg', 24500, 75, 'roll'],
            ],
            'Cat & Finishing' => [
                ['Cat Tembok Putih 5 Kg', 142000, 40, 'kaleng'],
                ['Cat Tembok Eksterior 5 Kg', 195000, 28, 'kaleng'],
                ['Cat Kayu Cokelat 1 Kg', 68000, 35, 'kaleng'],
                ['Kuas Cat 4 Inch', 18500, 90, 'pcs'],
            ],
            'Perkakas' => [
                ['Palu Baja 16 Oz', 78000, 35, 'pcs'],
                ['Meteran 5 Meter', 39500, 60, 'pcs'],
                ['Sekop Pasir', 89000, 32, 'pcs'],
                ['Cangkul Baja', 76000, 26, 'pcs'],
            ],
            'Pipa & Sanitasi' => [
                ['Pipa PVC 3 Inch 4 Meter', 112000, 18, 'batang'],
                ['Pipa PVC 1/2 Inch 4 Meter', 28500, 55, 'batang'],
            ],
        ];

        foreach ($items as $categoryName => $products) {
            $category = Category::firstOrCreate(['slug' => Str::slug($categoryName)], ['name' => $categoryName, 'is_active' => true]);
            foreach ($products as [$name, $price, $stock, $unit]) {
                Product::updateOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'category_id' => $category->id, 'price' => $price, 'stock' => $stock, 'unit' => $unit, 'is_active' => true, 'description' => 'Produk kebutuhan bangunan pilihan Usaha Bersama 2.']);
            }
        }

        StoreContact::firstOrCreate([], ['whatsapp' => '081234567890', 'phone' => '081234567890', 'email' => 'info@usahabersama2.test', 'address' => 'Jl. Pembangunan No. 2, Palembang']);
    }
}
