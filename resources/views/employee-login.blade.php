<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>NexInfoSoft HRM - Employee Login</title>
<style>
    * { margin:0; padding:0; box-sizing:border-box; font-family: Arial, sans-serif; }
  body { background:#eef2f7; display:flex; justify-content:center; align-items:center; height:100vh; }
  .login-box { background:white; width:380px; padding:35px; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,0.1); }
  .logo { text-align:center; margin-bottom:25px; }
  .logo h1 { color:#1e3a5f; font-size:30px; }
  .logo p { color:#777; font-size:13px; margin-top:5px; }
  .tabs { display:flex; margin-bottom:20px; border:1px solid #ddd; border-radius:8px; overflow:hidden; }
  .tabs a { flex:1; text-decoration:none; }
  .tabs button { width:100%; padding:11px; border:none; background:white; cursor:pointer; font-size:15px; }
  .tabs .active { background:#1e3a5f; color:white; }
  label { font-size:14px; color:#333; }
  input { width:100%; padding:12px; margin:6px 0 16px; border:1px solid #ccc; border-radius:8px; }
  .login-btn { width:100%; padding:13px; background:#1e3a5f; color:white; border:none; border-radius:8px; font-size:16px; cursor:pointer; }
  .forgot { text-align:center; margin-top:15px; font-size:13px; }
  .forgot a { color:#1e3a5f; text-decoration:none; }
</style>
</head>
<body>
<div class="login-box">
  <div class="logo">
    <h1>NexInfoSoft</h1>
    <p>Human Resource Management</p>
  </div>
  <div class="tabs">
    <a href="/"><button type="button">Admin Login</button></a>
    <a href="/employee-login"><button class="active" type="button">Employee Login</button></a>
  </div>
     @if(session('error'))
    <div style="background:#f8d7da;color:#721c24;padding:12px;border-radius:8px;margin-bottom:15px;font-size:14px;">{{ session('error') }}</div>
  @endif
  <form method="POST" action="/employee-login">
    @csrf
    <label>Email</label>
    <input type="email" name="email" placeholder="Enter your email" required>
    <label>Password</label>
    <input type="password" name="password" placeholder="Enter your password" required>
    <button class="login-btn" type="submit">Login</button>
  </form>
  <div class="forgot"><a href="#">Forgot Password?</a></div>
</div>
</body>
</html>