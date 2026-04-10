<!-- 
  ==========================================================
  FILE: register.html
  Description: Registration / Signup page
  ==========================================================
-->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register | LearnSmart</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', system-ui; background: #F9FBF9; }
    :root { --dark-green: #0F2B14; --accent-green: #2A6E3A; }
    .navbar { background-color: #0F2B14; padding: 18px 32px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; color: white; }
    .navbar h2 { color: white; }
    .nav-links a { color: #E6F0E8; text-decoration: none; margin-left: 28px; }
    .nav-links a:hover { text-decoration: underline; color: white; }
    .container { max-width: 550px; margin: 50px auto; background: white; padding: 40px; border-radius: 32px; box-shadow: 0 12px 28px rgba(0,0,0,0.05); }
    h2 { color: var(--dark-green); margin-bottom: 8px; }
    .input-group { margin-bottom: 20px; }
    label { font-weight: 600; display: block; margin-bottom: 8px; color: #1A3A24; }
    input { width: 100%; padding: 12px 16px; border-radius: 28px; border: 1px solid #CBD5C0; font-size: 1rem; }
    .btn { background: var(--dark-green); color: white; width: 100%; padding: 14px; border-radius: 40px; font-weight: bold; border: none; cursor: pointer; font-size: 1rem; }
    .btn:hover { background: var(--accent-green); }
    .footer { background: var(--dark-green); color: #CCDDCC; text-align: center; padding: 24px; margin-top: 50px; }
    a { color: var(--accent-green); }
  </style>
</head>
<body>
  <div class="navbar"><h2>LearnSmart</h2><div class="nav-links"><a href="index.html">Home</a><a href="about.html">About</a><a href="services.html">Services</a><a href="contact.html">Contact</a><a href="login.html">Login</a><a href="register.html">Register</a><a href="dashboard.html">Dashboard</a></div></div>
  <div class="container">
    <h2>Create Account</h2>
    <p style="margin-bottom: 32px;">Start your personalized learning experience today</p>
    <form>
      <div class="input-group"><label>Full Name</label><input type="text" placeholder="John Doe" required></div>
      <div class="input-group"><label>Email Address</label><input type="email" placeholder="hello@learnsmart.com" required></div>
      <div class="input-group"><label>Password</label><input type="password" placeholder="Create a strong password" required></div>
      <div class="input-group"><label>Confirm Password</label><input type="password" placeholder="Confirm password" required></div>
      <button type="submit" class="btn">Register & Get Started</button>
      <p style="text-align: center; margin-top: 24px;">Already have an account? <a href="login.html">Sign in</a></p>
    </form>
  </div>
  <div class="footer"><p>© 2026 LearnSmart — Join the smart learning revolution</p></div>
</body>
</html>