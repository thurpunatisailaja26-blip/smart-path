<!-- 
  ==========================================================
  FILE: certificates.html
  Description: Earned certificates and achievement badges
  ==========================================================
-->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Certificates | LearnSmart</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', system-ui; background: #F9FBF9; }
    :root { --dark-green: #0F2B14; --accent-green: #2A6E3A; }
    .navbar { background-color: #0F2B14; padding: 18px 32px; display: flex; justify-content: space-between; flex-wrap: wrap; }
    .nav-links a { color: #E6F0E8; text-decoration: none; margin-left: 28px; }
    .container { max-width: 1000px; margin: 50px auto; padding: 0 24px; }
    .cert-card { background: white; border-radius: 28px; padding: 24px; margin-bottom: 24px; display: flex; gap: 24px; flex-wrap: wrap; align-items: center; box-shadow: 0 6px 14px rgba(0,0,0,0.05); border: 1px solid #E2E8E2; }
    .cert-icon { width: 80px; height: 80px; background: var(--light-mint); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; }
    .cert-details { flex: 1; }
    .btn-download { background: var(--dark-green); color: white; padding: 8px 24px; border-radius: 40px; text-decoration: none; }
    .footer { background: var(--dark-green); color: #CCDDCC; text-align: center; padding: 28px; margin-top: 50px; }
  </style>
</head>
<body>
  <div class="navbar"><h2>LearnSmart</h2><div class="nav-links"><a href="index.html">Home</a><a href="dashboard.html">Dashboard</a><a href="certificates.html">Certificates</a></div></div>
  <div class="container">
    <h2 style="color: var(--dark-green);">My Certificates & Achievements</h2>
    <p>Showcase your verified skills and course completions</p>
    <div style="margin-top: 32px;">
      <div class="cert-card"><div class="cert-icon">🏅</div><div class="cert-details"><h3>Python Programming Essentials</h3><p>Issued: March 2026 | Credential ID: LSPY-2341</p></div><a href="#" class="btn-download">Download PDF</a></div>
      <div class="cert-card"><div class="cert-icon">📊</div><div class="cert-details"><h3>Data Analysis Fundamentals</h3><p>Issued: February 2026 | Credential ID: LSDA-9872</p></div><a href="#" class="btn-download">Download PDF</a></div>
      <div class="cert-card"><div class="cert-icon">🌐</div><div class="cert-details"><h3>Web Development Basics</h3><p>Issued: January 2026 | Credential ID: LSWEB-4523</p></div><a href="#" class="btn-download">Download PDF</a></div>
    </div>
    <div style="background: #E6F0E8; border-radius: 28px; padding: 28px; text-align: center; margin-top: 20px;"><h3>Next Milestone</h3><p>Complete Advanced Python to earn Master Certification</p><div class="progress-bar" style="background:#CBD5C0; height:10px; width:100%; margin:12px 0;"><div style="width:45%; background: var(--accent-green); height:10px; border-radius:20px;"></div></div><p>45% completed</p></div>
  </div>
  <div class="footer"><p>© 2026 LearnSmart — Celebrate your learning journey</p></div>
</body>
</html>