<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>UtiPay — Personal</title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
	<script>
		(function(){
			try{
				var saved = localStorage.getItem('utipay_theme');
				if(saved === 'dark'){
					document.documentElement.classList.add('dark-theme');
				}
			}catch(err){
				console.warn('Theme preload failed:', err);
			}
		})();
	</script>
	<style>
		:root{
			--bg:#f6f7fb;
			--surface:#ffffff;
			--surface-soft:#f2f4fa;
			--border:#e5e7eb;
			--text:#1f2937;
			--text-light:#6b7280;
			--muted:#8b8b8b;
			--accent:#E50914;
			--accent-hover:#b8070f;
			--radius:12px;
			--shadow:0 16px 44px -24px rgba(15,23,42,0.18);
			--hero-start:#E50914;
			--hero-end:#ff6b6b;
		}
		*{box-sizing:border-box}
		html,body{background:var(--bg);color:var(--text);transition:background .25s ease,color .25s ease}
		body{margin:0;font-family:'Inter',system-ui,sans-serif}
		a{color:var(--accent);text-decoration:none;transition:color .2s ease}
		a:hover{color:var(--accent-hover)}
		.page{max-width:1180px;margin:24px auto;padding:0 24px}
		.panel{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow)}
		.panel .inner{padding:24px}
		.topbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px}
		.topbar h1{font-size:22px;margin:0;font-weight:700}
		.topbar .sub{font-size:13px;color:var(--text-light)}

		.hero{background:linear-gradient(135deg,var(--hero-start),var(--hero-end));color:#fff;border-radius:var(--radius);padding:60px 40px;text-align:center;margin-bottom:24px;box-shadow:0 26px 60px -32px rgba(229,9,20,0.45)}
		.hero h1{font-size:48px;font-weight:700;letter-spacing:-1.5px;margin:0 0 16px}
		.hero p{font-size:20px;margin:0 0 32px;opacity:.95;max-width:720px;margin-left:auto;margin-right:auto}
		.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:12px 20px;border-radius:10px;border:1px solid var(--border);background:var(--surface);color:var(--text);font-weight:600;cursor:pointer;text-decoration:none;transition:background .2s ease,color .2s ease,border .2s ease,box-shadow .2s ease}
		.btn.primary{background:var(--accent);border-color:var(--accent);color:#fff;box-shadow:0 12px 30px -18px rgba(229,9,20,0.6)}
		.btn.primary:hover{background:var(--accent-hover)}
		.btn.ghost{background:rgba(255,255,255,0.18);color:#fff;border-color:rgba(255,255,255,0.38)}
		.btn.ghost:hover{background:rgba(255,255,255,0.26)}

		.features{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-top:24px}
		.feature{border:1px solid var(--border);border-radius:var(--radius);padding:24px;background:var(--surface);box-shadow:0 14px 40px -28px rgba(15,23,42,0.18)}
		.feature h3{margin:0 0 8px;font-weight:600;color:var(--text)}
		.feature p{margin:0;font-size:14px;color:var(--text-light)}

		html.dark-theme{
			--bg:#0b0b0f;
			--surface:#16161a;
			--surface-soft:#1d1f25;
			--border:#2a2d33;
			--text:#e5e7eb;
			--text-light:#9aa0a6;
			--muted:#a1a8b6;
			--accent:#E50914;
			--accent-hover:#ff3b45;
			--shadow:0 28px 68px -32px rgba(0,0,0,0.7);
			--hero-start:#E50914;
			--hero-end:#ff4d4d;
		}
		html.dark-theme .btn{border-color:rgba(229,9,20,0.35);background:var(--surface);color:var(--text)}
		html.dark-theme .btn.ghost{background:rgba(229,9,20,0.16);border-color:rgba(229,9,20,0.26);color:#fff}
		html.dark-theme .feature{box-shadow:0 26px 64px -34px rgba(0,0,0,0.7)}

		@media (max-width:768px){.features{grid-template-columns:1fr}.hero h1{font-size:36px}.hero{padding:40px 24px}}
	</style>
</head>
<body>
	<?php include __DIR__ . '/../layouts/header.php'; ?>

	<div class="page">
		<div class="hero">
			<h1>Personal Payments Made Simple</h1>
			<p>Pay bills, send money, and manage your finances with ease.</p>
			<div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
				<a href="../register.php" class="btn ghost">Get Started Free</a>
				<a href="../Payments/method.php" class="btn ghost">Make a Payment</a>
			</div>
		</div>

		<div class="topbar">
			<h1>Features for Personal Use</h1>
		</div>

		<div class="features">
			<div class="feature">
				<h3>⚡ Instant Payments</h3>
				<p>Pay electricity, water, internet, and more in seconds with mobile money, bank, or card.</p>
			</div>
			<div class="feature">
				<h3>🔒 Secure & Safe</h3>
				<p>Enterprise-grade security protects your transactions and personal information.</p>
			</div>
			<div class="feature">
				<h3>💳 Multiple Sources</h3>
				<p>Link mobile money, bank accounts, cards, and crypto wallets—choose your preferred method.</p>
			</div>
			<div class="feature">
				<h3>📊 Track Everything</h3>
				<p>View transaction history, export receipts, and manage your spending all in one place.</p>
			</div>
			<div class="feature">
				<h3>💰 Low Fees</h3>
				<p>Transparent pricing: Bank 1.5%, Card 3%, Mobile Money 1.75%, Crypto 0.5%.</p>
			</div>
			<div class="feature">
				<h3>📱 Mobile Ready</h3>
				<p>Fully responsive design works perfectly on any device—phone, tablet, or desktop.</p>
			</div>
		</div>
	</div>

	<?php include __DIR__ . '/../layouts/footer.php'; ?>
</body>
</html>
