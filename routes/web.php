<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Models\Employee;
use App\Models\Attendance;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/employees', [EmployeeController::class, 'index']);
Route::post('/employees/store', [EmployeeController::class, 'store']);
Route::get('/employees/{id}', [EmployeeController::class, 'show']);
Route::get('/employees/{id}/edit', [EmployeeController::class, 'edit']);
Route::put('/employees/{id}', [EmployeeController::class, 'update']);
Route::delete('/employees/{id}', [EmployeeController::class, 'destroy']);

Route::get('/dashboard', function () {
    $totalEmployees = Employee::count();
    $presentToday = Attendance::where('date', now()->toDateString())->where('status', 'Present')->count();
    $onLeave = Attendance::where('date', now()->toDateString())->where('status', 'On Leave')->count();
    $pendingRequests = 0;

    return view('dashboard', compact('totalEmployees', 'presentToday', 'onLeave', 'pendingRequests'));
});

Route::get('/attendance', [AttendanceController::class, 'index']);
Route::post('/attendance/store', [AttendanceController::class, 'store']);

Route::get('/payroll', function () {
    return view('payroll');
});

Route::get('/leave', function () {
    return view('leave');
});

Route::get('/recruitment', function () {
    return view('recruitment');
});

Route::get('/employee-login', function () {
    return view('employee-login');
});

Route::get('/employee-dashboard', function () {
    return view('employee-dashboard');
});