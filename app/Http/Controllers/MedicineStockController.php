<?php


namespace App\Http\Controllers;

use App\Models\MedicineStock;
use Illuminate\Http\Request;

class MedicineStockController extends Controller
{
    public function index()
    {
        // Fetch all medicines from the database
        $medicines = MedicineStock::all();

        // Pass the medicines to the view
        return view('medicine_stock.index', compact('medicines'));
    }

    public function create()
    {
        $medicines=MedicineStock::all();
        return view('medicine_stock.create',compact('medicines'));
    }

    public function store(Request $request)
    {
        // Validate and store the new medicine
        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        // Create a new medicine entry
        MedicineStock::create($request->all());

        // Redirect back to the index with a success message
        return back()->with('success', 'Medicine added successfully!');
    }

    // Show the form for editing the specified medicine stock
    public function edit(MedicineStock $medicineStock)
    {
        return view('medicine_stock.edit', compact('medicineStock'));
    }

    public function show(){

    }
    // Update the specified medicine stock in storage
    public function update(Request $request, MedicineStock $medicineStock)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $medicineStock->update($request->all());

        return view('medicine_stock.index')->with('success', 'Medicine stock updated successfully.');
    }

    // Remove the specified medicine stock from storage
    public function destroy(MedicineStock $medicineStock)
    {
        $medicineStock->delete();

        return back()->with('success', 'Medicine stock deleted successfully.');
    }
}
