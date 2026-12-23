<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Employee;
use Illuminate\Http\Request;

class CandidateController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'job_opening_id' => 'required',
            'name' => 'required',
            'email' => 'required|email',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $resumePath = null;
        if ($request->hasFile('resume')) {
            $resumePath = $request->file('resume')->store('resumes', 'public');
        }

        Candidate::create([
            'job_opening_id' => $request->job_opening_id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'interview_date' => $request->interview_date,
            'status' => 'Interview',
            'resume' => $resumePath,
        ]);

        return redirect('/recruitment')->with('success', 'Candidate added successfully.');
    }

    public function updateStatus(Request $request, $id)
    {
        $candidate = Candidate::findOrFail($id);
        $candidate->update(['status' => $request->status]);

        return redirect('/recruitment')->with('success', 'Candidate ' . $request->status . ' successfully.');
    }

    public function convertToEmployee($id)
    {
        $candidate = Candidate::with('jobOpening')->findOrFail($id);

        if (Employee::where('email', $candidate->email)->exists()) {
            return redirect('/recruitment')->with('success', 'This candidate is already an employee.');
        }

        $lastEmployee = Employee::latest('id')->first();
        $nextNumber = $lastEmployee ? $lastEmployee->id + 1 : 1;

        Employee::create([
            'employee_code' => 'EMP' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT),
            'name' => $candidate->name,
            'email' => $candidate->email,
            'phone' => $candidate->phone,
            'department' => $candidate->jobOpening->department ?? 'IT',
            'designation' => $candidate->jobOpening->title ?? 'Employee',
            'joining_date' => now()->toDateString(),
            'salary' => 0,
            'status' => 'Active',
        ]);

        return redirect('/employees')->with('success', $candidate->name . ' added to Employees. Please update salary from Edit.');
    }
}