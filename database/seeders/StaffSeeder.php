<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;
use App\Models\Staff;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class StaffSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();
        $departmentIds = Department::pluck('id')->toArray();

        for ($i = 0; $i < 60; $i++) {
            $staff = new Staff();
            $staff->firstname = $faker->firstName;
            $staff->lastname = $faker->lastName;
            $staff->email = $faker->unique()->safeEmail;
            $staff->p_address = $faker->address;
            $staff->c_address = $faker->address; // Ensure to set other required fields
            $staff->specification = $faker->jobTitle;
            $staff->phone = $faker->phoneNumber;
            $staff->n_id = $faker->randomNumber(8, true);
            $staff->date_of_birth = $faker->date('Y-m-d', '-20 years');
            $staff->blood_group = $faker->randomElement(['A+', 'AB+', 'O+', 'AB-', 'B+', 'A-', 'B-', 'O-']);
            $staff->gender = $faker->randomElement([0, 1]);
            $staff->status = $faker->randomElement([0, 1]);
            $staff->role = $faker->randomElement(['nurse', 'lab_technician', 'pharmacist', 'receptionist', 'cleaner']);
            $staff->bio = $faker->sentence;

            // Assign a random department ID from existing department IDs
            $staff->department_id = $faker->randomElement($departmentIds);

            $staff->save();
        }
    }
}
