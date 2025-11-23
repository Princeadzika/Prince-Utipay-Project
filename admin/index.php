<?php
session_start();
$pageTitle = 'Dashboard';
$pageSubtitle = 'Overview of your payment platform';
include 'includes/header.php';
?>

<style>
	.stats-grid {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
		gap: 20px;
		margin-bottom: 32px;
	}

	.stat-card {
		background: var(--surface);
		border: 1px solid var(--border);
		border-radius: var(--radius);
		padding: 24px;
		box-shadow: var(--shadow);
		transition: all 0.2s;
	}

	.stat-card:hover {
		box-shadow: var(--shadow-md);
		transform: translateY(-2px);
	}

	.stat-card .header {
		display: flex;
		align-items: center;
		justify-content: space-between;
		margin-bottom: 16px;
	}

	.stat-card .icon {
		width: 48px;
		height: 48px;
		border-radius: 10px;
		display: flex;
		align-items: center;
		justify-content: center;
		font-size: 24px;
	}

	.stat-card .icon.red { background: #fee2e2; }
	.stat-card .icon.green { background: #d1fae5; }
	.stat-card .icon.blue { background: #dbeafe; }
	.stat-card .icon.orange { background: #fed7aa; }

	.stat-card .value {
		font-size: 32px;
		font-weight: 800;
		margin-bottom: 4px;
		letter-spacing: -0.8px;
	}

	.stat-card .label {
		font-size: 13px;
		color: var(--text-light);
		font-weight: 500;
	}

	.stat-card .trend {
		display: inline-flex;
		align-items: center;
		gap: 4px;
		font-size: 12px;
		font-weight: 600;
		margin-top: 8px;
		padding: 4px 8px;
		border-radius: 6px;
	}

	.stat-card .trend.up {
		background: #d1fae5;
		color: #065f46;
	}

	.stat-card .trend.down {
		background: #fee2e2;
		color: #991b1b;
	}

	.panel {
		background: var(--surface);
		border: 1px solid var(--border);
		border-radius: var(--radius);
		box-shadow: var(--shadow);
		margin-bottom: 24px;
	}

	.panel-header {
		padding: 20px 24px;
		border-bottom: 1px solid var(--border);
		display: flex;
		align-items: center;
		justify-content: space-between;
	}

	.panel-header h3 {
		font-size: 16px;
		font-weight: 700;
	}

	.panel-body {
		padding: 24px;
	}

	table {
		width: 100%;
		border-collapse: collapse;
	}

	th, td {
		text-align: left;
		padding: 12px;
		border-bottom: 1px solid var(--border);
		font-size: 14px;
	}

	th {
		font-size: 12px;
		font-weight: 600;
		color: var(--text-light);
		text-transform: uppercase;
		letter-spacing: 0.5px;
	}

	.badge {
		display: inline-block;
		padding: 4px 10px;
		border-radius: 999px;
		font-size: 11px;
		font-weight: 700;
		text-transform: uppercase;
	}

	.badge.success { background: #d1fae5; color: #065f46; }
	.badge.pending { background: #fef3c7; color: #92400e; }
	.badge.failed { background: #fee2e2; color: #991b1b; }

	.grid-2 {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
		gap: 24px;
	}

	.activity-item {
		display: flex;
		align-items: center;
		gap: 12px;
		padding: 12px 0;
		border-bottom: 1px solid var(--border);
	}

	.activity-item:last-child {
		border-bottom: none;
	}

	.activity-icon {
		width: 40px;
		height: 40px;
		border-radius: 8px;
		display: flex;
		align-items: center;
		justify-content: center;
		font-size: 18px;
		flex-shrink: 0;
	}

	.activity-icon.payment { background: #fee2e2; }
	.activity-icon.user { background: #dbeafe; }
	.activity-icon.transfer { background: #d1fae5; }

	.activity-info {
		flex: 1;
	}

	.activity-info .title {
		font-weight: 600;
		font-size: 14px;
	}

	.activity-info .time {
		font-size: 12px;
		color: var(--text-light);
		margin-top: 2px;
	}

	@media (max-width: 768px) {
		.stats-grid {
			grid-template-columns: 1fr;
		}

		.grid-2 {
			grid-template-columns: 1fr;
		}
	}
</style>

<!-- Stats Cards -->
<div class="stats-grid">
	<div class="stat-card">
		<div class="header">
			<div class="icon red">💰</div>
		</div>
		<div class="value" id="totalRevenue">GH₵ 0</div>
		<div class="label">Total Revenue</div>
		<div class="trend up">↑ 12.5% from last month</div>
	</div>

	<div class="stat-card">
		<div class="header">
			<div class="icon green">👥</div>
		</div>
		<div class="value" id="totalUsers">0</div>
		<div class="label">Total Users</div>
		<div class="trend up">↑ 8 new users this week</div>
	</div>

	<div class="stat-card">
		<div class="header">
			<div class="icon blue">💳</div>
		</div>
		<div class="value" id="totalTransactions">0</div>
		<div class="label">Total Transactions</div>
		<div class="trend up">↑ 24.3% increase</div>
	</div>

	<div class="stat-card">
		<div class="header">
			<div class="icon orange">⚡</div>
		</div>
		<div class="value" id="activeServices">6</div>
		<div class="label">Active Services</div>
		<div class="trend up">All systems operational</div>
	</div>
</div>

<div class="grid-2">
	<!-- Recent Transactions -->
	<div class="panel">
		<div class="panel-header">
			<h3>Recent Transactions</h3>
			<a href="paymentss.php" style="color: var(--accent); font-size: 13px; font-weight: 600;">View All →</a>
		</div>
		<div class="panel-body">
			<table>
				<thead>
					<tr>
						<th>ID</th>
						<th>User</th>
						<th>Amount</th>
						<th>Status</th>
					</tr>
				</thead>
				<tbody id="recentTransactions">
					<tr>
						<td>TX-10041</td>
						<td>John Doe</td>
						<td>GH₵ 220.40</td>
						<td><span class="badge success">Success</span></td>
					</tr>
					<tr>
						<td>TX-10040</td>
						<td>Sarah Smith</td>
						<td>GH₵ 500.00</td>
						<td><span class="badge success">Success</span></td>
					</tr>
					<tr>
						<td>TX-10039</td>
						<td>Michael Brown</td>
						<td>GH₵ 95.10</td>
						<td><span class="badge pending">Pending</span></td>
					</tr>
					<tr>
						<td>TX-10038</td>
						<td>Emma Wilson</td>
						<td>GH₵ 300.00</td>
						<td><span class="badge failed">Failed</span></td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>

	<!-- Recent Activity -->
	<div class="panel">
		<div class="panel-header">
			<h3>Recent Activity</h3>
		</div>
		<div class="panel-body">
			<div class="activity-item">
				<div class="activity-icon payment">💳</div>
				<div class="activity-info">
					<div class="title">New payment received</div>
					<div class="time">2 minutes ago</div>
				</div>
			</div>
			<div class="activity-item">
				<div class="activity-icon user">👤</div>
				<div class="activity-info">
					<div class="title">New user registered</div>
					<div class="time">15 minutes ago</div>
				</div>
			</div>
			<div class="activity-item">
				<div class="activity-icon transfer">💸</div>
				<div class="activity-info">
					<div class="title">Transfer completed</div>
					<div class="time">1 hour ago</div>
				</div>
			</div>
			<div class="activity-item">
				<div class="activity-icon payment">💳</div>
				<div class="activity-info">
					<div class="title">Payment processed</div>
					<div class="time">3 hours ago</div>
				</div>
			</div>
			<div class="activity-item">
				<div class="activity-icon user">👤</div>
				<div class="activity-info">
					<div class="title">User account verified</div>
					<div class="time">5 hours ago</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	// Load statistics from backend API
	async function loadStats() {
		try {
			// Fetch admin transaction stats
			const statsRes = await fetch('../src/api/admin/transactions.php?action=stats', {
				credentials: 'include'
			});
			
			if (!statsRes.ok) {
				console.error('Failed to load admin stats:', statsRes.status);
				return;
			}
			
			const statsJson = await statsRes.json();
			
			if (statsJson.success && statsJson.data) {
				const stats = statsJson.data;
				
				// Update transaction count
				document.getElementById('totalTransactions').textContent = stats.total_transactions || 0;
				
				// Update revenue (from completed transactions)
				const revenue = parseFloat(stats.total_volume || 0);
				document.getElementById('totalRevenue').textContent = 'GH₵ ' + revenue.toLocaleString('en-US', {
					minimumFractionDigits: 2,
					maximumFractionDigits: 2
				});
			}

			// Fetch user count
			const usersRes = await fetch('../src/api/admin/users.php?action=count', { credentials: 'include' });
			if(usersRes.ok) {
				const usersJson = await usersRes.json();
				if(usersJson.success) {
					document.getElementById('totalUsers').textContent = usersJson.data.count || 0;
				}
			}
			
			// Fetch user count from users API (if exists) or estimate from transactions
			// For now, we'll keep the user count static or add a users API later
			
		} catch (e) {
			console.error('Error loading stats:', e);
		}
	}

	// Load stats on page load
	loadStats();

	// Refresh stats every 30 seconds
	setInterval(loadStats, 30000);
</script>

<?php include 'includes/footer.php'; ?>
