 
    let currentPage = 1;

    function checkAuth() {
      fetch('../api/get_notifications.php')
        .then(response => response.json())
        .then(data => {
          if (!data.success) {
            window.location.href = 'login.html';
          } else {
            loadNotifications();
          }
        })
        .catch(() => {
          window.location.href = 'login.html';
        });
    }

    async function loadNotifications(page = 1) {
      currentPage = page;
      try {
        const response = await fetch(`../api/get_all_notifications.php?page=${page}`);
        const data = await response.json();
        
        if (data.success) {
          displayNotificationsTable(data.notifications);
          displayPagination(data.page, data.total_pages);
        }
      } catch (error) {
        console.error('Error loading notifications:', error);
        document.getElementById('notificationsTableBody').innerHTML = '<tr><td colspan="6" style="text-align: center; color: red;">Error loading notifications</td></tr>';
      }
    }

    function displayNotificationsTable(notifications) {
      const tbody = document.getElementById('notificationsTableBody');
      
      if (notifications.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 40px;">No notifications</td></tr>';
        return;
      }

      tbody.innerHTML = notifications.map(notif => `
        <tr class="notification-row ${notif.is_read ? 'read' : 'unread'}">
          <td class="notification-date">${new Date(notif.created_at).toLocaleString()}</td>
          <td class="notification-type"><span class="type-badge type-${notif.type}">${escapeHtml(notif.type)}</span></td>
          <td class="notification-title">${escapeHtml(notif.title)}</td>
          <td class="notification-message">${escapeHtml(notif.message)}</td>
          <td class="notification-status">
            <span class="status-badge ${notif.is_read ? 'read-badge' : 'unread-badge'}">
              ${notif.is_read ? 'Read' : 'Unread'}
            </span>
          </td>
          <td class="notification-action">
            <button onclick="toggleNotificationStatus(${notif.id}, ${notif.is_read})" class="btn-action">
              ${notif.is_read ? 'Mark as unread' : 'Mark as read'}
            </button>
          </td>
        </tr>
      `).join('');
    }

    function displayPagination(page, totalPages) {
      const pagination = document.getElementById('notificationsPagination');
      
      if (totalPages <= 1) {
        pagination.innerHTML = '';
        return;
      }

      let html = '<div class="pagination-controls">';
      
      if (page > 1) {
        html += `<button class="btn btn-pagination" onclick="loadNotifications(${page - 1})">← Previous</button>`;
      }
      
      html += `<span class="pagination-info">Page ${page} of ${totalPages}</span>`;
      
      if (page < totalPages) {
        html += `<button class="btn btn-pagination" onclick="loadNotifications(${page + 1})">Next →</button>`;
      }
      
      html += '</div>';
      pagination.innerHTML = html;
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
          loadNotifications(currentPage);
        }
      } catch (error) {
        console.error('Error marking notification as read:', error);
      }
    }

    async function toggleNotificationStatus(notificationId, currentlyRead) {
      try {
        const response = await fetch('../api/toggle_notification_status.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ notification_id: notificationId, is_read: currentlyRead })
        });
        const data = await response.json();
        if (data.success) {
          loadNotifications(currentPage);
        }
      } catch (error) {
        console.error('Error toggling notification status:', error);
      }
    }

    function escapeHtml(text) {
      const div = document.createElement('div');
      div.textContent = text;
      return div.innerHTML;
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

    checkAuth();
 