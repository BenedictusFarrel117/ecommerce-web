<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed initial catalog products using local img/1.png..18.png assets when empty.
     */
    public function run(): void
    {
        if (Product::query()->exists()) {
            return;
        }

        $items = [
            ['1.png', 'Velvet Noir Eau de Parfum', 'Aroma woody floral yang hangat dengan sentuhan bergamot, mawar hitam, dan ambergris untuk acara malam yang elegan.', 450000, 15],
            ['2.png', 'Crimson Oud Reserve', 'Perpaduan eksklusif oud Kalimantan, saffron, dan vanilla madagaskar yang tahan hingga 12 jam.', 590000, 12],
            ['3.png', 'Ivory Cedar Mist', 'Kesegaran citrus neroli berpadu dengan white cedar dan musk lembut untuk pemakaian harian.', 380000, 20],
            ['4.png', 'Midnight Rose Intense', 'Aroma manis elegan dari damask rose, pink pepper, dan sandalwood yang memikat.', 520000, 14],
            ['5.png', 'Ambergris Gold Edition', 'Komposisi mewah amber hangat, patchouli, dan tonka bean dengan karakter klasik.', 650000, 10],
            ['6.png', 'Santal Royale Extrait', 'Kayu cendana lembut dipadukan dengan kapulaga dan iris untuk kesan tenang dan berwibawa.', 540000, 16],
            ['7.png', 'Bergamot Soleil', 'Kesegaran jeruk bergamot Italia, green tea, dan vetiver untuk aktivitas siang hari.', 360000, 22],
            ['8.png', 'Oud Saffron Mystique', 'Aroma rempah saffron, kulit lembut, dan kayu gaharu yang kaya serta berkarakter.', 620000, 11],
            ['9.png', 'Jasmine Silk Elixir', 'Kelembutan melati putih berpadu dengan pear segar dan white musk yang menenangkan.', 410000, 18],
            ['10.png', 'Tobacco Vanilla Heritage', 'Nuansa klasik daun tembakau hangat, cocoa, dan vanilla bean yang tahan lama.', 580000, 13],
            ['11.png', 'Marine Breeze Cologne', 'Aroma laut segar dengan sentuhan lemon zest, rosemary, dan driftwood.', 340000, 25],
            ['12.png', 'Black Orchid Velvet', 'Anggrek hitam eksotis, truffle halus, dan dark patchouli yang misterius.', 610000, 9],
            ['13.png', 'Citrus Neroli Blanc', 'Bunga jeruk neroli, petitgrain, dan cedarwood yang bersih serta menyegarkan.', 395000, 19],
            ['14.png', 'Spiced Leather Reserve', 'Aroma kulit premium, lada hitam, dan labdanum untuk karakter tegas dan maskulin.', 575000, 12],
            ['15.png', 'Peony Blush Eau de Parfum', 'Keharuman bunga peony merah muda, raspberry segar, dan cashmere wood yang manis.', 430000, 17],
            ['16.png', 'Smoky Vetiver No. 16', 'Akar wangi vetiver smoky, grapefruit, dan oakmoss dengan ketahanan sepanjang hari.', 495000, 14],
            ['17.png', 'Honeyed Fig & Tonka', 'Perpaduan unik buah ara matang, madu hutan, dan tonka bean yang hangat.', 470000, 15],
            ['18.png', 'Royal Musk Signature', 'Musk putih bersih dipadukan dengan aldehyde lembut dan iris untuk kesan mewah setiap saat.', 510000, 16],
        ];

        foreach ($items as [$image, $name, $desc, $price, $stock]) {
            Product::create([
                'image'       => $image,
                'description' => "{$name} : {$desc}",
                'price'       => $price,
                'stock'       => $stock,
            ]);
        }
    }
}
