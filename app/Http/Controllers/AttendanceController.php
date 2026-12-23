<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $employees = Employee::all();
        $today = now()->toDateString();
        $date = $request->date ?? $today;

        $attendances = Attendance::where('date', $date)
            ->get()
            ->keyBy('employee_id');

        $present = $attendances->where('status', 'Present')->count();
        $absent = $attendances->where('status', 'Absent')->count();
        $late = $attendances->where('status', 'Late')->count();
        $onLeave = $attendances->where('status', 'On Leave')->count();

        return view('attendance', compact('employees', 'attendances', 'today', 'date', 'present', 'absent', 'late', 'onLeave'));
    }

    public function store(Request $request)
    {
        $date = $request->date ?? now()->toDateString();

        foreach ($request->status as $employeeId => $status) {
            if ($status == 'Not Marked') {
                Attendance::where('employee_id', $employeeId)->where('date', $date)->delete();
                continue;
            }

            Attendance::updateOrCreate(
                ['employee_id' => $employeeId, 'date' => $date],
                [
                    'status' => $status,
                    'check_in' => $request->check_in[$employeeId] ?? null,
                    'check_out' => $request->check_out[$employeeId] ?? null,
                ]
            );
        }

        return redirect('/attendance?date=' . $date)->with('success', 'Attendance saved successfully.');
    }

    public function report(Request $request)
    {
        $employees = Employee::all();
        $month = $request->month ?? now()->format('Y-m');
        $employeeId = $request->employee_id ?? ($employees->first()->id ?? null);
        $employee = Employee::find($employeeId);

        $start = \Carbon\Carbon::parse($month . '-01');
        $daysInMonth = $start->daysInMonth;

        $attendances = Attendance::where('employee_id', $employeeId)
            ->whereYear('date', $start->year)
            ->whereMonth('date', $start->month)
            ->get()
            ->keyBy(function ($item) {
                return \Carbon\Carbon::parse($item->date)->format('Y-m-d');
            });

        $present = $attendances->where('status', 'Present')->count();
        $absent = $attendances->where('status', 'Absent')->count();
        $late = $attendances->where('status', 'Late')->count();
        $onLeave = $attendances->where('status', 'On Leave')->count();

        return view('attendance-report', compact('employees', 'employee', 'employeeId', 'month', 'start', 'daysInMonth', 'attendances', 'present', 'absent', 'late', 'onLeave'));
    }
}