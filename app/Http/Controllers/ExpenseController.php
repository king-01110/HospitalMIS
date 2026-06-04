<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\HospitalIncome;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::all();
        return view('expenses.index', compact('expenses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
            'amount' => 'required|numeric',
        ]);

        $expense = Expense::create($request->all());

        $hospitalIncome = HospitalIncome::first();
        if ($hospitalIncome) {
            $hospitalIncome->total_income -= $expense->amount;
            $hospitalIncome->save();
        }

        return redirect()->route('expenses.index')->with('success', 'Expense added successfully.');
    }
}
