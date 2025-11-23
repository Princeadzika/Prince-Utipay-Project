<?php
// UtiPay global header (public variant)
$script = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '';
$isPublic = strpos($script, '/public/') !== false;
$isViews  = strpos($script, '/views/') !== false;

// Check if we're in a subdirectory of public (like /public/Business/)
$inPublicSubdir = $isPublic && strpos($script, '/public/Business/') !== false;

if ($isPublic) {
	$toPublic = $inPublicSubdir ? '../' : '';
	$toViews  = '../views/';
} elseif ($isViews) {
	$toPublic = '../public/';
	$toViews  = '';
} else {
	$toPublic = 'public/';
	$toViews  = 'views/';
}
?>

<a class="skip-link" href="#main">Skip to content</a> 
<header class="utp-header" role="banner">
	<div class="utp-header__inner">
		<a href="<?= $toPublic ?>homepage.php" class="brand" data-page="home" aria-label="UtiPay Home">UtiPay</a>

		<button class="nav-toggle" id="navToggle" aria-label="Toggle navigation" aria-expanded="false">☰</button>

		<nav class="nav" id="navWrapper" aria-label="Primary">
			<?php include __DIR__ . '/navbar.php'; ?>
		</nav>

		<div class="session">
			<button class="theme-toggle" id="themeToggle" type="button" aria-label="Toggle theme" data-theme="light">
				<span class="theme-icon theme-icon-sun" aria-hidden="true">
					<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="2" x2="12" y2="5"></line><line x1="12" y1="19" x2="12" y2="22"></line><line x1="4.22" y1="4.22" x2="6.34" y2="6.34"></line><line x1="17.66" y1="17.66" x2="19.78" y2="19.78"></line><line x1="2" y1="12" x2="5" y2="12"></line><line x1="19" y1="12" x2="22" y2="12"></line><line x1="4.22" y1="19.78" x2="6.34" y2="17.66"></line><line x1="17.66" y1="6.34" x2="19.78" y2="4.22"></line></svg>
				</span>
				<span class="theme-icon theme-icon-moon" aria-hidden="true">
					<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
				</span>
			</button>
			<a class="session-help" href="<?= $toPublic ?>contacts.php" data-page="help">Help</a>
			<a class="btn ghost" href="<?= $toViews ?>signin.php" data-page="signin">Login</a>
			<a class="btn primary" href="<?= $toViews ?>register.php" data-page="register">Sign up</a>
		</div>
  </div>
