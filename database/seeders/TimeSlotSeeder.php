<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TimeSlot;

class TimeSlotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $slots = [
            ['start_time' => '06:00:00', 'end_time' => '07:00:00', 'price' => 200.00],
            ['start_time' => '07:00:00', 'end_time' => '08:00:00', 'price' => 200.00],
            ['start_time' => '08:00:00', 'end_time' => '09:00:00', 'price' => 250.00],
            ['start_time' => '09:00:00', 'end_time' => '10:00:00', 'price' => 250.00],
            ['start_time' => '17:00:00', 'end_time' => '18:00:00', 'price' => 300.00],
            ['start_time' => '18:00:00', 'end_time' => '19:00:00', 'price' => 350.00],
            ['start_time' => '19:00:00', 'end_time' => '20:00:00', 'price' => 350.00],
            ['start_time' => '20:00:00', 'end_time' => '21:00:00', 'price' => 400.00],
        ];

        foreach ($slots as $slot) {
            TimeSlot::create($slot);
        }
    }
}
