<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\RoomCategory;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $standard = RoomCategory::where('name', 'Standard')->first();
        $deluxe = RoomCategory::where('name', 'Deluxe')->first();
        $suite = RoomCategory::where('name', 'Suite')->first();

        Room::create([
            'room_category_id' => $standard->id,
            'number' => '101',
            'name' => 'Chambre Standard 101',
            'description' => 'Chambre standard confortable.',
            'price' => 25000,
            'capacity' => 2,
            'image' => null,
            'status' => 'available',
        ]);

        Room::create([
            'room_category_id' => $standard->id,
            'number' => '102',
            'name' => 'Chambre Standard 102',
            'description' => 'Chambre standard agréable.',
            'price' => 25000,
            'capacity' => 2,
            'image' => null,
            'status' => 'available',
        ]);

        Room::create([
            'room_category_id' => $deluxe->id,
            'number' => '201',
            'name' => 'Chambre Deluxe 201',
            'description' => 'Chambre deluxe spacieuse.',
            'price' => 40000,
            'capacity' => 3,
            'image' => null,
            'status' => 'available',
        ]);

        Room::create([
            'room_category_id' => $suite->id,
            'number' => '301',
            'name' => 'Suite 301',
            'description' => 'Suite luxueuse.',
            'price' => 60000,
            'capacity' => 4,
            'image' => null,
            'status' => 'available',
        ]);
    }
}