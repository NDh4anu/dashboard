<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Laptop Dell XPS 13',
                'description' => 'Laptop premium dengan layar 13 inch, processor Intel Core i7, RAM 16GB, SSD 512GB',
                'price' => 1299.99,
                'stock' => 15,
            ],
            [
                'name' => 'iPhone 15 Pro',
                'description' => 'Smartphone flagship dengan chip A17 Pro, kamera 48MP, storage 256GB',
                'price' => 999.99,
                'stock' => 25,
            ],
            [
                'name' => 'Sony WH-1000XM5',
                'description' => 'Headphone noise-cancelling terbaik dengan audio Hi-Res dan battery 30 jam',
                'price' => 399.99,
                'stock' => 30,
            ],
            [
                'name' => 'Samsung Galaxy Tab S9',
                'description' => 'Tablet Android premium dengan S-Pen, layar AMOLED 11 inch, RAM 8GB',
                'price' => 799.99,
                'stock' => 20,
            ],
            [
                'name' => 'Mechanical Keyboard RGB',
                'description' => 'Keyboard gaming mechanical dengan switch Cherry MX Blue dan RGB lighting',
                'price' => 149.99,
                'stock' => 50,
            ],
            [
                'name' => 'Logitech MX Master 3S',
                'description' => 'Mouse wireless premium untuk productivity dengan 8K DPI sensor',
                'price' => 99.99,
                'stock' => 40,
            ],
            [
                'name' => 'LG UltraWide Monitor 34"',
                'description' => 'Monitor ultrawide 34 inch dengan resolusi 3440x1440, refresh rate 144Hz',
                'price' => 599.99,
                'stock' => 12,
            ],
            [
                'name' => 'Webcam Logitech C920',
                'description' => 'Webcam Full HD 1080p dengan autofocus dan stereo audio',
                'price' => 79.99,
                'stock' => 35,
            ],
            [
                'name' => 'SSD Samsung 970 EVO 1TB',
                'description' => 'NVMe SSD dengan kecepatan read 3500MB/s dan write 3300MB/s',
                'price' => 129.99,
                'stock' => 60,
            ],
            [
                'name' => 'Router ASUS RT-AX88U',
                'description' => 'Router WiFi 6 dengan dual-band, kecepatan hingga 6000Mbps',
                'price' => 349.99,
                'stock' => 18,
            ],
        ];

        foreach ($products as $product) {
            \App\Models\Product::create($product);
        }
    }
}
