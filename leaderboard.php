<!-- 
  ==========================================================
  FILE: leaderboard.html
  Description: Global leaderboard showing top learners
  ==========================================================
-->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Leaderboard | LearnSmart</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', system-ui; background: #F4F8F2; }
    :root { --dark-green: #0F2B14; --accent-green: #2A6E3A; --gold: #C9A03D; }
    .navbar { background-color: #0F2B14; padding: 18px 32px; display: flex; justify-content: space-between; flex-wrap: wrap; }
    .nav-links a { color: #E6F0E8; text-decoration: none; margin-left: 28px; }
    .container { max-width: 900px; margin: 50px auto; padding: 0 24px; }
    .rank-card { background: white; border-radius: 28px; padding: 20px 28px; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
    .rank-number { font-size: 1.6rem; font-weight: bold; width: 60px; color: var(--dark-green); }
    .rank-name { flex: 2; font-weight: 600; }
    .rank-score { font-weight: bold; color: var(--accent-green); }
    .top-1 { background: linear-gradient(135deg, #FFF8E7, white); border-left: 6px solid var(--gold); }
    .footer { background: var(--dark-green); color: #CCDDCC; text-align: center; padding: 28px; margin-top: 50px; }
  </style>
</head>
<body>
  <div class="navbar"><h2>LearnSmart</h2><div class="nav-links"><a href="index.html">Home</a><a href="dashboard.html">Dashboard</a><a href="leaderboard.html">Leaderboard</a></div></div>
  <div class="container">
    <h2 style="color: var(--dark-green);">Global Leaderboard</h2>
    <p>Top performers this month based on quiz scores and course completions</p>
    <div style="margin: 30px 0;">
      <div class="rank-card top-1"><div class="rank-number">#1</div><div class="rank-name">Sarah Johnson</div><div class="rank-score">2,845 XP</div></div>
      <div class="rank-card"><div class="rank-number">#2</div><div class="rank-name">Michael Chen</div><div class="rank-score">2,710 XP</div></div>
      <div class="rank-card"><div class="rank-number">#3</div><div class="rank-name">Emma Rodriguez</div><div class="rank-score">2,560 XP</div></div>
      <div class="rank-card"><div class="rank-number">#4</div><div class="rank-name">Alex Kumar</div><div class="rank-score">2,390 XP</div></div>
      <div class="rank-card"><div class="rank-number">#5</div><div class="rank-name">Lisa Wang</div><div class="rank-score">2,210 XP</div></div>
      <div class="rank-card"><div class="rank-number">#12</div><div class="rank-name">You (Alex M.)</div><div class="rank-score">1,890 XP</div></div>
    </div>
    <div style="background: #E6F0E8; border-radius: 28px; padding: 24px; text-align: center;"><p>Complete 3 more quizzes to climb the leaderboard</p><a href="quiz.html" class="module-btn" style="background: var(--dark-green); color: white; padding: 8px 24px; border-radius: 40px; text-decoration: none;">Take a Quiz</a></div>
  </div>
  <div class="footer"><p>© 2026 LearnSmart — Compete and excel</p></div>
</body>
</html>