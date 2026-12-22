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
  .box { background:white; padding:25px; border-radius:10px; }
  table { width:100%; border-collapse:collapse; margin-top:15px; }
  th, td { text-align:left; padding:12px; border-bottom:1px solid #eee; font-size:14px; }
  th { color:#1e3a5f; }
  .approved { color:green; font-weight:bold; }
  .pending { color:orange; font-weight:bold; }
  .rejected { color:red; font-weight:bold; }
  .btn { border:none; padding:7px 14px; border-radius:6px; color:white; cursor:pointer; }
  .approve { background:green; }
  .reject { background:red; }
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

  <div class="cards">
    <div class="card"><h2>25</h2><p>Total Requests</p></div>
    <div class="card"><h2>18</h2><p>Approved</p></div>
    <div class="card"><h2>5</h2><p>Pending</p></div>
    <div class="card"><h2>2</h2><p>Rejected</p></div>
  </div>

  <div class="box">
    <h3>Leave Requests</h3>
    <table>
      <tr><th>Employee</th><th>Leave Type</th><th>From</th><th>To</th><th>Days</th><th>Status</th><th>Action</th></tr>
      <tr><td>Sneha Verma</td><td>Sick Leave</td><td>20 Dec 2026</td><td>22 Dec 2026</td><td>3</td><td class="pending">Pending</td><td><button class="btn approve">Approve</button> <button class="btn reject">Reject</button></td></tr>
      <tr><td>Rahul Sharma</td><td>Casual Leave</td><td>15 Dec 2026</td><td>16 Dec 2026</td><td>2</td><td class="approved">Approved</td><td>-</td></tr>
      <tr><td>Priya Singh</td><td>Earned Leave</td><td>10 Dec 2026</td><td>14 Dec 2026</td><td>5</td><td class="approved">Approved</td><td>-</td></tr>
      <tr><td>Amit Kumar</td><td>Casual Leave</td><td>25 Dec 2026</td><td>27 Dec 2026</td><td>3</td><td class="pending">Pending</td><td><button class="btn approve">Approve</button> <button class="btn reject">Reject</button></td></tr>
      <tr><td>Neha Gupta</td><td>Sick Leave</td><td>05 Dec 2026</td><td>05 Dec 2026</td><td>1</td><td class="rejected">Rejected</td><td>-</td></tr>
    </table>
  </div>
</div>

</body>
</html>