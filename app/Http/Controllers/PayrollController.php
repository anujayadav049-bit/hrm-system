<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function calculate($employee, $month)
    {
        $start = \Carbon\Carbon::parse($month . '-01');
        $daysInMonth = $start->daysInMonth;

        $basic = $employee->salary ?? 0;
        $allowance = round($basic * 0.20);
        $gross = $basic + $allowance;

        $absent = Attendance::where('employee_id', $employee->id)
            ->whereYear('date', $start->year)
            ->whereMonth('date', $start->month)
            ->where('status', 'Absent')->count();

        $present = Attendance::where('employee_id', $employee->id)
            ->whereYear('date', $start->year)
            ->whereMonth('date', $start->month)
            ->whereIn('status', ['Present', 'Late'])->count();

        $onLeave = Attendance::where('employee_id', $employee->id)
            ->whereYear('date', $start->year)
            ->whereMonth('date', $start->month)
            ->where('status', 'On Leave')->count();

        $pf = round($basic * 0.12);
        $absentDeduction = $daysInMonth > 0 ? round(($basic / $daysInMonth) * $absent) : 0;
        $deduction = $pf + $absentDeduction;
        $net = $gross - $deduction;

        return compact('start', 'daysInMonth', 'basic', 'allowance', 'gross', 'pf', 'absent', 'present', 'onLeave', 'absentDeduction', 'deduction', 'net');
    }

    public function index(Request $request)
    {
        $month = $request->month ?? now()->format('Y-m');
        $employees = Employee::all();

        $rows = $employees->map(function ($employee) use ($month) {
            return ['employee' => $employee] + $this->calculate($employee, $month);
        });

        $totalSalary = $rows->sum('net');
        $start = \Carbon\Carbon::parse($month . '-01');

        return view('payroll', compact('rows', 'month', 'totalSalary', 'start'));
    }

    public function slip(Request $request, $id)
    {
        $month = $request->month ?? now()->format('Y-m');
        $employee = Employee::findOrFail($id);
        $data = $this->calculate($employee, $month);

        return view('salary-slip', ['employee' => $employee, 'month' => $month] + $data);
    }
}