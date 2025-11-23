<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>UtiPay — Enterprise</title>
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
			--surface-soft:#eff1f7;
			--border:#e5e7eb;
			--text:#1f2937;
			--text-light:#6b7280;
			--muted:#8b8b8b;
			--accent:#E50914;
			--accent-hover:#b8070f;
			--radius:12px;
			--shadow:0 22px 52px -26px rgba(15,23,42,0.2);
			--hero-start:#111827;
			--hero-end:#374151;
		}
		*{box-sizing:border-box}
		html,body{background:var(--bg);color:var(--text);transition:background .25s ease,color .25s ease}
		body{margin:0;font-family:'Inter',system-ui,sans-serif}
		a{color:var(--accent);text-decoration:none;transition:color .2s ease}
		a:hover{color:var(--accent-hover)}
		.page{max-width:1180px;margin:24px auto;padding:0 24px}
		.panel{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow)}
		.panel .inner{padding:28px}
		.topbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px}
		.topbar h1{font-size:22px;margin:0;font-weight:700}
		.topbar .sub{font-size:13px;color:var(--text-light)}

		.hero{background:linear-gradient(135deg,var(--hero-start),var(--hero-end));color:#fff;border-radius:var(--radius);padding:70px 40px;text-align:center;margin-bottom:24px;box-shadow:0 32px 70px -36px rgba(17,24,39,0.55)}
		.hero h1{font-size:52px;font-weight:700;letter-spacing:-1.8px;margin:0 0 16px}
		.hero p{font-size:22px;margin:0 0 36px;opacity:.95;max-width:800px;margin-left:auto;margin-right:auto}
		.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:12px 24px;border-radius:10px;border:1px solid var(--border);background:var(--surface);color:var(--text);font-weight:600;cursor:pointer;text-decoration:none;transition:background .2s ease,color .2s ease,border .2s ease,box-shadow .2s ease}
		.btn.primary{background:var(--accent);border-color:var(--accent);color:#fff;box-shadow:0 14px 34px -22px rgba(229,9,20,0.6)}
		.btn.primary:hover{background:var(--accent-hover)}
		.btn.ghost{background:rgba(255,255,255,0.18);color:#fff;border-color:rgba(255,255,255,0.35)}
		.btn.ghost:hover{background:rgba(255,255,255,0.26)}

		.features{display:grid;grid-template-columns:repeat(2,1fr);gap:20px;margin-top:24px}
		.feature{border:1px solid var(--border);border-radius:var(--radius);padding:28px;background:var(--surface);box-shadow:0 16px 40px -28px rgba(15,23,42,0.18)}
		.feature h3{margin:0 0 10px;font-weight:700;font-size:18px;color:var(--text)}
		.feature p{margin:0;font-size:14px;color:var(--text-light);line-height:1.6}

		.table-wrapper{overflow-x:auto;margin-top:24px;border:1px solid var(--border);border-radius:var(--radius);background:var(--surface);box-shadow:0 16px 42px -26px rgba(15,23,42,0.18)}
		.table{width:100%;border-collapse:collapse}
		.table th,.table td{text-align:left;padding:14px; border-bottom:1px solid var(--border)}
		.table th{font-weight:700;font-size:13px;color:var(--text-light);text-transform:uppercase;letter-spacing:.5px;background:var(--surface-soft)}
		.table td{font-size:14px;color:var(--text)}
		.table tbody tr:last-child td{border-bottom:none}
		.check{color:#059669;font-weight:700}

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
			--shadow:0 34px 74px -34px rgba(0,0,0,0.72);
			--hero-start:#0f172a;
			--hero-end:#1f2937;
		}
		html.dark-theme .btn{border-color:rgba(229,9,20,0.35);background:var(--surface);color:var(--text)}
		html.dark-theme .btn.ghost{background:rgba(255,255,255,0.08);border-color:rgba(255,255,255,0.22);color:#fff}
		html.dark-theme .feature{box-shadow:0 28px 70px -38px rgba(0,0,0,0.7)}
		html.dark-theme .table th{background:rgba(255,255,255,0.05)}
		html.dark-theme .check{color:#34d399}

		@media (max-width:768px){.features{grid-template-columns:1fr}.hero h1{font-size:36px}.hero p{font-size:18px}.hero{padding:50px 24px}}
	</style>
</head>
<body>
	<?php include __DIR__ . '/../layouts/header.php'; ?>

	<div class="page">
		<div class="hero">
			<h1>Enterprise Payment Solutions</h1>
			<p>Custom infrastructure, dedicated support, and advanced security for organizations processing millions in transactions.</p>
			<div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
				<a href="../register.php" class="btn primary">Request Demo</a>
				<a href="../contacts.php" class="btn ghost">Talk to Sales</a>
			</div>
		</div>

		<div class="topbar">
			<h1>Enterprise Features</h1>
		</div>

		<div class="features">
			<div class="feature">
				<h3>🏢 White-Label Solutions</h3>
				<p>Fully branded payment experiences with custom domains, logos, and styling to match your organization.</p>
			</div>
			<div class="feature">
				<h3>🔐 Advanced Security</h3>
				<p>SSO/SAML integration, role-based access control, audit logs, and compliance certifications (PCI DSS, ISO 27001).</p>
			</div>
			<div class="feature">
				<h3>⚡ High-Volume Processing</h3>
				<p>Handle unlimited transactions with dedicated infrastructure, priority routing, and 99.99% uptime SLA.</p>
			</div>
			<div class="feature">
				<h3>📊 Custom Reporting</h3>
				<p>Build tailored dashboards, scheduled reports, data exports, and integrate with BI tools via API.</p>
			</div>
			<div class="feature">
				<h3>👨‍💼 Dedicated Support</h3>
				<p>Named account manager, 24/7 priority support, onboarding assistance, and developer workshops.</p>
			</div>
			<div class="feature">
				<h3>🔗 Advanced Integrations</h3>
				<p>ERP connectors (SAP, Oracle, NetSuite), webhook events, batch processing, and custom middleware.</p>
			</div>
		</div>

		<div class="panel" style="margin-top:32px">
			<div class="inner">
				<h2 style="margin:0 0 16px;font-size:20px">Plans Comparison</h2>
				<div class="table-wrapper">
					<table class="table">
					<thead>
						<tr>
							<th>Feature</th>
							<th>Business</th>
							<th>Enterprise</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>Transaction Volume</td>
							<td>Up to GH₵500K/mo</td>
							<td>Unlimited</td>
						</tr>
						<tr>
							<td>Team Members</td>
							<td>Up to 10</td>
							<td>Unlimited</td>
						</tr>
						<tr>
							<td>API Access</td>
							<td class="check">✓</td>
							<td class="check">✓ + Webhooks</td>
						</tr>
						<tr>
							<td>Support</td>
							<td>Email (24-48h)</td>
							<td>24/7 Priority + Account Manager</td>
						</tr>
						<tr>
							<td>White-Label</td>
							<td>—</td>
							<td class="check">✓</td>
						</tr>
						<tr>
							<td>Custom Integrations</td>
							<td>—</td>
							<td class="check">✓</td>
						</tr>
						<tr>
							<td>SLA Guarantee</td>
							<td>99.9%</td>
							<td>99.99%</td>
						</tr>
					</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>

	<?php include __DIR__ . '/../layouts/footer.php'; ?>
</body>
</html>
