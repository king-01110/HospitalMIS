<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;

class DepartmentController extends Controller
{

    public function index()
    {
        $departments = Department::with('doctors')->get();
        return view('department.index', compact('departments'));
    }

    public function create()
    {
        return view('department.create');
    }

    public function store(StoreDepartmentRequest $request)
    {
        Department::create($request->validated());

        return redirect()->route('d_l')->with('success', 'Department added successfully!');
    }

    public function show(Department $department)
    {
        return view('department.show', compact('department'));
    }

    public function edit(Department $department)
    {
        return view('department.edit', compact('department'));
    }

    public function update(UpdateDepartmentRequest $request, Department $department)
    {
        $department->update($request->validated());

        return redirect()->route('d_l')->with('info', 'Department updated successfully!');
    }

    public function destroy(Department $department)
    {
        $department->delete();

        return redirect()->route('d_l')->with('success', 'Department deleted successfully!');
    }
}
