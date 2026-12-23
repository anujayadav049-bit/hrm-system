<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>NexInfoSoft HRM - Attendance</title>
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
  .card h2 { color:#1e3a5f; font-size:32px; }
  .card p { color:#777; margin-top:5px; }
  .box { background:white; padding:25px; border-radius:10px; }
  .head { display:flex; justify-content:space-between; align-items:center; margin-bottom:15px; }
  .head input { padding:10px; border:1px solid #ccc; border-radius:8px; }
  .head .date-side { display:flex; align-items:center; gap:10px; }
  .today-btn { background:white; color:#1e3a5f; border:1px solid #1e3a5f; padding:9px 16px; border-radius:8px; text-decoration:none; font-size:14px; }
  .report-btn { background:#1e3a5f; color:white; padding:10px 16px; border-radius:8px; text-decoration:none; font-size:14px; }
  table { width:100%; border-collapse:collapse; }
  th, td { text-align:left; padding:12px; border-bottom:1px solid #eee; font-size:14px; }
  th { color:#1e3a5f; }
  td select, td input { padding:8px; border:1px solid #ccc; border-radius:6px; }
  .save-btn { background:#1e3a5f; color:white; border:none; padding:12px 25px; border-radius:8px; cursor:pointer; margin-top:20px; }
  .success { background:#d4edda; color:#155724; padding:12px; border-radius:8px; margin-bottom:20px; }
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
  <div class="topbar"><h2>Attendance</h2><span>Welcome, Admin</span></div>

  @if(session('success'))
    <div class="success">{{ session('success') }}</div>
  @endif

  <div class="cards">
    <div class="card"><h2>{{ $present }}</h2><p>Present</p></div>
    <div class="card"><h2>{{ $absent }}</h2><p>Absent</p></div>
    <div class="card"><h2>{{ $onLeave }}</h2><p>On Leave</p></div>
    <div class="card"><h2>{{ $late }}</h2><p>Late</p></div>
  </div>

  <div class="box">
    <form method="POST" action="/attendance/store">
      @csrf
      <div class="head">
        <h3>Attendance - {{ \Carbon\Carbon::parse($date ?? $today)->format('d M Y') }}</h3>
        <div class="date-side">
          <input type="date" name="date" value="{{ $date ?? $today }}" onchange="window.location.href='/attendance?date=' + this.value">
          <a href="/attendance" class="today-btn">Today</a>
          <a href="/attendance/report" class="report-btn">Report</a>
        </div>
      </div>

      <table>
        <tr><th>ID</th><th>Name</th><th>Department</th><th>Check In</th><th>Check Out</th><th>Status</th></tr>

        @forelse($employees as $employee)
        <tr>
          <td>{{ $employee->employee_code }}</td>
          <td>{{ $employee->name }}</td>
          <td>{{ $employee->department }}</td>
          <td><input type="time" name="check_in[{{ $employee->id }}]" value="{{ $attendances[$employee->id]->check_in ?? '' }}"></td>
          <td><input type="time" name="check_out[{{ $employee->id }}]" value="{{ $attendances[$employee->id]->check_out ?? '' }}"></td>
          <td>
            <select name="status[{{ $employee->id }}]">
              <option value="Not Marked" {{ !isset($attendances[$employee->id]) ? 'selected' : '' }}>Not Marked</option>
              <option value="Present" {{ ($attendances[$employee->id]->status ?? '') == 'Present' ? 'selected' : '' }}>Present</option>
              <option value="Absent" {{ ($attendances[$employee->id]->status ?? '') == 'Absent' ? 'selected' : '' }}>Absent</option>
              <option value="Late" {{ ($attendances[$employee->id]->status ?? '') == 'Late' ? 'selected' : '' }}>Late</option>
              <option value="On Leave" {{ ($attendances[$employee->id]->status ?? '') == 'On Leave' ? 'selected' : '' }}>On Leave</option>
            </select>
          </td>
        </tr>
        @empty
        <tr><td colspan="6">No employees yet. Add employees from the Employees page first.</td></tr>
        @endforelse
      </table>

      <button class="save-btn" type="submit">Save Attendance</button>
    </form>
  </div>
</div>

</body>
</html>