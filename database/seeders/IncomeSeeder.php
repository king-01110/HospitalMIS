<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Income;
use Faker\Factory as Faker;

class IncomeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create();

        foreach (range(1, 50) as $index) {
            Income::create([
                'amount' => $faker->randomFloat(2, 100, 5000),
                'source' => $faker->randomElement(['Consultation', 'Medicine', 'Tests', 'Surgery', 'Other']),
                'received_at' => $faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            ]);
        }
    }
}
