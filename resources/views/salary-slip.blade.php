<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>NexInfoSoft HRM - Salary Slip</title>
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
  .actions { max-width:850px; margin:0 auto 20px; display:flex; justify-content:space-between; }
  .back-btn { background:white; color:#1e3a5f; border:1px solid #1e3a5f; padding:10px 18px; border-radius:8px; text-decoration:none; font-size:14px; }
  .print-btn { background:#1e3a5f; color:white; border:none; padding:11px 22px; border-radius:8px; cursor:pointer; font-size:14px; }
  .sheet { background:white; padding:35px; border-radius:10px; max-width:850px; margin:0 auto; }
  .sheet-head { text-align:center; border-bottom:3px solid #1e3a5f; padding-bottom:15px; margin-bottom:20px; }
  .sheet-head h1 { color:#1e3a5f; font-size:28px; }
  .sheet-head p { color:#777; font-size:13px; margin-top:4px; }
  .sheet-head h3 { margin-top:12px; font-size:17px; letter-spacing:1px; }
  .emp-info { width:100%; border-collapse:collapse; margin-bottom:20px; }
  .emp-info td { padding:8px 10px; font-size:14px; border:1px solid #ddd; }
  .emp-info td.label { background:#eef2f7; color:#1e3a5f; font-weight:bold; width:18%; }
  .cols { display:flex; gap:20px; }
  .cols > div { flex:1; }
  .cols h4 { background:#1e3a5f; color:white; padding:9px 12px; font-size:14px; }
  table.pay { width:100%; border-collapse:collapse; }
  table.pay td { padding:9px 12px; font-size:14px; border-bottom:1px solid #eee; }
  table.pay td.amount { text-align:right; }
  table.pay tr.total td { font-weight:bold; color:#1e3a5f; border-top:2px solid #1e3a5f; }
  .net { background:#eef2f7; border:2px solid #1e3a5f; border-radius:8px; padding:18px 22px; margin-top:22px; display:flex; justify-content:space-between; align-items:center; }
  .net h2 { color:#1e3a5f; font-size:26px; }
  .net p { color:#555; font-size:13px; }
  .sign { display:flex; justify-content:space-between; margin-top:55px; font-size:13px; color:#555; }
  .sign div { border-top:1px solid #999; padding-top:6px; width:200px; text-align:center; }
  @page { size:A4; margin:12mm; }
  @media print {
        * { -webkit-print-color-adjust:exact; print-color-adjust:exact; }
    body { background:white; }
    .sidebar, .topbar, .actions { display:none; }
    .main { margin-left:0; padding:0; }
    .sheet { border-radius:0; padding:0; max-width:100%; }
  }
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
  <div class="topbar"><h2>Salary Slip</h2><span>Welcome, Admin</span></div>

  <div class="actions">
    <a href="/payroll?month={{ $month }}" class="back-btn">Back to Payroll</a>
    <button class="print-btn" onclick="window.print()">Print / PDF</button>
  </div>

  <div class="sheet">
    <div class="sheet-head">
      <h1>NexInfoSoft</h1>
      <p>Human Resource Management</p>
      <h3>SALARY SLIP - {{ strtoupper($start->format('F Y')) }}</h3>
    </div>

    <table class="emp-info">
      <tr>
        <td class="label">Employee</td><td>{{ $employee->name }}</td>
        <td class="label">Employee ID</td><td>{{ $employee->employee_code }}</td>
      </tr>
      <tr>
        <td class="label">Department</td><td>{{ $employee->department }}</td>
        <td class="label">Designation</td><td>{{ $employee->designation }}</td>
      </tr>
      <tr>
        <td class="label">Present Days</td><td>{{ $present }} / {{ $daysInMonth }}</td>
        <td class="label">Absent / Leave</td><td>{{ $absent }} / {{ $onLeave }}</td>
      </tr>
    </table>

    <div class="cols">
      <div>
        <h4>Earnings</h4>
        <table class="pay">
          <tr><td>Basic Salary</td><td class="amount">Rs. {{ number_format($basic) }}</td></tr>
          <tr><td>Allowance (20%)</td><td class="amount">Rs. {{ number_format($allowance) }}</td></tr>
          <tr class="total"><td>Gross Salary</td><td class="amount">Rs. {{ number_format($gross) }}</td></tr>
        </table>
      </div>
      <div>
        <h4>Deductions</h4>
        <table class="pay">
          <tr><td>PF (12%)</td><td class="amount">Rs. {{ number_format($pf) }}</td></tr>
          <tr><td>Absent Deduction ({{ $absent }} days)</td><td class="amount">Rs. {{ number_format($absentDeduction) }}</td></tr>
          <tr class="total"><td>Total Deduction</td><td class="amount">Rs. {{ number_format($deduction) }}</td></tr>
        </table>
      </div>
    </div>

    <div class="net">
      <div><p>Net Salary Payable</p><p>{{ $start->format('F Y') }}</p></div>
      <h2>Rs. {{ number_format($net) }}</h2>
    </div>

    <div class="sign">
      <div>Employee Signature</div>
      <div>HR Signature</div>
    </div>
  </div>
</div>

</body>
</html>