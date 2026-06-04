<?php


namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Prescription;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function create()
    {
        $patients = Patient::all();
        return view('invoices.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'medicines' => 'required|array',
        ]);

        $invoice = Invoice::create([
            'patient_id' => $request->patient_id,
            'medicines' => json_encode($request->medicines),
            'total' => array_reduce($request->medicines, function ($carry, $medicine) {
                return $carry + Medicine::where('name', $medicine)->first()->price;
            }, 0),
        ]);

        return redirect()->route('invoices.print', $invoice->id)->with('success', 'Invoice created successfully');
    }

    public function print(Invoice $invoice)
    {
        $patient = $invoice->patient;
        $medicines = json_decode($invoice->medicines);
        $doctor = Prescription::where('patient_id', $patient->id)->first()->doctor;

        return view('invoices.print', compact('invoice', 'patient', 'medicines', 'doctor'));
    }
}
