<?php


namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Medicine;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{

    public function create()
    {
        $patients = Patient::orderBy('created_at','desc')->take(5)->get(); // Fetch all patients
        $doctors = Doctor::all(); // Assuming doctor is logged in

        return view('prescriptions.create', compact('patients', 'doctors'));
    }





    /*public function create()
    {
        $doctors = Doctor::all();
        $patients = Patient::all();
        return view('prescriptions.create', compact('doctors', 'patients', 'medicines'));
    }*/



    public function store(Request $request)
    {
        try {
            // Validate the request
            $request->validate([
                'patient_id' => 'required|exists:patients,id',
                'doctor_id' => 'required|exists:doctors,id',
                'medicines' => 'required|string',
            ]);

            // Create a new prescription
            $prescription = new Prescription();
            $prescription->patient_id = $request->input('patient_id');
            $prescription->doctor_id = $request->input('doctor_id');
            $prescription->medicines = $request->input('medicines');
            $prescription->save();

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }



    public function printt($patientId)
    {
        // Fetch the patient using the provided ID
        $patient = Patient::findOrFail($patientId);

        // Get the first doctor associated with the patient through appointments
        $doctor = $patient->doctors()->first();

        // Check if a doctor was found
        if (!$doctor) {
            return redirect()->back()->withErrors('No doctor found for this patient.');
        }

        // Assuming there is a relationship to fetch prescriptions for a patient
        $prescriptions = $patient->prescriptions; // Ensure this relationship exists in your Patient model

        // Pass the patient, doctor, and prescription data to the view
        return view('prescriptions.print', compact('patient', 'doctor', 'prescriptions'));
    }
    /*public function printPrescription($patientId, $doctorId)
    {
        $patient = Patient::findOrFail($patientId);
        $doctor = Doctor::findOrFail($doctorId);

        return view('prescriptions.print', compact('patient', 'doctor'));
    }*/

    /*public function printPrescription($patientId, $doctorId)
    {
        $patient = Patient::find($patientId);
        $doctor = Doctor::find($doctorId);

        return view('prescriptions.print', compact('patient', 'doctor'));
    }*/


    /*    public function store(Request $request)
        {
            $validated = $request->validate([
                'patient_id' => 'required|exists:patients,id',
                'doctor_id' => 'required|exists:doctors,id',
                'medicines' => 'required|string'
            ]);

            $prescription = new Prescription();
            $prescription->patient_id = $validated['patient_id'];
            $prescription->doctor_id = $validated['doctor_id'];
            $prescription->medicines = $validated['medicines'];
            $prescription->save();

            return response()->json(['success' => true]);

        }*/
    /*// PrescriptionController.php
    public function store(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'patient_id' => 'required|exists:patients,id',
            'medicines' => 'required|string',
        ]);

        $prescription = Prescription::create([
            'doctor_id' => $request->doctor_id,
            'patient_id' => $request->patient_id,
            'medicines' => $request->medicines,
        ]);

        return redirect()->route('prescriptions.print', $prescription->id);
    }*/



    public function printd($id)
    {
        $prescription = Prescription::with('doctor', 'patient')->findOrFail($id);
        return view('prescriptions.print', compact('prescription'));
    }


    public function prin($id)
    {
        $prescription = Prescription::findOrFail($id);
        $patient = Patient::findOrFail($prescription->patient_id);
        $doctor = Doctor::findOrFail($prescription->doctor_id);

        return view('prescriptions.print', compact('prescription', 'patient', 'doctor'));
    }

    public function prints(Prescription $prescription)
    {
        $prescription->load('doctor', 'patient');

        $medicines = array_filter(explode("\n", $prescription->medicines));

        return view('prescriptions.print', compact('prescription', 'medicines'));
    }








    /*public function store(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'patient_id' => 'required|exists:patients,id',
            'medicines' => 'required|string',
        ]);

        $prescription = new Prescription();
        $prescription->doctor_id = $request->doctor_id;
        $prescription->patient_id = $request->patient_id;
        $prescription->medicines = $request->medicines;
        $prescription->save();

        return redirect()->route('prescriptions.print', $prescription->id);
    }*/






    /*public function prints(Prescription $prescription)
    {
        $prescription->load('doctor', 'patient');

        // Convert the medicines string into an array
        $medicines = array_filter(explode("\n", $prescription->medicines));

        return view('prescriptions.print', compact('prescription', 'medicines'));
    }*/






    /* public function prints(Prescription $prescription)
     {
         $doctor = $prescription->doctor;
         $patient = $prescription->patient;

         return view('prescriptions.print', compact('prescription', 'doctor', 'patient'));
     }*/


    /*public function store(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'patient_id' => 'required|exists:patients,id',
            'medicines' => 'required|array',
        ]);

        $prescription = Prescription::create([
            'doctor_id' => $request->doctor_id,
            'patient_id' => $request->patient_id,
            'medicines' => json_encode($request->medicines),
        ]);

        return redirect()->route('prescriptions.print', $prescription->id)->with('success', 'Prescription created successfully');
    }

    public function prints(Prescription $prescription)
    {
        $doctor = $prescription->doctor;
        $patient = $prescription->patient;
        $medicines = json_decode($prescription->medicines);

        return view('prescriptions.print', compact('prescription', 'doctor', 'patient', 'medicines'));
    }*/


    // PrescriptionController.php
    public function printts(Prescription $prescription)
    {
        $prescription->load('doctor', 'patient');
        return view('prescriptions.print', compact('prescription'));
    }



}





/*namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Prescription;
use Illuminate\Http\Request;

class PresciptionController extends Controller
{



    public function create()
    {
        $medicines = Medicine::all();
        return view('prescriptions.create', compact('medicines'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'medicines' => 'required|array',
        ]);

        $prescriptions = Prescription::create($request->all());
        $prescriptions->medicines()->sync($request->medicines);

        foreach ($request->medicines as $medicine_id) {
            $medicine = Medicine::find($medicine_id);
            $medicine->decrement('quantity', 1); // Adjust quantity logic as needed
        }

        return redirect()->route('prescriptions.index')->with('success', 'Prescription created successfully');
    }

    public function index()
    {
        $prescriptions = Prescription::all();
        return view('prescriptions.index', compact('prescriptions'));
    }
}*/

