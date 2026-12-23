<?php

namespace App\Http\Controllers;

use App\Models\JobOpening;
use App\Models\Candidate;
use Illuminate\Http\Request;

class JobOpeningController extends Controller
{
       public function index()
    {
        $jobs = JobOpening::latest()->get();
        $candidates = Candidate::with('jobOpening')->latest()->get();
        $employeeEmails = \App\Models\Employee::pluck('email')->toArray();

        $openJobs = $jobs->where('status', 'Open')->count();
        $totalCandidates = $candidates->count();
        $interviews = $candidates->where('status', 'Interview')->count();
        $selected = $candidates->where('status', 'Selected')->count();

        return view('recruitment', compact('jobs', 'candidates', 'openJobs', 'totalCandidates', 'interviews', 'selected', 'employeeEmails'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'department' => 'required',
            'vacancy' => 'required|integer|min:1',
        ]);

        JobOpening::create([
            'title' => $request->title,
            'department' => $request->department,
            'vacancy' => $request->vacancy,
            'experience' => $request->experience,
            'status' => 'Open',
        ]);

        return redirect('/recruitment')->with('success', 'Job posted successfully.');
    }

    public function toggleStatus($id)
    {
        $job = JobOpening::findOrFail($id);
        $job->update(['status' => $job->status == 'Open' ? 'Closed' : 'Open']);

        return redirect('/recruitment')->with('success', 'Job status updated.');
    }
}