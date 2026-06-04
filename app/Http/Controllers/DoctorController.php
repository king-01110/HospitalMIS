<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Doctor;
use App\Http\Requests\StoreDoctorRequest;
use App\Http\Requests\UpdateDoctorRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::paginate(5);
        $departments = Department::all();
        return view('doctors.index', compact('doctors', 'departments'));
    }

    public function create()
    {
        $departments = Department::all();
        return view('doctors.create', compact('departments'));
    }

    public function store(StoreDoctorRequest $request)
    {
        $validatedData = $request->validated();

        if ($request->hasFile('image')) {
            $filePath = $request->file('image')->store('images', 'public');
            $validatedData['image'] = $filePath;
        }

        if ($request->hasFile('document')) {
            $documentPath = $request->file('document')->store('documents', 'public');
            $validatedData['document'] = $documentPath;
        }

        try {
            Doctor::create($validatedData);
            return redirect('/doctor')->with('success', 'Doctor created successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == '23000') {
                return redirect()->back()->withInput()->with('error', 'A doctor with the given email already exists.');
            }
            return redirect()->back()->withInput()->with('error', 'An error occurred while trying to create the doctor.');
        }
    }

    public function show(Doctor $doctor)
    {
        return view('doctors.show', compact('doctor'));
    }

    public function edit(Doctor $doctor)
    {
        $departments = Department::all();
        return view('doctors.edit', compact('doctor', 'departments'));
    }

    public function update(UpdateDoctorRequest $request, Doctor $doctor)
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            if ($doctor->image) {
                Storage::delete('public/' . $doctor->image);
            }

            $path = $request->file('image')->store('images', 'public');
            $validated['image'] = $path;
        }

        if ($request->hasFile('document')) {
            if ($doctor->document) {
                Storage::delete('public/' . $doctor->document);
            }

            $documentPath = $request->file('document')->store('documents', 'public');
            $validated['document'] = $documentPath;
        }

        $doctor->update($validated);

        return redirect()->route('do_l')->with('success', 'Doctor updated successfully.');
    }

    public function destroy(Doctor $doctor)
    {
        if ($doctor->image) {
            Storage::delete('public/' . $doctor->image);
        }

        if ($doctor->document) {
            Storage::delete('public/' . $doctor->document);
        }

        $doctor->delete();

        return redirect('/doctor')->with('success', 'Successfully Deleted!');
    }

    public function printt(Doctor $doctor)
    {
        return view('doctors.print', compact('doctor'));
    }

    public function getDoctorsByDepartment($departmentId)
    {
        $doctors = Doctor::where('department_id', $departmentId)->get();
        return response()->json($doctors);
    }

    public function deleteDoctor($id)
    {
        try {
            Doctor::find($id)->delete();
            return redirect()->route('do_l')->with('success', 'Doctor deleted successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == '23000') {
                return redirect()->route('do_l')->with('error', 'Cannot delete doctor because they are referenced in other records.');
            }
            return redirect()->route('do_l')->with('error', 'An error occurred while trying to delete the doctor.');
        }
    }

    public function validateDoctor(Request $request)
    {
        $emailExists = Doctor::where('email', $request->email)->exists();
        $phoneExists = Doctor::where('phone', $request->phone)->exists();
        $n_idExists = Doctor::where('n_id', $request->n_id)->exists();

        return response()->json([
            'emailExists' => $emailExists,
            'phoneExists' => $phoneExists,
            'n_idExists' => $n_idExists,
        ]);
    }
}


/*

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Doctor;
use App\Http\Requests\StoreDoctorRequest;
use App\Http\Requests\UpdateDoctorRequest;
use Illuminate\Support\Facades\Storage;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::paginate(5);
        $departments = Department::all();
        return view('doctors.index', compact('doctors', 'departments'));
    }

    public function create()
    {
        $departments = Department::all();
        return view('doctors.create', compact('departments'));
    }

    public function show($id)
    {
        $doctor = Doctor::findOrFail($id); // Assuming Doctor model exists
        return view('doctors.show', compact('doctor'));
    }

    public function edit(Doctor $doctor)
    {
        $departments = Department::all();
        return view('doctors.edit', compact('doctor', 'departments'));
    }

    /*public function store(StoreDoctorRequest $request)
    {
        $validatedData = $request->validated();

        if ($request->hasFile('image')) {
            $filePath = $request->file('image')->store('images', 'public');
            $validatedData['image'] = $filePath;
        }

        if ($request->hasFile('document')) {
            $documentPath = $request->file('document')->store('documents', 'public');
            $validatedData['document'] = $documentPath;
        }

        Doctor::create($validatedData);

        return redirect('/doctor')->with('success', 'Doctor created successfully!');
    }*/
