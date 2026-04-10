<!-- 
  ==========================================================
  FILE: login.html
  Description: User login page with dark green theme
  ==========================================================
-->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | LearnSmart</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', system-ui; background: #F9FBF9; color: #0A0F0C; }
    :root { --dark-green: #0F2B14; --accent-green: #2A6E3A; }
    .navbar { background-color: #0F2B14; padding: 18px 32px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; color: white; }
    .navbar h2 { color: white; margin: 0; }
    .nav-links a { color: #E6F0E8; text-decoration: none; margin-left: 28px; font-weight: 500; }
    .nav-links a:hover { color: white; text-decoration: underline; }
    .container { max-width: 500px; margin: 60px auto; background: white; padding: 40px 32px; border-radius: 32px; box-shadow: 0 20px 35px rgba(0,0,0,0.05); border: 1px solid #E2E8E2; }
    h2 { color: var(--dark-green); margin-bottom: 8px; }
    .input-group { margin-bottom: 24px; }
    label { display: block; font-weight: 600; margin-bottom: 8px; color: #1A3A24; }
    input { width: 100%; padding: 14px 16px; border: 1px solid #CBD5C0; border-radius: 28px; font-size: 1rem; outline: none; transition: 0.2s; }
    input:focus { border-color: var(--accent-green); box-shadow: 0 0 0 2px rgba(42,110,58,0.2); }
    .btn { background-color: var(--dark-green); color: white; border: none; padding: 14px; width: 100%; border-radius: 40px; font-weight: bold; font-size: 1rem; cursor: pointer; transition: 0.2s; }
    .btn:hover { background-color: var(--accent-green); }
    .footer { background-color: var(--dark-green); color: #CCDDCC; text-align: center; padding: 24px; margin-top: 60px; }
    a { color: var(--accent-green); text-decoration: none; }
  </style>
</head>
<body>
  <div class="navbar"><h2>LearnSmart</h2><div class="nav-links"><a href="index.html">Home</a><a href="about.html">About</a><a href="services.html">Services</a><a href="contact.html">Contact</a><a href="login.html">Login</a><a href="register.html">Register</a><a href="dashboard.html">Dashboard</a></div></div>
  <div class="container">
    <h2>Welcome Back</h2>
    <p style="margin-bottom: 32px;">Log in to continue your personalized learning journey</p>
    <form>
      <div class="input-group"><label>Email address</label><input type="email" placeholder="student@example.com" required></div>
      <div class="input-group"><label>Password</label><input type="password" placeholder="••••••••" required></div>
      <button type="submit" class="btn">Sign In</button>
      <p style="text-align: center; margin-top: 24px;">Don't have an account? <a href="register.html">Create account</a></p>
    </form>
  </div>
  <div class="footer"><p>© 2026 LearnSmart — Empower your future</p></div>
</body>
</html>