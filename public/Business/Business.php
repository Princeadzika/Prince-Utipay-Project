<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>UtiPay — Business</title>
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
			--bg:#f5f6fa;
			--surface:#ffffff;
			--surface-soft:#f1f3f9;
			--border:#e5e7eb;
			--text:#1f2937;
			--text-light:#6b7280;
			--muted:#8b8b8b;
			--accent:#E50914;
			--accent-hover:#b8070f;
			--radius:12px;
			--shadow:0 16px 42px -24px rgba(15,23,42,0.16);
			--hero-start:#1e3a8a;
			--hero-end:#3b82f6;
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

		.hero{background:linear-gradient(135deg,var(--hero-start),var(--hero-end));color:#fff;border-radius:var(--radius);padding:60px 40px;text-align:center;margin-bottom:24px;box-shadow:0 20px 48px -28px rgba(59,130,246,0.35)}
		.hero h1{font-size:48px;font-weight:700;letter-spacing:-1.5px;margin:0 0 16px}
		.hero p{font-size:20px;margin:0 0 32px;opacity:.95;max-width:720px;margin-left:auto;margin-right:auto}
		.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:12px 20px;border-radius:10px;border:1px solid var(--border);background:var(--surface);color:var(--text);font-weight:600;cursor:pointer;text-decoration:none;transition:background .2s ease,color .2s ease,border .2s ease,box-shadow .2s ease}
		.btn.primary{background:var(--accent);border-color:var(--accent);color:#fff;box-shadow:0 12px 30px -18px rgba(229,9,20,0.65)}
		.btn.primary:hover{background:var(--accent-hover)}
		.btn.ghost{background:transparent;color:var(--accent);border-color:var(--accent)}
		.hero .btn.ghost{color:#fff;border-color:rgba(255,255,255,0.45);background:rgba(255,255,255,0.16)}
		.hero .btn.ghost:hover{background:rgba(255,255,255,0.26)}

		.features{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-top:24px}
		.feature{border:1px solid var(--border);border-radius:var(--radius);padding:24px;background:var(--surface);box-shadow:0 10px 30px -24px rgba(15,23,42,0.2)}
		.feature h3{margin:0 0 8px;font-weight:600;color:var(--text)}
		.feature p{margin:0;font-size:14px;color:var(--text-light)}

		.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-top:24px}
		.stat{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:20px;text-align:center;box-shadow:0 10px 28px -22px rgba(15,23,42,0.18)}
		.stat .val{font-size:32px;font-weight:700;color:var(--accent)}
		.stat .label{font-size:12px;color:var(--text-light);margin-top:4px;letter-spacing:.04em;text-transform:uppercase}

		html.dark-theme{
			--bg:#0b0b0f;
			--surface:#16161a;
			--surface-soft:#1f2025;
			--border:#2a2d33;
			--text:#e5e7eb;
			--text-light:#9aa0a6;
			--muted:#9297a5;
			--accent:#E50914;
			--accent-hover:#ff3b45;
			--shadow:0 28px 60px -28px rgba(0,0,0,0.7);
			--hero-start:#0f172a;
			--hero-end:#1d4ed8;
		}
		html.dark-theme a:hover{color:var(--accent)}
		html.dark-theme .hero{box-shadow:0 28px 70px -30px rgba(29,78,216,0.45)}
		html.dark-theme .btn{border-color:rgba(229,9,20,0.35);background:var(--surface);color:var(--text)}
		html.dark-theme .btn.primary{color:#fff}
		html.dark-theme .btn.ghost{color:var(--accent);background:transparent}
		html.dark-theme .hero .btn.ghost{color:#fff;border-color:rgba(255,255,255,0.22);background:rgba(255,255,255,0.12)}
		html.dark-theme .feature,.dark-theme .stat{box-shadow:0 26px 60px -36px rgba(0,0,0,0.7)}
		html.dark-theme .stat .label{color:var(--text-light)}

		@media (max-width:768px){.features{grid-template-columns:1fr}.stats{grid-template-columns:1fr 1fr}.hero h1{font-size:36px}.hero{padding:40px 24px}}
		@media (max-width:480px){.stats{grid-template-columns:1fr}}
	</style>
</head>
<body>
	<?php include __DIR__ . '/../layouts/header.php'; ?>

	<div class="page">
		<div class="hero">
			<h1>Business Payments at Scale</h1>
			<p>Accept payments, manage payroll, and automate recurring billing with powerful tools for growing businesses.</p>
			<div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
				<a href="../register.php" class="btn ghost">Start Free Trial</a>
				<a href="../contacts.php" class="btn ghost">Contact Sales</a>
			</div>
		</div>

		<div class="topbar">
			<h1>Why Businesses Choose UtiPay</h1>
		</div>

		<div class="features">
			<div class="feature">
				<h3>📈 Business Dashboard</h3>
				<p>Track revenue, expenses, and cash flow with real-time analytics and custom reports.</p>
			</div>
			<div class="feature">
				<h3>👥 Team Management</h3>
				<p>Add team members, set permissions, and collaborate securely across your organization.</p>
			</div>
			<div class="feature">
				<h3>🔄 Recurring Billing</h3>
				<p>Automate subscription payments, invoicing, and payroll with flexible scheduling.</p>
			</div>
			<div class="feature">
				<h3>🌐 Multi-Currency</h3>
				<p>Accept payments in GHS, USD, EUR, GBP with automatic currency conversion and FX rates.</p>
			</div>
			<div class="feature">
				<h3>🔗 API Access</h3>
				<p>Integrate UtiPay into your systems with our RESTful API and webhooks.</p>
			</div>
			<div class="feature">
				<h3>💼 Bulk Payments</h3>
				<p>Process payroll, vendor payments, and mass transfers with CSV upload and approval workflows.</p>
			</div>
		</div>

		<div class="panel" style="margin-top:32px">
			<div class="inner">
				<h2 style="margin:0 0 16px;font-size:20px">Trusted by Growing Businesses</h2>
				<div class="stats">
					<div class="stat">
						<div class="val">500+</div>
						<div class="label">Active Businesses</div>
					</div>
					<div class="stat">
						<div class="val">GH₵180M+</div>
						<div class="label">Monthly Volume</div>
					</div>
					<div class="stat">
						<div class="val">99.98%</div>
						<div class="label">Uptime SLA</div>
					</div>
					<div class="stat">
						<div class="val">24/7</div>
						<div class="label">Support</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<?php include __DIR__ . '/../layouts/footer.php'; ?>
</body>
</html>
