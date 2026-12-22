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
  .head { display:flex; justify-content:space-between; margin-bottom:15px; }
  .head select { padding:10px; border:1px solid #ccc; border-radius:8px; }
  table { width:100%; border-collapse:collapse; }
  th, td { text-align:left; padding:12px; border-bottom:1px solid #eee; font-size:14px; }
  th { color:#1e3a5f; }
  .paid { color:green; font-weight:bold; }
  .pending { color:orange; font-weight:bold; }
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
    <div class="card"><h2>Rs. 8,50,000</h2><p>Total Salary</p></div>
    <div class="card"><h2>110</h2><p>Paid</p></div>
    <div class="card"><h2>10</h2><p>Pending</p></div>
  </div>

  <div class="box">
    <div class="head">
      <h3>Salary Details</h3>
      <select><option>December 2026</option><option>November 2026</option><option>October 2026</option></select>
    </div>
    <table>
      <tr><th>ID</th><th>Name</th><th>Basic Salary</th><th>Allowance</th><th>Deduction</th><th>Net Salary</th><th>Status</th></tr>
      <tr><td>EMP001</td><td>Rahul Sharma</td><td>Rs. 40,000</td><td>Rs. 8,000</td><td>Rs. 2,000</td><td><b>Rs. 46,000</b></td><td class="paid">Paid</td></tr>
      <tr><td>EMP002</td><td>Priya Singh</td><td>Rs. 35,000</td><td>Rs. 7,000</td><td>Rs. 1,500</td><td><b>Rs. 40,500</b></td><td class="paid">Paid</td></tr>
      <tr><td>EMP003</td><td>Amit Kumar</td><td>Rs. 60,000</td><td>Rs. 12,000</td><td>Rs. 3,000</td><td><b>Rs. 69,000</b></td><td class="paid">Paid</td></tr>
      <tr><td>EMP004</td><td>Sneha Verma</td><td>Rs. 38,000</td><td>Rs. 7,500</td><td>Rs. 4,000</td><td><b>Rs. 41,500</b></td><td class="pending">Pending</td></tr>
      <tr><td>EMP005</td><td>Vikash Yadav</td><td>Rs. 32,000</td><td>Rs. 6,000</td><td>Rs. 1,200</td><td><b>Rs. 36,800</b></td><td class="paid">Paid</td></tr>
    </table>
  </div>
</div>

</body>
</html>