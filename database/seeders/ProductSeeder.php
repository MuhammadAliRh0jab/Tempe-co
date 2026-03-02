<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'title' => 'Keripik Tempe Original (200g)',
            'description' => 'Keripik tempe dengan rasa gurih alami kedelai pilihan. Sangat renyah dan nikmat.',
            'price' => 15000,
            'image' => 'produk.jpeg'
        ]);

        Product::create([
            'title' => 'Keripik Tempe Balado (200g)',
            'description' => 'Varian pedas manis dengan bumbu balado spesial yang menggugah selera.',
            'price' => 17000,
            'image' => 'produk2.jpeg'
        ]);

        Product::create([
            'title' => 'Keripik Tempe Daun Jeruk (200g)',
            'description' => 'Aroma wangi daun jeruk yang segar dipadukan dengan tempe gurih.',
            'price' => 18000,
            'image' => 'produk3.jpeg'
        ]);

        Product::create([
            'title' => 'Keripik Tempe Keju (200g)',
            'description' => 'Balutan keju premium yang gurih dan creamy di setiap kepingnya.',
            'price' => 20000,
            'image' => 'produk4.jpeg'
        ]);
        
        Product::create([
            'title' => 'Paket Hampers Barokah',
            'description' => 'Paket lengkap berisi 5 varian rasa keripik tempe dalam kemasan cantik.',
            'price' => 85000,
            'image' => 'hero.png'
        ]);
    }
}
