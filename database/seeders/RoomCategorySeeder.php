<?php

namespace Database\Seeders;

use App\Models\RoomCategory;
use Illuminate\Database\Seeder;

class RoomCategorySeeder extends Seeder
{
    public function run(): void
    {
        RoomCategory::create([
            'name' => 'Standard',
            'description' => 'Chambre confortable et économique.',
        ]);

        RoomCategory::create([
            'name' => 'Deluxe',
            'description' => 'Chambre spacieuse avec des équipements supplémentaires.',
        ]);

        RoomCategory::create([
            'name' => 'Suite',
            'description' => 'Suite confortable et luxueuse.',
        ]);

        RoomCategory::create([
            'name' => 'Suite présidentielle',
            'description' => 'Suite haut de gamme avec prestations premium.',
        ]);
    }
}