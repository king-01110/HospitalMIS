<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\StaffSalary;
use Illuminate\Http\Request;

class StaffSalaryController extends Controller
{
    // Display the list of staff salaries
    public function index()
    {
        // Get all staff members who haven't been paid yet
        $staffWithoutSalary = Staff::whereDoesntHave('salaries')->get();

        // Get paid salaries
        $salaries = StaffSalary::with('staff')->get();

        return view('staff_salaries.index', compact('salaries', 'staffWithoutSalary'));
    }

    // Show the form for creating a new salary payment
    public function create()
    {
        // Get the current month
        $currentMonth = date('Y-m');

        // Get all staff members who haven't been paid yet for the current month
        $staffWithoutSalary = Staff::whereDoesntHave('salaries', function($query) use ($currentMonth) {
            $query->where('paid_at', 'like', "$currentMonth%");
        })->get();

        return view('staff_salaries.create', compact('staffWithoutSalary'));
    }

    // Handle the salary payment
    public function pay(Request $request)
    {
        $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'amount' => 'required|numeric|min:0',
            'paid_at' => 'required|date',
        ]);

        // Calculate the tax based on the salary amount
        $amount = $request->amount;
        $tax = $this->calculateTax($amount);

        // Deduct the tax from the amount
        $netAmount = $amount - $tax;

        StaffSalary::create([
            'staff_id' => $request->staff_id,
            'amount' => $netAmount,
            'paid_at' => $request->paid_at,
        ]);

        return redirect()->route('staff-salary.index')->with('success', 'Salary paid successfully.');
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
    }
}
