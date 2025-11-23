<?php
// User registration view now uses ../src/api/auth.php?action=register for processing
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up - UtiPay</title>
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

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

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
      max-width: 540px;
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
      padding: 44px 40px;
      box-shadow: var(--shadow);
    }

    .auth-card h1 {
      text-align: center;
      font-size: 28px;
      font-weight: 700;
      margin-bottom: 12px;
    }

    .card-sub {
      text-align: center;
      color: var(--muted);
      margin-bottom: 26px;
      font-size: 15px;
    }

    .form-group {
      margin-bottom: 18px;
    }

    input[type="text"],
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

    .terms {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      font-size: 13px;
      color: var(--muted);
      margin: 10px 0 24px;
    }

    .terms input {
      margin-top: 3px;
      width: 16px;
      height: 16px;
      accent-color: var(--accent);
      flex-shrink: 0;
    }

    .terms a {
      color: var(--accent);
      text-decoration: none;
      font-weight: 600;
    }

    .terms a:hover {
      color: var(--accent-hover);
    }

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

    .action-btn.primary:active {
      transform: translateY(0);
    }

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

    .card-footer-text {
      margin-top: 26px;
      text-align: center;
      color: var(--muted);
      font-size: 14px;
    }

    .card-footer-text a {
      color: var(--accent);
      font-weight: 600;
      text-decoration: none;
    }

    .card-footer-text a:hover {
      color: var(--accent-hover);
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

    .language-switch a:hover {
      color: var(--accent-hover);
    }

    /* theme tokens are centralized in assets/theme.css */

    html.dark-theme input[type="text"],
    html.dark-theme input[type="email"],
    html.dark-theme input[type="password"] { background: #1f1f1f; }

    @media (max-width: 560px) {
      body {
        padding: 32px 16px;
      }

      .auth-card {
        padding: 36px 24px;
      }

      .auth-shell {
        max-width: 460px;
      }
    }
  </style>
</head>
<body>
  <div class="auth-shell">
    <div class="brand-mark">UtiPay</div>

    <div class="auth-card">
      <h1>Create your UtiPay account</h1>
      <p class="card-sub">Join thousands of businesses sending and receiving payments in minutes.</p>

      <div id="message" class="message"></div>

      <form id="signup-form" novalidate>
        <div class="form-group">
          <input type="text" id="full_name" name="full_name" placeholder="Full name" required autocomplete="name">
        </div>

        <div class="form-group">
          <input type="email" id="email" name="email" placeholder="Email address" required autocomplete="email">
        </div>

        <div class="form-group">
          <input type="password" id="password" name="password" placeholder="Create a password" required autocomplete="new-password">
        </div>

        <div class="form-group">
          <input type="password" id="confirm-password" name="confirm_password" placeholder="Confirm password" required autocomplete="new-password">
        </div>

        <label class="terms">
          <input type="checkbox" id="terms" name="terms" required>
          <span>By creating an account, you agree to our <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.</span>
        </label>

        <button type="submit" class="action-btn primary" id="btnSubmit">Create Account</button>
      </form>

  <p class="card-footer-text">Already have an account? </p> 
  <a class="action-btn secondary" href="signin.php" style="margin-top: 10px;">Sign In</a>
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

    const form = document.getElementById('signup-form');
    const messageDiv = document.getElementById('message');
    const submitBtn = document.getElementById('btnSubmit');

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

      const fullName = document.getElementById('full_name').value.trim();
      const email = document.getElementById('email').value.trim();
      const password = document.getElementById('password').value;
      const confirmPassword = document.getElementById('confirm-password').value;
      const termsAccepted = document.getElementById('terms').checked;

      if (!fullName || !email || !password || !confirmPassword) {
        showMessage('error', 'Please fill in all required fields.');
        return;
      }

      if (password !== confirmPassword) {
        showMessage('error', 'Passwords do not match.');
        return;
      }

      if (password.length < 8) {
        showMessage('error', 'Password must be at least 8 characters long.');
        return;
      }

      if (!termsAccepted) {
        showMessage('error', 'You must agree to the terms before continuing.');
        return;
      }

      submitBtn.disabled = true;
      const original = submitBtn.textContent;
      submitBtn.textContent = 'Creating account...';

      try {
        const res = await fetch('../src/api/auth.php?action=register', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          credentials: 'include',
          body: JSON.stringify({
            email: email,
            password: password,
            full_name: fullName
          })
        });

        const data = await res.json();

        if (!res.ok) {
          if (data && data.errors) {
            const combined = Object.values(data.errors).filter(Boolean).join('\n');
            showMessage('error', combined || data.message || 'Registration failed.');
          } else {
            showMessage('error', data.message || 'Registration failed.');
          }
        } else {
          showMessage('success', 'Account created! Redirecting to sign in...');
          form.reset();
          setTimeout(() => {
            window.location.href = 'signin.php';
          }, 1500);
        }
      } catch (err) {
        showMessage('error', 'Network error. Please try again.');
      } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = original;
      }
    });
  </script>
</body>
</html>
