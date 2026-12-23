<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>NexInfoSoft HRM - Employee Dashboard</title>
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
  .back-btn { background:white; color:#1e3a5f; border:1px solid #1e3a5f; padding:9px 16px; border-radius:8px; text-decoration:none; font-size:14px; margin-left:15px; }
  .back-btn:hover { background:#1e3a5f; color:white; }
  .cards { display:flex; gap:20px; margin-bottom:25px; }
  .card { background:white; flex:1; padding:25px; border-radius:10px; }
  .card h2 { color:#1e3a5f; font-size:30px; }
  .card p { color:#777; margin-top:5px; }
  .box { background:white; padding:25px; border-radius:10px; margin-bottom:25px; }
  .success { background:#d4edda; color:#155724; padding:12px; border-radius:8px; margin-bottom:20px; }
  table { width:100%; border-collapse:collapse; margin-top:15px; }
  th, td { text-align:left; padding:12px; border-bottom:1px solid #eee; font-size:14px; }
  th { color:#1e3a5f; }
  .present { color:green; font-weight:bold; }
  .absent { color:red; font-weight:bold; }
  .approved { color:green; font-weight:bold; }
  .pending { color:orange; font-weight:bold; }
  .rejected { color:red; font-weight:bold; }
  label { font-size:14px; }
  input, select, textarea { width:100%; padding:11px; margin:6px 0 15px; border:1px solid #ccc; border-radius:8px; }
  .btn { background:#1e3a5f; color:white; border:none; padding:12px 25px; border-radius:8px; cursor:pointer; }
</style>
</head>
<body>

<div class="sidebar">
  <h1>NexInfoSoft</h1>
  <p>Human Resource Management</p>
  <a href="/employee-dashboard" class="active">My Dashboard</a>
  <a href="#profile">My Profile</a>
  <a href="#attendance">My Attendance</a>
  <a href="#leave">Apply Leave</a>
  <a href="#payslip">My Payslip</a>
  <a href="/employee-logout">Logout</a>
</div>

<div class="main">
  <div class="topbar"><h2>Employee Dashboard</h2><span>Welcome, {{ $employee->name }} <a href="/employee-logout" class="back-btn">Logout</a></span></div>

  @if(session('success'))
    <div class="success">{{ session('success') }}</div>
  @endif

  <div class="cards">
    <div class="card"><h2>{{ $presentDays }}</h2><p>Present Days (This Month)</p></div>
    <div class="card"><h2>{{ $absentDays }}</h2><p>Absent Days (This Month)</p></div>
    <div class="card"><h2>{{ $leaveBalance }}</h2><p>Leave Balance</p></div>
    <div class="card"><h2>Rs. {{ number_format($employee->salary ?? 0) }}</h2><p>Monthly Salary</p></div>
  </div>

  <div class="box" id="profile">
    <h3>My Profile</h3>
    <table>
      <tr><th>Employee ID</th><td>{{ $employee->employee_code }}</td><th>Name</th><td>{{ $employee->name }}</td></tr>
      <tr><th>Email</th><td>{{ $employee->email }}</td><th>Phone</th><td>{{ $employee->phone ?? '-' }}</td></tr>
      <tr><th>Department</th><td>{{ $employee->department }}</td><th>Designation</th><td>{{ $employee->designation }}</td></tr>
      <tr><th>Joining Date</th><td>{{ $employee->joining_date ? \Carbon\Carbon::parse($employee->joining_date)->format('d M Y') : '-' }}</td><th>Status</th><td class="present">{{ $employee->status }}</td></tr>
    </table>
  </div>

  <div class="box" id="attendance">
    <h3>My Attendance</h3>
    <table>
      <tr><th>Date</th><th>Check In</th><th>Check Out</th><th>Status</th></tr>
      @forelse($attendances as $attendance)
      <tr>
        <td>{{ \Carbon\Carbon::parse($attendance->date)->format('d M Y') }}</td>
        <td>{{ $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->format('h:i A') : '-' }}</td>
        <td>{{ $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->format('h:i A') : '-' }}</td>
        <td class="{{ strtolower($attendance->status) }}">{{ $attendance->status }}</td>
      </tr>
      @empty
      <tr><td colspan="4">No attendance records yet.</td></tr>
      @endforelse
    </table>
  </div>

  <div class="box" id="leave">
    <h3>Apply Leave</h3><br>
    <form method="POST" action="/employee-leave">
      @csrf
      <label>Leave Type</label>
      <select name="leave_type">
        <option>Casual Leave</option><option>Sick Leave</option><option>Earned Leave</option>
      </select>
      <label>From Date</label>
      <input type="date" name="from_date" required>
      <label>To Date</label>
      <input type="date" name="to_date" required>
      <label>Reason</label>
      <textarea name="reason" placeholder="Write reason"></textarea>
      <button class="btn" type="submit">Submit Leave Request</button>
    </form>

    <h3 style="margin-top:30px;">My Leave Requests</h3>
    <table>
      <tr><th>Type</th><th>From</th><th>To</th><th>Reason</th><th>Status</th></tr>
      @forelse($leaves as $leave)
      <tr>
        <td>{{ $leave->leave_type }}</td>
        <td>{{ \Carbon\Carbon::parse($leave->from_date)->format('d M Y') }}</td>
        <td>{{ \Carbon\Carbon::parse($leave->to_date)->format('d M Y') }}</td>
        <td>{{ $leave->reason ?? '-' }}</td>
        <td class="{{ strtolower($leave->status) }}">{{ $leave->status }}</td>
      </tr>
      @empty
      <tr><td colspan="5">No leave requests yet.</td></tr>
      @endforelse
    </table>
  </div>

  <div class="box" id="payslip">
    <h3>My Payslip</h3>
    @if($payroll)
    <table>
      <tr><th>Month</th><td>{{ $payroll->month }}</td></tr>
      <tr><th>Basic Salary</th><td>Rs. {{ number_format($payroll->basic_salary) }}</td></tr>
      <tr><th>Allowance</th><td>Rs. {{ number_format($payroll->allowance) }}</td></tr>
      <tr><th>Deduction</th><td>Rs. {{ number_format($payroll->deduction) }}</td></tr>
      <tr><th>Net Salary</th><td><b>Rs. {{ number_format($payroll->net_salary) }}</b></td></tr>
    </table>
    @else
    <p style="margin-top:15px;color:#777;">No payslip generated yet.</p>
    @endif
  </div>
</div>

</body>
</html>