<!-- 
  ==========================================================
  FILE: notes.html
  Description: Smart Notes - save, edit, organize learning notes
  ==========================================================
-->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Smart Notes | LearnSmart</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', system-ui; background: #F4F8F2; }
    :root { --dark-green: #0F2B14; --accent-green: #2A6E3A; }
    .navbar { background-color: #0F2B14; padding: 18px 32px; display: flex; justify-content: space-between; flex-wrap: wrap; }
    .navbar h2 { color: white; }
    .nav-links a { color: #E6F0E8; text-decoration: none; margin-left: 28px; }
    .container { max-width: 1100px; margin: 50px auto; padding: 0 24px; }
    .notes-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; margin-bottom: 32px; }
    .note-card { background: white; border-radius: 24px; padding: 24px; margin-bottom: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border-left: 6px solid var(--accent-green); }
    .btn { background: var(--dark-green); color: white; padding: 12px 28px; border-radius: 40px; border: none; cursor: pointer; font-weight: bold; }
    .btn-small { background: var(--dark-green); color: white; padding: 6px 16px; border-radius: 30px; text-decoration: none; font-size: 0.8rem; margin-left: 12px; }
    textarea { width: 100%; padding: 16px; border-radius: 24px; border: 1px solid #CBD5C0; font-family: inherit; margin: 16px 0; }
    .footer { background: var(--dark-green); color: #CCDDCC; text-align: center; padding: 28px; margin-top: 50px; }
  </style>
</head>
<body>
  <div class="navbar"><h2>LearnSmart</h2><div class="nav-links"><a href="index.html">Home</a><a href="dashboard.html">Dashboard</a><a href="quiz.html">Quiz</a><a href="notes.html">Notes</a></div></div>
  <div class="container">
    <div class="notes-header"><h2 style="color: var(--dark-green);">My Smart Notes</h2><button class="btn" onclick="addNewNote()">+ New Note</button></div>
    <div id="notesList">
      <div class="note-card"><strong>Python Variables</strong><p>Variables store data. No declaration needed. Example: x = 5</p><small>Created: Today</small><button class="btn-small" onclick="this.parentElement.remove()">Delete</button></div>
      <div class="note-card"><strong>Functions in Python</strong><p>Use def keyword. Functions help reuse code blocks.</p><small>Created: Yesterday</small><button class="btn-small" onclick="this.parentElement.remove()">Delete</button></div>
    </div>
    <div id="newNoteForm" style="display:none; margin-top: 30px; background: white; padding: 24px; border-radius: 28px;"><input type="text" id="noteTitle" placeholder="Title" style="width:100%; padding:12px; border-radius:28px; border:1px solid #CBD5C0; margin-bottom:12px;"><textarea id="noteContent" rows="3" placeholder="Write your note content here..."></textarea><button class="btn" onclick="saveNote()">Save Note</button> <button class="btn" style="background:#aaa;" onclick="cancelNote()">Cancel</button></div>
  </div>
  <script>
    function addNewNote() { document.getElementById('newNoteForm').style.display = 'block'; }
    function cancelNote() { document.getElementById('newNoteForm').style.display = 'none'; document.getElementById('noteTitle').value = ''; document.getElementById('noteContent').value = ''; }
    function saveNote() { let title = document.getElementById('noteTitle').value.trim(); let content = document.getElementById('noteContent').value.trim(); if(title && content) { let notesDiv = document.getElementById('notesList'); let newNote = document.createElement('div'); newNote.className = 'note-card'; newNote.innerHTML = `<strong>${escapeHtml(title)}</strong><p>${escapeHtml(content)}</p><small>Created: Just now</small><button class="btn-small" onclick="this.parentElement.remove()">Delete</button>`; notesDiv.prepend(newNote); cancelNote(); } else alert('Please fill both title and content.'); }
    function escapeHtml(str) { return str.replace(/[&<>]/g, function(m){if(m==='&') return '&amp;'; if(m==='<') return '&lt;'; if(m==='>') return '&gt;'; return m;}); }
  </script>
  <div class="footer"><p>© 2026 LearnSmart — Organize your knowledge</p></div>
</body>
</html>