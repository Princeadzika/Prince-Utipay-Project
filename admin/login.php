<?php
session_start();

// Handle admin login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	header('Content-Type: application/json');
	
	require_once __DIR__ . '/../src/models/Admin.php';
	
	$username = $_POST['username'] ?? '';
	$password = $_POST['password'] ?? '';
	
	try {
		$adminModel = new Admin();
		$admin = $adminModel->verifyCredentials($username, $password);
		
		if ($admin) {
			// Check if account is active
			if ($admin['status'] !== 'active') {
				echo json_encode([
					'status' => 'error', 
					'message' => 'Your account is not active. Please contact support.'
				]);
				exit;
			}
			
			// Update last login time
			$adminModel->updateLastLogin($admin['id']);
			
			// Set session variables
			$_SESSION['admin_logged_in'] = true;
			$_SESSION['admin_id'] = $admin['id'];
			$_SESSION['admin_username'] = $admin['username'];
			$_SESSION['admin_full_name'] = $admin['full_name'];
			$_SESSION['admin_email'] = $admin['email'];
			$_SESSION['admin_role'] = $admin['role'];
			
			echo json_encode(['status' => 'success', 'message' => 'Login successful']);
			exit;
		} else {
			echo json_encode(['status' => 'error', 'message' => 'Invalid credentials']);
			exit;
		}
	} catch (Exception $e) {
		error_log("Admin login error: " . $e->getMessage());
		echo json_encode(['status' => 'error', 'message' => 'An error occurred. Please try again.']);
		exit;
	}
}

// Redirect if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']) {
	header('Location: index.php');
	exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Admin Login - UtiPay</title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
	<style>
		:root {
			--accent: #E50914;
			--accent-hover: #b8070f;
			--border: #e6e6e6;
			--text: #222;
			--text-light: #6b6b6b;
		}
		
		* { margin: 0; padding: 0; box-sizing: border-box; }
		
		body {
			font-family: 'Inter', system-ui, sans-serif;
			background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
			color: var(--text);
			display: flex;
			justify-content: center;
			align-items: center;
			min-height: 100vh;
			padding: 40px 20px;
		}

		.login-container {
			width: 100%;
			max-width: 420px;
		}

		.login-panel {
			background: #ffffff;
			border-radius: 10px;
			padding: 40px;
			box-shadow: 0 8px 32px rgba(0,0,0,0.3);
		}

		.login-header {
			text-align: center;
			margin-bottom: 32px;
		}

		.logo {
			width: 60px;
			height: 60px;
			background: var(--accent);
			border-radius: 12px;
			display: flex;
			align-items: center;
			justify-content: center;
			margin: 0 auto 16px;
			font-size: 28px;
			font-weight: 700;
			color: #fff;
		}

		.login-header h1 {
			font-size: 24px;
			font-weight: 700;
			color: var(--text);
			margin-bottom: 8px;
		}

		.login-header p {
			font-size: 14px;
			color: var(--text-light);
		}

		.form-group {
			margin-bottom: 20px;
		}

		label {
			display: block;
			font-size: 13px;
			font-weight: 600;
			color: var(--text);
			margin-bottom: 8px;
		}

		input[type="text"],
		input[type="password"] {
			width: 100%;
			padding: 12px 14px;
			border: 1px solid var(--border);
			border-radius: 8px;
			font-size: 14px;
			font-family: inherit;
			transition: all 0.2s;
		}

		input:focus {
			outline: none;
			border-color: var(--accent);
			box-shadow: 0 0 0 3px rgba(229, 9, 20, 0.1);
		}

		.submit-btn {
			width: 100%;
			padding: 14px;
			background: var(--accent);
			color: #fff;
			border: none;
			border-radius: 8px;
			font-size: 15px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.2s;
			margin-top: 8px;
		}

		.submit-btn:hover {
			background: var(--accent-hover);
			box-shadow: 0 4px 12px rgba(229, 9, 20, 0.3);
		}

		.submit-btn:disabled {
			background: #ccc;
			cursor: not-allowed;
		}

		.message {
			padding: 12px;
			border-radius: 8px;
			margin-bottom: 20px;
			font-size: 14px;
			text-align: center;
		}

		.message.success {
			background: #d1fae5;
			color: #065f46;
			border: 1px solid #6ee7b7;
		}

		.message.error {
			background: #fee2e2;
			color: #991b1b;
			border: 1px solid #fecaca;
		}

		.footer-note {
			text-align: center;
			margin-top: 24px;
			font-size: 13px;
			color: var(--text-light);
		}

		.demo-credentials {
			background: #f9fafb;
			border: 1px solid var(--border);
			border-radius: 8px;
			padding: 16px;
			margin-top: 24px;
		}

		.demo-credentials h4 {
			font-size: 13px;
			font-weight: 600;
			color: var(--text);
			margin-bottom: 8px;
		}

		.demo-credentials p {
			font-size: 12px;
			color: var(--text-light);
			margin: 4px 0;
		}

		.demo-credentials code {
			background: #fff;
			padding: 2px 6px;
			border-radius: 4px;
			font-size: 11px;
			color: var(--accent);
			border: 1px solid var(--border);
		}
	</style>
</head>
<body>
	<div class="login-container">
		<div class="login-panel">
			<div class="login-header">
				<div class="logo">U</div>
				<h1>Admin Panel</h1>
				<p>Sign in to access the dashboard</p>
			</div>

			<div id="message"></div>

			<form id="loginForm" method="POST">
				<div class="form-group">
					<label for="username">Username</label>
					<input type="text" id="username" name="username" required autofocus>
				</div>

				<div class="form-group">
					<label for="password">Password</label>
					<input type="password" id="password" name="password" required>
				</div>

				<button type="submit" class="submit-btn">Sign In</button>
			</form>

			<div class="demo-credentials">
				<h4>Demo Credentials</h4>
				<p>Username: <code>admin</code></p>
				<p>Password: <code>admin123</code></p>
			</div>

			<div class="footer-note">
				UtiPay Admin Dashboard © 2025
			</div>
		</div>
	</div>

	<script>
		document.getElementById('loginForm').addEventListener('submit', async function(e) {
			e.preventDefault();
			
			const messageDiv = document.getElementById('message');
			const submitBtn = this.querySelector('.submit-btn');
			const originalText = submitBtn.textContent;
			
			submitBtn.disabled = true;
			submitBtn.textContent = 'Signing in...';
			messageDiv.textContent = '';
			messageDiv.className = 'message';
			
			try {
				const formData = new FormData(this);
				const response = await fetch('login.php', {
					method: 'POST',
					body: formData
				});
				
				const result = await response.json();
				
				messageDiv.className = 'message ' + result.status;
				messageDiv.textContent = result.message;
				
				if (result.status === 'success') {
					setTimeout(() => {
						window.location.href = 'index.php';
					}, 1000);
				} else {
					submitBtn.disabled = false;
					submitBtn.textContent = originalText;
				}
			} catch (error) {
				messageDiv.className = 'message error';
				messageDiv.textContent = 'An error occurred. Please try again.';
				submitBtn.disabled = false;
				submitBtn.textContent = originalText;
			}
		});
	</script>
</body>
</html>
