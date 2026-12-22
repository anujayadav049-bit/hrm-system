<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $employees = Employee::when($search, function ($query) use ($search) {
            $query->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhere('department', 'like', "%$search%")
                  ->orWhere('employee_code', 'like', "%$search%");
        })->latest()->get();

        return view('employees', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:employees,email',
            'department' => 'required',
            'designation' => 'required',
            'joining_date' => 'required|date',
        ]);

        $employee = Employee::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'department' => $request->department,
            'designation' => $request->designation,
            'joining_date' => $request->joining_date,
            'salary' => $request->salary,
            'status' => 'Active',
        ]);

        $employee->update([
            'employee_code' => 'EMP' . str_pad($employee->id, 3, '0', STR_PAD_LEFT),
        ]);

        return redirect('/employees')->with('success', 'Employee added successfully. Employee ID: ' . $employee->employee_code);
    }

    public function show($id)
    {
        $employee = Employee::findOrFail($id);
        return view('employee-view', compact('employee'));
    }

    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        return view('employee-edit', compact('employee'));
    }

    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);
        $employee->update($request->except('_token', '_method'));
        return redirect('/employees')->with('success', 'Employee updated successfully.');
    }

    public function destroy($id)
    {
        Employee::findOrFail($id)->delete();
        return redirect('/employees')->with('success', 'Employee deleted successfully.');
    }
}