/*public function update(UpdateDoctorRequest $request, Doctor $doctor)
{
    $validated = $request->validated();

    if ($request->hasFile('image')) {
        if ($doctor->image) {
            Storage::delete('public/' . $doctor->image);
        }
        $path = $request->file('image')->store('images', 'public');
        $validated['image'] = $path;
    }

    if ($request->hasFile('document')) {
        if ($doctor->document) {
            Storage::delete('public/' . $doctor->document);
        }
        $documentPath = $request->file('document')->store('documents', 'public');
        $validated['document'] = $documentPath;
    }

    $doctor->update($validated);

    return redirect()->route('doc-list')->with('success', 'Doctor updated successfully.');
}*/

/* public function store(StoredoctorRequest $request)
 {
     $validatedData = $request->validated();


     if ($request->hasFile('image')) {
         $filePath = $request->file('image')->store('images', 'public');
         $validatedData['image'] = $filePath;
     }

     if ($request->hasFile('document')) {
         $documentPath = $request->file('document')->store('documents', 'public');
         $validatedData['document'] = $documentPath; // Ensure document path is stored correctly
     }

     //Doctor::create($validatedData);

     try {
         Doctor::create($validatedData);
         return redirect('/doctor')->with('success', 'Doctor created successfully.');
     } catch (QueryException $e) {
         // Check if the exception is related to a unique constraint violation
         if ($e->getCode() == '23000') {
             return redirect()->back()->withInput()->with('error', 'A doctor with the given email already exists.');
         }
         return redirect()->back()->withInput()->with('error', 'An error occurred while trying to create the doctor.');
     }


     //return redirect('/doctor')->with('success', 'Doctor created successfully!');
 }

 public function update(UpdatedoctorRequest $request, Doctor $doctor)
 {
     $validated = $request->validated();

     if ($request->hasFile('image')) {
         if ($doctor->image) {
             Storage::delete('public/' . $doctor->image);
         }

         $path = $request->file('image')->store('images', 'public');
         $validated['image'] = $path;
     }

     if ($request->hasFile('document')) {
         if ($doctor->document) {
             Storage::delete('public/' . $doctor->document);
         }

         $documentPath = $request->file('document')->store('documents', 'public');
         $validated['document'] = $documentPath; // Ensure document path is stored correctly
     }

     $doctor->update($validated);

     return redirect()->route('do_l')->with('success', 'Doctor updated successfully.');
 }

 public function destroy(Doctor $doctor)
 {
     if ($doctor->image) {
         Storage::delete('public/' . $doctor->image);
     }

     if ($doctor->document) {
         Storage::delete('public/' . $doctor->document);
     }

     $doctor->delete();

     return redirect('/doctor')->with('success', 'Successfully Deleted!');
 }


 public function printt(Doctor $doctor)
 {
     return view('doctors.print', compact('doctor'));
 }


 public function getDoctorsByDepartment($departmentId)
 {

     $doctors = Doctor::where('department_id', $departmentId)->get();
     return response()->json($doctors);
 }


 public function deleteDoctor($id)
 {
     try {
         // Soft delete the doctor
         Doctor::find($id)->delete();

         return redirect()->route('doctors.index')->with('success', 'Doctor deleted successfully.');
     } catch (\Illuminate\Database\QueryException $e) {
         // Check if the exception is related to a foreign key constraint
         if ($e->getCode() == '23000') {
             return redirect()->route('doctors.index')->with('error', 'Cannot delete doctor because they are referenced in other records.');
         }

         // Handle other types of database exceptions
         return redirect()->route('doctors.index')->with('error', 'An error occurred while trying to delete the doctor.');
     }

 }*/


