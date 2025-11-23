<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>UtiPay — Pay Utilities In Seconds</title>
	<meta name="description" content="Modern, fast and secure utility and bill payments with mobile money, bank and cards. Track, export and manage everything in one place." />
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
	<style>
		:root{
			--bg:#ffffff; --surface:#ffffff; --surface-soft:#f9fafb; --text:#1f2937;
			--muted:#6b7280; --border:#e5e7eb; --accent:#E50914; --accent-2:#ff6b6b;
			--radius:16px; --shadow:0 8px 28px -10px rgba(0,0,0,.12);
		}
		*{ box-sizing:border-box }
		html, body{ height:100% }
		body{ margin:0; font-family:'Inter',system-ui,sans-serif; color:var(--text); background:var(--bg); -webkit-font-smoothing:antialiased }
		a{ color:inherit; text-decoration:none }

		/* Layout */
		.container{ max-width:1240px; width:100%; margin:0 auto; padding:0 28px }

		/* Animated vibrant background */
		.hero-wrap{ position:relative; overflow:hidden; background:radial-gradient(1200px 600px at 85% -10%, #ffd4d4 0%, transparent 60%), radial-gradient(900px 600px at -10% 20%, #ffe6e6 0%, transparent 60%), linear-gradient(135deg,#fff 0%, #fff 100%); }
		.hero-wrap:before{ content:''; position:absolute; inset:-20% -10% -10% -10%; background:conic-gradient(from 180deg at 50% 50%, #ffdede, #fff1f1, #ffeaea, #ffdede); filter:blur(60px); opacity:.55; animation: swirl 16s linear infinite; }
		.blob{ position:absolute; width:420px; height:420px; border-radius:50%; filter:blur(40px); opacity:.35; mix-blend-mode:multiply; }
		.b1{ left:-120px; top:-80px; background:#ffd1d1; animation: float 14s ease-in-out infinite }
		.b2{ right:-140px; top:60px; background:#ffefef; animation: float 18s ease-in-out -3s infinite }
		.b3{ left:40%; bottom:-180px; background:#ffe4e4; animation: float 20s ease-in-out -6s infinite }
		@keyframes swirl{ to{ transform:rotate(360deg)} }
		@keyframes float{ 0%,100%{ transform:translateY(0)} 50%{ transform:translateY(-30px)} }

		.hero{ position:relative; padding:40px 0 70px; }
		.hero-grid{ display:grid; grid-template-columns:minmax(0,620px) 1fr; align-items:center; gap:60px }
		.eyebrow{ display:inline-flex; align-items:center; gap:10px; padding:6px 12px; border-radius:999px; background:var(--surface); border:1px solid var(--border); color:var(--accent); font-weight:700; font-size:12px; letter-spacing:.5px }
		h1{ font-size: clamp(42px,6.4vw,64px); line-height:1.04; margin:16px 0 18px; letter-spacing:-1.2px; font-weight:800 }
		.lead{ font-size:20px; color:var(--muted); max-width:640px }
		.cta{ display:flex; gap:16px; flex-wrap:wrap; margin-top:28px }
		.btn{ display:inline-flex; align-items:center; justify-content:center; gap:10px; padding:14px 20px; border-radius:12px; border:1px solid var(--border); background:var(--surface); font-weight:700; cursor:pointer; transition:background .2s ease, color .2s ease, border .2s ease }
		.btn.primary{ background:linear-gradient(135deg,var(--accent),var(--accent-2)); color:#fff; border-color:transparent }
		.btn.primary:hover{ filter:brightness(.95) }
		.btn.ghost{ color:var(--accent); background:#fff }
		.hero-card{ background:var(--surface); border:1px solid var(--border); border-radius:18px; padding:22px 24px; box-shadow:var(--shadow); max-width:460px }
		.hero-card h3{ margin:0 0 10px; font-size:18px }
		.row{ display:flex; align-items:center; justify-content:space-between; padding:10px 0; }
		.row + .row{ border-top:1px dashed var(--border) }
		.tag{ font-size:12px; font-weight:700; color:var(--accent); background:#ffecec; padding:4px 10px; border-radius:999px }
		.value{ font-weight:700 }

		/* Sections */
		section{ padding:84px 0 }
		.section-head{ text-align:center; margin-bottom:46px }
		.section-head h2{ font-size:40px; font-weight:800; letter-spacing:-.8px; margin:0 0 10px }
		.section-head p{ color:var(--muted); font-size:18px }

		.features{ display:grid; grid-template-columns:repeat(3,1fr); gap:22px }
		.feature{ background:var(--surface); border:1px solid var(--border); border-radius:18px; padding:26px; position:relative; overflow:hidden; transition:.35s; transform:translateY(8px); opacity:0 }
		.feature.in{ transform:none; opacity:1 }
		.feature:after{ content:''; position:absolute; inset:0; background:linear-gradient(135deg,rgba(211,47,47,.06),transparent 60%); opacity:0; transition:.45s }
		.feature:hover{ box-shadow:0 14px 40px -16px rgba(0,0,0,.18); transform:translateY(-4px) }
		.feature:hover:after{ opacity:1 }
		.ico{ width:54px; height:54px; border-radius:14px; background:linear-gradient(135deg,#fff,#ffe2e2); border:1px solid var(--border); display:flex; align-items:center; justify-content:center; margin-bottom:12px }
		.ico svg{ width:26px; height:26px; stroke:var(--accent); stroke-width:1.8; fill:none; stroke-linecap:round; stroke-linejoin:round }
		.feature h3{ margin:0 0 6px; font-size:18px; font-weight:700 }
		.feature p{ margin:0; color:var(--muted); font-size:14px }

		.steps{ display:grid; grid-template-columns:repeat(3,1fr); gap:22px }
		.step{ background:var(--surface); border:1px solid var(--border); border-radius:18px; padding:26px; counter-increment:step; position:relative; transform:translateY(8px); opacity:0; transition:.5s }
		.step.in{ transform:none; opacity:1 }
		.step:before{ content:counter(step); position:absolute; top:-14px; left:20px; width:42px; height:42px; background:var(--accent); color:#fff; border-radius:12px; display:flex; align-items:center; justify-content:center; font-weight:800; box-shadow:0 8px 18px -8px rgba(211,47,47,.6) }
		.step h3{ margin:12px 0 8px }
		.step p{ color:var(--muted); font-size:14px }

		.metrics{ display:flex; flex-wrap:wrap; gap:26px; justify-content:center; margin-top:32px }
		.metric strong{ display:block; font-size:34px; font-weight:800; background:linear-gradient(90deg,var(--accent),var(--accent-2)); -webkit-background-clip:text; color:transparent }
		.metric span{ font-size:12px; color:var(--muted); font-weight:700; letter-spacing:.5px; text-transform:uppercase }

		.trust{ display:grid; grid-template-columns:repeat(4,1fr); gap:20px }
		.trust .t{ background:var(--surface); border:1px solid var(--border); border-radius:14px; padding:16px; text-align:center; color:var(--muted) }

		.cta{ justify-content:center }
		.cta-band{ background:linear-gradient(135deg,var(--accent),var(--accent-2)); color:#fff; border-radius:24px; padding:70px 60px; text-align:center; box-shadow:0 18px 60px -18px rgba(211,47,47,.55) }
		.cta-band h2{ font-size:42px; margin:0 0 10px; letter-spacing:-.8px }
		.cta-band p{ font-size:18px; opacity:.95; margin:0 0 26px }
		.cta-band .btn{ background:var(--surface); color:var(--accent) }
		.cta-band .btn:hover{ background:#ffe6e6 }

		/* Reveal */
		.reveal{ opacity:0; transform:translateY(16px); transition:opacity .6s ease, transform .6s ease }
		.reveal.in{ opacity:1; transform:none }

		html.dark-theme{
			--bg:#0b0b0b; --surface:#161616; --surface-soft:#1f1f1f;
			--text:#e5e7eb; --muted:#9aa0a6; --border:#2a2a2a;
			--accent:#E50914; --accent-2:#ff4d4d; --shadow:0 24px 48px -24px rgba(0,0,0,.7);
		}
		html.dark-theme body{ background:var(--bg); color:var(--text); }
		html.dark-theme a{ color:inherit; }
		html.dark-theme .hero-wrap{
			background:radial-gradient(1200px 600px at 85% -10%, rgba(120,40,40,.45) 0%, transparent 65%),
			          radial-gradient(900px 600px at -10% 20%, rgba(120,30,30,.35) 0%, transparent 65%),
			          linear-gradient(135deg,#0b0b0b 0%, #121212 100%);
		}
		html.dark-theme .hero-wrap:before{
			background:conic-gradient(from 180deg at 50% 50%, rgba(125,40,40,.5), rgba(65,20,20,.45), rgba(125,40,40,.5), rgba(90,25,25,.45));
			opacity:.55;
		}
		html.dark-theme .blob{ opacity:.18; }
		html.dark-theme .eyebrow{ background:rgba(255,255,255,.06); border-color:rgba(255,255,255,.08); color:#fca5a5; }
		html.dark-theme .btn{ background:var(--surface); border-color:rgba(229,9,20,.35); color:var(--text); }
		html.dark-theme .btn:hover{ background:var(--surface-soft); }
		html.dark-theme .btn.primary{ color:#0b0b0b; }
		html.dark-theme .hero-card,
		html.dark-theme .feature,
		html.dark-theme .step,
		html.dark-theme .trust .t{ background:var(--surface); border-color:var(--border); box-shadow:var(--shadow); }
		html.dark-theme .feature:after{ background:linear-gradient(135deg,rgba(211,47,47,.18),transparent 60%); }
		html.dark-theme .ico{ background:linear-gradient(135deg,var(--surface),rgba(255,0,0,.08)); border-color:rgba(255,255,255,.06); }
		html.dark-theme .cta-band{ background:linear-gradient(135deg,rgba(229,9,20,.92),rgba(255,77,77,.86)); box-shadow:0 26px 70px -26px rgba(229,9,20,.35); }
		html.dark-theme .cta-band .btn{ background:var(--surface); color:var(--accent); }
		/* Responsive */
		@media (max-width: 1200px){ .hero-grid{ grid-template-columns:1fr; gap:32px } }
		@media (max-width: 1024px){ .hero{ padding:28px 0 50px } .hero-card{ display:none } }
		@media (max-width: 820px){ .container{ padding:0 20px } h1{ font-size:42px } .features{ grid-template-columns:1fr 1fr } .steps{ grid-template-columns:1fr } .trust{ grid-template-columns:1fr 1fr } }
		@media (max-width: 640px){ .container{ padding:0 16px } h1{ font-size:36px } .features{ grid-template-columns:1fr } .cta{ flex-direction:column } section{ padding:60px 0 } }
		@media (max-width: 400px){ h1{ font-size:32px } .eyebrow{ font-size:11px } .btn{ padding:12px 16px; font-size:14px } }
	</style>
</head>
<body>
	<?php include __DIR__ . '/layouts/header.php'; ?>

	<main id="main">
		<div class="hero-wrap">
			<div class="blob b1"></div><div class="blob b2"></div><div class="blob b3"></div>
			<header class="hero">
				<div class="container hero-grid">
					<div>
						<span class="eyebrow">Secure • Instant • Multi‑Channel</span>
						<h1>Pay Every Utility And Service In Seconds.</h1>
						<p class="lead">Link mobile money, bank accounts, cards, and crypto wallets. Set a preferred source, then settle electricity, water, internet, tuition and more with transparent fees.</p>
						<div class="cta">
							<a href="../views/register.php" class="btn primary">Get started free</a>
							<a href="#features" class="btn ghost">See features</a>
						</div>
						<div class="metrics reveal">
							<div class="metric"><strong data-target="250000" data-suffix="+">0</strong><span>Transactions</span></div>
							<div class="metric"><strong data-target="99.98" data-format="percent">0</strong><span>Uptime</span></div>
							<div class="metric"><strong data-target="120" data-prefix="GH₵" data-suffix="M+">0</strong><span>Processed</span></div>
							<div class="metric"><strong data-target="15" data-suffix="+">0</strong><span>Utilities</span></div>
						</div>
					</div>
					<div class="hero-card reveal">
						<h3>Recent Bills</h3>
						<div class="row"><span class="tag">Electricity</span><span class="value">GH₵ 342.00</span></div>
						<div class="row"><span class="tag">Water</span><span class="value">GH₵ 128.50</span></div>
						<div class="row"><span class="tag">Internet</span><span class="value">GH₵ 210.00</span></div>
						<div class="row"><span class="tag">Tuition</span><span class="value">GH₵ 2,450.00</span></div>
					</div>
				</div>
			</header>
		</div>

		<section id="features" class="container">
			<div class="section-head reveal">
				<h2>Why UtiPay</h2>
				<p>One platform for every utility and service you care about.</p>
			</div>
			<div class="features">
				<div class="feature reveal">
					<div class="ico"><svg viewBox="0 0 24 24"><path d="M13 2 5 14h6l-2 8 8-12h-6l2-8Z"/></svg></div>
					<h3>All‑in‑one Dashboard</h3>
					<p>Manage bills, balances, sources and insights in one clean interface.</p>
				</div>
				<div class="feature reveal">
					<div class="ico"><svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg></div>
					<h3>Multiple Payment Options</h3>
					<p>Mobile money, bank accounts, cards and crypto. Choose what suits you.</p>
				</div>
				<div class="feature reveal">
					<div class="ico"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></div>
					<h3>Fast Confirmations</h3>
					<p>Optimized rails for instant payments and clear status updates.</p>
				</div>
				<div class="feature reveal">
					<div class="ico"><svg viewBox="0 0 24 24"><path d="M12 3 4 7v5c0 5 3.9 9 8 9s8-4 8-9V7l-8-4Z"/></svg></div>
					<h3>Enterprise‑grade Security</h3>
					<p>Best‑in‑class encryption and secure storage keep your data safe.</p>
				</div>
				<div class="feature reveal">
					<div class="ico"><svg viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="M8 15V9M12 15V5M16 15v-4"/></svg></div>
					<h3>Insights & Reports</h3>
					<p>Track spending, export receipts, and spot trends with ease.</p>
				</div>
				<div class="feature reveal">
					<div class="ico"><svg viewBox="0 0 24 24"><rect x="7" y="2" width="10" height="20" rx="2"/><circle cx="12" cy="18" r="1"/></svg></div>
					<h3>Built for Mobile</h3>
					<p>Fully responsive and tuned for phone and tablet experiences.</p>
				</div>
			</div>
		</section>

		<section class="container">
			<div class="section-head reveal">
				<h2>How it works</h2>
				<p>Three simple steps to get started and pay your first bill.</p>
			</div>
			<div class="steps">
				<div class="step reveal"><h3>Create your account</h3><p>Sign up and verify in minutes. Add your basic details and you’re set.</p></div>
				<div class="step reveal"><h3>Link your sources</h3><p>Connect mobile money, bank accounts, cards and wallets with a tap.</p></div>
				<div class="step reveal"><h3>Pay and track</h3><p>Set a preferred source, pay instantly, and keep a clean record of everything.</p></div>
			</div>
		</section>
        <!-- Trust Section -->
		<section class="container">
			<div class="section-head reveal"><h2>Loved by users</h2><p>Trusted for speed, reliability and simplicity.</p></div>
			<div class="trust">
				<div class="t reveal">Secure Payments</div>
				<div class="t reveal">99.98% Uptime</div>
				<div class="t reveal">24/7 Support</div>
				<div class="t reveal">Multi‑currency</div>
			</div>
		</section>

		<section class="container">
			<div class="cta-band reveal">
				<h2>Make your next payment in seconds</h2>
				<p>Start free today. Link a source and pay any utility without friction.</p>
						<div class="cta">
							<a class="btn" href="../views/payment_form.php">Pay a bill</a>
							<a class="btn" href="../views/register.php">Create account</a>
						</div>
			</div>
		</section>
	</main>

	<?php include __DIR__ . '/../public/layouts/footer.php'; ?>

	<script>
		// Reveal on scroll
		const io = new IntersectionObserver((entries)=>{
			entries.forEach(e=>{ if(e.isIntersecting){ e.target.classList.add('in'); io.unobserve(e.target); } });
		}, { threshold: .12 });
		document.querySelectorAll('.reveal, .feature, .step').forEach(el=> io.observe(el));

		// Animate metrics counters
		function animateNumber(el){
			const target = parseFloat(el.dataset.target||'0');
			const prefix = el.dataset.prefix || '';
			const suffix = el.dataset.suffix || '';
			const fmtPercent = el.dataset.format === 'percent';
			const duration = 1200; const start = performance.now();
			function tick(now){
				const p = Math.min(1, (now-start)/duration);
				const val = target * (0.2 + 0.8 * p*p); // ease
				el.textContent = prefix + (fmtPercent ? val.toFixed(2) : (target>=1000 ? Math.round(val).toLocaleString() : val.toFixed(0))) + suffix;
				if(p<1) requestAnimationFrame(tick); else el.textContent = prefix + (fmtPercent ? target.toFixed(2) : (target>=1000 ? Math.round(target).toLocaleString() : target.toFixed(0))) + suffix;
			}
			requestAnimationFrame(tick);
		}
		document.querySelectorAll('.metric strong').forEach(animateNumber);
	</script>
</body>
</html>
