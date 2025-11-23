<?php
if (!isset($_SESSION)) {
	session_start();
}

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
	header('Location: login.php');
	exit;
}

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?= $pageTitle ?? 'Admin Dashboard' ?> - UtiPay</title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
	<style>
		:root {
			--bg: #fafafa;
			--surface: #ffffff;
			--border: #e6e6e6;
			--text: #222;
			--text-light: #6b6b6b;
			--accent: #E50914;
			--accent-hover: #b8070f;
			--success: #10b981;
			--warning: #f59e0b;
			--danger: #dc2626;
			--info: #3b82f6;
			--radius: 10px;
			--shadow: 0 1px 3px rgba(0,0,0,.04);
			--shadow-md: 0 4px 12px rgba(0,0,0,.08);
		}

		* { margin: 0; padding: 0; box-sizing: border-box; }

		body {
			font-family: 'Inter', system-ui, sans-serif;
			background: var(--bg);
			color: var(--text);
			-webkit-font-smoothing: antialiased;
			-moz-osx-font-smoothing: grayscale;
		}

		/* Sidebar */
		.sidebar {
			position: fixed;
			left: 0;
			top: 0;
			width: 260px;
			height: 100vh;
			background: #1a1a1a;
			color: #fff;
			overflow-y: auto;
			z-index: 1000;
			transition: transform 0.3s;
		}

		.sidebar-header {
			padding: 24px 20px;
			border-bottom: 1px solid rgba(255,255,255,.1);
		}

		.sidebar-logo {
			display: flex;
			align-items: center;
			gap: 12px;
		}

		.sidebar-logo .icon {
			width: 40px;
			height: 40px;
			background: var(--accent);
			border-radius: 8px;
			display: flex;
			align-items: center;
			justify-content: center;
			font-size: 20px;
			font-weight: 700;
		}

		.sidebar-logo .text h1 {
			font-size: 18px;
			font-weight: 700;
		}

		.sidebar-logo .text p {
			font-size: 11px;
			color: #999;
			margin-top: 2px;
		}

		.sidebar-nav {
			padding: 16px 0;
		}

		.nav-item {
			display: flex;
			align-items: center;
			gap: 12px;
			padding: 12px 20px;
			color: #ccc;
			text-decoration: none;
			transition: all 0.2s;
			border-left: 3px solid transparent;
		}

		.nav-item:hover {
			background: rgba(255,255,255,.05);
			color: #fff;
		}

		.nav-item.active {
			background: rgba(229,9,20,.1);
			color: #fff;
			border-left-color: var(--accent);
		}

		.nav-item .icon {
			font-size: 18px;
			width: 20px;
			text-align: center;
		}

		.nav-divider {
			height: 1px;
			background: rgba(255,255,255,.1);
			margin: 12px 20px;
		}

		/* Main Content */
		.main-content {
			margin-left: 260px;
			min-height: 100vh;
		}

		/* Top Bar */
		.topbar {
			background: var(--surface);
			border-bottom: 1px solid var(--border);
			padding: 16px 32px;
			display: flex;
			align-items: center;
			justify-content: space-between;
			position: sticky;
			top: 0;
			z-index: 100;
		}

		.topbar-left h2 {
			font-size: 20px;
			font-weight: 700;
		}

		.topbar-left p {
			font-size: 13px;
			color: var(--text-light);
			margin-top: 2px;
		}

		.topbar-right {
			display: flex;
			align-items: center;
			gap: 16px;
		}

		/* Mobile sidebar toggle */
		.mobile-toggle {
			display: none;
			align-items: center;
			justify-content: center;
			width: 38px; height: 38px;
			border-radius: 8px;
			border: 1px solid var(--border);
			background: var(--surface);
			font-size: 18px;
			cursor: pointer;
		}

		.user-info {
			display: flex;
			align-items: center;
			gap: 12px;
		}

		.user-avatar {
			width: 36px;
			height: 36px;
			background: var(--accent);
			border-radius: 50%;
			display: flex;
			align-items: center;
			justify-content: center;
			color: #fff;
			font-weight: 700;
			font-size: 14px;
		}

		.user-name {
			font-size: 14px;
			font-weight: 600;
		}

		.btn {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			padding: 8px 16px;
			border-radius: 8px;
			font-size: 13px;
			font-weight: 600;
			cursor: pointer;
			transition: all 0.2s;
			text-decoration: none;
			border: 1px solid var(--border);
			background: var(--surface);
			color: var(--text);
		}

		.btn:hover {
			background: var(--bg);
		}

		.btn.danger {
			background: var(--danger);
			border-color: var(--danger);
			color: #fff;
		}

		.btn.danger:hover {
			background: #b91c1c;
		}

		/* Content Area */
		.content {
			padding: 32px;
		}

		/* Mobile */
		@media (max-width: 768px) {
			.sidebar {
				transform: translateX(-100%);
			}

			.sidebar.mobile-open {
				transform: translateX(0);
			}

			.main-content {
				margin-left: 0;
			}

			.topbar {
				padding: 12px 16px;
			}

			.content {
				padding: 20px 16px;
			}

			.topbar-left { display: flex; align-items: center; gap: 10px; }
			.mobile-toggle { display: inline-flex; }
		}
	</style>
