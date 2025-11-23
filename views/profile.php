<?php
$pageTitle = 'Profile Settings';
include __DIR__ . '/layouts/header.php';
?>

<style>
	.profile-container{ max-width:980px; margin:32px auto; padding:0 24px; }
	.profile-grid{ display:grid; grid-template-columns:280px 1fr; gap:24px; }
	.sidebar-nav{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); padding:12px; box-shadow:var(--shadow); }
	.sidebar-nav .nav-item{ display:flex; align-items:center; gap:10px; padding:12px 14px; border-radius:8px; cursor:pointer; font-weight:600; font-size:14px; color:var(--text); transition:.2s; }
	.sidebar-nav .nav-item:hover{ background:var(--soft); }
	.sidebar-nav .nav-item.active{ background:rgba(229,9,20,.08); color:var(--accent); border-left:3px solid var(--accent); }
	.sidebar-nav .nav-item .icon{ font-size:18px; }

	.panel{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); padding:28px; box-shadow:var(--shadow); }
	.panel h2{ margin:0 0 8px; font-size:24px; font-weight:700; color:var(--text); }
	.panel .sub{ margin:0 0 24px; font-size:14px; color:var(--muted); }
	.form-section{ margin-bottom:32px; padding-bottom:32px; border-bottom:1px solid var(--border); }
	.form-section:last-child{ border-bottom:0; margin-bottom:0; padding-bottom:0; }
	.form-section h3{ margin:0 0 16px; font-size:18px; font-weight:600; color:var(--text); }
	.form-row{ display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:16px; }
	.form-group{ display:flex; flex-direction:column; gap:8px; }
	.form-group label{ font-size:13px; font-weight:600; color:var(--text); }
	.form-group input, .form-group select, .form-group textarea{ padding:12px 14px; border:1px solid var(--border); border-radius:8px; background:var(--surface); color:var(--text); font-size:14px; font-family:inherit; }
	.form-group input:focus, .form-group select:focus, .form-group textarea:focus{ outline:none; border-color:var(--accent); }
	.form-group textarea{ resize:vertical; min-height:80px; }
	.form-group .hint{ font-size:12px; color:var(--muted); }
	.btn-group{ display:flex; gap:12px; margin-top:20px; }
	.btn{ display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:12px 20px; border-radius:10px; border:1px solid var(--border); background:var(--surface); color:var(--text); font-weight:700; font-size:14px; cursor:pointer; transition:.2s; }
	.btn:hover{ background:var(--soft); }
	.btn.primary{ background:var(--accent); border-color:var(--accent); color:#fff; }
	.btn.primary:hover{ background:var(--accent-2); }
	.status-msg{ margin-top:16px; padding:12px 16px; border-radius:8px; font-size:14px; font-weight:600; }
	.status-msg.success{ background:#d1fae5; color:#065f46; border:1px solid #6ee7b7; }
	.status-msg.error{ background:#fee2e2; color:#991b1b; border:1px solid #fca5a5; }

	.theme-toggle{ display:flex; align-items:center; gap:10px; padding:12px 16px; background:var(--soft); border:1px solid var(--border); border-radius:10px; }
	.theme-toggle label{ font-weight:600; font-size:14px; color:var(--text); }
	.switch{ position:relative; display:inline-block; width:52px; height:28px; }
	.switch input{ opacity:0; width:0; height:0; }
	.slider{ position:absolute; cursor:pointer; top:0; left:0; right:0; bottom:0; background:#ccc; border-radius:28px; transition:.3s; }
	.slider:before{ position:absolute; content:""; height:20px; width:20px; left:4px; bottom:4px; background:#fff; border-radius:50%; transition:.3s; }
	input:checked + .slider{ background:var(--accent); }
	input:checked + .slider:before{ transform:translateX(24px); }

	@media (max-width:900px){ .profile-grid{ grid-template-columns:1fr; } .form-row{ grid-template-columns:1fr; } }
</style>

<div class="profile-container">
	<div class="profile-grid">
		<aside class="sidebar-nav">
			<div class="nav-item active" data-tab="personal">
				<span class="icon">👤</span>
				<span>Personal Info</span>
			</div>
			<div class="nav-item" data-tab="security">
				<span class="icon">🔒</span>
				<span>Security</span>
			</div>
			<div class="nav-item" data-tab="preferences">
				<span class="icon">⚙️</span>
				<span>Preferences</span>
			</div>
			<div class="nav-item" data-tab="notifications">
				<span class="icon">🔔</span>
				<span>Notifications</span>
			</div>
		</aside>

		<div class="content-panel">
			<!-- Personal Info Tab -->
			<div class="tab-content" id="tab-personal">
				<div class="panel">
					<h2>Personal Information</h2>
					<p class="sub">Update your profile details and contact information.</p>
					
					<form id="personalForm">
						<div class="form-section">
							<h3>Basic Details</h3>
							<div class="form-row">
								<div class="form-group">
									<label for="firstName">First Name</label>
									<input type="text" id="firstName" placeholder="John" required>
								</div>
								<div class="form-group">
									<label for="lastName">Last Name</label>
									<input type="text" id="lastName" placeholder="Doe">
								</div>
							</div>
							<div class="form-row">
								<div class="form-group">
									<label for="email">Email Address</label>
									<input type="email" id="email" placeholder="john@example.com" readonly>
									<span class="hint">Email cannot be changed. Contact support if needed.</span>
								</div>
								<div class="form-group">
									<label for="phone">Phone Number</label>
									<input type="tel" id="phone" placeholder="+233 XX XXX XXXX">
								</div>
							</div>
							<div class="form-row">
								<div class="form-group">
									<label for="dob">Date of Birth</label>
									<input type="date" id="dob">
								</div>
								<div class="form-group">
									<label for="gender">Gender</label>
									<select id="gender">
										<option value="">Select...</option>
										<option value="male">Male</option>
										<option value="female">Female</option>
										<option value="other">Other</option>
										<option value="prefer-not">Prefer not to say</option>
									</select>
								</div>
							</div>
						</div>

						<div class="form-section">
							<h3>Address</h3>
							<div class="form-group">
								<label for="address">Street Address</label>
								<input type="text" id="address" placeholder="123 Main Street">
							</div>
							<div class="form-row">
								<div class="form-group">
									<label for="city">City</label>
									<input type="text" id="city" placeholder="Accra">
								</div>
								<div class="form-group">
									<label for="region">Region/State</label>
									<input type="text" id="region" placeholder="Greater Accra">
								</div>
							</div>
							<div class="form-row">
								<div class="form-group">
									<label for="country">Country</label>
									<select id="country">
										<option value="">Select...</option>
										<option value="GH">Ghana</option>
										<option value="NG">Nigeria</option>
										<option value="KE">Kenya</option>
										<option value="ZA">South Africa</option>
										<option value="US">United States</option>
										<option value="GB">United Kingdom</option>
									</select>
								</div>
								<div class="form-group">
									<label for="postal">Postal Code</label>
									<input type="text" id="postal" placeholder="00233">
								</div>
							</div>
						</div>

						<div class="btn-group">
							<button type="submit" class="btn primary">Save Changes</button>
							<button type="button" class="btn" id="cancelPersonal">Cancel</button>
						</div>
						<div id="personalStatus" class="status-msg" style="display:none;"></div>
					</form>
				</div>
			</div>

			<!-- Security Tab -->
			<div class="tab-content" id="tab-security" style="display:none;">
				<div class="panel">
					<h2>Security Settings</h2>
					<p class="sub">Manage your password and account security.</p>
					
					<form id="securityForm">
						<div class="form-section">
							<h3>Change Password</h3>
							<div class="form-group">
								<label for="currentPassword">Current Password</label>
								<input type="password" id="currentPassword" placeholder="Enter current password">
							</div>
							<div class="form-group">
								<label for="newPassword">New Password</label>
								<input type="password" id="newPassword" placeholder="Enter new password">
								<span class="hint">Minimum 8 characters, include uppercase, lowercase, and number.</span>
							</div>
							<div class="form-group">
								<label for="confirmPassword">Confirm New Password</label>
								<input type="password" id="confirmPassword" placeholder="Confirm new password">
							</div>
						</div>

						<div class="btn-group">
							<button type="submit" class="btn primary">Update Password</button>
							<button type="button" class="btn" id="cancelSecurity">Cancel</button>
						</div>
						<div id="securityStatus" class="status-msg" style="display:none;"></div>
					</form>
				</div>
			</div>

			<!-- Preferences Tab -->
			<div class="tab-content" id="tab-preferences" style="display:none;">
				<div class="panel">
					<h2>Preferences</h2>
					<p class="sub">Customize your experience.</p>
					
					<form id="preferencesForm">
						<div class="form-section">
							<h3>Theme</h3>
							<div class="theme-toggle">
								<label for="themeSwitch">Dark Mode</label>
								<label class="switch">
									<input type="checkbox" id="themeSwitch">
									<span class="slider"></span>
								</label>
							</div>
							<p class="hint" style="margin-top:12px;">Switch between light and dark themes.</p>
						</div>

						<div class="form-section">
							<h3>Currency & Language</h3>
							<div class="form-row">
								<div class="form-group">
									<label for="currency">Default Currency</label>
									<select id="currency">
										<option value="GHS">GHS - Ghana Cedi</option>
										<option value="USD">USD - US Dollar</option>
										<option value="EUR">EUR - Euro</option>
										<option value="GBP">GBP - British Pound</option>
									</select>
								</div>
								<div class="form-group">
									<label for="language">Language</label>
									<select id="language">
										<option value="en">English</option>
										<option value="fr">French</option>
										<option value="es">Spanish</option>
									</select>
								</div>
							</div>
						</div>

						<div class="btn-group">
							<button type="submit" class="btn primary">Save Preferences</button>
							<button type="button" class="btn" id="cancelPreferences">Cancel</button>
						</div>
						<div id="preferencesStatus" class="status-msg" style="display:none;"></div>
					</form>
				</div>
			</div>

			<!-- Notifications Tab -->
			<div class="tab-content" id="tab-notifications" style="display:none;">
				<div class="panel">
					<h2>Notification Settings</h2>
					<p class="sub">Control how you receive updates.</p>
					
					<form id="notificationsForm">
						<div class="form-section">
							<h3>Email Notifications</h3>
							<div class="form-group">
								<label style="display:flex; align-items:center; gap:8px;">
									<input type="checkbox" id="emailTransactions" checked>
									<span>Transaction confirmations</span>
								</label>
							</div>
							<div class="form-group">
								<label style="display:flex; align-items:center; gap:8px;">
									<input type="checkbox" id="emailSecurity" checked>
									<span>Security alerts</span>
								</label>
							</div>
							<div class="form-group">
								<label style="display:flex; align-items:center; gap:8px;">
									<input type="checkbox" id="emailMarketing">
									<span>Marketing & promotions</span>
								</label>
							</div>
						</div>

						<div class="btn-group">
							<button type="submit" class="btn primary">Save Notifications</button>
							<button type="button" class="btn" id="cancelNotifications">Cancel</button>
						</div>
						<div id="notificationsStatus" class="status-msg" style="display:none;"></div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>

<script src="assets/app-api.js"></script>
<script>
    const noCache = (url) => url + (url.includes('?') ? '&' : '?') + '_=' + Date.now();
	// Tab switching
	document.querySelectorAll('.nav-item').forEach(item => {
		item.addEventListener('click', () => {
			const tab = item.dataset.tab;
			document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
			item.classList.add('active');
			document.querySelectorAll('.tab-content').forEach(t => t.style.display = 'none');
			document.getElementById('tab-' + tab).style.display = 'block';
		});
	});

	// Load user data from backend
	async function loadProfile() {
		try {
			const authResp = await fetch(noCache('src/api/auth.php?action=check'), { cache:'no-store' });
			const authJson = await authResp.json();
			if(!authJson.data || !authJson.data.authenticated){ window.location.href = 'login.html'; return; }
			const user = authJson.data.user || {};
			const fullName = user.full_name || '';
			const nameParts = fullName.split(' ');
			document.getElementById('firstName').value = nameParts[0] || '';
			document.getElementById('lastName').value = nameParts.slice(1).join(' ') || '';
			document.getElementById('email').value = user.email || '';
			document.getElementById('phone').value = user.phone || '';
			document.getElementById('country').value = user.country || '';
			// Theme
			const theme = localStorage.getItem('utipay_theme') || 'light';
			document.getElementById('themeSwitch').checked = theme === 'dark';
			if(typeof applyTheme === 'function') applyTheme(theme);
		} catch(err){ console.error('Failed to load profile', err); }
	}

	// Personal form -> backend update (only full_name, phone, country persisted)
	document.getElementById('personalForm').addEventListener('submit', async (e) => {
		e.preventDefault();
		const firstName = document.getElementById('firstName').value.trim();
		const lastName = document.getElementById('lastName').value.trim();
		const full_name = [firstName, lastName].filter(Boolean).join(' ');
		const phone = document.getElementById('phone').value.trim();
		const country = document.getElementById('country').value;
		try {
			const csrfResp = await fetch(noCache('src/api/auth.php?action=csrf'), { cache:'no-store' });
			const csrfJson = await csrfResp.json();
			const token = csrfJson.data && csrfJson.data.csrf_token;
			const resp = await fetch('src/api/profile.php', { method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({ full_name, phone, country, csrf_token: token })});
			const data = await resp.json();
			showStatus('personalStatus', resp.ok, 'Profile updated successfully.', data.message || 'Failed to update profile.');
			if(resp.ok) loadProfile();
		} catch(err){ showStatus('personalStatus', false, '', err.message || 'Failed to update profile.'); }
	});

	// Security form -> backend password change
	document.getElementById('securityForm').addEventListener('submit', async (e) => {
		e.preventDefault();
		const current = document.getElementById('currentPassword').value;
		const newPass = document.getElementById('newPassword').value;
		const confirm = document.getElementById('confirmPassword').value;
		if (!current || !newPass || !confirm) { showStatus('securityStatus', false, '', 'All fields are required.'); return; }
		if (newPass !== confirm) { showStatus('securityStatus', false, '', 'Passwords do not match.'); return; }
		if (newPass.length < 8) { showStatus('securityStatus', false, '', 'Password must be at least 8 characters.'); return; }
		try {
			const resp = await fetch('src/api/profile.php', { method:'PUT', headers:{'Content-Type':'application/json'}, body: JSON.stringify({ current_password: current, new_password: newPass })});
			const data = await resp.json();
			showStatus('securityStatus', resp.ok, 'Password updated successfully.', data.message || 'Failed to update password.');
			if (resp.ok) document.getElementById('securityForm').reset();
		} catch(err){ showStatus('securityStatus', false, '', err.message || 'Failed to update password.'); }
	});

	// Preferences form (local only for now until backend supports)
	document.getElementById('preferencesForm').addEventListener('submit', (e) => {
		e.preventDefault();
		localStorage.setItem('utipay_pref_currency', document.getElementById('currency').value);
		localStorage.setItem('utipay_pref_language', document.getElementById('language').value);
		showStatus('preferencesStatus', true, 'Preferences saved.', '');
	});

	// Theme toggle
	document.getElementById('themeSwitch').addEventListener('change', (e) => {
		const theme = e.target.checked ? 'dark' : 'light';
		localStorage.setItem('utipay_theme', theme);
		if(typeof applyTheme === 'function') applyTheme(theme);
	});

	// Notifications form (local only placeholder)
	document.getElementById('notificationsForm').addEventListener('submit', (e) => {
		e.preventDefault();
		localStorage.setItem('utipay_notify_transactions', document.getElementById('emailTransactions').checked ? '1':'0');
		localStorage.setItem('utipay_notify_security', document.getElementById('emailSecurity').checked ? '1':'0');
		localStorage.setItem('utipay_notify_marketing', document.getElementById('emailMarketing').checked ? '1':'0');
		showStatus('notificationsStatus', true, 'Notification settings saved.', '');
	});

	// Cancel buttons
	document.getElementById('cancelPersonal').addEventListener('click', loadProfile);
	document.getElementById('cancelSecurity').addEventListener('click', () => document.getElementById('securityForm').reset());
	document.getElementById('cancelPreferences').addEventListener('click', loadProfile);
	document.getElementById('cancelNotifications').addEventListener('click', loadProfile);

	function showStatus(id, success, successMsg, errorMsg) {
		const el = document.getElementById(id);
		el.textContent = success ? successMsg : errorMsg;
		el.className = 'status-msg ' + (success ? 'success' : 'error');
		el.style.display = 'block';
		setTimeout(() => { el.style.display = 'none'; }, 4000);
	}

	// Initial load
	loadProfile();
</script>

<?php include __DIR__ . '/layouts/footer.php'; ?>
