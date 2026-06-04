<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Doctor;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\Storage;

class DoctorSeeder extends Seeder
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
            $imagePath = $faker->imageUrl(300, 300, 'people', true, 'Doctor'); // Generate random image URL
            $documentContent = $faker->text(); // Generate random document content

            // Store document file
            $documentPath = 'documents/' . $faker->uuid . '.txt'; // Example: documents/uuid.txt
            Storage::put($documentPath, $documentContent);

            Doctor::create([
                'firstname' => $faker->firstName,
                'lastname' => $faker->lastName,
                'email' => $faker->unique()->safeEmail,
                'p_address' => $faker->address,
                'c_address' => $faker->address,
                'department_id' => $faker->numberBetween(1, 3), // Assuming you have 3 departments
                'specification' => $faker->jobTitle,
                'phone' => $faker->unique()->numerify('1555#######'),
                'n_id' => $faker->unique()->numerify('#########'),
                'bio' => $faker->sentence,
                'date_of_birth' => $faker->date('Y-m-d', '2000-01-01'),
                'blood_group' => $faker->numberBetween(1, 4), // Assuming 1-4 represent different blood groups
                'gender' => $faker->numberBetween(1, 2), // Assuming 1 is male, 2 is female
                'status' => $faker->numberBetween(0, 1), // Assuming 0 is inactive, 1 is active
                'image' => $imagePath,
                'document' => $documentPath,
            ]);
        }
    }
}
