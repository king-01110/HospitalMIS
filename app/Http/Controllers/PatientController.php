<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\HospitalIncome;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index()
    {
        $doctor=new Doctor();

        $patients = Patient::with('appointments.doctor')->get();
        return view('patients.index', compact('patients','doctor'));
    }

    public function edit($id)
    {
        $patient = Patient::findOrFail($id);
        $doctors=doctor::all();
        return view('patients.edit', compact('patient','doctors'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'mr_mrs' => 'required',
            'name' => 'required',
            'age' => 'required|integer',
            'gender' => 'required',
            'doctor_id' => 'required|exists:doctors,id',
            'fees' => 'required|numeric|min:350',
        ]);

        $patient = Patient::findOrFail($id);
        $patient->update($validatedData);

        return redirect()->route('pa_l')->with('success', 'Patient updated successfully');
    }

    public function create()
    {
        $departments =Department::all();
        $doctors = Doctor::all();
        return view('patients.create', compact('doctors','departments'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'mr_mrs' => 'required',
            'name' => 'required|string|max:255',
            'age' => 'required|integer',
            'gender' => 'required|string',
            'fees' => 'required|numeric',
            'doctor_id' => 'required|integer|exists:doctors,id',
            'department_id' => 'required|integer|exists:departments,id',
        ]);

        $lastTurnNumber = Patient::max('turn_number');
        $turnNumber = $lastTurnNumber ? $lastTurnNumber + 1 : 1;

        $patient = new Patient();
        $patient->mr_mrs = $request->mr_mrs;
        $patient->name = $request->name;
        $patient->age = $request->age;
        $patient->gender = $request->gender;
        $patient->fees = $request->fees;
        $patient->doctor_id = $request->doctor_id;
        $patient->department_id = $request->department_id;
        $patient->turn_number = $turnNumber;
        $patient->save();

        $hospitalIncome = HospitalIncome::first();
        $hospitalIncome->total_income += $patient->fees;
        $hospitalIncome->save();


        return redirect()->route('pa_l', $patient->id)->with('success', 'Patient registered successfully.');
    }

    public function show($id)
    {
        $patient = Patient::findOrFail($id);

        // Fetch all appointments for this patient with their associated doctors
        $appointments = Appointment::where('patient_id', $id)
            ->with('doctor')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('patients.show', compact('patient', 'appointments'));
    }

    public function generatePatientCard($id)
    {
        $patient = Patient::with('appointments.doctor')->findOrFail($id);

        return view('patients.patient_card', compact('patient'));
    }


    public function savePrescription(Request $request, $patientId)
    {
        $patient = Patient::findOrFail($patientId);
        $prescription = $request->input('prescription');

        $patient->prescription = $prescription;
        $patient->save();

        return redirect()->back()->with('success', 'Prescription saved successfully.');
    }

    public function downloadPrescriptionPdf($patientId)
    {
        $patient = Patient::findOrFail($patientId);

        // Load view content
        $view = view('patients.prescription_pdf', compact('patient'))->render();

        // Setup dompdf
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isPhpEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($view);

        // (Optional) Set paper size and orientation
        $dompdf->setPaper('A4', 'portrait');

        // Render the HTML as PDF
        $dompdf->render();

        // Download the generated PDF file
        return $dompdf->stream("prescription.pdf");
    }

    public function destroy($id)
    {
        $patient = Patient::findOrFail($id);
        $patient->delete();

        return redirect()->route('patients.index')->with('success', 'Patient deleted successfully.');
    }

    public function repayIndex(Request $request)
    {

        $filter = $request->get('filter', 'all');
        if ($filter == 'repaid') {
            $patients = Patient::where('is_repaid', true)->get();
        } elseif ($filter == 'non-repaid') {
            $patients = Patient::where('is_repaid', false)->get();
        } else {
            $patients = Patient::all();
        }

        return view('patients.repay', compact('patients', 'filter'));
    }




    public function repay(Request $request, $id)
    {
        $patient = Patient::findOrFail($id);

        if ($patient->is_repaid) {
            return redirect()->route('patients.repay.index')->with('warning', 'Patient already repaid.');
        }

        $patient->is_repaid = true;
        $patient->save();


        $hospitalIncome = HospitalIncome::first();
        if ($hospitalIncome) {
            $hospitalIncome->total_income -= $patient->fees;
            $hospitalIncome->save();
        }

        return redirect()->route('patients.repay.index')->with('success', 'Fees repaid successfully.');
    }

}
