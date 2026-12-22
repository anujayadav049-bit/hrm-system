<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>NexInfoSoft HRM - Recruitment</title>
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
  .head { display:flex; justify-content:space-between; margin-bottom:15px; }
  .add-btn { background:#1e3a5f; color:white; border:none; padding:10px 18px; border-radius:8px; cursor:pointer; }
  table { width:100%; border-collapse:collapse; }
  th, td { text-align:left; padding:12px; border-bottom:1px solid #eee; font-size:14px; }
  th { color:#1e3a5f; }
  .open { color:green; font-weight:bold; }
  .selected { color:green; font-weight:bold; }
  .interview { color:orange; font-weight:bold; }
  .rejected { color:red; font-weight:bold; }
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
  <a href="/payroll">Payroll</a>
  <a href="/recruitment" class="active">Recruitment</a>
  <a href="/">Logout</a>
</div>

<div class="main">
  <div class="topbar"><h2>Recruitment</h2><span>Welcome, Admin</span></div>

  <div class="cards">
    <div class="card"><h2>6</h2><p>Open Jobs</p></div>
    <div class="card"><h2>85</h2><p>Total Candidates</p></div>
    <div class="card"><h2>12</h2><p>Interviews</p></div>
    <div class="card"><h2>5</h2><p>Selected</p></div>
  </div>

  <div class="box">
    <div class="head"><h3>Job Openings</h3><button class="add-btn">+ Post New Job</button></div>
    <table>
      <tr><th>Job Title</th><th>Department</th><th>Vacancy</th><th>Experience</th><th>Status</th></tr>
      <tr><td>PHP Developer</td><td>IT</td><td>3</td><td>1-2 Years</td><td class="open">Open</td></tr>
      <tr><td>HR Executive</td><td>HR</td><td>1</td><td>Fresher</td><td class="open">Open</td></tr>
      <tr><td>UI Designer</td><td>IT</td><td>2</td><td>1 Year</td><td class="open">Open</td></tr>
    </table>
  </div>

  <div class="box">
    <h3>Candidates</h3>
    <table>
      <tr><th>Name</th><th>Applied For</th><th>Email</th><th>Interview Date</th><th>Status</th></tr>
      <tr><td>Karan Mehta</td><td>PHP Developer</td><td>karan@gmail.com</td><td>23 Dec 2026</td><td class="interview">Interview</td></tr>
      <tr><td>Anjali Roy</td><td>HR Executive</td><td>anjali@gmail.com</td><td>22 Dec 2026</td><td class="selected">Selected</td></tr>
      <tr><td>Rohit Pal</td><td>UI Designer</td><td>rohit@gmail.com</td><td>24 Dec 2026</td><td class="interview">Interview</td></tr>
      <tr><td>Simran Kaur</td><td>PHP Developer</td><td>simran@gmail.com</td><td>20 Dec 2026</td><td class="rejected">Rejected</td></tr>
    </table>
  </div>
</div>

</body>
</html>