<?php

namespace Database\Seeders;

use App\Models\MedicineStock;
use Illuminate\Database\Seeder;

class MedicineStockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        MedicineStock::factory()->count(50)->create();
    }
}
