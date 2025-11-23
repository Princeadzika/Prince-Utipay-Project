<?php
// Shared site header for Views
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - ' : '' ?>UtiPay</title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<style>
		:root{
			--bg:#ffffff; --surface:#fff; --soft:#f9fafb; --border:#e5e7eb; --text:#1f2937; --muted:#6b7280; --accent:#E50914; --accent-2:#b8070f;
			--radius:12px; --shadow:0 1px 3px rgba(0,0,0,.08);
		}
		*{ box-sizing:border-box; }
		body{ margin:0; font-family:Inter,system-ui,Segoe UI,Arial,sans-serif; background:var(--bg); color:var(--text); }
		a{ color:inherit; text-decoration:none; }
		/* Navbar */
		.nvb{ position:sticky; top:0; z-index:50; background:#ffffff; backdrop-filter: blur(8px); border-bottom:1px solid var(--border); box-shadow:0 1px 3px rgba(0,0,0,.06); }
		.nvb-wrap{ max-width:1100px; margin:0 auto; padding:14px 20px; display:flex; align-items:center; justify-content:space-between; gap:16px; position:relative; }
		@media (max-width:900px){ .nvb-wrap{ padding:12px 16px } }
		.brand{ display:flex; align-items:center; gap:10px; font-weight:800; letter-spacing:.2px; color:var(--accent); }
		.brand span{ font-size:24px; }
		.nav-links{ display:flex; align-items:center; gap:16px; transition:height .28s ease, opacity .25s ease; }
		.nav-links a{ color:var(--text); padding:8px 10px; border-radius:8px; font-weight:600; font-size:14px; }
		.nav-links a:hover{ color:var(--accent); background:var(--soft); }
		.nav-links a.active{ color:var(--accent); background:rgba(229,9,20,.08); border:1px solid rgba(229,9,20,.2); }
		.actions{ display:flex; align-items:center; gap:10px; }
		.btn{ display:inline-flex; align-items:center; gap:8px; border:1px solid var(--border); background:#fff; color:var(--text); padding:8px 12px; border-radius:10px; font-weight:700; font-size:13px; }
		.btn:hover{ background:var(--soft); }
		.btn.red{ background:var(--accent); border-color:var(--accent); color:#fff; }
		.btn.red:hover{ background:var(--accent-2); }
		.avatar{ width:34px; height:34px; border-radius:999px; background:var(--accent); display:flex; align-items:center; justify-content:center; font-weight:800; color:#fff; }
		.userbox{ display:flex; align-items:center; gap:10px; }
		.username{ font-weight:700; font-size:13px; color:var(--text); display:none; }
		.avatar-btn{ display:inline-flex; align-items:center; justify-content:center; padding:0; background:transparent; border:1px solid var(--border); border-radius:12px; cursor:pointer; }
		.avatar-btn:hover{ background:var(--soft); }
		.user-menu{ position:absolute; top:calc(100% + 8px); right:0; background:var(--surface); border:1px solid var(--border); border-radius:12px; box-shadow:var(--shadow); min-width:160px; padding:8px }
		.user-menu a{ display:block; padding:10px 12px; border-radius:8px; font-weight:600; color:var(--text); }
		.user-menu a:hover{ background:var(--soft); color:var(--accent); }
		.hamburger{ display:none; align-items:center; justify-content:center; width:42px; height:42px; border-radius:12px; border:1px solid var(--border); background:#fff; font-size:20px; cursor:pointer; font-weight:700; }
		.hamburger:focus{ outline:2px solid var(--accent); outline-offset:2px; }
		@media (max-width:780px){
			.hamburger{ display:inline-flex; }
			.nav-links{ position:absolute; top:100%; right:12px; background:var(--surface); border:1px solid var(--border); border-radius:14px; box-shadow:var(--shadow); padding:0; flex-direction:column; gap:0; overflow:hidden; height:0; opacity:0; visibility:hidden; }
			.nav-links a{ width:100%; padding:12px 16px; border-radius:0; border-bottom:1px solid var(--border); }
			.nav-links a:last-child{ border-bottom:none; }
			.nav-links.open{ height:auto; opacity:1; visibility:visible; }
			.username{ display:none; }
		}
		/* Improve touch target sizing for small screens */
		@media (max-width:520px){ .nav-links a{ font-size:15px } .hamburger{ width:46px; height:46px; } }
		/* Dark mode drop shadow tweak */
		body.dark .nav-links{ box-shadow:0 8px 26px rgba(0,0,0,.6); }
	</style>
</head>
<body>
	<?php include __DIR__ . '/navbar.php'; ?>
	<script>
		window.UTI_BASE_PATH = (function(){
			const path = window.location.pathname.replace(/\\/g,'/');
			const idx = path.toLowerCase().indexOf('/views/');
			return idx >= 0 ? path.substring(0, idx) : '';
		})();
		// Resolve navbar links to absolute paths so they work in subfolders
		(function(){
			var base = window.UTI_BASE_PATH || '';
			var viewsBase = base + '/views/';
			var rootBase = base + '/';
			document.querySelectorAll('.js-nav-link').forEach(function(a){
				var scope = a.getAttribute('data-scope') || 'views';
				var p = a.getAttribute('data-path') || '';
				if(!p) return;
				a.href = (scope === 'root' ? (rootBase + p) : (viewsBase + p));
			});
		})();
	</script>
	<script>
		// Apply saved theme on load
		(function(){
			const theme = localStorage.getItem('utipay_theme') || 'light';
			// Apply immediately
			applyTheme(theme);
			// Re-apply after DOM fully loaded to catch dynamically created elements
			if(document.readyState === 'loading') {
				document.addEventListener('DOMContentLoaded', function() {
					applyTheme(theme);
				});
			}
		})();

		function applyTheme(theme) {
			const root = document.documentElement;
			if (theme === 'dark') {
				// Core colors
				root.style.setProperty('--bg', '#0b0b0b');
				root.style.setProperty('--surface', '#1a1a1a');
				root.style.setProperty('--soft', '#222');
				root.style.setProperty('--border', '#333');
				root.style.setProperty('--text', '#eee');
				root.style.setProperty('--text-light', '#9aa0a6');
				root.style.setProperty('--muted', '#9aa0a6');
				
				// Navbar
				const nvb = document.querySelector('.nvb');
				if(nvb) {
					nvb.style.background = 'rgba(0,0,0,.95)';
					nvb.style.borderBottom = '1px solid rgba(255,255,255,.08)';
				}
				
				// Footer
				const footer = document.querySelector('footer');
				if(footer) {
					footer.style.background = '#0d0d0d';
					footer.style.borderTop = '1px solid rgba(255,255,255,.06)';
					footer.style.color = '#777';
				}
				
				// Panels and cards
				document.querySelectorAll('.panel, .stat-card, .q, .card').forEach(el => {
					el.style.background = '#1a1a1a';
					el.style.borderColor = '#333';
				});
				
				// Inputs and selects
				document.querySelectorAll('input, select, .select').forEach(el => {
					el.style.background = '#222';
					el.style.borderColor = '#333';
					el.style.color = '#eee';
				});
				
				// Buttons (non-primary)
				document.querySelectorAll('.btn:not(.primary):not(.red):not(.white)').forEach(el => {
					el.style.background = '#222';
					el.style.borderColor = '#333';
					el.style.color = '#eee';
				});
				
				// Activity items and borders
				document.querySelectorAll('.activity-item, .row, .bill-item, .item').forEach(el => {
					el.style.borderColor = '#2a2a2a';
				});
				
				// Table elements
				document.querySelectorAll('th, td').forEach(el => {
					el.style.borderColor = '#2a2a2a';
				});
				
			} else {
				// Light theme (reset)
				root.style.setProperty('--bg', '#ffffff');
				root.style.setProperty('--surface', '#fff');
				root.style.setProperty('--soft', '#f9fafb');
				root.style.setProperty('--border', '#e5e7eb');
				root.style.setProperty('--text', '#1f2937');
				root.style.setProperty('--text-light', '#6b7280');
				root.style.setProperty('--muted', '#6b7280');
				
				const nvb = document.querySelector('.nvb');
				if(nvb) {
					nvb.style.background = '#ffffff';
					nvb.style.borderBottom = '1px solid #e5e7eb';
				}
				
				const footer = document.querySelector('footer');
				if(footer) {
					footer.style.background = '#ffffff';
					footer.style.borderTop = '1px solid #e5e7eb';
					footer.style.color = '#6b7280';
				}
				
				// Reset panels and cards
				document.querySelectorAll('.panel, .stat-card, .q, .card').forEach(el => {
					el.style.background = '';
					el.style.borderColor = '';
				});
				
				// Reset inputs
				document.querySelectorAll('input, select, .select').forEach(el => {
					el.style.background = '';
					el.style.borderColor = '';
					el.style.color = '';
				});
				
				// Reset buttons
				document.querySelectorAll('.btn:not(.primary):not(.red):not(.white)').forEach(el => {
					el.style.background = '';
					el.style.borderColor = '';
					el.style.color = '';
				});
				
				// Reset borders
				document.querySelectorAll('.activity-item, .row, .bill-item, .item, th, td').forEach(el => {
					el.style.borderColor = '';
				});
			}
		}

		// Mark active nav (treat receipt/details as Transactions)
		(function(){
			var path = location.pathname.toLowerCase();
			var isTxSub = path.indexOf('/views/transactions/') >= 0 || /\/(receipt|details)\.php$/i.test(path);
			var links = document.querySelectorAll('.nav-links a');
			links.forEach(function(a){
				var href = a.getAttribute('href')||''; var norm = href.toLowerCase();
				if(!norm) return;
				var isTransactionsLink = norm.endsWith('transactions.php');
				if((path.endsWith(norm) || path.indexOf('/'+norm) >= 0) || (isTransactionsLink && isTxSub)){
					a.classList.add('active');
				}
			});
		})();

		// Mobile nav toggle with focus management
		(function(){
			var btn = document.getElementById('navToggle');
			var nav = document.querySelector('.nav-links');
			if(!btn || !nav) return;
			function closeNav(){ nav.classList.remove('open'); btn.setAttribute('aria-expanded','false'); }
			function openNav(){ nav.classList.add('open'); btn.setAttribute('aria-expanded','true'); }
			btn.addEventListener('click', function(e){ e.preventDefault(); nav.classList.contains('open')? closeNav(): openNav(); });
			document.addEventListener('click', function(e){ if(!nav.classList.contains('open')) return; var within = e.target.closest('.nav-links') || e.target.closest('#navToggle'); if(!within){ closeNav(); } });
			document.addEventListener('keydown', function(e){ if(e.key==='Escape'){ closeNav(); } });
			nav.addEventListener('click', function(e){ if(e.target.tagName==='A'){ closeNav(); } });
		})();

		// User avatar dropdown
		(function(){
			var toggle = document.getElementById('userMenuToggle');
			var menu = document.getElementById('userMenu');
			if(!toggle || !menu) return;
			toggle.addEventListener('click', function(e){
				e.preventDefault();
				var show = menu.style.display !== 'block';
				menu.style.display = show ? 'block' : 'none';
				toggle.setAttribute('aria-expanded', show ? 'true' : 'false');
			});
			document.addEventListener('click', function(e){
				if(!menu || menu.style.display !== 'block') return;
				var within = e.target.closest('#userMenu') || e.target.closest('#userMenuToggle');
				if(!within){ menu.style.display = 'none'; toggle.setAttribute('aria-expanded','false'); }
			});
			document.addEventListener('keydown', function(e){ if(e.key==='Escape'){ if(menu){ menu.style.display='none'; toggle.setAttribute('aria-expanded','false'); } } });
			// Close on link click
			menu.addEventListener('click', function(e){ if(e.target.tagName==='A'){ menu.style.display='none'; toggle.setAttribute('aria-expanded','false'); } });
		})();
		// Backend auth guard & user info
		// NOTE: This only updates UI, doesn't redirect - let individual pages handle auth redirects
		(async function(){
			try {
				const apiBase = (window.UTI_BASE_PATH || '') + '/src/api/auth.php?action=';
				console.log('Header: Checking auth at', apiBase + 'check');
				let url = apiBase + 'check'; url = url + (url.includes('?')?'&':'?') + '_=' + Date.now();
				const st = await fetch(url, { credentials:'include', cache:'no-store' })
					.then(r => {
						console.log('Header: Auth status', r.status);
						return r.json();
					})
					.catch(e => {
						console.error('Header: Auth fetch error', e);
						return null;
					});
				
				console.log('Header: Auth response', st);
				
				if(!st || !st.data || !st.data.authenticated){
					console.log('Header: User not authenticated - hiding user controls');
					// Just hide user controls, don't redirect (let page handle that)
					const userControls = document.getElementById('userControls');
					if(userControls) userControls.style.display = 'none';
					return;
				}
				
				console.log('Header: User authenticated', st.data.user);
				var user = st.data.user || {};
				var userC = document.getElementById('userControls');
				if(userC){
					userC.style.display = 'flex';
					var un = document.getElementById('navUsername'); if(un) un.textContent = user.full_name || user.name || user.email || 'User';
					var av = document.getElementById('navAvatar'); if(av) av.textContent = (user.full_name||user.name||user.email||'U').charAt(0).toUpperCase();
				}
			} catch(e){ console.error('Header: Auth check failed', e); }
		})();
	</script>
