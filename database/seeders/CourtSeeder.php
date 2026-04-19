<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Court;

class CourtSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courts = [
            ['court_number' => 1, 'status' => 'inactive'],
            ['court_number' => 2, 'status' => 'inactive'],
            ['court_number' => 3, 'status' => 'inactive'],
            ['court_number' => 4, 'status' => 'inactive'],
            ['court_number' => 5, 'status' => 'inactive'],
            ['court_number' => 6, 'status' => 'inactive'],
            ['court_number' => 7, 'status' => 'inactive'],
            ['court_number' => 8, 'status' => 'inactive'],
            ['court_number' => 9, 'status' => 'inactive'],
            ['court_number' => 10, 'status' => 'inactive'],
        ];
        foreach ($courts as $court) {
            Court::create($court);
        }
    }
}
