<!-- 
  ==========================================================
  FILE: services.html
  Description: Services offered by LearnSmart
  ==========================================================
-->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Services | LearnSmart</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', system-ui; background: #F9FBF9; }
    :root { --dark-green: #0F2B14; --accent-green: #2A6E3A; }
    .navbar { background-color: #0F2B14; padding: 18px 32px; display: flex; justify-content: space-between; flex-wrap: wrap; }
    .nav-links a { color: #E6F0E8; text-decoration: none; margin-left: 28px; }
    .container { max-width: 1200px; margin: 60px auto; padding: 0 24px; }
    .service-grid { display: flex; flex-wrap: wrap; gap: 32px; margin-top: 48px; }
    .service-card { background: white; border-radius: 28px; padding: 32px; flex: 1; min-width: 260px; border: 1px solid #E2E8E2; }
    .btn-service { background: var(--dark-green); color: white; padding: 8px 20px; border-radius: 40px; display: inline-block; margin-top: 20px; text-decoration: none; }
    .footer { background: var(--dark-green); color: #CCDDCC; text-align: center; padding: 28px; margin-top: 60px; }
  </style>
</head>
<body>
  <div class="navbar"><h2>LearnSmart</h2><div class="nav-links"><a href="index.html">Home</a><a href="about.html">About</a><a href="services.html">Services</a><a href="contact.html">Contact</a><a href="login.html">Login</a><a href="register.html">Register</a><a href="dashboard.html">Dashboard</a></div></div>
  <div class="container"><h1 style="color: var(--dark-green);">Our Learning Services</h1><p>AI-enhanced tools designed for modern education and upskilling.</p>
  <div class="service-grid"><div class="service-card"><h3>Adaptive Course Engine</h3><p>Real-time difficulty adjustment, personalized quizzes, and concept reinforcement.</p><a href="#" class="btn-service">Learn More</a></div>
  <div class="service-card"><h3>Progress Analytics</h3><p>Detailed dashboards, performance insights, and weekly reports for learners & mentors.</p><a href="#" class="btn-service">Learn More</a></div>
  <div class="service-card"><h3>Smart Mentor AI</h3><p>24/7 AI tutor for instant doubt resolution and coding assistance.</p><a href="#" class="btn-service">Learn More</a></div>
  <div class="service-card"><h3>Corporate Training</h3><p>Tailored learning paths for teams, skill gap analysis, and enterprise reporting.</p><a href="#" class="btn-service">Learn More</a></div></div></div>
  <div class="footer"><p>© 2026 LearnSmart — Transformative learning services</p></div>
</body>
</html>