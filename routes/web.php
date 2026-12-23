<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\JobOpeningController;
use App\Http\Controllers\CandidateController;
use App\Models\Employee;
use App\Models\Attendance;
use App\Http\Controllers\EmployeeAuthController;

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
    $pendingRequests = \App\Models\LeaveRequest::where('status', 'Pending')->count();

    return view('dashboard', compact('totalEmployees', 'presentToday', 'onLeave', 'pendingRequests'));
});

Route::get('/attendance', [AttendanceController::class, 'index']);
Route::post('/attendance/store', [AttendanceController::class, 'store']);
Route::get('/attendance/report', [AttendanceController::class, 'report']);

Route::get('/payroll', [PayrollController::class, 'index']);
Route::get('/payroll/slip/{id}', [PayrollController::class, 'slip']);

Route::get('/leave', [LeaveRequestController::class, 'index']);
Route::post('/leave/store', [LeaveRequestController::class, 'store']);
Route::post('/leave/{id}/status', [LeaveRequestController::class, 'updateStatus']);

Route::get('/recruitment', [JobOpeningController::class, 'index']);
Route::post('/recruitment/job/store', [JobOpeningController::class, 'store']);
Route::post('/recruitment/job/{id}/toggle', [JobOpeningController::class, 'toggleStatus']);
Route::post('/recruitment/candidate/store', [CandidateController::class, 'store']);
Route::post('/recruitment/candidate/{id}/status', [CandidateController::class, 'updateStatus']);
Route::post('/recruitment/candidate/{id}/convert', [CandidateController::class, 'convertToEmployee']);

Route::get('/employee-login', function () {
    return view('employee-login');
});
Route::post('/employee-login', [EmployeeAuthController::class, 'login']);
Route::get('/employee-dashboard', [EmployeeAuthController::class, 'dashboard']);
Route::get('/employee-logout', [EmployeeAuthController::class, 'logout']);
Route::post('/employee-leave', [EmployeeAuthController::class, 'applyLeave']);