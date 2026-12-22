<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>NexInfoSoft HRM - Employee Details</title>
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
  .box h2 { color:#1e3a5f; margin-bottom:5px; }
  .box .code { color:#777; margin-bottom:25px; }
  .details { display:grid; grid-template-columns:1fr 1fr; gap:0 50px; }
  .row { display:flex; padding:15px 0; border-bottom:1px solid #eee; }
  .row b { width:160px; color:#1e3a5f; }
  .edit-btn { display:inline-block; margin-top:25px; background:#dd6b20; color:white; padding:11px 22px; border-radius:8px; text-decoration:none; }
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
    <h2>Employee Details</h2>
    <a href="/employees" class="back-btn">← Back to Employees</a>
  </div>

  <div class="box">
    <h2>{{ $employee->name }}</h2>
    <p class="code">{{ $employee->employee_code }}</p>

    <div class="details">
      <div class="row"><b>Email</b><span>{{ $employee->email }}</span></div>
      <div class="row"><b>Phone</b><span>{{ $employee->phone }}</span></div>
      <div class="row"><b>Department</b><span>{{ $employee->department }}</span></div>
      <div class="row"><b>Designation</b><span>{{ $employee->designation }}</span></div>
      <div class="row"><b>Joining Date</b><span>{{ $employee->joining_date }}</span></div>
      <div class="row"><b>Salary</b><span>₹{{ number_format($employee->salary) }}</span></div>
      <div class="row"><b>Status</b><span>{{ $employee->status }}</span></div>
    </div>

    <a href="/employees/{{ $employee->id }}/edit" class="edit-btn">Edit Employee</a>
  </div>
</div>

</body>
</html>