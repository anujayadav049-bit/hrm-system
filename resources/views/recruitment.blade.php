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
  .form-grid { display:flex; gap:15px; flex-wrap:wrap; margin-top:15px; }
  .form-grid div { flex:1; min-width:160px; }
  .form-grid label { display:block; font-size:13px; color:#555; margin-bottom:6px; }
  .form-grid select, .form-grid input { width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; font-size:14px; }
  .add-btn { background:#1e3a5f; color:white; border:none; padding:11px 24px; border-radius:8px; cursor:pointer; margin-top:18px; font-size:14px; }
  .success { background:#d4edda; color:#155724; padding:12px; border-radius:8px; margin-bottom:20px; }
  table { width:100%; border-collapse:collapse; margin-top:15px; }
  th, td { text-align:left; padding:12px; border-bottom:1px solid #eee; font-size:14px; }
  th { color:#1e3a5f; }
  .open { color:green; font-weight:bold; }
  .closed { color:#888; font-weight:bold; }
  .selected { color:green; font-weight:bold; }
  .interview { color:orange; font-weight:bold; }
  .rejected { color:red; font-weight:bold; }
  .btn { border:none; padding:7px 14px; border-radius:6px; color:white; cursor:pointer; }
  .select-btn { background:green; }
  .reject-btn { background:red; }
  .toggle-btn { background:#1e3a5f; }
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
  <a href="/leave">Leave</a>
  <a href="/payroll">Payroll</a>
  <a href="/recruitment" class="active">Recruitment</a>
  <a href="/">Logout</a>
</div>

<div class="main">
  <div class="topbar"><h2>Recruitment</h2><span>Welcome, Admin</span></div>

  @if(session('success'))
    <div class="success">{{ session('success') }}</div>
  @endif

  <div class="cards">
    <div class="card"><h2>{{ $openJobs }}</h2><p>Open Jobs</p></div>
    <div class="card"><h2>{{ $totalCandidates }}</h2><p>Total Candidates</p></div>
    <div class="card"><h2>{{ $interviews }}</h2><p>Interviews</p></div>
    <div class="card"><h2>{{ $selected }}</h2><p>Selected</p></div>
  </div>

  <div class="box">
    <h3>Post New Job</h3>
    <form method="POST" action="/recruitment/job/store">
      @csrf
      <div class="form-grid">
        <div><label>Job Title</label><input type="text" name="title" placeholder="PHP Developer" required></div>
        <div>
          <label>Department</label>
          <select name="department" required>
            <option>IT</option><option>HR</option><option>Finance</option><option>Marketing</option><option>Operations</option>
          </select>
        </div>
        <div><label>Vacancy</label><input type="number" name="vacancy" min="1" value="1" required></div>
        <div><label>Experience</label><input type="text" name="experience" placeholder="1-2 Years"></div>
      </div>
      <button class="add-btn" type="submit">+ Post Job</button>
    </form>
  </div>

  <div class="box">
    <h3>Job Openings</h3>
    <table>
      <tr><th>Job Title</th><th>Department</th><th>Vacancy</th><th>Experience</th><th>Status</th><th>Action</th></tr>
      @forelse($jobs as $job)
      <tr>
        <td>{{ $job->title }}</td>
        <td>{{ $job->department }}</td>
        <td>{{ $job->vacancy }}</td>
        <td>{{ $job->experience ?? '-' }}</td>
        <td class="{{ strtolower($job->status) }}">{{ $job->status }}</td>
        <td>
          <form class="action-form" method="POST" action="/recruitment/job/{{ $job->id }}/toggle">
            @csrf
            <button class="btn toggle-btn" type="submit">{{ $job->status == 'Open' ? 'Close' : 'Reopen' }}</button>
          </form>
        </td>
      </tr>
      @empty
      <tr><td colspan="6">No jobs posted yet. Post one from the form above.</td></tr>
      @endforelse
    </table>
  </div>

  <div class="box">
    <h3>Add Candidate</h3>
    <form method="POST" action="/recruitment/candidate/store" enctype="multipart/form-data">
      @csrf
      <div class="form-grid">
        <div><label>Name</label><input type="text" name="name" placeholder="Candidate name" required></div>
        <div>
          <label>Applied For</label>
          <select name="job_opening_id" required>
            @foreach($jobs->where('status', 'Open') as $job)
              <option value="{{ $job->id }}">{{ $job->title }}</option>
            @endforeach
          </select>
        </div>
        <div><label>Email</label><input type="email" name="email" placeholder="candidate@gmail.com" required></div>
        <div><label>Phone</label><input type="text" name="phone" placeholder="Phone number"></div>
        <div><label>Interview Date</label><input type="date" name="interview_date"></div>
        <div><label>Resume (PDF)</label><input type="file" name="resume" accept=".pdf,.doc,.docx"></div>
      </div>
      <button class="add-btn" type="submit">Add Candidate</button>
    </form>
  </div>

  <div class="box">
    <h3>Candidates</h3>
    <table>
      <tr><th>Name</th><th>Applied For</th><th>Email</th><th>Phone</th><th>Resume</th><th>Interview Date</th><th>Status</th><th>Action</th></tr>
      @forelse($candidates as $candidate)
      <tr>
        <td>{{ $candidate->name }}</td>
        <td>{{ $candidate->jobOpening->title ?? '-' }}</td>
        <td>{{ $candidate->email }}</td>
        <td>{{ $candidate->phone ?? '-' }}</td>
        <td>
          @if($candidate->resume)
            <a href="{{ asset('storage/' . $candidate->resume) }}" target="_blank">View</a>
          @else
            -
          @endif
        </td>
        <td>{{ $candidate->interview_date ? \Carbon\Carbon::parse($candidate->interview_date)->format('d M Y') : '-' }}</td>
        <td class="{{ strtolower($candidate->status) }}">{{ $candidate->status }}</td>
        <td>
          @if($candidate->status == 'Interview')
            <form class="action-form" method="POST" action="/recruitment/candidate/{{ $candidate->id }}/status">
              @csrf
              <input type="hidden" name="status" value="Selected">
              <button class="btn select-btn" type="submit">Select</button>
            </form>
            <form class="action-form" method="POST" action="/recruitment/candidate/{{ $candidate->id }}/status">
              @csrf
              <input type="hidden" name="status" value="Rejected">
              <button class="btn reject-btn" type="submit">Reject</button>
            </form>
          @elseif($candidate->status == 'Selected' && !in_array($candidate->email, $employeeEmails))
            <form class="action-form" method="POST" action="/recruitment/candidate/{{ $candidate->id }}/convert">
              @csrf
              <button class="btn toggle-btn" type="submit">Add to Employees</button>
            </form>
          @elseif($candidate->status == 'Selected')
            <span class="selected">Employee Added</span>
          @else
            -
          @endif
        </td>
      </tr>
      @empty
      <tr><td colspan="8">No candidates yet. Add one from the form above.</td></tr>
      @endforelse
    </table>
  </div>
</div>

</body>
</html>