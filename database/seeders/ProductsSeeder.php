<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $product1 = new Product();
        $product1->name = 'Undead seekers mousepad';
        $product1->price = 35.99;
        $product1->description = 'mouse pad';
        $product1->sizes = 'xl, m, s';
        $product1->colors = 'green, blue, red';
        $product1->images = ['/products/mousepad.webp'];
        $product1->save();

        $product2 = new Product();
        $product2->name = 'Undead seekers hoodie';
        $product2->price = 33.99;
        $product2->description = 'mouse pad';
        $product2->sizes = 'xl, m, s';
        $product2->colors = 'green, blue, red';
        $product2->images = ['/products/hoodie.webp'];
        $product2->save();

        $product3 = new Product();
        $product3->name = 'Undead seekers big-banner';
        $product3->price = 32.99;
        $product3->description = 'mouse pad';
        $product3->sizes = 'xl, m, s';
        $product3->colors = 'green, blue, red';
        $product3->images = ['/products/banner.webp'];
        $product3->save();

        $product4 = new Product();
        $product4->name = 'Undead seekers stickers combo';
        $product4->price = 12.99;
        $product4->description = 'mouse pad';
        $product4->sizes = 'xl, m, s';
        $product4->colors = 'green, blue, red';
        $product4->images = ['/products/stickers.webp'];
        $product4->save();
    }
}
