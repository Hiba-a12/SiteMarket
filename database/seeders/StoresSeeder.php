<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Store;

class StoresSeeder extends Seeder
{
    public function run(): void
    {
        Store::updateOrCreate(
            ['name' => 'Market 1'],
            [
                'type' => 'Market',
                'phone' => null,
                'image' => null,
                'delivery_fee' => 0,
                'minimum_order' => 150,
                'delivery_time' => 20,
                'is_open' => true,
                'is_active' => true,
            ]
        );

        Store::updateOrCreate(
            ['name' => 'Market 2'],
            [
                'type' => 'Market',
                'phone' => null,
                'image' => null,
                'delivery_fee' => 0,
                'minimum_order' => 150,
                'delivery_time' => 25,
                'is_open' => true,
                'is_active' => true,
            ]
        );

        Store::updateOrCreate(
            ['name' => 'Manav'],
            [
                'type' => 'Manav',
                'phone' => null,
                'image' => null,
                'delivery_fee' => 0,
                'minimum_order' => 100,
                'delivery_time' => 20,
                'is_open' => true,
                'is_active' => true,
            ]
        );
    }
}