</head>
<body>
	<div class="sidebar">
		<div class="sidebar-header">
			<div class="sidebar-logo">
				<div class="icon">U</div>
				<div class="text">
					<h1>UtiPay</h1>
					<p>Admin Panel</p>
				</div>
			</div>
		</div>

		<nav class="sidebar-nav">
			<a href="index.php" class="nav-item <?= $currentPage === 'index.php' ? 'active' : '' ?>">
				<span class="icon">📊</span>
				<span>Dashboard</span>
			</a>
			<a href="users.php" class="nav-item <?= $currentPage === 'users.php' ? 'active' : '' ?>">
				<span class="icon">👥</span>
				<span>Users</span>
			</a>
			<a href="payments.php" class="nav-item <?= $currentPage === 'payments.php' ? 'active' : '' ?>">
				<span class="icon">💳</span>
				<span>Payments</span>
			</a>
			<a href="schedules.php" class="nav-item <?= $currentPage === 'schedules.php' ? 'active' : '' ?>">
				<span class="icon">🗓️</span>
				<span>Schedules</span>
			</a>
			<a href="reports.php" class="nav-item <?= $currentPage === 'reports.php' ? 'active' : '' ?>">
				<span class="icon">📈</span>
				<span>Reports</span>
			</a>
			<a href="settings.php" class="nav-item <?= $currentPage === 'settings.php' ? 'active' : '' ?>">
				<span class="icon">🔔</span>
				<span>Settings</span>
			</a>
			
			<div class="nav-divider"></div>
			
			<a href="Add services.php" class="nav-item <?= $currentPage === 'Add services.php' ? 'active' : '' ?>">
				<span class="icon">⚙️</span>
				<span>Services</span>
			</a>
			<a href="logout.php" class="nav-item">
				<span class="icon">🚪</span>
				<span>Logout</span>
			</a>
		</nav>
	</div>

	<div class="main-content">
		<div class="topbar">
			<div class="topbar-left">
				<button class="mobile-toggle" id="adminMobileToggle" aria-label="Toggle sidebar">☰</button>
				<h2><?= $pageTitle ?? 'Dashboard' ?></h2>
				<p><?= $pageSubtitle ?? 'Welcome to the admin panel' ?></p>
			</div>
			<div class="topbar-right">
				<div class="user-info">
					<div class="user-avatar"><?= strtoupper(substr($_SESSION['admin_full_name'] ?? $_SESSION['admin_username'] ?? 'A', 0, 1)) ?></div>
					<span class="user-name"><?= $_SESSION['admin_full_name'] ?? $_SESSION['admin_username'] ?? 'Admin' ?></span>
				</div>
				<a href="logout.php" class="btn danger">Logout</a>
			</div>
		</div>

		<script>
			// Admin mobile sidebar toggle
			document.addEventListener('DOMContentLoaded', function(){
				var btn = document.getElementById('adminMobileToggle');
				var sidebar = document.querySelector('.sidebar');
				if(btn && sidebar){
					btn.addEventListener('click', function(){
						sidebar.classList.toggle('mobile-open');
					});
				}
			});
		</script>

		<div class="content">
