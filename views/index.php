<?php
$pageTitle = 'Dashboard';
include __DIR__ . '/layouts/header.php';
?>
<style>
		:root{
			--bg:#fafafa; --surface:#ffffff; --border:#e6e6e6; --text:#222; --text-light:#6b6b6b;
			--accent:#d32f2f; --accent-hover:#b71c1c; --success:#10b981; --warning:#f59e0b; --info:#3b82f6;
			--radius:10px; --shadow:0 1px 3px rgba(0,0,0,.04); --shadow-md:0 4px 12px rgba(0,0,0,.08);
			--netflix-red:#E50914; --soft:#f3f4f6;
		}
		/* Dark mode overrides */
		body.dark{
			--bg:#0f1113; --surface:#181b1f; --border:#262b30; --text:#f5f6f8; --text-light:#9aa1b2; --soft:#23272b;
			--shadow:0 2px 10px rgba(0,0,0,.6);
		}
		*{ box-sizing:border-box; margin:0; padding:0 }
		body{ font-family:'Inter',system-ui,sans-serif; background:var(--bg); color:var(--text); -webkit-font-smoothing:antialiased; -moz-osx-font-smoothing:grayscale; line-height:1.6 }
		a{ color:inherit; text-decoration:none }

		.container{ max-width:1280px; margin:0 auto; padding:28px }

		/* Header */
		.page-header{ margin-bottom:32px }
		.page-header h1{ font-size:32px; font-weight:800; letter-spacing:-.8px; margin:0 0 8px; color:var(--text) }
		.page-header p{ color:var(--text-light); font-size:15px }

		/* Grid Layout */
		.dashboard-grid{ display:grid; grid-template-columns:2fr 1fr; gap:24px; margin-bottom:24px }

		/* Balance Card */
		.balance-card{ background:var(--netflix-red); color:#fff; border-radius:var(--radius); padding:32px; box-shadow:0 8px 24px rgba(229,9,20,.35) }
		.balance-card .label{ font-size:14px; opacity:.9; margin-bottom:8px; font-weight:600; letter-spacing:.5px }
		.balance-card .amount{ font-size:48px; font-weight:800; margin-bottom:12px; letter-spacing:-1.2px }
		/* Actions layout */
		/* Keep buttons on one row on desktop to avoid extra height */
		.balance-card .actions{ display:flex; gap:12px; margin-top:20px; flex-wrap:nowrap }
		.balance-card .btn{ display:inline-flex; align-items:center; gap:8px; padding:12px 20px; border-radius:10px; font-weight:700; font-size:14px; cursor:pointer; transition:.25s; border:none; flex:0 0 auto; white-space:nowrap }
		/* Ensure clear variants for both light and dark themes inside red card */
		.balance-card .btn.primary{ background:#ffffff; color:var(--netflix-red) }
		.balance-card .btn.primary:hover{ background:#f5f5f5; transform:translateY(-1px) }
		.balance-card .btn.white{ background:#fff; color:var(--netflix-red) }
		.balance-card .btn.white:hover{ background:#f5f5f5; transform:translateY(-1px) }
		.balance-card .btn.outline{ background:transparent; color:#fff; border:2px solid rgba(255,255,255,.6) }
		.balance-card .btn.outline:hover{ background:rgba(255,255,255,.15); border-color:#fff }

		/* Panel */
		.panel{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow) }
		.panel-header{ padding:20px 24px; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between }
		.panel-header h2{ font-size:18px; font-weight:700; margin:0; color:var(--text) }
		.panel-header a{ color:var(--accent); font-size:14px; font-weight:600 }
		.panel-header a:hover{ text-decoration:underline }
		.panel-body{ padding:24px }

		/* Stats Grid */
		.stats-grid{ display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-bottom:24px }
		.stat-card{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); padding:20px; box-shadow:var(--shadow); transition:.3s }
		.stat-card:hover{ box-shadow:var(--shadow-md); transform:translateY(-2px) }
		.stat-card .icon{ width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; margin-bottom:12px }
		.stat-card .icon.blue{ background:#dbeafe; color:#3b82f6 }
		.stat-card .icon.green{ background:#d1fae5; color:#10b981 }
		.stat-card .icon.orange{ background:#fed7aa; color:#f59e0b }
		.stat-card .icon svg{ width:20px; height:20px; stroke:currentColor; fill:none; stroke-width:2; stroke-linecap:round; stroke-linejoin:round }
		.stat-card .value{ font-size:28px; font-weight:800; margin:0 0 4px; letter-spacing:-.6px; color:var(--text) }
		.stat-card .label{ font-size:13px; color:var(--text-light); font-weight:500 }

		/* Activity List */
		.activity-list{ list-style:none }
		.activity-item{ display:flex; align-items:center; gap:16px; padding:16px 0; border-bottom:1px solid var(--border) }
		.activity-item:last-child{ border-bottom:none }
		.activity-icon{ width:44px; height:44px; border-radius:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0 }
		.activity-icon.payment{ background:#fef2f2; color:#dc2626 }
		.activity-icon.transfer{ background:#eff6ff; color:#2563eb }
		.activity-icon.receive{ background:#dcfce7; color:#16a34a }
		.activity-icon svg{ width:20px; height:20px; stroke:currentColor; fill:none; stroke-width:2; stroke-linecap:round; stroke-linejoin:round }
		.activity-info{ flex:1; min-width:0 }
		.activity-info .title{ font-weight:600; font-size:14px; margin:0 0 4px; color:var(--text) }
		.activity-info .meta{ font-size:12px; color:var(--text-light) }
		.activity-amount{ font-weight:700; font-size:15px; white-space:nowrap }
		.activity-amount.negative{ color:#dc2626 }
		.activity-amount.positive{ color:#16a34a }

		/* Alerts */
		.alerts{ display:flex; flex-direction:column; gap:12px }
		.alert{ padding:16px; border-radius:10px; font-size:14px; line-height:1.5 }
		.alert.info{ background:#dbeafe; color:#1e40af; border:1px solid #93c5fd }
		.alert.warning{ background:#fef3c7; color:#92400e; border:1px solid #fcd34d }
		.alert strong{ font-weight:700 }

		/* Quick Actions */
		.quick-actions{ display:grid; grid-template-columns:repeat(2,1fr); gap:12px }
		.quick-action{ display:flex; align-items:center; gap:12px; padding:16px; border:1px solid var(--border); border-radius:10px; cursor:pointer; transition:.3s; background:var(--surface) }
		.quick-action:hover{ box-shadow:var(--shadow-md); transform:translateY(-2px); border-color:var(--accent) }
		.quick-action .icon{ width:40px; height:40px; background:linear-gradient(135deg,#ffecec,#ffe6e6); border-radius:10px; display:flex; align-items:center; justify-content:center }
		.quick-action .icon svg{ width:20px; height:20px; stroke:var(--accent); fill:none; stroke-width:2; stroke-linecap:round; stroke-linejoin:round }
		.quick-action .text{ flex:1 }
		.quick-action .text .title{ font-weight:600; font-size:14px; margin:0; color:var(--text) }
		.quick-action .text .desc{ font-size:12px; color:var(--text-light) }

		/* Bills */
		.bill-item{ display:flex; align-items:center; justify-content:space-between; padding:14px 0; border-bottom:1px solid var(--border) }
		.bill-item:last-child{ border-bottom:none }
		.bill-item .left{ display:flex; align-items:center; gap:12px }
		.bill-item .badge{ padding:4px 10px; border-radius:6px; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.5px }
		.bill-item .badge.due{ background:#fee2e2; color:#991b1b }
		.bill-item .badge.paid{ background:#dcfce7; color:#166534 }
		.bill-item .info .name{ font-weight:600; font-size:14px; margin:0 0 4px; color:var(--text) }
		.bill-item .info .date{ font-size:12px; color:var(--text-light) }
		.bill-item .amount{ font-weight:700; font-size:15px; color:var(--text) }

		/* Responsive Enhancements */
		/* Desktop defaults keep actions on one line; enable wrap on small screens */
		.balance-card .actions{ flex-wrap:nowrap }
		.balance-card .btn{ flex:0 0 auto; text-align:center }
		/* Fluid stats grid using auto-fit to avoid awkward wrapping */
		.stats-grid{ grid-template-columns:repeat(auto-fit,minmax(180px,1fr)) }
		@media (max-width:1024px){ .balance-card .amount{ font-size:44px } }
		@media (max-width:1024px){ .dashboard-grid{ grid-template-columns:1fr } }
		@media (max-width:900px){ .quick-actions{ grid-template-columns:1fr } }
		@media (max-width:768px){ .container{ padding:20px } .balance-card{ padding:24px } .balance-card .amount{ font-size:36px } }
		@media (max-width:600px){
			.balance-card .actions{ flex-wrap:wrap }
			.balance-card .btn{ flex:1 1 100%; font-size:13px; padding:10px 14px }
			.page-header h1{ font-size:26px }
			.panel-header h2{ font-size:16px }
		}
		@media (max-width:480px){
			.container{ padding:16px 14px }
			.page-header{ margin-bottom:24px }
			.page-header h1{ font-size:22px }
			.page-header p{ font-size:14px }
			.balance-card{ padding:22px 18px }
			.balance-card .amount{ font-size:32px; margin-bottom:10px }
			.balance-card .actions{ gap:10px }
			.balance-card .btn{ flex:1 1 100%; padding:10px 12px; font-size:13px }
			.stat-card{ padding:16px }
			.stat-card .value{ font-size:22px }
			.panel-header{ padding:14px 18px }
			.panel-body{ padding:18px }
			.activity-item{ gap:12px; padding:14px 0 }
			.activity-icon{ width:40px; height:40px }
		}
		@media (max-width:380px){
			.page-header h1{ font-size:20px }
			.balance-card{ padding:18px 16px }
			.balance-card .amount{ font-size:28px }
			.quick-actions{ grid-template-columns:1fr }
			.stat-card .value{ font-size:20px }
		}
		/* Prevent overflow in activity titles on narrow screens */
		.activity-info .title{ white-space:nowrap; overflow:hidden; text-overflow:ellipsis }

		/* Dark mode fine-tuning for balance-card buttons */
		body.dark .balance-card .btn.primary{ background:#f3f4f6; color:var(--netflix-red) }
		body.dark .balance-card .btn.white{ background:#f3f4f6; color:var(--netflix-red) }
		body.dark .balance-card .btn.outline{ background:rgba(255,255,255,.12); border-color:rgba(255,255,255,.5) }
		body.dark .balance-card .btn.outline:hover{ background:rgba(255,255,255,.2); border-color:#fff }
	</style>
</head>
<body>
	<?php
	// Placeholder user, will be replaced client-side after auth check
	$user = [
		'name' => 'Loading...',
		'balance' => 0.00,
		'currency' => 'GH₵'
	];
	?>

	<div class="container">
		<div class="page-header">
			<h1>Welcome back, <?= htmlspecialchars($user['name']) ?></h1>
			<p>Here's what's happening with your account today</p>
		</div>

		<div class="dashboard-grid">
			<!-- Left: Balance, Stats, Recent Activity -->
			<div>
				<div class="balance-card">
					<div class="label">AVAILABLE BALANCE</div>
					<div class="amount" id="balanceAmount">GH₵ 0.00</div>
					<div class="actions">
						<button class="btn primary" onclick="location.href='Deposite/methods.php'">Deposit</button>
						<button class="btn white" onclick="location.href='Payments/utilities.php'">Pay Your Utilities Bills</button>
						<button class="btn outline" onclick="location.href='Transfers/methods.php'">Send Money</button>
						<button class="btn outline" onclick="location.href='Payments/billschdelling.php'">Schedule Bill</button>
					</div>
				</div>

				<div class="stats-grid" style="margin-top:16px">
					<div class="stat-card">
						<div class="icon blue"><svg viewBox="0 0 24 24"><path d="M12 2v20M5 12h14"/></svg></div>
						<div class="value" id="statTx">1</div>
						<div class="label">Total Transactions</div>
					</div>
					<div class="stat-card">
						<div class="icon green"><svg viewBox="0 0 24 24"><path d="M3 3v18h18"/></svg></div>
						<div class="value" id="statSpent">GH₵ 0.00</div>
						<div class="label">Total Spent</div>
					</div>
					<div class="stat-card">
						<div class="icon orange"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="6"/></svg></div>
						<div class="value" id="statLinked">0</div>
						<div class="label">Linked Accounts</div>
					</div>
				</div>

				<div class="panel activity" style="margin-top:16px">
					<div class="panel-header" style="padding:16px 24px">
						<h2>Recent Activity</h2>
						<a href="transactions.php">View all →</a>
					</div>
					<div class="panel-body">
						<ul class="activity-list" id="recentList">
							<li class="activity-item">
								<div class="activity-icon receive"><svg viewBox="0 0 24 24"><path d="M12 2v20M5 12h14"/></svg></div>
								<div class="activity-info">
									<div class="title">Deposit from MTN - 1234567890</div>
									<div class="meta">Mobile Money • 11/11/2025</div>
								</div>
								<div class="activity-amount positive">+GH₵ 1000.00</div>
							</li>
						</ul>
					</div>
				</div>
			</div>

			<!-- Right: Notifications, Quick Actions, Upcoming Bills -->
			<aside>
				<div class="panel">
					<div class="panel-header"><h2>Notifications</h2></div>
					<div class="panel-body">
						<div class="alerts">
							<div class="alert warning"><strong>Upcoming Bill</strong><br/>Your electricity bill is due in 3 days. Pay now to avoid late fees.</div>
							<div class="alert info"><strong>Security Update</strong><br/>Enable two-factor authentication for extra security.</div>
						</div>
					</div>
				</div>

				<div class="panel" style="margin-top:16px">
					<div class="panel-header"><h2>Quick Actions</h2></div>
					<div class="panel-body">
						<div class="quick-actions">
							<a href="payment_form.php" class="quick-action">
								<div class="icon">
									<svg viewBox="0 0 24 24"><path d="M13 2 5 14h6l-2 8 8-12h-6l2-8Z"/></svg>
								</div>
								<div class="text"><div class="title">Pay Bill</div><div class="desc">Utilities & more</div></div>
							</a>
							<a href="Transfers/amount.php" class="quick-action">
								<div class="icon"><svg viewBox="0 0 24 24"><path d="m5 12 7-7 7 7M12 5v14"/></svg></div>
								<div class="text"><div class="title">Transfer</div><div class="desc">Send money</div></div>
							</a>
							<a href="transactions.php" class="quick-action">
								<div class="icon"><svg viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="M8 15V9M12 15V5M16 15v-4"/></svg></div>
								<div class="text"><div class="title">Reports</div><div class="desc">View history</div></div>
							</a>
							<a href="dashboard.php" class="quick-action">
								<div class="icon"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg></div>
								<div class="text"><div class="title">Dashboard</div><div class="desc">Full overview</div></div>
							</a>
						</div>
					</div>
				</div>

				<div class="panel" style="margin-top:16px">
					<div class="panel-header"><h2>Upcoming Bills</h2><a href="#">Manage →</a></div>
					<div class="panel-body">
						<div class="bill-item"><div class="left"><span class="badge due">Due</span><div class="info"><div class="name">Internet (FibreOne)</div><div class="date">in 3 days</div></div></div><div class="amount">GH₵ 280.00</div></div>
						<div class="bill-item"><div class="left"><span class="badge paid">Paid</span><div class="info"><div class="name">TV (DSTV)</div><div class="date">in 8 days</div></div></div><div class="amount">GH₵ 180.00</div></div>
						<div class="bill-item"><div class="left"><span class="badge due">Due</span><div class="info"><div class="name">Waste Management</div><div class="date">in 12 days</div></div></div><div class="amount">GH₵ 75.00</div></div>
					</div>
				</div>
			</aside>
		</div>
	</div>

	<script>
	// Backend session check; then hydrate dashboard from APIs
	(async function(){
		try{
			const noCache = (url) => url + (url.includes('?') ? '&' : '?') + '_=' + Date.now();
			const resp = await fetch(noCache('../src/api/auth.php?action=check'), { credentials:'include', cache:'no-store' });
			const st = await resp.json().catch(()=>null);
			if(!st || !st.data || !st.data.authenticated){ window.location.href='login.html'; return; }
			const user = st.data.user || {};
			const h1 = document.querySelector('.page-header h1');
			if(h1){ h1.textContent = 'Welcome back, ' + (user.name || user.full_name || user.email || 'User'); }

			// Helpers
			const $ = s => document.querySelector(s);
			const toNum = v => { const n = Number(v); return isFinite(n)? n: 0; };
			const sym = c => c==='GHS'?'GH₵': c==='USD'?'$': c==='EUR'?'€': c==='GBP'?'£': (c||'');

			// Parallel fetches (prefer consolidated balance endpoint)
			const [balRes, statsRes, listRes, srcRes] = await Promise.all([
				fetch(noCache('../src/api/balance.php'), { credentials:'include', cache:'no-store' }).then(r=>r.ok?r.json():null).catch(()=>null),
				fetch(noCache('../src/api/transactions.php?action=stats'), { credentials:'include', cache:'no-store' }).then(r=>r.ok?r.json():null).catch(()=>null),
				fetch(noCache('../src/api/transactions.php?action=list&page=1&per_page=5'), { credentials:'include', cache:'no-store' }).then(r=>r.ok?r.json():null).catch(()=>null),
				fetch(noCache('../src/api/linked_sources.php'), { credentials:'include', cache:'no-store' }).then(r=>r.ok?r.json():null).catch(()=>null)
			]);

			// Stats and totals
			let totalTx = 0; const totalsByCurr = {};
			if(statsRes && statsRes.success && Array.isArray(statsRes.data)){
				statsRes.data.forEach(row=>{
					totalTx += toNum(row.total_transactions);
					const c = row.currency || 'GHS';
					totalsByCurr[c] = (totalsByCurr[c]||0) + toNum(row.total_volume);
				});
			}
			if(!totalTx && listRes && listRes.pagination){ totalTx = toNum(listRes.pagination.total); }
			const prefer = (balRes && balRes.success && balRes.data && balRes.data.currency)
				? balRes.data.currency
				: ((totalsByCurr['GHS']!==undefined)? 'GHS' : (Object.keys(totalsByCurr)[0] || 'GHS'));
			const available = (balRes && balRes.success && balRes.data) ? toNum(balRes.data.available) : (totalsByCurr[prefer] || 0);
			const pending = (balRes && balRes.success && balRes.data) ? toNum(balRes.data.pending) : 0;
			const totalBalance = available + pending;
			const symbol = sym(prefer);
			const txEl = $('#statTx'); if(txEl) txEl.textContent = String(totalTx);
			const spentEl = $('#statSpent'); if(spentEl) spentEl.textContent = `${symbol} ${available.toFixed(2)}`;
			const balEl = $('#balanceAmount'); if(balEl) balEl.textContent = `${symbol} ${totalBalance.toFixed(2)}`;

			// Linked sources
			const linkedCount = (balRes && balRes.success && balRes.data && typeof balRes.data.linked_count === 'number')
				? balRes.data.linked_count
				: ((srcRes && srcRes.success && Array.isArray(srcRes.data)) ? srcRes.data.length : 0);
			const linkedEl = $('#statLinked'); if(linkedEl) linkedEl.textContent = String(linkedCount);

			// Recent activity
			const ul = document.getElementById('recentList');
			if(ul && listRes && Array.isArray(listRes.data)){
				ul.innerHTML = '';
				(listRes.data || []).slice(0,5).forEach(t=>{
					const type = String(t.transaction_type||'').toLowerCase();
					const amt = toNum(t.amount ?? t.total_amount);
					const neg = ['payment','transfer','withdrawal'].includes(type) || amt < 0;
					const iconCls = neg? 'payment' : 'receive';
					const title = t.description || (type? type.charAt(0).toUpperCase()+type.slice(1): 'Transaction');
					const method = t.payment_method || 'UtiPay';
					const dateStr = t.created_at || t.completed_at || '';
					const li = document.createElement('li'); li.className='activity-item';
					li.innerHTML = `
						<div class="activity-icon ${iconCls}"><svg viewBox="0 0 24 24"><path d="M12 2v20M5 12h14"/></svg></div>
						<div class="activity-info"><div class="title">${title}</div><div class="meta">${method} • ${dateStr}</div></div>
						<div class="activity-amount ${neg?'negative':'positive'}">${neg?'-':'+'}${symbol} ${Math.abs(amt).toFixed(2)}</div>
					`;
					ul.appendChild(li);
				});
			}
		}catch(e){ window.location.href='login.html'; }
	})();
	</script>
<?php include __DIR__ . '/layouts/footer.php'; ?>

