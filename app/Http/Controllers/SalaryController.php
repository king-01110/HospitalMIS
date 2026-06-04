<?php


namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Salary;
use App\Models\HospitalIncome;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SalaryController extends Controller
{
    public function index()
    {
        $departments=Department::all();
        $alldoctors=doctor::all();

        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        // Get doctors who have not been paid this month
        $doctors = Doctor::whereDoesntHave('salaries', function ($query) use ($currentMonth, $currentYear) {
            $query->whereMonth('date', $currentMonth)->whereYear('date', $currentYear);
        })->get();

        return view('salaries.index', compact('doctors','alldoctors','departments'));

    }

    public function create()
    {
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        // Get doctors who have not been paid this month
        $doctors = Doctor::whereDoesntHave('salaries', function ($query) use ($currentMonth, $currentYear) {
            $query->whereMonth('date', $currentMonth)->whereYear('date', $currentYear);
        })->get();

        return view('salaries.create', compact('doctors'));

    }
    public function pay(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'amount' => 'required|numeric',
            'bonus' => 'nullable|numeric',
            'date' => 'required|date',
        ]);

        $doctor_id = $request->input('doctor_id');
        $amount = $request->input('amount');
        $bonus = $request->input('bonus') ?? 0;
        $date = $request->input('date');

        // Calculate tax and total
        $tax = $this->calculateTax($amount);
        $total = $amount + $bonus - $tax;

        // Save salary
        DB::transaction(function() use ($doctor_id, $amount, $bonus, $tax, $total, $date) {
            Salary::create([
                'doctor_id' => $doctor_id,
                'amount' => $amount,
                'bonus' => $bonus,
                'tax' => $tax,
                'total' => $total,
                'date' => $date,
            ]);

            // Deduct the paid salary from the hospital's total income
            $hospitalIncome = HospitalIncome::first();
            $hospitalIncome->total_income -= $total;
            $hospitalIncome->save();
        });

        return redirect()->back()->with('success', 'Salary paid successfully.');
    }

    private function calculateTax($amount)
    {
        // Assuming the tax calculation logic
        if ($amount <= 5000) {
            return 0;
        } elseif ($amount <= 12500) {
            return ($amount - 5000) * 0.02;
        } elseif ($amount <= 100000) {
            return 150 + ($amount - 12500) * 0.10;
        } else {
            return 8900 + ($amount - 100000) * 0.20;
        }


    }
