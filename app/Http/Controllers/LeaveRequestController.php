<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    public function index()
    {
        $employees = Employee::all();
        $leaves = LeaveRequest::with('employee')->latest()->get();

        $total = $leaves->count();
        $approved = $leaves->where('status', 'Approved')->count();
        $pending = $leaves->where('status', 'Pending')->count();
        $rejected = $leaves->where('status', 'Rejected')->count();

        return view('leave', compact('employees', 'leaves', 'total', 'approved', 'pending', 'rejected'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required',
            'leave_type' => 'required',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
        ]);

        LeaveRequest::create([
            'employee_id' => $request->employee_id,
            'leave_type' => $request->leave_type,
            'from_date' => $request->from_date,
            'to_date' => $request->to_date,
            'reason' => $request->reason,
            'status' => 'Pending',
        ]);

        return redirect('/leave')->with('success', 'Leave request added successfully.');
    }

    public function updateStatus(Request $request, $id)
    {
        $leave = LeaveRequest::findOrFail($id);
        $leave->update(['status' => $request->status]);

        $from = \Carbon\Carbon::parse($leave->from_date);
        $to = \Carbon\Carbon::parse($leave->to_date);

        if ($request->status == 'Approved') {
            for ($date = $from->copy(); $date->lte($to); $date->addDay()) {
                $attendance = Attendance::firstOrNew([
                    'employee_id' => $leave->employee_id,
                    'date' => $date->toDateString(),
                ]);
                $attendance->forceFill([
                    'check_in' => null,
                    'check_out' => null,
                    'status' => 'On Leave',
                ])->save();
            }
        }

        if ($request->status == 'Rejected') {
            Attendance::where('employee_id', $leave->employee_id)
                ->whereBetween('date', [$from->toDateString(), $to->toDateString()])
                ->where('status', 'On Leave')
                ->delete();
        }

        return redirect('/leave')->with('success', 'Leave ' . $request->status . ' successfully.');
    }
}