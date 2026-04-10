<!-- 
  ==========================================================
  FILE: about.html
  Description: About page - mission, story, team
  ==========================================================
-->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About LearnSmart</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', system-ui; background: #F9FBF9; }
    :root { --dark-green: #0F2B14; --accent-green: #2A6E3A; }
    .navbar { background-color: #0F2B14; padding: 18px 32px; display: flex; justify-content: space-between; flex-wrap: wrap; color: white; }
    .nav-links a { color: #E6F0E8; text-decoration: none; margin-left: 28px; }
    .container { max-width: 1100px; margin: 60px auto; padding: 0 24px; }
    h1 { color: var(--dark-green); font-size: 2.6rem; margin-bottom: 24px; }
    .about-grid { display: flex; gap: 40px; flex-wrap: wrap; margin-top: 40px; }
    .about-text { flex: 2; }
    .footer { background: var(--dark-green); color: #CCDDCC; text-align: center; padding: 28px; margin-top: 60px; }
    .btn-outline-light { border: 1px solid var(--accent-green); padding: 8px 20px; border-radius: 40px; }
  </style>
</head>
<body>
  <div class="navbar"><h2>LearnSmart</h2><div class="nav-links"><a href="index.html">Home</a><a href="about.html">About</a><a href="services.html">Services</a><a href="contact.html">Contact</a><a href="login.html">Login</a><a href="register.html">Register</a><a href="dashboard.html">Dashboard</a></div></div>
  <div class="container"><h1>About LearnSmart</h1><p style="font-size: 1.2rem;">We believe education should adapt to each learner, not the other way around.</p>
  <div class="about-grid"><div class="about-text"><h3>Our Mission</h3><p>To democratize personalized education using artificial intelligence. Since 2026, LearnSmart has empowered over 50,000 students worldwide with custom learning pathways, real-time feedback, and smart content recommendations.</p><h3 style="margin-top: 28px;">The Story</h3><p>Founded by educators and AI researchers, LearnSmart bridges the gap between one-size-fits-all courses and true adaptive learning. Our platform analyzes strengths, weaknesses, and learning styles to craft unique journeys.</p></div><div><img src="https://placehold.co/400x300/1A3A24/FFFFFF?text=Team+Learning" style="border-radius: 32px; width: 100%;" alt="team"></div></div></div>
  <div class="footer"><p>© 2026 LearnSmart — Built for future learners</p></div>
</body>
</html>