<?php
// Sign-in view now relies on backend API ../src/api/auth.php?action=login

// DO NOT start session here - let the API handle it
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In - UtiPay</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link href="assets/theme.css" rel="stylesheet" />
  <script>
    (function(){
      try {
        if (localStorage.getItem('utipay_theme') === 'dark') {
          document.documentElement.classList.add('dark-theme');
        }
      } catch (err) {
        console.warn('Theme preload failed:', err);
      }
    })();
  </script>
  <style>

    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: 'Inter', system-ui, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      background: var(--bg);
      color: var(--text);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 48px 24px;
      -webkit-font-smoothing: antialiased;
    }

    .auth-shell {
      width: 100%;
      max-width: 460px;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 28px;
    }

    .brand-mark {
      font-size: 32px;
      font-weight: 800;
      letter-spacing: -0.5px;
      color: var(--text);
    }

    .auth-card {
      width: 100%;
      background: var(--surface);
      border-radius: 18px;
      border: 1px solid var(--border);
      padding: 40px 36px;
      box-shadow: var(--shadow);
    }

    .auth-card h1 {
      text-align: center;
      font-size: 26px;
      font-weight: 700;
      margin-bottom: 24px;
    }

    .form-group { margin-bottom: 22px; }

    input[type="email"],
    input[type="password"] {
      width: 100%;
      font-size: 16px;
      padding: 14px 16px;
      border-radius: 12px;
      border: 1px solid var(--border);
      transition: box-shadow 0.2s ease, border-color 0.2s ease;
      background: #fff;
    }

    input:focus {
      outline: none;
      border-color: var(--accent);
      box-shadow: var(--input-shadow);
    }

    .support-link {
      display: inline-block;
      margin-top: 10px;
      font-size: 14px;
      font-weight: 600;
      color: var(--accent);
    }

    .support-link:hover { color: var(--accent-hover); }

    .action-btn {
      width: 100%;
      padding: 14px;
      font-size: 16px;
      font-weight: 600;
      border-radius: 999px;
      border: none;
      cursor: pointer;
      transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }

    .action-btn.primary {
      background: var(--accent);
      color: #fff;
      box-shadow: 0 12px 30px -18px rgba(229, 9, 20, 0.35);
    }

    .action-btn.primary:hover {
      background: var(--accent-hover);
      transform: translateY(-1px);
    }

    .action-btn.primary:active { transform: translateY(0); }

    .action-btn.secondary {
      background: #fff;
      border: 2px solid var(--outline);
      color: var(--outline);
      display: inline-flex;
      justify-content: center;
      align-items: center;
      text-decoration: none;
    }

    .action-btn.secondary:hover {
      background: rgba(15,23,42,0.04);
      transform: translateY(-1px);
    }

    /* Dark theme button tweaks */
    html.dark-theme .action-btn.secondary {
      background: transparent;
      border-color: var(--outline);
      color: var(--outline);
    }
    html.dark-theme .action-btn.secondary:hover {
      background: rgba(255,255,255,0.06);
    }

    .divider {
      display: flex;
      align-items: center;
      gap: 16px;
      margin: 28px 0;
      color: var(--muted);
      font-size: 14px;
    }

    .divider::before,
    .divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: var(--border);
    }

    .message {
      display: none;
      margin-bottom: 20px;
      border-radius: 10px;
      padding: 12px 14px;
      font-size: 14px;
    }

    .message.success {
      display: block;
      background: #dcfce7;
      border: 1px solid #86efac;
      color: #166534;
    }

    .message.error {
      display: block;
      background: #fee2e2;
      border: 1px solid #fca5a5;
      color: #7f1d1d;
    }

    .language-switch {
      text-align: center;
      font-size: 14px;
      color: var(--muted);
    }

    .language-switch a {
      color: var(--accent);
      font-weight: 600;
      margin: 0 6px;
      text-decoration: none;
    }

    .language-switch a:hover { color: var(--accent-hover); }

    /* theme tokens centralized in assets/theme.css */

    html.dark-theme input[type="email"],
    html.dark-theme input[type="password"] {
      background: #1f1f1f;
    }

    @media (max-width: 520px) {
      body { padding: 32px 16px; }
      .auth-card { padding: 32px 24px; }
    }
  </style>
</head>
<body>
  <div class="auth-shell">
    <div class="brand-mark">UtiPay</div>

    <div class="auth-card">
      <h1>Sign in to UtiPay</h1>

      <div id="message" class="message"></div>

      <form id="signinForm" novalidate>
        <div class="form-group">
          <input type="email" id="email" name="email" placeholder="Email or mobile number" required autocomplete="email">
          <a href="#forgot" class="support-link">Forgot email?</a>
        </div>

        <div class="form-group">
          <input type="password" id="password" name="password" placeholder="Enter your password" required autocomplete="current-password">
        </div>

        <button type="submit" class="action-btn primary" id="btnLogin">Next</button>
      </form>

      <div class="divider"><span>or</span></div>

      <a class="action-btn secondary" href="register.php">Sign Up</a>
    </div>

    <div class="language-switch">
      <a href="#">Português</a>
      <span>|</span>
      <a href="#">English</a>
    </div>
  </div>

  <script>
    (function(){
      const root = document.documentElement;
      const applyTheme = (theme) => {
        if (theme === 'dark') {
          root.classList.add('dark-theme');
        } else {
          root.classList.remove('dark-theme');
        }
      };

      try {
        applyTheme(localStorage.getItem('utipay_theme') || 'light');
      } catch (err) {
        console.warn('Theme sync unavailable:', err);
      }

      window.addEventListener('storage', (event) => {
        if (event.key === 'utipay_theme') {
          applyTheme(event.newValue || 'light');
        }
      });
    })();

    const form = document.getElementById('signinForm');
    const messageDiv = document.getElementById('message');
    const btnLogin = document.getElementById('btnLogin');

    function showMessage(type, text) {
      messageDiv.className = 'message ' + type;
      messageDiv.textContent = text;
      messageDiv.style.display = 'block';
    }

    function clearMessage() {
      messageDiv.className = 'message';
      messageDiv.textContent = '';
      messageDiv.style.display = 'none';
    }

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      clearMessage();
      const email = document.getElementById('email').value.trim();
      const password = document.getElementById('password').value;

      if (!email || !password) {
        showMessage('error', 'Please enter your email and password.');
        return;
      }

      btnLogin.disabled = true;
      const original = btnLogin.textContent;
      btnLogin.textContent = 'Signing in...';

      try {
        const res = await fetch('../src/api/auth.php?action=login', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          credentials: 'include',
          body: JSON.stringify({ email, password })
        });

        const data = await res.json();

        if (!res.ok) {
          showMessage('error', data.message || 'Invalid email or password.');
        } else {
          showMessage('success', 'Login successful! Verifying session...');
          await new Promise(r => setTimeout(r, 500));

          const checkUrl = '../src/api/auth.php?action=check' + '&_=' + Date.now();
          const checkRes = await fetch(checkUrl, { credentials: 'include', cache:'no-store' });
          const checkData = await checkRes.json();

          if (checkData.data && checkData.data.authenticated) {
            window.location.href = 'index.php';
          } else {
            showMessage('error', 'Session not established. Please try again.');
          }
        }
      } catch (err) {
        showMessage('error', 'Network error. Please try again.');
      } finally {
        btnLogin.disabled = false;
        btnLogin.textContent = original;
      }
    });
  </script>
</body>
</html>
