<?php

namespace Database\Seeders;

use App\Models\Classes;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClassSeeder extends Seeder
{

    public function run(): void
    {
        $classes = [
            '1-A',
            '1-B',
            '2-A',
            '2-B',
            '3-A',
            '3-B',
            '4-A',
            '4-B',
            '5-A',
            '5-B',
        ];

        foreach ($classes as $className) {

            $parts = explode('-', $className);

            Classes::create([
                'name' => 'Class ' . $className,
                'section' => $parts[1],
                'academic_year' => now()->year,
                'capacity' => fake()->numberBetween(35, 45),
                'class_teacher' => fake()->name(),
                'room_number' => 'Room ' . fake()->numberBetween(101, 120),
                'description' => fake()->sentence(),
                'is_active' => true,
            ]);
        }
    }
}
