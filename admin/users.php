<?php
session_start();
$pageTitle = 'Users';
$pageSubtitle = 'Manage registered users';
include 'includes/header.php';
?>

<style>
	.page-actions {
		display: flex;
		align-items: center;
		justify-content: space-between;
		margin-bottom: 24px;
		flex-wrap: wrap;
		gap: 16px;
	}

	.search-box {
		display: flex;
		align-items: center;
		gap: 8px;
		background: var(--surface);
		border: 1px solid var(--border);
		border-radius: 8px;
		padding: 8px 12px;
		flex: 1;
		max-width: 400px;
	}

	.search-box input {
		border: none;
		outline: none;
		flex: 1;
		font-size: 14px;
		font-family: inherit;
	}

	.btn-primary {
		background: var(--accent);
		color: #fff;
		padding: 10px 20px;
		border-radius: 8px;
		border: none;
		font-weight: 600;
		cursor: pointer;
		font-size: 14px;
		transition: all 0.2s;
	}

	.btn-primary:hover {
		background: var(--accent-hover);
	}

	.panel {
		background: var(--surface);
		border: 1px solid var(--border);
		border-radius: var(--radius);
		box-shadow: var(--shadow);
	}

	.table-container {
		overflow-x: auto;
	}

	table {
		width: 100%;
		border-collapse: collapse;
	}

	th, td {
		text-align: left;
		padding: 16px;
		border-bottom: 1px solid var(--border);
		font-size: 14px;
	}

	th {
		background: #f9fafb;
		font-weight: 600;
		color: var(--text-light);
		font-size: 12px;
		text-transform: uppercase;
		letter-spacing: 0.5px;
	}

	tbody tr:hover {
		background: #f9fafb;
	}

	.user-cell {
		display: flex;
		align-items: center;
		gap: 12px;
	}

	.user-avatar {
		width: 40px;
		height: 40px;
		border-radius: 50%;
		background: var(--accent);
		color: #fff;
		display: flex;
		align-items: center;
		justify-content: center;
		font-weight: 700;
		font-size: 14px;
	}

	.user-info .name {
		font-weight: 600;
		margin-bottom: 2px;
	}

	.user-info .email {
		font-size: 12px;
		color: var(--text-light);
	}

	.badge {
		display: inline-block;
		padding: 4px 10px;
		border-radius: 999px;
		font-size: 11px;
		font-weight: 700;
	}

	.badge.active { background: #d1fae5; color: #065f46; }
	.badge.inactive { background: #fee2e2; color: #991b1b; }

	.action-btns {
		display: flex;
		gap: 8px;
	}

	.btn-sm {
		padding: 6px 12px;
		border-radius: 6px;
		font-size: 12px;
		font-weight: 600;
		cursor: pointer;
		border: 1px solid var(--border);
		background: var(--surface);
		transition: all 0.2s;
	}

	.btn-sm:hover {
		background: var(--bg);
	}

	.btn-sm.danger {
		color: var(--danger);
		border-color: var(--danger);
	}

	.btn-sm.danger:hover {
		background: #fee2e2;
	}

	.stats-row {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
		gap: 16px;
		margin-bottom: 24px;
	}

	.stat-box {
		background: var(--surface);
		border: 1px solid var(--border);
		border-radius: 8px;
		padding: 20px;
		text-align: center;
	}

	.stat-box .value {
		font-size: 32px;
		font-weight: 800;
		color: var(--accent);
		margin-bottom: 4px;
	}

	.stat-box .label {
		font-size: 13px;
		color: var(--text-light);
		font-weight: 500;
	}

	.empty-state {
		text-align: center;
		padding: 60px 20px;
		color: var(--text-light);
	}

	.empty-state .icon {
		font-size: 48px;
		margin-bottom: 16px;
	}

	@media (max-width: 768px) {
		.page-actions {
			flex-direction: column;
			align-items: stretch;
		}

		.search-box {
			max-width: 100%;
		}

		.table-container {
			font-size: 12px;
		}

		th, td {
			padding: 12px 8px;
		}
	}
    /* Toast */
    .toast{ position:fixed; right:16px; bottom:16px; background:#fff; color:var(--text); border:1px solid var(--border); border-radius:8px; padding:10px 12px; box-shadow:var(--shadow); opacity:0; transform:translateY(8px); transition:opacity .2s ease, transform .2s ease; z-index:1000 }
    .toast.show{ opacity:1; transform:translateY(0) }
</style>

<!-- Stats Row -->
<div class="stats-row">
	<div class="stat-box">
		<div class="value" id="totalUsersCount">0</div>
		<div class="label">Total Users</div>
	</div>
	<div class="stat-box">
		<div class="value" id="activeUsersCount">0</div>
		<div class="label">Active Users</div>
	</div>
	<div class="stat-box">
		<div class="value" id="newUsersCount">0</div>
		<div class="label">New This Month</div>
	</div>
</div>

<!-- Page Actions -->
<div class="page-actions">
	<div class="search-box">
		<span>🔍</span>
		<input type="text" id="searchInput" placeholder="Search users by name or email..." onkeyup="filterUsers()">
	</div>
	<div style="display:flex;gap:10px;align-items:center">
		<label class="note" style="display:flex;align-items:center;gap:6px">
			<span style="font-weight:700;color:var(--text)">Auto-refresh</span>
			<select id="autoRefresh" style="padding:8px 10px;border:1px solid var(--border);border-radius:8px;background:#fff;color:var(--text)">
				<option value="0">Off</option>
				<option value="15000">15s</option>
				<option value="30000" selected>30s</option>
				<option value="60000">60s</option>
			</select>
		</label>
		<button class="btn-primary" id="btnRefresh">🔄 Refresh</button>
	</div>
</div>

<!-- Users Table -->
<div class="panel">
	<div class="table-container">
		<table>
			<thead>
				<tr>
					<th>User</th>
					<th>Email</th>
					<th>Joined</th>
					<th>Balance</th>
					<th>Transactions</th>
					<th>Status</th>
					<th>Actions</th>
				</tr>
			</thead>
			<tbody id="usersTableBody">
				<!-- Users will be loaded here -->
			</tbody>
		</table>
	</div>
	<div id="emptyState" class="empty-state" style="display: none;">
		<div class="icon">👥</div>
		<h3>No Users Found</h3>
		<p>There are no registered users yet.</p>
	</div>
</div>

<script src="assets/admin-utils.js?v=1"></script>
<script>
	// Basic fallbacks if AdminUtils is not available yet
	(function(){
		if (!window.AdminUtils) window.AdminUtils = {};
		if (typeof AdminUtils.formatCurrency !== 'function') {
			AdminUtils.formatCurrency = function(amount, currency){
				const sym = { GHS:'GH₵', USD:'$', EUR:'€', GBP:'£' }[currency||'GHS'] || '';
				return sym + ' ' + (Number(amount)||0).toFixed(2);
			};
		}
		if (typeof AdminUtils.fetchUserBalance !== 'function') {
			AdminUtils.fetchUserBalance = async function(userId){
				try{
					const res = await fetch('../src/api/admin/balance.php?user_id='+encodeURIComponent(userId), { credentials:'include' });
					const json = await res.json();
					if(!res.ok || !json.success) return { currency:'GHS', available:0, pending:0, total:0, linked_count:0 };
					return json.data || { currency:'GHS', available:0, pending:0, total:0, linked_count:0 };
				}catch(e){ return { currency:'GHS', available:0, pending:0, total:0, linked_count:0 }; }
			};
		}
	})();

	let allUsers = [];

	function noCache(url){ return url + (url.includes('?')?'&':'?') + '_=' + Date.now(); }

	async function fetchUsers(source='manual') {
		try {
			const res = await fetch(noCache('../src/api/admin/users.php?action=list&page=1&per_page=100'), { credentials: 'include', cache: 'no-store' });
			if(!res.ok) {
				console.error('Failed to fetch users:', res.status);
				return;
			}
			const json = await res.json();
			if(!json.success) {
				console.error('Users API error:', json.message);
				return;
			}
			const items = json.data?.items || json.data || [];
			// Normalize user objects
			allUsers = items.map(u => ({
				id: u.id,
				email: u.email,
				full_name: u.full_name || '',
				country: u.country || '',
				phone: u.phone || '',
				status: u.status || 'active',
				created_at: u.created_at
			}));

			// Sort newest first
			allUsers.sort((a,b) => new Date(b.created_at) - new Date(a.created_at));

			// Stats
			document.getElementById('totalUsersCount').textContent = allUsers.length;
			const active = allUsers.filter(u => (u.status||'active') === 'active').length;
			document.getElementById('activeUsersCount').textContent = active;
			const thisMonth = new Date().getMonth();
			const newUsers = allUsers.filter(u => {
				if(!u.created_at) return false;
				const d = new Date(u.created_at);
				return d.getMonth() === thisMonth && d.getFullYear() === new Date().getFullYear();
			}).length;
			document.getElementById('newUsersCount').textContent = newUsers;

			renderUsers(allUsers);
			if(source==='auto') showToast('Users updated');
		} catch(err) {
			console.error('fetchUsers error:', err);
		}
	}

	function renderUsers(users) {
		const tbody = document.getElementById('usersTableBody');
		const emptyState = document.getElementById('emptyState');
		if(!users.length) {
			tbody.innerHTML = '';
			emptyState.style.display = 'block';
			return;
		}
		emptyState.style.display = 'none';
		tbody.innerHTML = users.map(user => {
			const initial = (user.full_name || user.email || 'U')[0].toUpperCase();
			const joinDate = user.created_at ? new Date(user.created_at).toLocaleDateString() : 'N/A';
			return `
			<tr>
				<td>
					<div class="user-cell">
						<div class="user-avatar">${initial}</div>
						<div class="user-info">
							<div class="name">${user.full_name || '—'}</div>
							<div class="email">${user.email}</div>
						</div>
					</div>
				</td>
				<td>${user.email}</td>
				<td>${joinDate}</td>
				<td><span id="bal-${user.id}">GH₵ 0.00</span></td>
				<td>—</td>
				<td><span class="badge ${user.status==='active'?'active':'inactive'}">${user.status}</span></td>
				<td>
					<div class="action-btns">
						<button class="btn-sm" onclick="viewUser('${user.id}')">View</button>
						<button class="btn-sm danger" onclick="deleteUser('${user.id}')">Delete</button>
					</div>
				</td>
			</tr>
			`;
		}).join('');

		// After rendering rows, fetch balances asynchronously to avoid blocking UI
		users.forEach(async (u) => {
			try{
				if (!window.AdminUtils || typeof AdminUtils.fetchUserBalance !== 'function') return;
				const b = await AdminUtils.fetchUserBalance(u.id);
				const el = document.getElementById('bal-'+u.id);
				if(!el) return;
				el.textContent = AdminUtils.formatCurrency((Number(b.available)||0) + (Number(b.pending)||0), b.currency||'GHS');
			}catch(e){ /* noop */ }
		});
	}

	function filterUsers() {
		const term = document.getElementById('searchInput').value.toLowerCase();
		if(!term) { renderUsers(allUsers); return; }
		const filtered = allUsers.filter(u => (u.full_name||'').toLowerCase().includes(term) || (u.email||'').toLowerCase().includes(term));
		renderUsers(filtered);
	}

	function viewUser(id) {
		alert('User ID: '+id+' (detail view not implemented)');
	}

	function deleteUser(id) {
		if(!confirm('Are you sure you want to delete this user?')) return;
		fetch('../src/api/admin/users.php?action=delete', {
			method: 'POST',
			credentials: 'include',
			headers: { 'Content-Type': 'application/json' },
			body: JSON.stringify({ id: Number(id) })
		}).then(async res => {
			const json = await res.json().catch(()=>({ success:false, message:'Invalid response' }));
			if(!res.ok || !json.success){
				alert('Failed to delete user: '+(json.message||res.statusText));
				return;
			}
			// Remove locally and re-render for snappy UX
			allUsers = allUsers.filter(u => String(u.id) !== String(id));
			renderUsers(allUsers);
			// Also refresh from server to ensure consistency
			setTimeout(fetchUsers, 300);
		}).catch(err => {
			console.error('deleteUser error:', err);
			alert('Error deleting user');
		});
	}

	// Toast helper
	let toastTimer=null; function showToast(msg){
		let t=document.getElementById('toast');
		if(!t){ t=document.createElement('div'); t.id='toast'; t.className='toast'; document.body.appendChild(t); }
		t.textContent = msg || 'Updated';
		t.classList.add('show');
		if(toastTimer) clearTimeout(toastTimer);
		toastTimer=setTimeout(()=>{ t.classList.remove('show'); }, 1600);
	}

	function refreshUsers() { fetchUsers('manual'); }

	// Auto-refresh logic
	let autoTimer=null; let autoMs=30000;
	function setAutoRefresh(ms){
		autoMs = ms|0;
		if(autoTimer){ clearInterval(autoTimer); autoTimer=null; }
		if(autoMs>0){ autoTimer=setInterval(()=>fetchUsers('auto'), autoMs); }
	}
	function pauseAuto(){ if(autoTimer){ clearInterval(autoTimer); autoTimer=null; } }
	function resumeAuto(){ if(autoMs>0 && !autoTimer){ autoTimer=setInterval(()=>fetchUsers('auto'), autoMs); } }
	document.addEventListener('visibilitychange', ()=>{ if(document.hidden){ pauseAuto(); } else { resumeAuto(); } });

	// Initial load
	const btn=document.getElementById('btnRefresh'); if(btn) btn.addEventListener('click', ()=>refreshUsers());
	const sel=document.getElementById('autoRefresh');
	const KEY='admin_users_auto_ms';
	if(sel){
		sel.addEventListener('change', (e)=>{ const ms=parseInt(e.target.value,10)||0; localStorage.setItem(KEY, String(ms)); setAutoRefresh(ms); });
		let saved=parseInt(localStorage.getItem(KEY)||'',10); if(!Number.isFinite(saved) || saved<0){ saved=30000; }
		sel.value=String(saved); setAutoRefresh(saved);
	}
	fetchUsers('manual');
</script>

<div id="toast" class="toast" style="display:none"></div>
<?php include 'includes/footer.php'; ?>
