  
    const registerForm = document.getElementById('registerForm');
    const registerMsg = document.getElementById('registerMsg');

    registerForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      
      const password = document.getElementById('password').value;
      const confirmPassword = document.getElementById('confirm-password').value;
      
      if (password !== confirmPassword) {
        registerMsg.textContent = 'Passwords do not match';
        registerMsg.style.color = '#dc2626';
        registerMsg.style.background = 'rgba(239, 68, 68, 0.1)';
        registerMsg.style.border = '1px solid rgba(239, 68, 68, 0.3)';
        registerMsg.style.padding = '12px';
        registerMsg.style.borderRadius = '6px';
        return;
      }

      const formData = new FormData(registerForm);
      
      try {
        const response = await fetch('../api/register.php', {
          method: 'POST',
          body: formData
        });
        const data = await response.json();
        
        if (data.success) {
          registerMsg.textContent = 'Account created! Redirecting to login...';
          registerMsg.style.color = '#059669';
          registerMsg.style.background = 'rgba(34, 197, 94, 0.1)';
          registerMsg.style.border = '1px solid rgba(34, 197, 94, 0.3)';
          registerMsg.style.padding = '12px';
          registerMsg.style.borderRadius = '6px';
          setTimeout(() => window.location.href = 'login.html', 1500);
        } else {
          registerMsg.textContent = data.message || 'Registration failed';
          registerMsg.style.color = '#dc2626';
          registerMsg.style.background = 'rgba(239, 68, 68, 0.1)';
          registerMsg.style.border = '1px solid rgba(239, 68, 68, 0.3)';
          registerMsg.style.padding = '12px';
          registerMsg.style.borderRadius = '6px';
        }
      } catch (error) {
        registerMsg.textContent = 'Error: ' + error.message;
        registerMsg.style.color = '#dc2626';
        registerMsg.style.background = 'rgba(239, 68, 68, 0.1)';
        registerMsg.style.padding = '12px';
        registerMsg.style.borderRadius = '6px';
      }
    });
  