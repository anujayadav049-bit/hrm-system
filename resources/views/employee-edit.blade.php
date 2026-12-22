<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>NexInfoSoft HRM - Edit Employee</title>
<style>
    * { margin:0; padding:0; box-sizing:border-box; font-family:Arial, sans-serif; }
  body { display:flex; background:#eef2f7; }
  .sidebar { width:230px; height:100vh; background:#1e3a5f; color:white; padding:25px 0; position:fixed; }
  .sidebar h1 { font-size:24px; padding:0 25px; }
  .sidebar p { font-size:12px; color:#bcd0e8; padding:5px 25px 25px; }
  .sidebar a { display:block; color:white; text-decoration:none; padding:13px 25px; font-size:15px; }
  .sidebar a:hover, .sidebar .active { background:#2c5282; }
  .main { margin-left:230px; flex:1; padding:25px; }
  .topbar { background:white; padding:18px 25px; border-radius:10px; display:flex; justify-content:space-between; align-items:center; margin-bottom:25px; }
  .back-btn { background:white; color:#1e3a5f; border:1px solid #1e3a5f; padding:9px 16px; border-radius:8px; text-decoration:none; font-size:14px; }
  .box { background:white; padding:30px; border-radius:10px; }
  .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
  .field label { display:block; color:#1e3a5f; font-weight:bold; font-size:14px; margin-bottom:8px; }
  .field input, .field select { width:100%; padding:12px; border:1px solid #ccc; border-radius:8px; font-size:14px; }
  .save-btn { margin-top:25px; background:#1e3a5f; color:white; border:none; padding:12px 30px; border-radius:8px; cursor:pointer; font-size:15px; }
</style>
</head>
<body>

<div class="sidebar">
  <h1>NexInfoSoft</h1>
  <p>Human Resource Management</p>
  <a href="/dashboard">Dashboard</a>
  <a href="/employees" class="active">Employees</a>
  <a href="/attendance">Attendance</a>
  <a href="/leave">Leave</a>
  <a href="/payroll">Payroll</a>
  <a href="/recruitment">Recruitment</a>
  <a href="/">Logout</a>
</div>

<div class="main">
  <div class="topbar">
    <h2>Edit Employee</h2>
    <a href="/employees" class="back-btn">← Back to Employees</a>
  </div>

  <div class="box">
    <form method="POST" action="/employees/{{ $employee->id }}">
      @csrf
      @method('PUT')
      <div class="form-grid">
        <div class="field">
          <label>Employee Name</label>
          <input type="text" name="name" value="{{ $employee->name }}" required>
        </div>
        <div class="field">
          <label>Email</label>
          <input type="email" name="email" value="{{ $employee->email }}" required>
        </div>
        <div class="field">
          <label>Phone</label>
          <input type="text" name="phone" value="{{ $employee->phone }}">
        </div>
        <div class="field">
          <label>Department</label>
          <select name="department" required>
            <option @selected($employee->department == 'IT')>IT</option>
            <option @selected($employee->department == 'HR')>HR</option>
            <option @selected($employee->department == 'Sales')>Sales</option>
            <option @selected($employee->department == 'Finance')>Finance</option>
            <option @selected($employee->department == 'Marketing')>Marketing</option>
          </select>
        </div>
        <div class="field">
          <label>Designation</label>
          <input type="text" name="designation" value="{{ $employee->designation }}" required>
        </div>
        <div class="field">
          <label>Joining Date</label>
          <input type="date" name="joining_date" value="{{ $employee->joining_date }}" required>
        </div>
        <div class="field">
          <label>Salary</label>
          <input type="number" name="salary" value="{{ $employee->salary }}">
        </div>
        <div class="field">
          <label>Status</label>
          <select name="status">
            <option @selected($employee->status == 'Active')>Active</option>
            <option @selected($employee->status == 'On Leave')>On Leave</option>
            <option @selected($employee->status == 'Inactive')>Inactive</option>
          </select>
        </div>
      </div>
      <button class="save-btn" type="submit">Update Employee</button>
    </form>
  </div>
</div>

</body>
</html>