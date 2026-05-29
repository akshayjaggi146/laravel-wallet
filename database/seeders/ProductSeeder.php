<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
            'name'=>'Laptop',
            'price'=>1000
        ]);

        Product::create([
            'name'=>'Mouse',
            'price'=>300
        ]);

        Product::create([
            'name'=>'Keyboard',
            'price'=>500
        ]);
    }
}
