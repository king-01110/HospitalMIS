<?php


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Insert departments into the departments table
        DB::table('departments')->insert([
            ['name' => 'Cardiology', 'description' => 'Department of Heart-related treatments'],
            ['name' => 'Neurology', 'description' => 'Department of Brain and Nervous System'],
            ['name' => 'Orthopedics', 'description' => 'Department of Bones and Muscles'],
            ['name' => 'Pediatrics', 'description' => 'Department of Children'],
            ['name' => 'Dermatology', 'description' => 'Department of Skin'],
            // Add more departments as needed
        ]);
    }
}
