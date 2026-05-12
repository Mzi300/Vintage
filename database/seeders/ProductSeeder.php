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
        \App\Models\Product::create([
            'name' => 'Vintage 90s Graphic Tee',
            'description' => 'Classic oversized vintage tee with 90s graphic print.',
            'price' => 45.00,
            'category' => 'T-Shirts',
            'stock' => 20,
            'image_url' => 'https://example.com/images/vintage-tee.jpg'
        ]);

        \App\Models\Product::create([
            'name' => 'Cargo Pants - Olive Green',
            'description' => 'Durable multi-pocket cargo pants in olive green.',
            'price' => 85.00,
            'category' => 'Pants',
            'stock' => 15,
            'image_url' => 'https://example.com/images/cargo-pants.jpg'
        ]);

        \App\Models\Product::create([
            'name' => 'Varsity Jacket - Black & White',
            'description' => 'Premium wool varsity jacket with faux leather sleeves.',
            'price' => 150.00,
            'category' => 'Jackets',
            'stock' => 10,
            'image_url' => 'https://example.com/images/varsity-jacket.jpg'
        ]);

        \App\Models\Product::create([
            'name' => 'Oversized Hoodie - Stone',
            'description' => 'Heavyweight cotton oversized hoodie in stone color.',
            'price' => 70.00,
            'category' => 'Hoodies',
            'stock' => 25,
            'image_url' => 'https://example.com/images/stone-hoodie.jpg'
        ]);
    }
}
