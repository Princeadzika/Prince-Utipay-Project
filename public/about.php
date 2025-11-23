<?php
$pageTitle = 'About';
include __DIR__ . '/layouts/header.php';
?>

<main id="main">
	<section class="hero">
		<div class="container">
			<div class="hero-card hero-card--about">
				<h1>About UtiPay</h1>
				<p class="lead">UtiPay is a modern payments platform designed to make sending, receiving, and managing money simple and delightful. Secure by default, fast by design.</p>
				<div class="hero-actions">
					<a class="hero-btn primary" href="#values">Our mission</a>
					<a class="hero-btn outline" href="#stats">See the numbers</a>
				</div>
			</div>
		</div>
	</section>

	<section class="grid">
		<div class="container">
			<div class="cards">
				<div class="card">
					<h3>Our mission</h3>
					<p>Give everyone access to fast, secure financial tools with an experience they love to use every day.</p>
				</div>
				<div class="card">
					<h3>What we build</h3>
					<p>Payments, transfers, deposits, and withdrawals with multi-method support: bank, card, mobile money, and crypto.</p>
				</div>
				<div class="card">
					<h3>Trust & security</h3>
					<p>We’re committed to privacy and best practices. We design flows with safety in mind and keep you in control.</p>
				</div>
			</div>
		</div>
	</section>

	<section class="values" id="values">
		<div class="container">
			<h2>Values</h2>
			<ul class="value-list">
				<li>
					<div class="icon">⚡</div>
					<div>
						<h4>Speed as a feature</h4>
						<p>From onboarding to checkout, we remove friction to keep you moving.</p>
					</div>
				</li>
				<li>
					<div class="icon">🔒</div>
					<div>
						<h4>Security first</h4>
						<p>Strong defaults, clear controls, and alerts that keep you informed.</p>
					</div>
				</li>
				<li>
					<div class="icon">❤️</div>
					<div>
						<h4>Design you feel</h4>
						<p>Clean, focused interfaces so you can do more with less effort.</p>
					</div>
				</li>
			</ul>
		</div>
	</section>

	<section class="stats" id="stats">
		<div class="container">
			<div class="stat-grid">
				<div class="stat">
					<div class="n" id="stat-users">0</div>
					<div class="l">Registered users</div>
				</div>
				<div class="stat">
					<div class="n" id="stat-tx">0</div>
					<div class="l">Transactions tracked</div>
				</div>
				<div class="stat">
					<div class="n" id="stat-methods">4</div>
					<div class="l">Payment methods</div>
				</div>
			</div>
		</div>
	</section>
</main>

