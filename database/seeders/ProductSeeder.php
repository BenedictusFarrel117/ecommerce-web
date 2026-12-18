<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 15; $i++) {
            Product::create([
                'image' => 'https://placehold.co/400x480/f5ebd6/4d0400?text=Parfum+' . $i,
                'description' => "Parfum Warner & Spencer Varian #$i dengan aroma elegan yang tahan lama hingga 12 jam. Cocok dipakai untuk aktivitas harian maupun acara formal. Diformulasikan dari bahan pilihan dengan sentuhan woody, floral, dan sedikit fresh citrus.",
                'price' => 150000 + ($i * 25000),
                'stock' => 10 + $i,
            ]);
        }
    }
}