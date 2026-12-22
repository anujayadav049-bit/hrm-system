<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>NexInfoSoft HRM - Employees</title>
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
  .box { background:white; padding:25px; border-radius:10px; margin-bottom:25px; }
  .head { display:flex; justify-content:space-between; margin-bottom:15px; }
  .head input { padding:10px; width:250px; border:1px solid #ccc; border-radius:8px; }
  .add-btn { background:#1e3a5f; color:white; border:none; padding:10px 18px; border-radius:8px; cursor:pointer; }
  table { width:100%; border-collapse:collapse; }
  th, td { text-align:left; padding:12px; border-bottom:1px solid #eee; font-size:14px; }
  th { color:#1e3a5f; }
  .active-status { color:green; font-weight:bold; }
  .leave-status { color:orange; font-weight:bold; }
  .form-grid { display:flex; gap:15px; flex-wrap:wrap; margin-top:15px; }
  .form-grid input, .form-grid select { flex:1; min-width:180px; padding:11px; border:1px solid #ccc; border-radius:8px; }
  .success { background:#d4edda; color:#155724; padding:12px; border-radius:8px; margin-bottom:20px; }
  .error { background:#f8d7da; color:#721c24; padding:12px; border-radius:8px; margin-bottom:20px; }
  .action-btn { display:inline-block; padding:6px 12px; border-radius:6px; text-decoration:none; font-size:13px; color:white; border:none; cursor:pointer; }
  .view-btn { background:#2c5282; }
  .edit-btn { background:#dd6b20; }
  .delete-btn { background:#c53030; }
</style>
</head>
<body>

<div class="sidebar">
  <h1>NexInfoSoft</h1>
  <p>Human Resource Management</p>
  <a href="/dashboard">Dashboard</a>
  <a href="/employees" class="active">Employees</a>
  <a href="/attendance">Attendance</a>
  <a href="/leave">Leave</a>
  <a href="/payroll">Payroll</a>
  <a href="/recruitment">Recruitment</a>
  <a href="/">Logout</a>
</div>

<div class="main">
  <div class="topbar"><h2>Employees</h2><span>Welcome, Admin</span></div>

  @if(session('success'))
    <div class="success">{{ session('success') }}</div>
  @endif

  @if($errors->any())
    <div class="error">{{ $errors->first() }}</div>
  @endif

  <div class="box" id="addForm" style="display:{{ $errors->any() ? 'block' : 'none' }};">
    <h3>Add New Employee</h3>
    <form method="POST" action="/employees/store">
      @csrf
      <div class="form-grid">
        <input type="text" name="name" placeholder="Employee Name" value="{{ old('name') }}" required>
        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
        <input type="text" name="phone" placeholder="Phone" value="{{ old('phone') }}">
        <select name="department" required>
          <option value="">Select Department</option>
          <option @selected(old('department') == 'IT')>IT</option>
          <option @selected(old('department') == 'HR')>HR</option>
          <option @selected(old('department') == 'Sales')>Sales</option>
          <option @selected(old('department') == 'Finance')>Finance</option>
          <option @selected(old('department') == 'Marketing')>Marketing</option>
        </select>
        <input type="text" name="designation" placeholder="Designation" value="{{ old('designation') }}" required>
        <input type="date" name="joining_date" value="{{ old('joining_date') }}" required>
        <input type="number" name="salary" placeholder="Salary" value="{{ old('salary') }}">
        <button class="add-btn" type="submit">Save Employee</button>
      </div>
    </form>
  </div>

  <div class="box">
    <div class="head">
      <form method="GET" action="/employees" style="display:flex; gap:10px;">
        <input type="text" name="search" placeholder="Search employee..." value="{{ request('search') }}">
        <button class="add-btn" type="submit">Search</button>
        @if(request('search'))
          <a href="/employees" class="add-btn" style="text-decoration:none;">Clear</a>
        @endif
      </form>
      <button class="add-btn" onclick="toggleForm()">+ Add Employee</button>
    </div>

    <table>
      <tr>
        <th>Code</th>
        <th>Name</th>
        <th>Email</th>
        <th>Department</th>
        <th>Designation</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
      @forelse($employees as $employee)
      <tr>
        <td>{{ $employee->employee_code }}</td>
        <td>{{ $employee->name }}</td>
        <td>{{ $employee->email }}</td>
        <td>{{ $employee->department }}</td>
        <td>{{ $employee->designation }}</td>
        <td class="active-status">{{ $employee->status }}</td>
        <td>
          <a href="/employees/{{ $employee->id }}" class="action-btn view-btn">View</a>
          <a href="/employees/{{ $employee->id }}/edit" class="action-btn edit-btn">Edit</a>
          <form method="POST" action="/employees/{{ $employee->id }}" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this employee?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="action-btn delete-btn">Delete</button>
          </form>
        </td>
      </tr>
      @empty
      <tr><td colspan="7">No employees found. Click + Add Employee to add one.</td></tr>
      @endforelse
    </table>
  </div>
</div>

<script>
function toggleForm() {
    var form = document.getElementById('addForm');
    if (form.style.display === 'none') {
        form.style.display = 'block';
        form.scrollIntoView({ behavior: 'smooth' });
    } else {
        form.style.display = 'none';
    }
}
</script>

</body>
</html>