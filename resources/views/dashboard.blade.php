<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>NexInfoSoft HRM - Admin Dashboard</title>
<style>
    * { margin:0; padding:0; box-sizing:border-box; font-family: Arial, sans-serif; }
  body { background:#eef2f7; display:flex; }
  .sidebar { width:230px; background:#1e3a5f; color:white; min-height:100vh; padding:25px 20px; }
  .sidebar h2 { font-size:24px; margin-bottom:5px; }
  .sidebar p { color:#c7d3e4; font-size:13px; margin-bottom:30px; }
  .sidebar a { display:block; color:white; text-decoration:none; padding:12px; border-radius:8px; margin-bottom:8px; }
  .sidebar a:hover, .sidebar .active { background:#2c5282; }
  .main { flex:1; padding:30px; }
  .top { display:flex; justify-content:space-between; align-items:center; margin-bottom:25px; }
  .top h1 { color:#1e3a5f; }
  .back-btn { background:white; color:#1e3a5f; border:1px solid #1e3a5f; padding:10px 18px; border-radius:8px; text-decoration:none; font-size:14px; }
  .back-btn:hover { background:#1e3a5f; color:white; }
  .cards { display:grid; grid-template-columns:repeat(4, 1fr); gap:20px; }
  .card { background:white; padding:25px; border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.08); text-decoration:none; }
  .card:hover { transform:translateY(-3px); }
  .card h3 { color:#777; font-size:14px; margin-bottom:10px; }
  .card h2 { color:#1e3a5f; font-size:32px; }
  .card p { color:#2c5282; font-size:13px; margin-top:8px; }
</style>
</head>
<body>

<div class="sidebar">
  <h2>NexInfoSoft</h2>
  <p>Admin Panel</p>
  <a href="/dashboard" class="active">Dashboard</a>
  <a href="/employees">Employees</a>
  <a href="/attendance">Attendance</a>
  <a href="/leave">Leave</a>
  <a href="/payroll">Payroll</a>
  <a href="/recruitment">Recruitment</a>
  <a href="/">Back to Login</a>
</div>

<div class="main">
  <div class="top">
    <h1>Admin Dashboard</h1>
    <a href="/" class="back-btn">← Back to Login</a>
  </div>

  <div class="cards">
    <a href="/employees" class="card">
      <h3>Total Employees</h3>
      <h2>{{ $totalEmployees }}</h2>
      <p>View Employees →</p>
    </a>
    <a href="/attendance" class="card">
      <h3>Present Today</h3>
      <h2>{{ $presentToday }}</h2>
      <p>View Attendance →</p>
    </a>
    <a href="/leave" class="card">
      <h3>On Leave</h3>
      <h2>{{ $onLeave }}</h2>
      <p>View Leave →</p>
    </a>
    <a href="/leave" class="card">
      <h3>Pending Requests</h3>
      <h2>{{ $pendingRequests }}</h2>
      <p>View Requests →</p>
    </a>
  </div>
</div>

</body>
</html>