<style>
:root{
	--page-bg:#f5f6fa;
	--surface:#ffffff;
	--surface-soft:#eef1f8;
	--border:#e5e7eb;
	--text:#1f2937;
	--muted:#6b7280;
	--accent:#E50914;
	--icon-bg:#f3f4f6;
	--shadow:0 18px 46px -28px rgba(15,23,42,0.16);
	--hero-card-bg:linear-gradient(135deg,#2563eb 0%,#312e81 100%);
	--hero-card-border:rgba(255,255,255,0.32);
	--hero-card-shadow:0 46px 120px -52px rgba(37,99,235,0.55);
	--hero-btn-primary-bg:#ffffff;
	--hero-btn-primary-color:#1d4ed8;
	--hero-btn-outline-bg:rgba(255,255,255,0.12);
	--hero-btn-outline-color:#ffffff;
	--hero-btn-outline-border:rgba(255,255,255,0.42);
}
html.dark-theme{
	--page-bg:#0b0b0f;
	--surface:#16161a;
	--surface-soft:#1d1f25;
	--border:#2a2d33;
	--text:#e5e7eb;
	--muted:#9aa0a6;
	--accent:#E50914;
	--icon-bg:rgba(229,9,20,0.2);
	--shadow:0 32px 70px -32px rgba(0,0,0,0.7);
	--hero-card-bg:linear-gradient(135deg,rgba(59,130,246,0.94) 0%,rgba(37,99,235,0.88) 60%,rgba(30,64,175,0.86) 100%);
	--hero-card-border:rgba(255,255,255,0.2);
	--hero-card-shadow:0 60px 130px -56px rgba(30,64,175,0.65);
	--hero-btn-primary-bg:rgba(255,255,255,0.18);
	--hero-btn-primary-color:#ffffff;
	--hero-btn-outline-bg:transparent;
	--hero-btn-outline-color:#ffffff;
	--hero-btn-outline-border:rgba(255,255,255,0.38);
}

html, body{ background:var(--page-bg); color:var(--text); transition:background .25s ease,color .25s ease; }
.container{ max-width:1180px; margin:0 auto; padding:32px 24px; }
.hero{ padding:96px 0 72px; }
.hero-card{ max-width:920px; margin:0 auto; padding:64px 50px; border-radius:26px; background:var(--hero-card-bg); color:#fff; text-align:center; box-shadow:var(--hero-card-shadow); position:relative; overflow:hidden; }
.hero-card::after{ display:none; }
.hero-card h1{ font:800 42px/1.1 'Inter', system-ui, sans-serif; letter-spacing:-0.8px; margin:0 0 16px; color:#fff; }
.hero-card .lead{ font:500 18px/1.65 'Inter', system-ui, sans-serif; color:rgba(255,255,255,0.92); max-width:700px; margin:0 auto 28px; }
.hero-actions{ display:flex; justify-content:center; gap:14px; flex-wrap:wrap; margin-bottom:12px; }
.hero-btn{ display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:12px 26px; border-radius:999px; font:600 15px/1 'Inter', system-ui, sans-serif; text-decoration:none; transition:transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease, border .2s ease; border:1.6px solid transparent; }
.hero-btn.primary{ background:var(--hero-btn-primary-bg); color:var(--hero-btn-primary-color); box-shadow:0 18px 40px -26px rgba(15,21,60,0.45); }
.hero-btn.primary:hover{ transform:translateY(-2px); box-shadow:0 20px 46px -24px rgba(15,21,60,0.55); }
.hero-btn.outline{ background:var(--hero-btn-outline-bg); color:var(--hero-btn-outline-color); border-color:var(--hero-btn-outline-border); }
.hero-btn.outline:hover{ transform:translateY(-2px); background:rgba(255,255,255,0.24); box-shadow:0 18px 42px -26px rgba(10,18,58,0.45); }


.grid .cards{ display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:18px; }
.card{ background:var(--surface); border:1px solid var(--border); border-radius:14px; padding:22px; box-shadow:var(--shadow); transition:box-shadow .2s ease, transform .2s ease; }
.card:hover{ box-shadow:0 22px 50px -28px rgba(15,23,42,0.22); transform:translateY(-3px); }
.card h3{ margin:0 0 8px; font:700 18px/1.2 'Inter', system-ui, sans-serif; color:var(--text); }
.card p{ margin:0; color:var(--muted); font:500 14px/1.6 'Inter', system-ui, sans-serif; }

.values{ background:var(--surface); border-top:1px solid var(--border); }
.values h2{ font:800 24px/1.2 'Inter', system-ui, sans-serif; margin:0 0 14px; color:var(--text); }
.value-list{ list-style:none; margin:0; padding:0; display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:16px; }
.value-list li{ background:var(--surface-soft); border:1px solid var(--border); border-radius:12px; padding:18px; display:flex; gap:12px; align-items:flex-start; }
.value-list .icon{ width:36px; height:36px; border-radius:10px; background:var(--icon-bg); color:var(--accent); display:flex; align-items:center; justify-content:center; font-size:18px; }
.value-list h4{ margin:0 0 4px; font:700 16px/1.2 'Inter', system-ui, sans-serif; color:var(--text); }
.value-list p{ margin:0; color:var(--muted); font:500 14px/1.6 'Inter', system-ui, sans-serif; }

.stats{ background:var(--surface-soft); border-top:1px solid var(--border); border-bottom:1px solid var(--border); }
.stat-grid{ display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:16px; }
.stat{ background:var(--surface); border:1px solid var(--border); border-radius:12px; padding:20px; text-align:center; box-shadow:var(--shadow); }
.stat .n{ font:800 28px/1.1 'Inter', system-ui, sans-serif; color:var(--text); letter-spacing:.2px; }
.stat .l{ font:600 12px/1.2 'Inter', system-ui, sans-serif; color:var(--muted); text-transform:uppercase; letter-spacing:.6px; margin-top:6px; }

@media (max-width:760px){
	.hero{ padding:80px 0 60px; }
	.hero-card{ padding:50px 32px; }
	.hero-card h1{ font-size:32px; }
	.hero-card .lead{ font-size:15px; }
	.hero-btn{ width:100%; justify-content:center; }
	.container{ padding:24px 16px; }
}
@media (max-width:520px){
	.hero-card{ padding:42px 24px; }
	.hero-card h1{ font-size:28px; }
	.hero-card .lead{ font-size:14px; }
}
</style>

<script>
	// Lightweight stats from localStorage (demo)
	(function(){
		try{
			const users = JSON.parse(localStorage.getItem('utipay_users')||'{}');
			const userCount = Object.keys(users).length;
			let totalTx = 0;
			for(const email in users){ const u=users[email]; if(u && Array.isArray(u.transactions)) totalTx += u.transactions.length; }
			document.getElementById('stat-users').textContent = userCount.toLocaleString();
			document.getElementById('stat-tx').textContent = totalTx.toLocaleString();
		}catch(e){}
	})();
</script>

<?php include __DIR__ . '/layouts/footer.php'; ?>
