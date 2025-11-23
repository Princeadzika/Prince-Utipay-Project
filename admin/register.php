<?php
session_start();

// Redirect if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']) {
	header('Location: index.php');
	exit;
}

require_once __DIR__ . '/../src/models/Admin.php';
require_once __DIR__ . '/../src/helpers/Validator.php';

$error = '';
$success = '';

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$username = trim($_POST['username'] ?? '');
	$email = trim($_POST['email'] ?? '');
	$password = $_POST['password'] ?? '';
	$confirmPassword = $_POST['confirm_password'] ?? '';
	$fullName = trim($_POST['full_name'] ?? '');
	$role = $_POST['role'] ?? 'admin';
	
	// Validation
	$errors = [];
	
	if (empty($username) || strlen($username) < 3) {
		$errors[] = 'Username must be at least 3 characters long';
	}
	
	$validatedEmail = Validator::email($email);
	if (!$validatedEmail) {
		$errors[] = 'Invalid email address';
	}
	
	if (strlen($password) < 8) {
		$errors[] = 'Password must be at least 8 characters long';
	}
	
	if ($password !== $confirmPassword) {
		$errors[] = 'Passwords do not match';
	}
	
	if (empty($fullName)) {
		$errors[] = 'Full name is required';
	}
	
	if (!in_array($role, ['super_admin', 'admin', 'manager', 'support'])) {
		$errors[] = 'Invalid role selected';
	}
	
	if (empty($errors)) {
		try {
			$adminModel = new Admin();
			
			// Check if username or email already exists
			if ($adminModel->usernameExists($username)) {
				$errors[] = 'Username already exists';
			}
			
			if ($adminModel->emailExists($validatedEmail)) {
				$errors[] = 'Email already registered';
			}
			
			if (empty($errors)) {
				$adminId = $adminModel->create($username, $validatedEmail, $password, $fullName, $role);
				
				if ($adminId) {
					$success = 'Admin account created successfully! You can now login.';
					// Clear form fields
					$username = $email = $fullName = '';
				} else {
					$errors[] = 'Failed to create admin account. Please try again.';
				}
			}
		} catch (Exception $e) {
			error_log("Admin registration error: " . $e->getMessage());
			$errors[] = 'An error occurred. Please try again.';
		}
	}
	
	if (!empty($errors)) {
		$error = implode('<br>', $errors);
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Admin Registration - UtiPay</title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
	<style>
		:root {
			--accent: #E50914;
			--accent-hover: #b8070f;
			--border: #e6e6e6;
			--text: #222;
			--text-light: #6b6b6b;
			--surface: #ffffff;
			--bg: #f9fafb;
		}
		
		* { margin: 0; padding: 0; box-sizing: border-box; }
		
		body {
			font-family: 'Inter', system-ui, sans-serif;
			background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
			color: var(--text);
			display: flex;
			align-items: center;
			justify-content: center;
			min-height: 100vh;
			padding: 20px;
		}
		
		.register-container {
			background: var(--surface);
			border-radius: 16px;
			padding: 40px;
			width: 100%;
			max-width: 500px;
			box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
		}
		
		.logo {
			text-align: center;
			margin-bottom: 32px;
		}
		
		.logo h1 {
			font-size: 32px;
			color: var(--accent);
			margin-bottom: 8px;
		}
		
		.logo p {
			color: var(--text-light);
			font-size: 14px;
		}
		
		.form-group {
			margin-bottom: 20px;
		}
		
		label {
			display: block;
			margin-bottom: 8px;
			font-weight: 600;
			font-size: 14px;
			color: var(--text);
		}
		
		input, select {
			width: 100%;
			padding: 12px 16px;
			border: 1px solid var(--border);
			border-radius: 8px;
			font-size: 14px;
			font-family: inherit;
			transition: all 0.2s;
		}
		
		input:focus, select:focus {
			outline: none;
			border-color: var(--accent);
			box-shadow: 0 0 0 3px rgba(229, 9, 20, 0.1);
		}
		
		.password-requirements {
			font-size: 12px;
			color: var(--text-light);
			margin-top: 6px;
		}
		
		.btn {
			width: 100%;
			padding: 14px;
			background: var(--accent);
			color: white;
			border: none;
			border-radius: 8px;
			font-size: 16px;
			font-weight: 600;
			cursor: pointer;
			transition: all 0.2s;
			margin-top: 24px;
		}
		
		.btn:hover {
			background: var(--accent-hover);
			transform: translateY(-1px);
			box-shadow: 0 4px 12px rgba(229, 9, 20, 0.3);
		}
		
		.btn:active {
			transform: translateY(0);
		}
		
		.alert {
			padding: 12px 16px;
			border-radius: 8px;
			margin-bottom: 20px;
			font-size: 14px;
		}
		
		.alert-success {
			background: #d1fae5;
			color: #065f46;
			border: 1px solid #10b981;
		}
		
		.alert-error {
			background: #fee2e2;
			color: #991b1b;
			border: 1px solid #dc2626;
		}
		
		.login-link {
			text-align: center;
			margin-top: 24px;
			font-size: 14px;
			color: var(--text-light);
		}
		
		.login-link a {
			color: var(--accent);
			text-decoration: none;
			font-weight: 600;
		}
		
		.login-link a:hover {
			text-decoration: underline;
		}
		
		.grid {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 16px;
		}
		
		@media (max-width: 640px) {
			.register-container {
				padding: 30px 24px;
			}
			
			.grid {
				grid-template-columns: 1fr;
			}
		}
	</style>
</head>
<body>
	<div class="register-container">
		<div class="logo">
			<h1>UtiPay Admin</h1>
			<p>Create Administrator Account</p>
		</div>
		
		<?php if ($success): ?>
			<div class="alert alert-success"><?php echo $success; ?></div>
		<?php endif; ?>
		
		<?php if ($error): ?>
			<div class="alert alert-error"><?php echo $error; ?></div>
		<?php endif; ?>
		
		<form method="POST" action="">
			<div class="form-group">
				<label for="username">Username *</label>
				<input 
					type="text" 
					id="username" 
					name="username" 
					value="<?php echo htmlspecialchars($username ?? ''); ?>"
					required 
					minlength="3"
					autocomplete="username"
				/>
			</div>
			
			<div class="form-group">
				<label for="email">Email Address *</label>
				<input 
					type="email" 
					id="email" 
					name="email" 
					value="<?php echo htmlspecialchars($email ?? ''); ?>"
					required
					autocomplete="email"
				/>
			</div>
			
			<div class="form-group">
				<label for="full_name">Full Name *</label>
				<input 
					type="text" 
					id="full_name" 
					name="full_name" 
					value="<?php echo htmlspecialchars($fullName ?? ''); ?>"
					required
					autocomplete="name"
				/>
			</div>
			
			<div class="form-group">
				<label for="role">Admin Role *</label>
				<select id="role" name="role" required>
					<option value="admin" <?php echo (isset($role) && $role === 'admin') ? 'selected' : ''; ?>>Admin</option>
					<option value="manager" <?php echo (isset($role) && $role === 'manager') ? 'selected' : ''; ?>>Manager</option>
					<option value="support" <?php echo (isset($role) && $role === 'support') ? 'selected' : ''; ?>>Support</option>
					<option value="super_admin" <?php echo (isset($role) && $role === 'super_admin') ? 'selected' : ''; ?>>Super Admin</option>
				</select>
			</div>
			
			<div class="grid">
				<div class="form-group">
					<label for="password">Password *</label>
					<input 
						type="password" 
						id="password" 
						name="password" 
						required 
						minlength="8"
						autocomplete="new-password"
					/>
					<div class="password-requirements">Min. 8 characters</div>
				</div>
				
				<div class="form-group">
					<label for="confirm_password">Confirm Password *</label>
					<input 
						type="password" 
						id="confirm_password" 
						name="confirm_password" 
						required 
						minlength="8"
						autocomplete="new-password"
					/>
				</div>
			</div>
			
			<button type="submit" class="btn">Create Admin Account</button>
		</form>
		
		<div class="login-link">
			Already have an account? <a href="login.php">Login here</a>
		</div>
	</div>
	
	<script>
		// Password match validation
		const password = document.getElementById('password');
		const confirmPassword = document.getElementById('confirm_password');
		
		confirmPassword.addEventListener('input', function() {
			if (password.value !== confirmPassword.value) {
				confirmPassword.setCustomValidity('Passwords do not match');
			} else {
				confirmPassword.setCustomValidity('');
			}
		});
		
		password.addEventListener('input', function() {
			if (confirmPassword.value && password.value !== confirmPassword.value) {
				confirmPassword.setCustomValidity('Passwords do not match');
			} else {
				confirmPassword.setCustomValidity('');
			}
		});
	</script>
</body>
</html>
