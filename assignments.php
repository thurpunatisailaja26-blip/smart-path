<!-- 
  ==========================================================
  FILE: assignments.html
  Description: Track assignments, deadlines, submission status
  ==========================================================
-->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Assignments | LearnSmart</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', system-ui; background: #F9FBF9; }
    :root { --dark-green: #0F2B14; --accent-green: #2A6E3A; }
    .navbar { background-color: #0F2B14; padding: 18px 32px; display: flex; justify-content: space-between; flex-wrap: wrap; }
    .nav-links a { color: #E6F0E8; text-decoration: none; margin-left: 28px; }
    .container { max-width: 1000px; margin: 50px auto; padding: 0 24px; }
    table { width: 100%; background: white; border-radius: 28px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border-collapse: collapse; }
    th, td { padding: 18px 16px; text-align: left; border-bottom: 1px solid #E2E8E2; }
    th { background: var(--dark-green); color: white; }
    .status { padding: 4px 12px; border-radius: 30px; font-size: 0.8rem; font-weight: 600; display: inline-block; }
    .pending { background: #FFF3E0; color: #B76E00; }
    .submitted { background: #E0F2E5; color: var(--accent-green); }
    .btn-submit { background: var(--accent-green); color: white; padding: 6px 16px; border-radius: 30px; text-decoration: none; font-size: 0.8rem; }
    .footer { background: var(--dark-green); color: #CCDDCC; text-align: center; padding: 28px; margin-top: 50px; }
  </style>
</head>
<body>
  <div class="navbar"><h2>LearnSmart</h2><div class="nav-links"><a href="index.html">Home</a><a href="dashboard.html">Dashboard</a><a href="assignments.html">Assignments</a></div></div>
  <div class="container">
    <h2 style="color: var(--dark-green); margin-bottom: 24px;">My Assignments</h2>
    <table>
      <thead><tr><th>Course</th><th>Assignment</th><th>Due Date</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        <tr><td>Python Programming</td><td>Build a Calculator App</td><td>Apr 15, 2026</td><td><span class="status pending">Pending</span></td><td><a href="#" class="btn-submit">Submit</a></td></tr>
        <tr><td>Data Science</td><td>Data Cleaning Project</td><td>Apr 18, 2026</td><td><span class="status pending">Pending</span></td><td><a href="#" class="btn-submit">Upload</a></td></tr>
        <tr><td>Mathematics</td><td>Calculus Problem Set</td><td>Apr 10, 2026</td><td><span class="status submitted">Submitted</span></td><td>Reviewed</td></tr>
        <tr><td>Web Development</td><td>Portfolio Website</td><td>Apr 25, 2026</td><td><span class="status pending">Draft</span></td><td><a href="#" class="btn-submit">Continue</a></td></tr>
      </tbody>
    </table>
    <div style="margin-top: 32px; background: #E6F0E8; padding: 24px; border-radius: 28px;"><h3>Upcoming Deadline</h3><p>Python Calculator App due in 7 days. Start early to earn bonus points.</p></div>
  </div>
  <div class="footer"><p>© 2026 LearnSmart — Stay on top of your tasks</p></div>
</body>
</html>