/*
    public function pay(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'amount' => 'required|numeric',
            'bonus' => 'nullable|numeric',
            'date' => 'required|date',
        ]);

        $doctor = Doctor::find($request->doctor_id);

        $amount = $request->amount;
        $bonus = $request->bonus ?? 0;

        // Calculate the tax based on the amount and bonus
        $totalAmount = $amount + $bonus;
        $tax = $this->calculateTax($totalAmount);
        $total = $totalAmount - $tax;

        Salary::create([
            'doctor_id' => $doctor->id,
            'amount' => $amount,
            'bonus' => $bonus,
            'tax' => $tax,
            'total' => $total,
            'date' => $request->date,
        ]);

        return redirect()->back()->with('success', 'Salary paid successfully');
    }

    private function calculateTax($amount)
    {
        if ($amount <= 5000) {
            return 0;
        } elseif ($amount <= 12500) {
            return 0.02 * ($amount - 5000);
        } elseif ($amount <= 100000) {
            return 150 + 0.10 * ($amount - 12500);
        } else {
            return 8900 + 0.20 * ($amount - 100000);
        }
    }*/


    /*public function pay(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'amount' => 'required|numeric|min:0',
            'bonus' => 'nullable|numeric|min:0',
            'date' => 'required|date',
            'total' => 'required|date',
        ]);

        $doctor = Doctor::find($request->doctor_id);
        $amount = $request->amount;
        $bonus = $request->bonus ?? 0;

        // Calculate tax based on the rules
        $tax = $this->calculateTax($amount);

        // Total amount including bonus and tax
        $totalAmount = $amount + $bonus - $tax;

        $salaryPayment = new Salary();
        $salaryPayment->doctor_id = $doctor->id;
        $salaryPayment->amount = $amount;
        $salaryPayment->bonus = $bonus;
        $salaryPayment->tax = $tax;
        $salaryPayment->total_amount = $totalAmount;
        $salaryPayment->date = $request->date;

        if ($salaryPayment->save()) {
            return redirect()->back()->with('success', 'Salary paid successfully.');
        } else {
            return redirect()->back()->with('error', 'Failed to pay salary.');
        }
    }*/

    /*private function calculateTax($amount)
    {
        if ($amount <= 5000) {
            return 0;
        } elseif ($amount <= 12500) {
            return ($amount - 5000) * 0.02;
        } elseif ($amount <= 100000) {
            return 150 + ($amount - 12500) * 0.10;
        } else {
            return 8900 + ($amount - 100000) * 0.20;
        }
    }*/

    /*public function pay(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'amount' => 'required|numeric|min:0',
            'bonus' => 'nullable|numeric|min:0',
            'date' => 'required|date',
        ]);

        $doctor = Doctor::find($request->doctor_id);
        $amount = $request->amount;
        $bonus = $request->bonus ?? 0;

        // Calculate tax based on the rules
        $tax = $this->calculateTax($amount);

        // Total amount including bonus and tax
        $totalAmount = $amount + $bonus - $tax;

        $salaryPayment = new Salary();
        $salaryPayment->doctor_id = $doctor->id;
        $salaryPayment->amount = $amount;
        $salaryPayment->bonus = $bonus;
        $salaryPayment->tax = $tax;
        $salaryPayment->total_amount = $totalAmount;
        $salaryPayment->date = $request->date;

        if ($salaryPayment->save()) {
            return redirect()->back()->with('success', 'Salary paid successfully.');
        } else {
            return redirect()->back()->with('error', 'Failed to pay salary.');
        }
    }

    private function calculateTax($amount)
    {
        if ($amount <= 5000) {
            return 0;
        } elseif ($amount <= 12500) {
            return ($amount - 5000) * 0.02;
        } elseif ($amount <= 100000) {
            return 150 + ($amount - 12500) * 0.10;
        } else {
            return 8900 + ($amount - 100000) * 0.20;
        }
    }*/



    public function payw(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'amount' => 'required|numeric',
            'bonus' => 'nullable|numeric',
            'date' => 'required|date',
        ]);

        $doctorId = $request->doctor_id;
        $amount = $request->amount;
        $bonus = $request->bonus ?? 0;
        $total = $amount + $bonus;
        $date = Carbon::parse($request->date);

        $existingSalary = Salary::where('doctor_id', $doctorId)
            ->whereYear('date', $date->year)
            ->whereMonth('date', $date->month)
            ->first();

        if ($existingSalary) {
            return redirect()->back()->with('error', 'Salary already paid for this month.');
        }

        $salary = new Salary();
        $salary->doctor_id = $doctorId;
        $salary->amount = $amount;
        $salary->bonus = $bonus;
        $salary->total = $total;
        $salary->date = $date;
        $salary->save();

        $hospitalIncome = HospitalIncome::first();
        $hospitalIncome->total_income -= $total;
        $hospitalIncome->save();

        return redirect()->back()->with('success', 'Salary paid successfully.');


    }

    /*public function pay(Request $request)
    {
        $doctor = Doctor::findOrFail($request->doctor_id);
        $amount = $request->amount;
        $bonus = $request->bonus ?? 0;
        $date = $request->date;

        // Calculate total amount after adding bonus
        $totalAmount = $amount + $bonus;

        // Calculate withholding tax
        $withholdingTax = $doctor->calculateWithholdingTax($totalAmount);

        // Calculate net amount after tax
        $netAmount = $totalAmount - $withholdingTax;

        // Perform the payment logic (e.g., save to database, update payment status)

        // Redirect back with success or error message
        return redirect()->back()->with('success', 'Salary paid successfully.');
    }*/




