<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Store;
use App\Models\Product;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $store = Store::updateOrCreate(
            ['name' => 'Market 1'],
            [
                'type' => 'Market',
                'phone' => null,
                'delivery_fee' => 0,
                'minimum_order' => 150,
                'delivery_time' => 20,
                'is_open' => true,
                'is_active' => true,
            ]
        );

        $products = [
            [
                'name' => 'Süt',
                'description' => '1 litre süt',
                'price' => 35,
                'stock' => 30,
            ],
            [
                'name' => 'Ekmek',
                'description' => 'Günlük taze ekmek',
                'price' => 15,
                'stock' => 50,
            ],
            [
                'name' => 'Su',
                'description' => '1.5 litre su',
                'price' => 20,
                'stock' => 100,
            ],
            [
                'name' => 'Yumurta',
                'description' => '10 adet yumurta',
                'price' => 75,
                'stock' => 20,
            ],
            [
                'name' => 'Peynir',
                'description' => 'Beyaz peynir',
                'price' => 120,
                'stock' => 15,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                [
                    'store_id' => $store->id,
                    'name' => $product['name'],
                ],
                [
                    'description' => $product['description'],
                    'price' => $product['price'],
                    'stock' => $product['stock'],
                    'is_active' => true,
                ]
            );
        }
    }
}