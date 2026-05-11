<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FoodSupply;
use App\Models\Animal;
use App\Models\Area;

class FoodSupplySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Food for specific animals
        // Mufasa
        FoodSupply::create([
            'feedable_type' => Animal::class,
            'feedable_id' => 1, 
            'food_name' => 'Premium Beef Ribs',
            'quantity_kg' => 150,
            'expiration_date' => '2026-08-15',
        ]);

        // Simba
        FoodSupply::create([
            'feedable_type' => Animal::class,
            'feedable_id' => 2, 
            'food_name' => 'Specialized Milk Formula',
            'quantity_kg' => 15,
            'expiration_date' => '2026-06-01',
        ]);

        // Python
        FoodSupply::create([
            'feedable_type' => Animal::class,
            'feedable_id' => 4, 
            'food_name' => 'Box of Frozen Rats',
            'quantity_kg' => 5,
            'expiration_date' => '2026-12-01',
        ]);


        // Food for areas
        // Butterfly Garden
        FoodSupply::create([
            'feedable_type' => Area::class,
            'feedable_id' => 3, 
            'food_name' => 'Bulk Nectar Solution & Fermented Fruit',
            'quantity_kg' => 20,
            'expiration_date' => '2026-05-30',
        ]);
    }
}
