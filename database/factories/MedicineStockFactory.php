<?php


namespace Database\Factories;

use App\Models\MedicineStock;
use Illuminate\Database\Eloquent\Factories\Factory;

class MedicineStockFactory extends Factory
{
    protected $model = MedicineStock::class;

    public function definition()
    {
        $medicineNames = [
            'Paracetamol',
            'Ibuprofen',
            'Aspirin',
            'Amoxicillin',
            'Ciprofloxacin',
            'Metformin',
            'Omeprazole',
            'Atorvastatin',
            'Lisinopril',
            'Azithromycin'
        ];

        return [
            'name' => $this->faker->randomElement($medicineNames),
            'quantity' => $this->faker->numberBetween(10, 200),
            'description' => $this->faker->sentence,
        ];
    }
}