/*public function deleteDoctor($id)
{
    try {
        // Begin transaction
        DB::beginTransaction();

        // Delete related records
        Appointment::where('doctor_id', $id)->delete();

        // Delete the doctor
        Doctor::destroy($id);

        // Commit transaction
        DB::commit();

        return redirect()->route('doctors.index')->with('success', 'Doctor deleted successfully.');
    } catch (\Illuminate\Database\QueryException $e) {
        // Rollback transaction
        DB::rollBack();

        // Check if the exception is related to a foreign key constraint
        if($e->getCode() == '23000') {
            return redirect()->route('doctors.index')->with('error', 'Cannot delete doctor because they are referenced in other records.');
        }

        // Handle other types of database exceptions
        return redirect()->route('doctors.index')->with('error', 'An error occurred while trying to delete the doctor.');
    }
}*/


/*public function deleteDoctor($id)
{
    try {
        // Attempt to delete the doctor
        Doctor::destroy($id);
        return redirect()->route('doctors.index')->with('success', 'Doctor deleted successfully.');
    } catch (\Illuminate\Database\QueryException $e) {
        // Check if the exception is related to a foreign key constraint
        if($e->getCode() == '23000') {
            return redirect()->route('doctors.index')->with('error', 'Cannot delete doctor because they are referenced in other records.');
        }

        // Handle other types of database exceptions
        return redirect()->route('doctors.index')->with('error', 'An error occurred while trying to delete the doctor.');
    }
}*/

/*    public function validateDoctor(Request $request)
    {
        $emailExists = Doctor::where('email', $request->email)->exists();
        $phoneExists = Doctor::where('phone', $request->phone)->exists();
        $n_idExists = Doctor::where('n_id', $request->n_id)->exists();

        return response()->json([
            'emailExists' => $emailExists,
            'phoneExists' => $phoneExists,
            'n_idExists' => $n_idExists,
        ]);
    }


}*/



/*
namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Doctor;
use App\Http\Requests\StoreDoctorRequest;
use App\Http\Requests\UpdateDoctorRequest;
use Illuminate\Support\Facades\Storage;

class DoctorController extends Controller
{

    public function index()
    {
        $doctors = Doctor::all();
        return view('doctors.index', compact('doctors'));
    }

    public function create()
    {
        $departments = Department::all();
        return view('doctors.create', compact('departments'));
    }

    public function store(StoreDoctorRequest $request)
    {
        $validatedData = $request->validated();

        if ($request->hasFile('image')) {
            $filePath = $request->file('image')->store('images', 'public');
            $validatedData['image'] = $filePath;
        }

        if ($request->hasFile('document')) {
            $documentPath = $request->file('document')->store('documents', 'public');
            $validatedData['document'] = $documentPath;
        }

        Doctor::create($validatedData);

        return redirect('/doctor')->with('success', 'Doctor created successfully!');
    }

    public function show(Doctor $doctor)
    {
        return view('doctors.show', compact('doctor'));
    }

    public function edit(Doctor $doctor)
    {
        $departments = Department::all();
        return view('doctors.edit', compact('doctor', 'departments'));
    }

    public function update(UpdateDoctorRequest $request, Doctor $doctor)
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            // Delete the old image if exists
            if ($doctor->image) {
                Storage::delete('public/' . $doctor->image);
            }

            // Store the new image
            $path = $request->file('image')->store('images', 'public');
            $validated['image'] = $path;
        }

        if ($request->hasFile('document')) {
            if ($doctor->document) {
                Storage::delete('public/' . $doctor->document);
            }

            // Store the new document
            $documentPath = $request->file('document')->store('documents', 'public');
            $validated['document'] = $documentPath;
        }

        $doctor->update($validated);

        return redirect()->route('doc-list')->with('success', 'Doctor updated successfully.');
    }

    public function destroy(Doctor $doctor)
    {
        if ($doctor->image) {
            Storage::delete('public/' . $doctor->image);
        }

        if ($doctor->document) {
            Storage::delete('public/' . $doctor->document);
        }

        $doctor->delete();

        return redirect('/doctor')->with('success', 'Successfully Deleted!');
    }
}*/
