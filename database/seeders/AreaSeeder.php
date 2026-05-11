<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Area;

class AreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Area::create([
            'name' => 'Savannah',
            'description' => 'Open grassland area for large herbivores and predators.',
        ]);

        Area::create([
            'name' => 'Aquarium',
            'description' => 'Large tanks for aquatic animals.',
        ]);

        Area::create([
            'name' => 'Butterfly Garden',
            'description' => 'Enclosure for displaying butterflies and their habitat.',
        ]);

        Area::create([
            'name' => 'Reptile House',
            'description' => 'Climate-controlled area for reptiles and amphibians.',
        ]);

        Area::create([
            'name' => 'Bird Aviary',
            'description' => 'Large enclosure for various bird species.',
        ]);
    }
}