/*namespace App\Http\Controllers;
use App\Models\doctor;
use App\Models\Salary;
use Illuminate\Http\Request;

class SalaryController extends Controller
{

    public function index(){
        $doctors=doctor::all();
        return view('salaries.index',compact('doctors'));
    }


    public function pay(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'amount' => 'required|numeric',
            'bonus' => 'nullable|numeric',
            'date' => 'required|date',
        ]);

        $doctor = Doctor::findOrFail($request->doctor_id);
        if ($doctor->hasBeenPaidThisMonth()) {
            return redirect()->back()->with('error', 'Doctor has already been paid this month.');
        }

        $amount = $request->amount;
        $bonus = $request->bonus ?? 0;
        $total = $amount + $bonus;

        // Check if the hospital has enough income to pay the salary
        $hospitalIncome = HospitalIncome::first();
        if ($hospitalIncome->total_income < $total) {
            return redirect()->back()->with('error', 'Not enough funds to pay the salary.');
        }

        $salary = new Salary();
        $salary->doctor_id = $doctor->id;
        $salary->amount = $amount;
        $salary->bonus = $bonus;
        $salary->total = $total;
        $salary->date = $request->date;
        $salary->save();

        // Deduct the salary from the hospital's total income
        $hospitalIncome->total_income -= $total;
        $hospitalIncome->save();

        return redirect()->route('salaries.index')->with('success', 'Salary paid successfully.');
    }*/




    /*public function pay(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|integer|exists:doctors,id',
            'amount' => 'required|numeric',
            'bonus' => 'nullable|numeric',
            'date' => 'required|date',
        ]);

        $doctor = Doctor::find($request->doctor_id);

        if ($doctor->hasBeenPaidThisMonth()) {
            return redirect()->back()->with('error', 'This doctor has already been paid for this month.');
        }

        $amount = $request->input('amount');
        $bonus = $request->input('bonus', 0);
        $total = $amount + $bonus;

        Salary::create([
            'doctor_id' => $doctor->id,
            'amount' => $amount,
            'bonus' => $bonus,
            'total' => $total,
            'date' => $request->input('date'),
        ]);

        return redirect()->back()->with('success', 'Salary paid successfully.');
    }*/



    /*public function pay(Request $request)
    {
        $doctor_id = $request->input('doctor_id');
        $doctor = Doctor::find($doctor_id);

        if ($doctor->hasBeenPaidThisMonth()) {
            return redirect()->back()->with('error', 'This doctor has already been paid for this month.');
        }

        $amount = $doctor->calculateMonthlySalary();
        $bonus = $doctor->calculateBonus();
        $totalPayment = $amount + $bonus;
        $date = $request->input('date');

        // Save payment record
        Salary::create([
            'doctor_id' => $doctor_id,
            'amount' => $amount,
            'bonus' => $bonus,
            'total' => $totalPayment,
            'date' => $date,
        ]);

        // Update hospital income
        $hospitalIncome = HospitalIncome::first();
        $hospitalIncome->amount -= $totalPayment;
        $hospitalIncome->save();

        return redirect()->back()->with('success', 'Salary paid successfully.');
    }*/



    /* public function pay(Request $request)
     {
         $doctor_id = $request->input('doctor_id');
         $amount = $request->input('amount');
         $bonus = $request->input('bonus');
         $date = $request->input('date');

         $doctor = Doctor::find($doctor_id);

         if ($doctor->hasBeenPaidThisMonth()) {
             return redirect()->back()->with('error', 'This doctor has already been paid for this month.');
         }

         // Calculate total payment including bonus
         $totalPayment = $amount + $bonus;

         // Save payment record
         Salary::create([
             'doctor_id' => $doctor_id,
             'amount' => $amount,
             'bonus' => $bonus,
             'total' => $totalPayment,
             'date' => $date,
         ]);

         // Update hospital income
         $hospitalIncome = HospitalIncome::first();
         $hospitalIncome->amount -= $totalPayment;
         $hospitalIncome->save();

         return redirect()->back()->with('success', 'Salary paid successfully.');
     }*/



 /*   public function paya(Request $request)
    {
        $doctor_id = $request->input('doctor_id');
        $doctor = Doctor::find($doctor_id);

        if ($doctor->hasBeenPaidThisMonth()) {
            return redirect()->back()->with('error', 'This doctor has already been paid for this month.');
        }

        $amount = $doctor->calculateMonthlySalary();
        $bonus = $doctor->calculateBonus();
        $totalPayment = $amount + $bonus;
        $date = $request->input('date');

        // Save payment record
        Salary::create([
            'doctor_id' => $doctor_id,
            'amount' => $amount,
            'bonus' => $bonus,
            'total' => $totalPayment,
            'date' => $date,
        ]);

        // Update hospital income
        $hospitalIncome = HospitalIncome::first();
        $hospitalIncome->amount -= $totalPayment;
        $hospitalIncome->save();

        return redirect()->back()->with('success', 'Salary paid successfully.');
    }*/



}



// app/Http/Controllers/SalaryController.php

/*namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Salary;
use Illuminate\Http\Request;

class SalaryController extends Controller
{
    public function index()
    {
        $doctors = Doctor::all();
        return view('salaries.index', compact('doctors'));
    }

    public function pay(Request $request)
    {
        $doctor = Doctor::findOrFail($request->doctor_id);

        if ($doctor->hasBeenPaidThisMonth()) {
            return redirect()->route('salaries.index')->with('error', 'Salary has already been paid this month.');
        }

        $salaryAmount = $doctor->calculateMonthlySalary();

        // Create salary record
        Salary::create([
            'doctor_id' => $doctor->id,
            'amount' => $salaryAmount,
            'bonus' => $doctor->bonus,
            'paid_at' => now(),
        ]);*/

        // Update hospital income
        // Assuming you have an income model or some way to track income
        // Update the logic accordingly if you need to deduct salary from income

/*        return redirect()->route('salaries.index')->with('success', 'Salary paid successfully.');
    }
}*/


/*namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class SalaryController extends Controller
{
    public function index()
    {
        $doctors = Doctor::all();
        return view('salaries.index', compact('doctors'));
    }

    public function pay(Request $request)
    {
        $doctor = Doctor::findOrFail($request->doctor_id);
        $salary = $doctor->calculateMonthlySalary();

        // Update the doctor's salary (for record-keeping)
        $doctor->update(['salary' => $salary]);

        return redirect()->route('salaries.index')->with('success', 'Salary paid successfully.');
    }
}


/*namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SalaryController extends Controller
{
    public function index()
    {
        $doctors = Doctor::all();
        return view('salaries.index', compact('doctors'));
    }

    public function pay(Request $request)
    {
        $doctor = Doctor::findOrFail($request->doctor_id);
        $salary = $doctor->calculateMonthlySalary();

        $doctor->update(['salary' => $salary]);

        // Add additional logic for actually processing the payment if needed

        return redirect()->route('salaries.index')->with('success', 'Salary paid successfully.');
    }
}*/

