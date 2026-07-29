  
    const noteForm = document.getElementById('noteForm');
    const noteMsg = document.getElementById('noteMsg');
    const pageTitle = document.getElementById('pageTitle');
    const submitText = document.getElementById('submitText');
    let noteId = null;
    let isEditing = false;

    function checkEditMode() {
      const params = new URLSearchParams(window.location.search);
      noteId = params.get('id');
      
      if (noteId) {
        isEditing = true;
        pageTitle.textContent = 'Edit Note';
        submitText.textContent = 'Update Note';
        loadNote(noteId);
      }
    }

    async function loadNote(id) {
      try {
        const response = await fetch('../api/list_notes.php');
        const data = await response.json();
        
        if (data.success && data.notes.length > 0) {
          const note = data.notes.find(n => n.id == id);
          if (note) {
            document.getElementById('title').value = note.title || '';
            document.getElementById('content').value = note.content || '';
            document.getElementById('type').value = note.type || 'note';
            
            if (note.due_date) {
              // Convert MySQL DATETIME format (YYYY-MM-DD HH:MM:SS) to datetime-local format (YYYY-MM-DDTHH:mm)
              const dateStr = note.due_date.replace(' ', 'T').slice(0, 16);
              document.getElementById('due_date').value = dateStr;
            }
          } else {
            alert('Note not found');
            window.location.href = 'my_notes.html';
          }
        } else {
          alert('Could not load notes');
          window.location.href = 'my_notes.html';
        }
      } catch (error) {
        alert('Error loading note: ' + error.message);
        console.error('Error loading note:', error);
        window.location.href = 'my_notes.html';
      }
    }

    noteForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      
      const title = document.getElementById('title').value.trim();
      const content = document.getElementById('content').value.trim();
      
      if (!title || !content) {
        showMessage('Title and content are required', false);
        return;
      }

      const formData = new FormData();
      formData.append('title', title);
      formData.append('content', content);
      formData.append('type', document.getElementById('type').value);
      
      const dueDate = document.getElementById('due_date').value;
      if (dueDate) {
        // datetime-local format is YYYY-MM-DDTHH:mm, convert directly to MySQL format YYYY-MM-DD HH:mm:ss
        const sqlDateTime = dueDate.replace('T', ' ') + ':00';
        formData.append('due_date', sqlDateTime);
      }

      try {
        const endpoint = isEditing ? '../api/update_note.php' : '../api/create_note.php';
        
        if (isEditing) {
          formData.append('id', noteId);
        }

        const response = await fetch(endpoint, {
          method: 'POST',
          body: formData
        });
        const data = await response.json();
        
        if (data.success) {
          const message = isEditing ? 'Note updated successfully!' : 'Note created successfully!';
          showMessage(message, true);
          setTimeout(() => window.location.href = 'my_notes.html', 1500);
        } else {
          showMessage(data.message || 'Failed to save note', false);
        }
      } catch (error) {
        showMessage('Error: ' + error.message, false);
        console.error('Error saving note:', error);
      }
    });

    function showMessage(text, success) {
      noteMsg.textContent = text;
      if (success) {
        noteMsg.style.color = '#059669';
        noteMsg.style.background = 'rgba(34, 197, 94, 0.1)';
        noteMsg.style.border = '1px solid rgba(34, 197, 94, 0.3)';
      } else {
        noteMsg.style.color = '#dc2626';
        noteMsg.style.background = 'rgba(239, 68, 68, 0.1)';
        noteMsg.style.border = '1px solid rgba(239, 68, 68, 0.3)';
      }
      noteMsg.style.padding = '12px';
      noteMsg.style.borderRadius = '6px';
      noteMsg.style.marginTop = '16px';
    }

    function logout() {
      if (confirm('Are you sure you want to logout?')) {
        fetch('../api/logout.php').then(() => {
          window.location.href = 'home.html';
        }).catch(() => {
          window.location.href = 'home.html';
        });
      }
    }

    // Notification functions
    async function loadNotifications() {
      try {
        const response = await fetch('../api/get_notifications.php');
        const data = await response.json();
        
        if (data.success) {
          displayNotifications(data.notifications, data.unread_count);
        }
      } catch (error) {
        console.error('Error loading notifications:', error);
        document.getElementById('notificationList').innerHTML = '<div class="notification-error">Error loading notifications</div>';
      }
    }

    function displayNotifications(notifications, unreadCount) {
      const badge = document.getElementById('notificationBadge');
      const list = document.getElementById('notificationList');
      
      if (unreadCount > 0) {
        badge.textContent = unreadCount;
        badge.style.display = 'flex';
      } else {
        badge.style.display = 'none';
      }

      if (notifications.length === 0) {
        list.innerHTML = '<div class="notification-empty">No notifications</div>';
        return;
      }

      list.innerHTML = notifications.map(notif => `
        <div class="notification-item ${notif.is_read ? 'read' : 'unread'}">
          <div class="notification-item-header">
            <span class="notification-title">${escapeHtml(notif.title)}</span>
            <button class="notification-mark-read" onclick="markNotificationRead(${notif.id})" title="Mark as read">✓</button>
          </div>
          <div class="notification-message">${escapeHtml(notif.message)}</div>
          <div class="notification-time">${new Date(notif.created_at).toLocaleString()}</div>
        </div>
      `).join('');
    }

    function toggleNotificationDropdown() {
      const dropdown = document.getElementById('notificationDropdown');
      dropdown.classList.toggle('open');
      if (dropdown.classList.contains('open')) {
        loadNotifications();
      }
    }

    async function markNotificationRead(notificationId) {
      try {
        const response = await fetch('../api/mark_notification_read.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ notification_id: notificationId })
        });
        const data = await response.json();
        if (data.success) {
          loadNotifications();
        }
      } catch (error) {
        console.error('Error marking notification as read:', error);
      }
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
      const dropdown = document.getElementById('notificationDropdown');
      const bell = document.querySelector('.notification-bell');
      if (!dropdown.contains(event.target) && !bell.contains(event.target)) {
        dropdown.classList.remove('open');
      }
    });

    function escapeHtml(text) {
      const div = document.createElement('div');
      div.textContent = text;
      return div.innerHTML;
    }

    checkEditMode();
  