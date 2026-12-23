<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>NexInfoSoft HRM - Payroll</title>
<style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:Arial, sans-serif; }
  body { display:flex; background:#eef2f7; }
  .sidebar { width:230px; height:100vh; background:#1e3a5f; color:white; padding:25px 0; position:fixed; }
  .sidebar h1 { font-size:24px; padding:0 25px; }
  .sidebar p { font-size:12px; color:#bcd0e8; padding:5px 25px 25px; }
  .sidebar a { display:block; color:white; text-decoration:none; padding:13px 25px; font-size:15px; }
  .sidebar a:hover, .sidebar .active { background:#2c5282; }
  .main { margin-left:230px; flex:1; padding:25px; }
  .topbar { background:white; padding:18px 25px; border-radius:10px; display:flex; justify-content:space-between; margin-bottom:25px; }
  .cards { display:flex; gap:20px; margin-bottom:25px; }
  .card { background:white; flex:1; padding:25px; border-radius:10px; }
  .card h2 { color:#1e3a5f; font-size:28px; }
  .card p { color:#777; margin-top:5px; }
  .box { background:white; padding:25px; border-radius:10px; }
  .head { display:flex; justify-content:space-between; align-items:center; margin-bottom:15px; }
  .head input { padding:10px; border:1px solid #ccc; border-radius:8px; }
  table { width:100%; border-collapse:collapse; }
  th, td { text-align:left; padding:12px; border-bottom:1px solid #eee; font-size:14px; }
  th { color:#1e3a5f; }
  .slip-btn { background:#1e3a5f; color:white; padding:8px 14px; border-radius:8px; text-decoration:none; font-size:13px; }
</style>
</head>
<body>

<div class="sidebar">
  <h1>NexInfoSoft</h1>
  <p>Human Resource Management</p>
  <a href="/dashboard">Dashboard</a>
  <a href="/employees">Employees</a>
  <a href="/attendance">Attendance</a>
  <a href="/leave">Leave</a>
  <a href="/payroll" class="active">Payroll</a>
  <a href="/recruitment">Recruitment</a>
  <a href="/">Logout</a>
</div>

<div class="main">
  <div class="topbar"><h2>Payroll</h2><span>Welcome, Admin</span></div>

  <div class="cards">
    <div class="card"><h2>Rs. {{ number_format($totalSalary) }}</h2><p>Total Net Salary</p></div>
    <div class="card"><h2>{{ $rows->count() }}</h2><p>Total Employees</p></div>
    <div class="card"><h2>{{ $start->format('M Y') }}</h2><p>Month</p></div>
  </div>

  <div class="box">
    <div class="head">
      <h3>Salary Details - {{ $start->format('F Y') }}</h3>
      <input type="month" value="{{ $month }}" onchange="window.location.href='/payroll?month=' + this.value">
    </div>
    <table>
      <tr><th>ID</th><th>Name</th><th>Basic Salary</th><th>Allowance</th><th>Deduction</th><th>Net Salary</th><th>Salary Slip</th></tr>
      @forelse($rows as $row)
      <tr>
        <td>{{ $row['employee']->employee_code }}</td>
        <td>{{ $row['employee']->name }}</td>
        <td>Rs. {{ number_format($row['basic']) }}</td>
        <td>Rs. {{ number_format($row['allowance']) }}</td>
        <td>Rs. {{ number_format($row['deduction']) }}</td>
        <td><b>Rs. {{ number_format($row['net']) }}</b></td>
        <td><a class="slip-btn" href="/payroll/slip/{{ $row['employee']->id }}?month={{ $month }}">View Slip</a></td>
      </tr>
      @empty
      <tr><td colspan="7">No employees yet. Add employees from the Employees page first.</td></tr>
      @endforelse
    </table>
  </div>
</div>

</body>
</html>