</header><style>
	:root{
		--utp-bg:#ffffff; --utp-text:#1f2937; --utp-muted:#6b7280;
		--utp-surface:#ffffff; --utp-surface-soft:#f9fafb; --utp-border:#e5e7eb;
		--utp-accent:#E50914; --utp-accent-strong:#b8070f;
		--utp-radius:12px; --utp-shadow:0 8px 26px -12px rgba(0,0,0,.18);
	}
	html, body{
		background:var(--utp-bg);
		color:var(--utp-text);
		transition:background .25s ease, color .25s ease;
	}
  .skip-link{ position:absolute; left:-9999px; top:auto; width:1px; height:1px; overflow:hidden; }
  .skip-link:focus{ left:12px; top:8px; width:auto; height:auto; background:#000; color:#fff; padding:8px 10px; border-radius:8px; z-index:1000; }  .utp-header{ position:sticky; top:0; z-index:60; background:#fff; border-bottom:1px solid var(--utp-border); }
	.utp-header{ background:var(--utp-surface); border-bottom:1px solid var(--utp-border); box-shadow:0 1px 3px rgba(0,0,0,.04); }
	.utp-header__inner{ max-width:1180px; margin:0 auto; padding:18px 30px; display:flex; align-items:center; gap:28px; }
	.brand{ font-family:'Inter', system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; font-weight:800; letter-spacing:.1px; color:var(--utp-accent); text-decoration:none; font-size:30px; }
		.nav{ display:flex; }
		.nav ul{ list-style:none; margin:0; padding:0; display:flex; align-items:center; gap:12px; }
		.nav a{ position:relative; display:inline-block; padding:14px 16px; border-radius:8px; color:var(--utp-text); text-decoration:none; font: 600 16px/1 'Inter', system-ui, sans-serif; }
		.nav a:after{ content:""; position:absolute; left:16px; right:16px; bottom:8px; height:3px; background:var(--utp-accent); border-radius:3px; transform:scaleX(0); transform-origin:left; transition:transform .22s ease; }
		.nav a:hover{ color:#111; }
		.nav a.active{ color:var(--utp-accent); }
		.nav a.active:after{ transform:scaleX(1); }

	.session{ margin-left:auto; display:flex; align-items:center; gap:16px; }
	.session-help{ font: 600 15px/1 'Inter', system-ui, sans-serif; color:#4b5563; padding:10px 8px; border-radius:8px; text-decoration:none; }
	.session-help:hover{ color:#111827; }
	.btn{ display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:13px 26px; border-radius:9999px; font:700 16px/1 'Inter', system-ui, sans-serif; text-decoration:none; border:1.5px solid var(--utp-accent); background:var(--utp-surface); color:var(--utp-accent); transition:background .2s ease, color .2s ease, border .2s ease, box-shadow .2s ease; }
		.btn.ghost{ background:transparent; color:var(--utp-accent); border-color:var(--utp-accent); }
		.btn.ghost:hover{ background:rgba(211,47,47,.08); box-shadow:0 12px 28px -20px rgba(229,9,20,.7); }
	.btn.primary{ background:var(--utp-accent); color:#fff; border-color:var(--utp-accent); box-shadow:none; }
	.btn.primary:hover{ background:var(--utp-accent-strong); box-shadow:0 16px 32px -18px rgba(229,9,20,.65); }

	.session{ gap:14px; }
	.theme-toggle{ position:relative; display:inline-flex; align-items:center; justify-content:center; width:46px; height:46px; border-radius:50%; border:1px solid var(--utp-border); background:var(--utp-surface); color:var(--utp-text); cursor:pointer; transition:background .2s ease, border .2s ease, color .2s ease, box-shadow .2s ease; }
	.theme-toggle:hover{ border-color:var(--utp-accent); color:var(--utp-accent); box-shadow:0 14px 28px -22px rgba(229,9,20,.85); }
	.theme-toggle:focus-visible{ outline:2px solid var(--utp-accent); outline-offset:2px; }
	.theme-icon{ position:absolute; width:22px; height:22px; display:flex; align-items:center; justify-content:center; transition:opacity .2s ease, transform .2s ease; pointer-events:none; }
	.theme-icon svg{ width:22px; height:22px; fill:none; stroke:currentColor; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; }
	.theme-icon-moon svg path{ fill:currentColor; stroke:none; }
	.theme-toggle[data-theme="light"] .theme-icon-moon{ opacity:0; transform:scale(.6); }
	.theme-toggle[data-theme="light"] .theme-icon-sun{ opacity:1; transform:scale(1); }
	.theme-toggle[data-theme="dark"] .theme-icon-sun{ opacity:0; transform:scale(.6); }
	.theme-toggle[data-theme="dark"] .theme-icon-moon{ opacity:1; transform:scale(1); }
	.nav-toggle{ display:none; background:var(--utp-surface); color:var(--utp-text); border:1px solid var(--utp-border); border-radius:10px; padding:8px 12px; cursor:pointer; transition:background .2s ease, color .2s ease, border .2s ease; }
	@media (max-width: 1024px){ .utp-header__inner{ padding:14px 18px; gap:16px } }
	@media (max-width: 900px){
		.brand{ font-size:24px }
		.session .btn{ padding:10px 16px; font-size:14px }
		.nav{ position:absolute; left:0; top:56px; width:100%; display:none; border-bottom:1px solid var(--utp-border); background:var(--utp-surface); }
		.nav ul{ flex-direction:column; align-items:stretch; padding:10px 18px; }
		.nav a{ padding:12px; }
		.nav-toggle{ display:block; }
	}
</style>

<style>
	html.dark-theme{
		--utp-bg:#0b0b0b; --utp-text:#e5e7eb; --utp-muted:#9aa0a6;
		--utp-surface:#161616; --utp-surface-soft:#1f1f1f; --utp-border:#2b2b2b;
		--utp-accent:#E50914; --utp-accent-strong:#ff3b45;
		--utp-shadow:0 18px 50px -24px rgba(0,0,0,.6);
	}
	html.dark-theme body{ background:var(--utp-bg); color:var(--utp-text); }
	html.dark-theme .utp-header{ background:rgba(10,10,10,.96); border-bottom:1px solid rgba(255,255,255,.08); box-shadow:0 12px 28px -24px rgba(0,0,0,.9); }
	html.dark-theme .nav{ background:rgba(22,22,22,.98); }
	html.dark-theme .nav a{ color:var(--utp-text); }
	html.dark-theme .nav a:hover{ color:#fff; }
	html.dark-theme .nav a.active{ color:var(--utp-accent); }
	html.dark-theme .session-help{ color:var(--utp-muted); }
	html.dark-theme .session-help:hover{ color:#e5e7eb; }
	html.dark-theme .btn{ background:var(--utp-surface); border-color:rgba(229,9,20,.6); color:#ff6f7a; }
	html.dark-theme .btn.ghost{ background:transparent; color:#ff6f7a; border-color:rgba(229,9,20,.6); }
	html.dark-theme .btn.ghost:hover{ background:rgba(229,9,20,.12); }
	html.dark-theme .btn.primary{ background:var(--utp-accent); color:#fff; border-color:var(--utp-accent); }
	html.dark-theme .nav-toggle{ background:var(--utp-surface); color:var(--utp-text); border-color:rgba(255,255,255,.08); }
	html.dark-theme .nav ul{ background:transparent; }
	html.dark-theme .theme-toggle{ background:rgba(34,34,34,.95); border-color:rgba(229,9,20,.5); color:#f9fafb; }
	html.dark-theme .theme-toggle:hover{ color:var(--utp-accent); border-color:var(--utp-accent); box-shadow:0 12px 26px -18px rgba(229,9,20,.75); }
</style>

<script>
	(function(){
		const root = document.documentElement;
		const getToggle = () => document.getElementById('themeToggle');

		const syncToggle = (theme) => {
			const button = getToggle();
			if (!button) return;
			const normalized = theme === 'dark' ? 'dark' : 'light';
			button.setAttribute('data-theme', normalized);
			button.setAttribute('aria-label', normalized === 'dark' ? 'Switch to light mode' : 'Switch to dark mode');
		};

		const applyTheme = (theme) => {
			const normalized = theme === 'dark' ? 'dark' : 'light';
			if (normalized === 'dark') {
				root.classList.add('dark-theme');
			} else {
				root.classList.remove('dark-theme');
			}
			syncToggle(normalized);
		};

		const saved = localStorage.getItem('utipay_theme') === 'dark' ? 'dark' : 'light';
		applyTheme(saved);

		document.addEventListener('DOMContentLoaded', () => {
			const current = localStorage.getItem('utipay_theme') === 'dark' ? 'dark' : 'light';
			applyTheme(current);

			const toggleButton = getToggle();
			if (toggleButton) {
				toggleButton.addEventListener('click', () => {
					const next = root.classList.contains('dark-theme') ? 'light' : 'dark';
					localStorage.setItem('utipay_theme', next);
					applyTheme(next);
				});
			}
		});

		window.addEventListener('storage', (event) => {
			if (event.key === 'utipay_theme') {
				applyTheme(event.newValue === 'dark' ? 'dark' : 'light');
			}
		});

		window.UtiPayApplyTheme = (theme) => {
			localStorage.setItem('utipay_theme', theme === 'dark' ? 'dark' : 'light');
			applyTheme(theme);
		};
	})();
</script>

<script>
		(function(){
		// Ensure Inter font is loaded (same as Transfers pages)
		const ensureInter = () => {
			const id = 'utp-font-inter';
			if(!document.getElementById(id)){
				const link = document.createElement('link');
				link.id = id;
				link.rel = 'stylesheet';
				link.href = 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap';
				document.head.appendChild(link);
			}
		};
		ensureInter();

		// Mobile nav toggle
		const toggle = document.getElementById('navToggle');
		const nav = document.getElementById('navWrapper');
		const close = () => { if(nav) nav.style.display = 'none'; toggle && toggle.setAttribute('aria-expanded','false'); };
		const open = () => { if(nav) nav.style.display = 'block'; toggle && toggle.setAttribute('aria-expanded','true'); };
		toggle && toggle.addEventListener('click', ()=>{
			const openState = toggle.getAttribute('aria-expanded')==='true';
			openState ? close() : open();
		});
		window.addEventListener('resize', ()=>{ if(window.innerWidth>900){ if(nav) nav.style.display='flex'; toggle && toggle.setAttribute('aria-expanded','false'); } else { close(); } });

		// Active link highlighting prefers explicit data-match fragments to avoid collisions
		const path = window.location.pathname.toLowerCase();
		document.querySelectorAll('.nav a, .session a').forEach((a)=>{
			const match = (a.dataset.match||'').toLowerCase();
			if(match){
				if(path.endsWith(match) || path.includes(match)){
					a.classList.add('active');
				}
				return;
			}
			const page = (a.dataset.page||'').toLowerCase();
			if(page && path.includes(page)){
				a.classList.add('active');
			}
		});
  })();
</script>