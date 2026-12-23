<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>NexInfoSoft HRM - Attendance Report</title>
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
  .filter { background:white; padding:20px 25px; border-radius:10px; margin-bottom:25px; display:flex; gap:15px; align-items:end; }
  .filter label { display:block; font-size:13px; color:#555; margin-bottom:6px; }
  .filter select, .filter input { padding:10px; border:1px solid #ccc; border-radius:8px; font-size:14px; }
  .print-btn { background:#1e3a5f; color:white; border:none; padding:11px 22px; border-radius:8px; cursor:pointer; font-size:14px; }
  .sheet { background:white; padding:35px; border-radius:10px; max-width:850px; margin:0 auto; }
  .sheet-head { text-align:center; border-bottom:3px solid #1e3a5f; padding-bottom:15px; margin-bottom:20px; }
  .sheet-head h1 { color:#1e3a5f; font-size:28px; }
  .sheet-head p { color:#777; font-size:13px; margin-top:4px; }
  .sheet-head h3 { margin-top:12px; font-size:17px; letter-spacing:1px; }
  .emp-info { width:100%; border-collapse:collapse; margin-bottom:20px; }
  .emp-info td { padding:8px 10px; font-size:14px; border:1px solid #ddd; }
  .emp-info td.label { background:#eef2f7; color:#1e3a5f; font-weight:bold; width:18%; }
  table.report { width:100%; border-collapse:collapse; }
  table.report th { background:#1e3a5f; color:white; padding:9px 10px; font-size:13px; text-align:left; }
  table.report td { padding:7px 10px; font-size:13px; border-bottom:1px solid #eee; }
  tr.sunday td { background:#f7f7f7; color:#999; }
  .total { display:flex; gap:15px; margin-top:20px; }
  .total div { flex:1; text-align:center; border:1px solid #ddd; border-radius:8px; padding:14px 5px; }
  .total h2 { color:#1e3a5f; font-size:24px; }
  .total p { color:#777; font-size:12px; margin-top:3px; }
  .sign { display:flex; justify-content:space-between; margin-top:55px; font-size:13px; color:#555; }
  .sign div { border-top:1px solid #999; padding-top:6px; width:200px; text-align:center; }
  @page { size:A4; margin:10mm; }
  @media print {
    * { -webkit-print-color-adjust:exact; print-color-adjust:exact; }
    body { background:white; }
    .sidebar, .topbar, .filter { display:none; }
    .main { margin-left:0; padding:0; }
    .sheet { box-shadow:none; border-radius:0; padding:0; max-width:100%; }
    .sheet-head { padding-bottom:8px; margin-bottom:12px; }
    .sheet-head h1 { font-size:24px; }
    .sheet-head h3 { margin-top:8px; font-size:15px; }
    .emp-info { margin-bottom:12px; }
    .emp-info td { padding:5px 8px; font-size:12px; }
    table.report th { padding:6px 8px; font-size:12px; }
    table.report td { padding:3.5px 8px; font-size:12px; }
    .total { margin-top:12px; }
    .total div { padding:8px 5px; }
    .total h2 { font-size:20px; }
    .sign { margin-top:35px; }
  }
</style>
</head>
<body>

<div class="sidebar">
  <h1>NexInfoSoft</h1>
  <p>Human Resource Management</p>
  <a href="/dashboard">Dashboard</a>
  <a href="/employees">Employees</a>
  <a href="/attendance" class="active">Attendance</a>
  <a href="/leave">Leave</a>
  <a href="/payroll">Payroll</a>
  <a href="/recruitment">Recruitment</a>
  <a href="/">Logout</a>
</div>

<div class="main">
  <div class="topbar"><h2>Attendance Report</h2><span>Welcome, Admin</span></div>

  <form method="GET" action="/attendance/report" class="filter">
    <div>
      <label>Employee</label>
      <select name="employee_id" onchange="this.form.submit()">
        @foreach($employees as $emp)
          <option value="{{ $emp->id }}" {{ $employeeId == $emp->id ? 'selected' : '' }}>{{ $emp->name }} ({{ $emp->employee_code }})</option>
        @endforeach
      </select>
    </div>
    <div>
      <label>Month</label>
      <input type="month" name="month" value="{{ $month }}" onchange="this.form.submit()">
    </div>
    <button type="button" class="print-btn" onclick="window.print()">Print / PDF</button>
  </form>

  @if($employee)
  <div class="sheet">
    <div class="sheet-head">
      <h1>NexInfoSoft</h1>
      <p>Human Resource Management</p>
      <h3>ATTENDANCE REPORT - {{ strtoupper($start->format('F Y')) }}</h3>
    </div>

    <table class="emp-info">
      <tr>
        <td class="label">Employee</td><td>{{ $employee->name }}</td>
        <td class="label">Employee ID</td><td>{{ $employee->employee_code }}</td>
      </tr>
      <tr>
        <td class="label">Department</td><td>{{ $employee->department }}</td>
        <td class="label">Month</td><td>{{ $start->format('F Y') }}</td>
      </tr>
    </table>

    <table class="report">
      <tr><th>Date</th><th>Day</th><th>Check In</th><th>Check Out</th><th>Status</th></tr>
      @for($d = 1; $d <= $daysInMonth; $d++)
        @php
          $day = $start->copy()->day($d);
          $att = $attendances[$day->format('Y-m-d')] ?? null;
        @endphp
        <tr class="{{ $day->isSunday() ? 'sunday' : '' }}">
          <td>{{ $day->format('d M Y') }}</td>
          <td>{{ $day->format('l') }}</td>
          <td>{{ $att && $att->check_in ? substr($att->check_in, 0, 5) : '-' }}</td>
          <td>{{ $att && $att->check_out ? substr($att->check_out, 0, 5) : '-' }}</td>
          <td>{{ $att->status ?? ($day->isSunday() ? 'Sunday' : 'Not Marked') }}</td>
        </tr>
      @endfor
    </table>

    <div class="total">
      <div><h2>{{ $present }}</h2><p>Present</p></div>
      <div><h2>{{ $absent }}</h2><p>Absent</p></div>
      <div><h2>{{ $late }}</h2><p>Late</p></div>
      <div><h2>{{ $onLeave }}</h2><p>On Leave</p></div>
    </div>

    <div class="sign">
      <div>Employee Signature</div>
      <div>HR Signature</div>
    </div>
  </div>
  @else
    <div class="sheet">No employees yet. Add employees first.</div>
  @endif
</div>

</body>
</html>