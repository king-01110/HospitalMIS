<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class doctor extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [];


    /*public function hasBeenPaidThisMonth()
    {
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        return $this->salaries()->whereMonth('date', $currentMonth)->whereYear('date', $currentYear)->exists();
    }*/


    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function patients()
    {
        return $this->belongsToMany(Patient::class, 'doctor_patient');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function getBloodGroupAttribute($value)
    {
        return ucfirst($value);
    }

    public function prescription()
    {
        return $this->hasMany(Prescription::class);
    }


    public function getblood_groupAttribute($attribute)
    {

        return $this->blood_groupOptions()[$attribute];
    }

    public function blood_groupOptions()
    {
        return [
            1 => 'A+',
            2 => 'AB+',
            3 => 'O+',
            4 => 'AB-',
            5 => 'B+',
            6 => 'A-',
            7 => 'B-',
            8 => 'O-',
        ];
    }
    /*public function calculateMonthlySalary()
    {
        $totalFees = $this->patients()
            ->whereMonth('created_at', Carbon::now()->month)
            ->sum('fees');

        // You can adjust the salary calculation as needed
        return $totalFees;
    }*/

    /* public function calculateMonthlySalary()
     {
         $totalFees = $this->patient()
             ->whereMonth('created_at', now()->month)
             ->sum('fees');

         return $totalFees;
     }*/

    public function salaries()
    {
        return $this->hasMany(Salary::class);
    }


    public function hasBeenPaidThisMonth()
    {
        $currentMonth = \Carbon\Carbon::now()->month;
        $currentYear = \Carbon\Carbon::now()->year;

        return $this->salaries()
            ->whereMonth('date', $currentMonth)
            ->whereYear('date', $currentYear)
            ->exists();
    }

    public function payDateAndTime()
    {
        // Assuming you have a payment record that stores the date and time of payment
        $payment = $this->salaries()->latest()->first(); // Adjust as per your actual relationship
        return $payment ? $payment->created_at->format('Y-m-d H:i:s') : '-';
    }



    public function calculateMonthlySalary()
    {
        $currentMonth = date('Y-m');
        $salary = Salary::where('doctor_id', $this->id)
            ->where('date', 'like', "$currentMonth%")
            ->sum('total');
        return $salary;
    }


    /*public function calculateMonthlySalary()
    {
        $currentMonth = date('Y-m');
        $salary = Salary::where('doctor_id', $this->id)
            ->where('date', 'like', "$currentMonth%")
            ->sum('total');
        return $salary;
    }*/


    /*public function calculateMonthlySalary()
    {

        $baseSalary = $this->base_salary;

        $bonus = Salary::where('doctor_id', $this->id)
            ->whereYear('date', Carbon::now()->year)
            ->whereMonth('date', Carbon::now()->month)
            ->sum('bonus');

        return $baseSalary + $bonus;
    }*/

    /*public function calculateWithholdingTax($salary)
    {
        if ($salary <= 5000) {
            return 0;
        } elseif ($salary <= 12500) {
            return ($salary - 5000) * 0.02;
        } elseif ($salary <= 100000) {
            return 150 + ($salary - 12500) * 0.10;
        } else {
            return 8900 + ($salary - 100000) * 0.20;
        }
    }*/
}
