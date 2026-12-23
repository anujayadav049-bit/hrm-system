<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeAuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $employee = Employee::where('email', $request->email)->first();

        if (!$employee || !$employee->password || !Hash::check($request->password, $employee->password)) {
            return back()->with('error', 'Invalid email or password.');
        }

        session(['employee_id' => $employee->id, 'employee_name' => $employee->name]);

        return redirect('/employee-dashboard');
    }

    public function dashboard()
    {
        if (!session('employee_id')) {
            return redirect('/employee-login');
        }

        $employee = Employee::find(session('employee_id'));
        $attendances = \App\Models\Attendance::where('employee_id', $employee->id)->latest('date')->take(10)->get();
        $leaves = \App\Models\LeaveRequest::where('employee_id', $employee->id)->latest()->get();

        $calc = (new \App\Http\Controllers\PayrollController())->calculate($employee, now()->format('Y-m'));
        $payroll = (object) [
            'month' => now()->format('F Y'),
            'basic_salary' => $calc['basic'],
            'allowance' => $calc['allowance'],
            'deduction' => $calc['deduction'],
            'net_salary' => $calc['net'],
        ];

        $presentDays = \App\Models\Attendance::where('employee_id', $employee->id)
            ->whereMonth('date', now()->month)->where('status', 'Present')->count();
        $absentDays = \App\Models\Attendance::where('employee_id', $employee->id)
            ->whereMonth('date', now()->month)->where('status', 'Absent')->count();
        $approvedLeaves = $leaves->where('status', 'Approved')->count();
        $leaveBalance = 12 - $approvedLeaves;

        return view('employee-dashboard', compact('employee', 'attendances', 'leaves', 'payroll', 'presentDays', 'absentDays', 'leaveBalance'));
    }

    public function applyLeave(Request $request)
    {
        if (!session('employee_id')) {
            return redirect('/employee-login');
        }

        $request->validate([
            'leave_type' => 'required',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
        ]);

        \App\Models\LeaveRequest::forceCreate([
            'employee_id' => session('employee_id'),
            'leave_type' => $request->leave_type,
            'from_date' => $request->from_date,
            'to_date' => $request->to_date,
            'reason' => $request->reason,
            'status' => 'Pending',
        ]);

        return redirect('/employee-dashboard#leave')->with('success', 'Leave request submitted successfully.');
    }

    public function logout()
    {
        session()->forget(['employee_id', 'employee_name']);

        return redirect('/employee-login');
    }
}