<!-- 
  ==========================================================
  FILE: planner.html
  Description: Weekly study planner with schedule management
  ==========================================================
-->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Study Planner | LearnSmart</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', system-ui; background: #F4F8F2; }
    :root { --dark-green: #0F2B14; --accent-green: #2A6E3A; }
    .navbar { background-color: #0F2B14; padding: 18px 32px; display: flex; justify-content: space-between; flex-wrap: wrap; }
    .nav-links a { color: #E6F0E8; text-decoration: none; margin-left: 28px; }
    .container { max-width: 1100px; margin: 50px auto; padding: 0 24px; }
    .week-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px,1fr)); gap: 16px; margin: 32px 0; }
    .day-card { background: white; border-radius: 24px; padding: 20px 12px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border-top: 4px solid var(--accent-green); }
    .task-input { display: flex; gap: 12px; margin: 24px 0; flex-wrap: wrap; }
    .task-input input, .task-input select { padding: 12px; border-radius: 40px; border: 1px solid #CBD5C0; flex: 1; }
    .btn { background: var(--dark-green); color: white; padding: 12px 24px; border-radius: 40px; border: none; cursor: pointer; }
    .footer { background: var(--dark-green); color: #CCDDCC; text-align: center; padding: 28px; margin-top: 50px; }
  </style>
</head>
<body>
  <div class="navbar"><h2>LearnSmart</h2><div class="nav-links"><a href="index.html">Home</a><a href="dashboard.html">Dashboard</a><a href="planner.html">Planner</a></div></div>
  <div class="container">
    <h2 style="color: var(--dark-green);">Weekly Study Planner</h2>
    <p>Plan your learning sessions and stay consistent</p>
    <div class="week-grid">
      <div class="day-card"><strong>Monday</strong><ul style="margin-top:12px; list-style:none;"><li>Python Basics</li><li>9:00 AM - 11:00 AM</li></ul></div>
      <div class="day-card"><strong>Tuesday</strong><ul style="margin-top:12px; list-style:none;"><li>Data Structures</li><li>2:00 PM - 4:00 PM</li></ul></div>
      <div class="day-card"><strong>Wednesday</strong><ul style="margin-top:12px; list-style:none;"><li>Quiz Revision</li><li>10:00 AM - 12:00 PM</li></ul></div>
      <div class="day-card"><strong>Thursday</strong><ul style="margin-top:12px; list-style:none;"><li>Project Work</li><li>3:00 PM - 6:00 PM</li></ul></div>
      <div class="day-card"><strong>Friday</strong><ul style="margin-top:12px; list-style:none;"><li>Review Week</li><li>11:00 AM - 1:00 PM</li></ul></div>
      <div class="day-card"><strong>Weekend</strong><ul style="margin-top:12px; list-style:none;"><li>Practice Tests</li><li>Flexible</li></ul></div>
    </div>
    <div style="background: white; border-radius: 28px; padding: 28px;"><h3>Add Custom Task</h3><div class="task-input"><input type="text" id="taskName" placeholder="Task name"><input type="text" id="taskTime" placeholder="Time (e.g., 3:00 PM)"><select id="taskDay"><option>Monday</option><option>Tuesday</option><option>Wednesday</option><option>Thursday</option><option>Friday</option><option>Weekend</option></select><button class="btn" onclick="addTask()">Add Task</button></div><div id="customTasks" style="margin-top: 20px;"></div></div>
  </div>
  <script>
    function addTask() { let name = document.getElementById('taskName').value.trim(); let time = document.getElementById('taskTime').value.trim(); let day = document.getElementById('taskDay').value; if(name && time) { let container = document.getElementById('customTasks'); let taskDiv = document.createElement('div'); taskDiv.style.background = '#E6F0E8'; taskDiv.style.padding = '12px'; taskDiv.style.borderRadius = '20px'; taskDiv.style.marginBottom = '10px'; taskDiv.innerHTML = `<strong>${day}:</strong> ${name} at ${time} <button style="float:right; background:#aaa; border:none; border-radius:30px; padding:4px 12px;" onclick="this.parentElement.remove()">Remove</button>`; container.appendChild(taskDiv); document.getElementById('taskName').value = ''; document.getElementById('taskTime').value = ''; } else alert('Please fill task name and time'); }
  </script>
  <div class="footer"><p>© 2026 LearnSmart — Plan, learn, succeed</p></div>
</body>
</html>