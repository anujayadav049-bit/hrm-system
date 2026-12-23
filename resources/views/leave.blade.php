<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>NexInfoSoft HRM - Leave</title>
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
  .box { background:white; padding:25px; border-radius:10px; margin-bottom:25px; }
  .form-grid { display:flex; gap:15px; flex-wrap:wrap; margin-top:15px; }
  .form-grid div { flex:1; min-width:160px; }
  .form-grid label { display:block; font-size:13px; color:#555; margin-bottom:6px; }
  .form-grid select, .form-grid input { width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; font-size:14px; }
  .add-btn { background:#1e3a5f; color:white; border:none; padding:11px 24px; border-radius:8px; cursor:pointer; margin-top:18px; font-size:14px; }
  .success { background:#d4edda; color:#155724; padding:12px; border-radius:8px; margin-bottom:20px; }
  table { width:100%; border-collapse:collapse; margin-top:15px; }
  th, td { text-align:left; padding:12px; border-bottom:1px solid #eee; font-size:14px; }
  th { color:#1e3a5f; }
  .approved { color:green; font-weight:bold; }
  .pending { color:orange; font-weight:bold; }
  .rejected { color:red; font-weight:bold; }
  .btn { border:none; padding:7px 14px; border-radius:6px; color:white; cursor:pointer; }
  .approve { background:green; }
  .reject { background:red; }
  .action-form { display:inline; }
</style>
</head>
<body>

<div class="sidebar">
  <h1>NexInfoSoft</h1>
  <p>Human Resource Management</p>
  <a href="/dashboard">Dashboard</a>
  <a href="/employees">Employees</a>
  <a href="/attendance">Attendance</a>
  <a href="/leave" class="active">Leave</a>
  <a href="/payroll">Payroll</a>
  <a href="/recruitment">Recruitment</a>
  <a href="/">Logout</a>
</div>

<div class="main">
  <div class="topbar"><h2>Leave Management</h2><span>Welcome, Admin</span></div>

  @if(session('success'))
    <div class="success">{{ session('success') }}</div>
  @endif

  <div class="cards">
    <div class="card"><h2>{{ $total }}</h2><p>Total Requests</p></div>
    <div class="card"><h2>{{ $approved }}</h2><p>Approved</p></div>
    <div class="card"><h2>{{ $pending }}</h2><p>Pending</p></div>
    <div class="card"><h2>{{ $rejected }}</h2><p>Rejected</p></div>
  </div>

  <div class="box">
    <h3>Add Leave Request</h3>
    <form method="POST" action="/leave/store">
      @csrf
      <div class="form-grid">
        <div>
          <label>Employee</label>
          <select name="employee_id" required>
            @foreach($employees as $employee)
              <option value="{{ $employee->id }}">{{ $employee->name }} ({{ $employee->employee_code }})</option>
            @endforeach
          </select>
        </div>
        <div>
          <label>Leave Type</label>
          <select name="leave_type" required>
            <option>Sick Leave</option>
            <option>Casual Leave</option>
            <option>Earned Leave</option>
          </select>
        </div>
        <div>
          <label>From Date</label>
          <input type="date" name="from_date" required>
        </div>
        <div>
          <label>To Date</label>
          <input type="date" name="to_date" required>
        </div>
        <div>
          <label>Reason</label>
          <input type="text" name="reason" placeholder="Reason for leave">
        </div>
      </div>
      <button class="add-btn" type="submit">Add Request</button>
    </form>
  </div>

  <div class="box">
    <h3>Leave Requests</h3>
    <table>
      <tr><th>Employee</th><th>Leave Type</th><th>From</th><th>To</th><th>Days</th><th>Reason</th><th>Status</th><th>Action</th></tr>
      @forelse($leaves as $leave)
      <tr>
        <td>{{ $leave->employee->name ?? '-' }}</td>
        <td>{{ $leave->leave_type }}</td>
        <td>{{ \Carbon\Carbon::parse($leave->from_date)->format('d M Y') }}</td>
        <td>{{ \Carbon\Carbon::parse($leave->to_date)->format('d M Y') }}</td>
        <td>{{ \Carbon\Carbon::parse($leave->from_date)->diffInDays(\Carbon\Carbon::parse($leave->to_date)) + 1 }}</td>
        <td>{{ $leave->reason ?? '-' }}</td>
        <td class="{{ strtolower($leave->status) }}">{{ $leave->status }}</td>
        <td>
          @if($leave->status == 'Pending')
            <form class="action-form" method="POST" action="/leave/{{ $leave->id }}/status">
              @csrf
              <input type="hidden" name="status" value="Approved">
              <button class="btn approve" type="submit">Approve</button>
            </form>
            <form class="action-form" method="POST" action="/leave/{{ $leave->id }}/status">
              @csrf
              <input type="hidden" name="status" value="Rejected">
              <button class="btn reject" type="submit">Reject</button>
            </form>
          @else
            -
          @endif
        </td>
      </tr>
      @empty
      <tr><td colspan="8">No leave requests yet. Add one from the form above.</td></tr>
      @endforelse
    </table>
  </div>
</div>

</body>
</html>