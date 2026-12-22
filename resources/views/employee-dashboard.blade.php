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
  table { width:100%; border-collapse:collapse; margin-top:15px; }
  th, td { text-align:left; padding:12px; border-bottom:1px solid #eee; font-size:14px; }
  th { color:#1e3a5f; }
  .present { color:green; font-weight:bold; }
  .approved { color:green; font-weight:bold; }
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
  <a href="/employee-login">Back to Login</a>
  <a href="/employee-login">Logout</a>
</div>

<div class="main">
  <div class="topbar"><h2>Employee Dashboard</h2><span>Welcome, Rahul Sharma <a href="/employee-login" class="back-btn">← Back to Login</a></span></div>

  <div class="cards">
    <div class="card"><h2>22</h2><p>Present Days</p></div>
    <div class="card"><h2>2</h2><p>Absent Days</p></div>
    <div class="card"><h2>12</h2><p>Leave Balance</p></div>
    <div class="card"><h2>Rs. 46,000</h2><p>Monthly Salary</p></div>
  </div>

  <div class="box" id="profile">
    <h3>My Profile</h3>
    <table>
      <tr><th>Employee ID</th><td>EMP001</td><th>Name</th><td>Rahul Sharma</td></tr>
      <tr><th>Email</th><td>rahul@nexinfosoft.com</td><th>Phone</th><td>98765 43210</td></tr>
      <tr><th>Department</th><td>IT</td><th>Designation</th><td>Developer</td></tr>
      <tr><th>Joining Date</th><td>01 Jan 2025</td><th>Status</th><td class="present">Active</td></tr>
    </table>
  </div>

  <div class="box" id="attendance">
    <h3>My Attendance</h3>
    <table>
      <tr><th>Date</th><th>Check In</th><th>Check Out</th><th>Status</th></tr>
      <tr><td>21 Dec 2026</td><td>09:02 AM</td><td>06:05 PM</td><td class="present">Present</td></tr>
      <tr><td>20 Dec 2026</td><td>08:58 AM</td><td>06:00 PM</td><td class="present">Present</td></tr>
      <tr><td>19 Dec 2026</td><td>09:05 AM</td><td>06:10 PM</td><td class="present">Present</td></tr>
    </table>
  </div>

  <div class="box" id="leave">
    <h3>Apply Leave</h3><br>
    <label>Leave Type</label>
    <select><option>Casual Leave</option><option>Sick Leave</option><option>Earned Leave</option></select>
    <label>From Date</label>
    <input type="date">
    <label>To Date</label>
    <input type="date">
    <label>Reason</label>
    <textarea placeholder="Write reason"></textarea>
    <button class="btn">Submit Leave Request</button>
  </div>

  <div class="box" id="payslip">
    <h3>My Payslip - December 2026</h3>
    <table>
      <tr><th>Basic Salary</th><td>Rs. 40,000</td></tr>
      <tr><th>Allowance</th><td>Rs. 8,000</td></tr>
      <tr><th>Deduction</th><td>Rs. 2,000</td></tr>
      <tr><th>Net Salary</th><td><b>Rs. 46,000</b></td></tr>
    </table>
  </div>
</div>

</body>
</html>