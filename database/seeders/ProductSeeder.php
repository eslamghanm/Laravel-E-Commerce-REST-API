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
        //temporary image path
         $imgPath = storage_path('app/seed/tmp-product.png');
        //  disable model events temporary within create the products
         Product::unsetEventDispatcher(); 
         $total=1000;
         
         for ($i = 1; $i <= $total; $i++) {
            $p= Product::create([
            'title' => ['en' => "Product $i", 'ar' => "منتج $i"],
            'description'=> ['en' => "Description $i", 'ar' => "وصف $i"],
            'price'=> rand(100, 200000) / 100, 
            'quantity'=> rand(1, 100),
            ]);
           $p->addMedia($imgPath)->preservingOriginal()->toMediaCollection('image');

             if ($i % 1000 === 0) {
                $this->command?->info("Seeded: $i");
            }
         }


    }
}
