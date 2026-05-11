<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Animal;

class AnimalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Savannah
        Animal::create([
            'area_id' => 1, 
            'name' => 'Mufasa',
            'age_group' => 'Adult',
            'diet_notes' => '<p>Requires <strong>8kg of beef</strong> daily.</p>',
        ]);

        Animal::create([
            'area_id' => 1, 
            'name' => 'Simba',
            'age_group' => 'Infant',
            'diet_notes' => '<p>Special milk formula only.</p>',
            'image_path' => 'animals/simba.png',
        ]);


        // Aquarium
        Animal::create([
            'area_id' => 2, 
            'name' => 'Bubbles the Dolphin',
            'age_group' => 'Adult',
            'diet_notes' => '<p>Requires <strong>5kg of squid and fish</strong>.</p>',
        ]);


        // Reptile House
        Animal::create([
            'area_id' => 4, 
            'name' => 'Python',
            'age_group' => 'Adult',
            'diet_notes' => '<p>Eats one large <strong>frozen rat</strong> every two weeks.</p>',
        ]);
    }
}
