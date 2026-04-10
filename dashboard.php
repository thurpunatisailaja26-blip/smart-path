<!-- 
  ==========================================================
  FILE: dashboard.html
  Description: User dashboard with progress tracking, course recommendations, stats
  ==========================================================
-->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard | LearnSmart</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', system-ui; background: #F4F8F2; color: #0A0F0C; }
    :root { --dark-green: #0F2B14; --accent-green: #2A6E3A; }
    .navbar { background-color: #0F2B14; padding: 18px 32px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; }
    .navbar h2 { color: white; }
    .nav-links a { color: #E6F0E8; text-decoration: none; margin-left: 28px; }
    .dashboard-container { max-width: 1200px; margin: 40px auto; padding: 0 24px; }
    .welcome-card { background: white; border-radius: 32px; padding: 32px; margin-bottom: 32px; box-shadow: 0 8px 20px rgba(0,0,0,0.05); border-left: 10px solid var(--accent-green); }
    .grid-2 { display: flex; flex-wrap: wrap; gap: 30px; margin-bottom: 40px; }
    .card { background: white; border-radius: 28px; padding: 28px; flex: 1; min-width: 240px; box-shadow: 0 6px 14px rgba(0,0,0,0.03); border: 1px solid #E2E8E2; }
    .progress-bar { background: #E0E8E0; border-radius: 20px; height: 12px; width: 100%; margin: 16px 0; overflow: hidden; }
    .progress-fill { background: var(--accent-green); width: 68%; height: 100%; border-radius: 20px; }
    .btn-small { background: var(--dark-green); color: white; padding: 8px 18px; border-radius: 40px; text-decoration: none; display: inline-block; font-size: 0.85rem; font-weight: 600; }
    .footer { background: var(--dark-green); color: #CCDDCC; text-align: center; padding: 28px; margin-top: 50px; }
    h3 { color: var(--dark-green); margin-bottom: 16px; }
  </style>
</head>
<body>
  <div class="navbar"><h2>LearnSmart</h2><div class="nav-links"><a href="index.html">Home</a><a href="about.html">About</a><a href="services.html">Services</a><a href="contact.html">Contact</a><a href="login.html">Login</a><a href="register.html">Register</a><a href="dashboard.html">Dashboard</a></div></div>
  <div class="dashboard-container">
    <div class="welcome-card"><h2>Welcome back, Alex</h2><p>Your AI-powered learning dashboard shows you the path to mastery. Keep up the great momentum!</p><div class="progress-bar"><div class="progress-fill"></div></div><p>Overall progress: 68% completed this month</p></div>
    <div class="grid-2"><div class="card"><h3>Current Courses</h3><ul style="margin-left: 20px;"><li>Mathematics: Algebra II — 80%</li><li>Python Programming — 45%</li><li>Data Science Intro — 30%</li></ul><a href="#" class="btn-small" style="margin-top: 16px; display: inline-block;">Continue Learning</a></div><div class="card"><h3>AI Recommendations</h3><p>Based on your interests: Advanced Calculus, Machine Learning Basics, Web Development with React.</p><button class="btn-small">Explore</button></div></div>
    <div class="grid-2"><div class="card"><h3>Recent Achievements</h3><p>🔥 Completed 5 modules this week<br>🏆 Top 10% in problem solving<br>📈 3 day learning streak</p></div><div class="card"><h3>Upcoming Live Sessions</h3><p>Apr 12: AI Study Group<br>Apr 15: Code Review Workshop<br>Apr 18: Math Olympiad Prep</p><a href="#" class="btn-small">Join Session</a></div></div>
    <div class="card" style="text-align: center;"><h3>Ready for next milestone?</h3><p>Set weekly goals and get personalized quizzes.</p><a href="#" class="btn-small">Set Goal</a></div>
  </div>
  <div class="footer"><p>© 2026 LearnSmart — Your personalized AI co-pilot</p></div>
</body>
</html>