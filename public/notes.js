
  async function api(path, options = {}) {
    options.credentials = 'include';
    const res = await fetch('../api/' + path, options);
    return res.json();
  }

  // Redirect to login if not authenticated
  async function requireAuth() {
    const json = await api('list_notes.php');
    if (!json.success) {
      alert('Please log in.');
      window.location.href = 'index.html';
      return null;
    }
    return json.notes;
  }

  // Load notes
  async function loadNotes() {
    const container = document.getElementById('notesList');
    container.textContent = 'Loading...';
    const json = await api('list_notes.php');
    if (!json.success) {
      alert(json.message || 'Not authenticated');
      window.location.href = 'index.html';
      return;
    }
    const notes = json.notes;
    if (notes.length === 0) {
      container.innerHTML = '<p class="muted">You have no notes yet.</p>';
      return;
    }

    container.innerHTML = '';
    notes.forEach(n => {
      const card = document.createElement('div');
      card.className = 'note';
      const title = document.createElement('h3');
      title.textContent = n.title + (n.type === 'task' ? ' • task' : '');
      const meta = document.createElement('div');
      meta.className = 'meta';
      meta.textContent = `Created: ${n.created_at}` + (n.due_date ? ` • Due: ${n.due_date}` : '');
      const content = document.createElement('p');
      content.textContent = n.content;
      card.appendChild(title);
      card.appendChild(meta);
      card.appendChild(content);

      if (n.type === 'task') {
        const status = document.createElement('div');
        status.className = 'task-controls';
        if (n.is_done == 1 || n.is_done === '1') {
          const done = document.createElement('span');
          done.className = 'done';
          done.textContent = 'Done';
          status.appendChild(done);
        } else {
          const btn = document.createElement('button');
          btn.className = 'btn small';
          btn.textContent = 'Mark done';
          btn.addEventListener('click', async () => {
            btn.disabled = true;
            const r = await api('update_task.php', { method: 'POST', body: new URLSearchParams({ id: n.id }) });
            if (r.success) loadNotes(); else alert(r.message || 'Update failed');
          });
          status.appendChild(btn);
        }
        card.appendChild(status);
      }

      container.appendChild(card);
    });
  }

  // Create note
  document.getElementById('createForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const data = new FormData(this);
    const dd = data.get('due_date');
    if (dd) {
      // Convert to 'YYYY-MM-DD HH:MM:SS'
      const v = dd.replace('T', '');
      data.set('due_date', dd.replace('T', ' '));
    }
    const msg = document.getElementById('createMsg');
    msg.textContent = 'Saving...';
    const res = await api('create_note.php', { method: 'POST', body: data });
    if (res.success) {
      msg.textContent = 'Saved.';
      this.reset();
      loadNotes();
      setTimeout(() => msg.textContent = '', 1500);
    } else {
      msg.textContent = res.message || 'Error saving';
    }
  });

  // Simple logout (clears session cookie by navigating to index)
  document.getElementById('logout').addEventListener('click', function(e) {
    // You can implement a logout.php that calls session_destroy(); for now just go to login page.
  });

  // Init
  loadNotes();
  