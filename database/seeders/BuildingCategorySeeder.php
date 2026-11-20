<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;

class BuildingCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['Semen & Mortar', 'Semen, mortar instan, dan bahan perekat bangunan.'],
            ['Pasir, Batu & Agregat', 'Pasir, batu split, kerikil, dan material pondasi.'],
            ['Besi & Baja', 'Besi beton, kawat, hollow, dan rangka baja ringan.'],
            ['Atap & Plafon', 'Genteng, spandek, asbes, gypsum, dan perlengkapan plafon.'],
            ['Dinding & Lantai', 'Bata, batako, keramik, granit, dan nat.'],
            ['Cat & Pelapis', 'Cat interior-eksterior, kuas, rol, thinner, dan pelapis.'],
            ['Pipa & Sanitasi', 'Pipa PVC, fitting, kran, shower, dan perlengkapan kamar mandi.'],
            ['Listrik & Penerangan', 'Kabel, sakelar, stop kontak, lampu, dan aksesorinya.'],
            ['Perkakas & Alat Kerja', 'Palu, gergaji, bor, meteran, dan alat pertukangan.'],
        ];

        foreach ($categories as [$name, $description]) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'description' => $description, 'is_active' => true],
            );
        }
    }
}
