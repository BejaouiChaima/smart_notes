
    const loginForm = document.getElementById('loginForm');
    const loginMsg = document.getElementById('loginMsg');

    loginForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const formData = new FormData(loginForm);
      
      try {
        const response = await fetch('../api/login.php', {
          method: 'POST',
          body: formData
        });
        const data = await response.json();
        
        if (data.success) {
          loginMsg.textContent = 'Login successful! Redirecting...';
          loginMsg.style.color = '#059669';
          loginMsg.style.background = 'rgba(34, 197, 94, 0.1)';
          loginMsg.style.border = '1px solid rgba(34, 197, 94, 0.3)';
          loginMsg.style.padding = '12px';
          loginMsg.style.borderRadius = '6px';
          setTimeout(() => window.location.href = 'my_notes.html', 1500);
        } else {
          loginMsg.textContent = data.message || 'Login failed';
          loginMsg.style.color = '#dc2626';
          loginMsg.style.background = 'rgba(239, 68, 68, 0.1)';
          loginMsg.style.border = '1px solid rgba(239, 68, 68, 0.3)';
          loginMsg.style.padding = '12px';
          loginMsg.style.borderRadius = '6px';
        }
      } catch (error) {
        loginMsg.textContent = 'Error: ' + error.message;
        loginMsg.style.color = '#dc2626';
        loginMsg.style.background = 'rgba(239, 68, 68, 0.1)';
        loginMsg.style.padding = '12px';
        loginMsg.style.borderRadius = '6px';
      }
    });
 