<?php

namespace Database\Seeders;

use App\Models\Classes;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
   
    public function run(): void
    {
        $classes = Classes::all();

        // Get first user for audit fields
        $user = User::first();

        $counter = 1;

        foreach ($classes as $class) {

            // Create 10 students for each class
            for ($i = 1; $i <= 10; $i++) {

                $year = now()->year;

                $enrollmentNumber = $year . '-' .
                    str_pad($counter, 4, '0', STR_PAD_LEFT);

                Student::create([
                    'class_id' => $class->id,

                    'enrollment_number' => $enrollmentNumber,

                    'first_name' => fake()->firstName(),

                    'last_name' => fake()->lastName(),

                    'email' => fake()->unique()->safeEmail(),

                    'date_of_birth' => fake()->dateTimeBetween(
                        '-18 years',
                        '-10 years'
                    ),

                    'gender' => fake()->randomElement([
                        'Male',
                        'Female',
                        'Other'
                    ]),

                    'address' => fake()->address(),

                    'phone' => fake()->phoneNumber(),

                    'parent_name' => fake()->name(),

                    'parent_phone' => fake()->phoneNumber(),

                    'blood_group' => fake()->randomElement([
                        'A+',
                        'A-',
                        'B+',
                        'B-',
                        'AB+',
                        'AB-',
                        'O+',
                        'O-'
                    ]),

                    'roll_number' => $i,

                    'gpa' => fake()->randomFloat(2, 2, 4),

                    'created_by' => $user->id,

                    'updated_by' => $user->id,

                    'deleted_by' => null,
                ]);

                $counter++;
            }
        }
    }
    
}
