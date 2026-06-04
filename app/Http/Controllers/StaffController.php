<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Staff;
use App\Models\Salary;
use App\Models\StaffSalary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class StaffController extends Controller
{
    public function create()
    {
        $departments = Department::all();
        return view('staff.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email',
            'p_address' => 'required|string|max:255',
            'department_id' => 'required|integer',
            'c_address' => 'required|string|max:255',
            'specification' => 'required|string|max:255',
            'phone' => 'required|numeric',
            'n_id' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'blood_group' => 'required',
            'gender' => 'required|in:0,1',
            'status' => 'required|in:0,1',
            'role' => 'required|string|in:nurse,lab_technician,pharmacist,receptionist,cleaner',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'document' => 'nullable|mimes:pdf,doc,docx|max:2048',
        ]);

        $staff = new Staff($request->all());

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('staff_images', 'public');
            $staff->image = $imagePath;
        }

        if ($request->hasFile('document') && $request->role != 'cleaner') {
            $documentPath = $request->file('document')->store('staff_documents', 'public');
            $staff->document = $documentPath;
        }

        $staff->save();

        return redirect()->route('staff.create')->with('success', 'Staff added successfully');
    }



    public function index(Request $request)
    {
        $query = Staff::query();

        // Apply filters if provided in the request
        if ($request->has('role')) {
            $query->where('role', $request->input('role'));
        }

        if ($request->has('department_id')) {
            $query->where('department_id', $request->input('department_id'));
        }

        // Get paginated staff members
        $staff = $query->paginate(10);

        // Get distinct roles from staff members
        $roles = Staff::distinct()->pluck('role');

        // Get all departments
        $departments = Department::all();

        return view('staff.index', compact('staff', 'departments', 'roles'));
    }

    /*public function index(Request $request)
    {
        $query = Staff::query();

        if ($request->has('role')) {
            $query->where('role', $request->input('role'));
        }

        if ($request->has('department_id')) {
            $query->where('department_id', $request->input('department_id'));
        }

        $staff = $query->paginate(10);
        $departments = Department::all();

        return view('staff.index', compact('staff', 'departments'));
    }*/

    /*public function show($id)
    {
        $staff = Staff::findOrFail($id);
        return view('staff.show', compact('staff'));
    }*/

    public function edit($id)
    {
        $staff = Staff::findOrFail($id);
        $departments = Department::all();
        return view('staff.edit', compact('staff', 'departments'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email,' . $id,
            'p_address' => 'required|string|max:255',
            'department_id' => 'required|integer',
            'c_address' => 'required|string|max:255',
            'specification' => 'required|string|max:255',
            'phone' => 'required|numeric',
            'n_id' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'blood_group' => 'required|string|max:3',
            'gender' => 'required|in:0,1',
            'status' => 'required|in:0,1',
            'role' => 'required|string|in:nurse,lab_technician,pharmacist,receptionist,cleaner',
            'bio' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'document' => 'nullable|mimes:pdf,doc,docx|max:2048',
        ]);

        $staff = Staff::findOrFail($id);

        $staff->firstname = $request->firstname;
        $staff->lastname = $request->lastname;
        $staff->email = $request->email;
        $staff->p_address = $request->p_address;
        $staff->department_id = $request->department_id;
        $staff->c_address = $request->c_address;
        $staff->specification = $request->specification;
        $staff->phone = $request->phone;
        $staff->n_id = $request->n_id;
        $staff->date_of_birth = $request->date_of_birth;
        $staff->blood_group = $request->blood_group;
        $staff->gender = $request->gender;
        $staff->status = $request->status;
        $staff->role = $request->role;
        $staff->bio = $request->bio;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images', 'public');
            $staff->image = $imagePath;
        }

        if ($request->hasFile('document')) {
            $documentPath = $request->file('document')->store('documents', 'public');
            $staff->document = $documentPath;
        }

        $staff->save();

        return redirect()->route('staff.index')->with('success', 'Staff updated successfully');
    }

    public function card($id)
    {
        $staff = Staff::findOrFail($id);
        return view('staff.card', compact('staff'));
    }

    /*public function paySalary(Request $request, $id)
    {
        $staff = Staff::findOrFail($id);

        // Validate the request
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'paid_at' => 'required|date',
        ]);

        // Check if hospital income is sufficient
        $totalIncome = DB::table('income')->sum('amount');
        $totalSalaries = DB::table('staff_salaries')->sum('amount');

        if ($totalIncome - $totalSalaries < $request->amount) {
            return back()->withErrors(['error' => 'Insufficient hospital income to pay this salary.']);
        }

        // Create a new salary record
        StaffSalary::create([
            'staff_id' => $staff->id,
            'amount' => $request->amount,
            'paid_at' => $request->paid_at,
        ]);

        return redirect()->route('staff.show', $staff->id)->with('success', 'Salary paid successfully.');
    }*/

    public function show($id)
    {
        $staff = Staff::with('staffSalaries')->findOrFail($id);
        return view('staff.show', compact('staff'));
    }

    public function printCard($id)
    {
        // Fetch staff details based on $id
        $staff = Staff::findOrFail($id);

        // Return view for printing the staff card
        return view('staff.print-card', compact('staff'));
    }


    public function paySalary(Request $request, $id)
    {
        $staff = Staff::findOrFail($id);

        // Validate the request
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'paid_at' => 'required|date',
        ]);

        // Check if hospital income is sufficient
        $totalIncome = DB::table('income')->sum('amount');
        $totalSalaries = DB::table('staff_salaries')->sum('amount');

        if ($totalIncome - $totalSalaries < $request->amount) {
            return back()->withErrors(['error' => 'Insufficient hospital income to pay this salary.']);
        }

        // Create a new salary record
        StaffSalary::create([
            'staff_id' => $staff->id,
            'amount' => $request->amount,
            'paid_at' => $request->paid_at,
        ]);

        return redirect()->route('staff.show', $staff->id)->with('success', 'Salary paid successfully.');
    }

    /*public function show($id)
    {
        $staff = Staff::with('staffSalaries')->findOrFail($id);
        return view('staff.show', compact('staff'));
    }*/





    /*public function paySalary(Request $request, $id)
    {
        $staff = Staff::findOrFail($id);

        // Validate the request
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'paid_at' => 'required|date',
        ]);

        // Check if hospital income is sufficient
        $totalIncome = DB::table('income')->sum('amount');
        $totalSalaries = DB::table('staff_salaries')->sum('amount');

        if ($totalIncome - $totalSalaries < $request->amount) {
            return back()->withErrors(['error' => 'Insufficient hospital income to pay this salary.']);
        }

        // Create a new salary record
        StaffSalary::create([
            'staff_id' => $staff->id,
            'amount' => $request->amount,
            'paid_at' => $request->paid_at,
        ]);

        return redirect()->route('staff.show', $staff->id)->with('success', 'Salary paid successfully.');
    }

    public function show($id)
    {
        $staff = Staff::with('staffSalaries')->findOrFail($id);
        return view('staff.show', compact('staff'));
    }*/




    /*    public function paySalary(Request $request, $id)
        {
            $staff = Staff::findOrFail($id);

            // Validate the request
            $request->validate([
                'amount' => 'required|numeric|min:0',
                'paid_at' => 'required|date',
            ]);

            // Check if hospital income is sufficient
            $totalIncome = DB::table('income')->sum('amount');
            $totalSalaries = DB::table('salaries')->sum('amount');

            if ($totalIncome - $totalSalaries < $request->amount) {
                return back()->withErrors(['error' => 'Insufficient hospital income to pay this salary.']);
            }

            // Create a new salary record
            Salary::create([
                'staff_id' => $staff->id,
                'amount' => $request->amount,
                'paid_at' => $request->paid_at,
            ]);

            return redirect()->route('staff.show', $staff->id)->with('success', 'Salary paid successfully.');
        }




        public function show($id)
        {
            $staff = Staff::with('staffSalaries')->findOrFail($id);
            return view('staff.show', compact('staff'));
        }*/
    /*public function show($id)
    {
        $staff = Staff::with('staff_salaries')->findOrFail($id);
        return view('staff.show', compact('staff'));
    }*/

    /* public function pay(Request $request, $id)
     {
         $staff = Staff::findOrFail($id);

         // Validate the request
         $request->validate([
             'amount' => 'required|numeric|min:0',
             'paid_at' => 'required|date',
         ]);

         // Check if hospital income is sufficient
         $totalIncome = DB::table('income')->sum('amount');
         $totalSalaries = DB::table('salaries')->sum('amount');

         if ($totalIncome - $totalSalaries < $request->amount) {
             return back()->withErrors(['error' => 'Insufficient hospital income to pay this salary.']);
         }

         // Create a new salary record
         Salary::create([
             'staff_id' => $staff->id,
             'amount' => $request->amount,
             'paid_at' => $request->paid_at,
         ]);

         return redirect()->route('staff.show', $staff->id)->with('success', 'Salary paid successfully.');

     }*/
}
