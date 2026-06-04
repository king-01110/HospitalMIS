<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Patient;
use App\Models\Doctor;
use Faker\Factory as Faker;

class PatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create();

        // Get all doctor IDs
        $doctorIds = Doctor::pluck('id')->toArray();

        foreach (range(1, 1000) as $index) {
            $doctorId = $faker->randomElement($doctorIds);

            Patient::create([
                'mr_mrs' => $faker->randomElement(['Mr.', 'Mrs.']),
                'name' => $faker->name,
                'age' => $faker->numberBetween(18, 80),
                'gender' => $faker->randomElement(['Male', 'Female']),
                'doctor_id' => $doctorId,
                'turn_number' => $faker->unique()->randomNumber(),
                'fees' => $faker->randomFloat(2, 50, 500),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
