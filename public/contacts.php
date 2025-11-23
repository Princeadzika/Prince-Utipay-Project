<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>Contact Us — UtiPay</title>
	<meta name="description" content="Get in touch with UtiPay support team. We're here to help with payments, billing, and account questions." />
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
	<script>
		(function(){
			try{
				if(localStorage.getItem('utipay_theme') === 'dark'){
					document.documentElement.classList.add('dark-theme');
				}
			}catch(err){
				console.warn('Theme preload failed:', err);
			}
		})();
	</script>
	<style>
		:root{
			--page-bg:#f5f6fa;
			--surface:#ffffff;
			--surface-soft:#eff1f7;
			--border:#e5e7eb;
			--text:#1f2937;
			--muted:#6b7280;
			--accent:#E50914;
			--accent-hover:#b8070f;
			--radius:16px;
			--shadow:0 18px 46px -28px rgba(15,23,42,0.16);
			--hero-start:var(--accent);
			--hero-end:#ff6b6b;
			--icon-bg:linear-gradient(135deg,#ffecec,#ffe6e6);
		}
		html.dark-theme{
			--page-bg:#0b0b0f;
			--surface:#16161a;
			--surface-soft:#1d1f25;
			--border:#2a2d33;
			--text:#e5e7eb;
			--muted:#9aa0a6;
			--accent:#E50914;
			--accent-hover:#ff3b45;
			--shadow:0 34px 74px -34px rgba(0,0,0,0.7);
			--hero-start:#E50914;
			--hero-end:#ff4d4d;
			--icon-bg:linear-gradient(135deg,rgba(229,9,20,0.3),rgba(255,77,77,0.22));
		}
		*{ box-sizing:border-box; margin:0; padding:0 }
		html,body{ background:var(--page-bg); color:var(--text); transition:background .25s ease,color .25s ease }
		body{ font-family:'Inter',system-ui,sans-serif; -webkit-font-smoothing:antialiased; line-height:1.6 }
		a{ color:var(--accent); text-decoration:none; transition:color .2s ease }
		a:hover{ color:var(--accent-hover) }

		.container{ max-width:1180px; margin:0 auto; padding:0 28px }

		/* Hero */
		.hero{ background:linear-gradient(135deg,var(--hero-start),var(--hero-end)); color:#fff; padding:80px 0 60px; text-align:center; box-shadow:0 28px 64px -32px rgba(229,9,20,0.45) }
		.hero h1{ font-size:48px; font-weight:800; letter-spacing:-1px; margin:0 0 12px }
		.hero p{ font-size:20px; opacity:.95; max-width:640px; margin:0 auto }

		/* Contact Section */
		.contact-wrap{ padding:60px 0 }
		.contact-grid{ display:grid; grid-template-columns:1fr 1fr; gap:40px; align-items:start }

		/* Form */
		.contact-form{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); padding:32px; box-shadow:var(--shadow); transition:box-shadow .2s ease }
		.contact-form:hover{ box-shadow:0 26px 60px -32px rgba(15,23,42,0.2) }
		.contact-form h2{ font-size:24px; font-weight:700; margin:0 0 8px }
		.contact-form .sub{ color:var(--muted); font-size:14px; margin:0 0 24px }
		.form-group{ margin-bottom:20px }
		.form-group label{ display:block; font-weight:600; font-size:14px; margin-bottom:6px; color:var(--text) }
		.form-group input,
		.form-group textarea,
		.form-group select{ width:100%; padding:12px 14px; border:1px solid var(--border); border-radius:10px; font:inherit; background:var(--surface-soft); color:var(--text); transition:.25s }
		.form-group input:focus,
		.form-group textarea:focus,
		.form-group select:focus{ outline:none; border-color:var(--accent); box-shadow:0 0 0 3px rgba(229,9,20,.12) }
		.form-group textarea{ resize:vertical; min-height:120px }
		.btn-submit{ width:100%; padding:14px; background:linear-gradient(135deg,var(--hero-start),var(--hero-end)); color:#fff; border:none; border-radius:10px; font:700 16px 'Inter',sans-serif; cursor:pointer; transition:.3s }
		.btn-submit:hover{ filter:brightness(.95); transform:translateY(-1px) }

		/* Info Cards */
		.info-cards{ display:grid; gap:20px }
		.info-card{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); padding:24px; box-shadow:var(--shadow); transition:.3s }
		.info-card:hover{ box-shadow:0 28px 62px -28px rgba(15,23,42,0.25); transform:translateY(-3px) }
		.info-card .icon{ width:48px; height:48px; background:var(--icon-bg); border-radius:12px; display:flex; align-items:center; justify-content:center; margin-bottom:12px }
		.info-card .icon svg{ width:24px; height:24px; stroke:var(--accent); fill:none; stroke-width:2; stroke-linecap:round; stroke-linejoin:round }
		.info-card h3{ font-size:18px; font-weight:700; margin:0 0 6px }
		.info-card p{ color:var(--muted); font-size:14px; margin:0 0 8px }
		.info-card a{ font-weight:600; font-size:14px }
		.info-card a:hover{ text-decoration:underline }

		/* Map */
		.map-section{ padding:60px 0; background:var(--surface) }
		.map-placeholder{ background:var(--surface-soft); border:1px solid var(--border); border-radius:var(--radius); height:400px; display:flex; align-items:center; justify-content:center; color:var(--muted); font-size:14px }

		/* Responsive */
		@media (max-width: 900px){ .contact-grid{ grid-template-columns:1fr } }
		@media (max-width: 768px){ .container{ padding:0 20px } .hero h1{ font-size:36px } .hero{ padding:60px 0 40px } }
	</style>
</head>
<body>
	<?php include __DIR__ . '/layouts/header.php'; ?>

	<main id="main">
		<div class="hero">
			<div class="container">
				<h1>Get In Touch</h1>
				<p>Have questions or need support? We're here to help. Reach out and we'll respond as soon as possible.</p>
			</div>
		</div>

		<section class="contact-wrap">
			<div class="container">
				<div class="contact-grid">
					<div class="contact-form">
						<h2>Send us a message</h2>
						<p class="sub">Fill out the form below and we'll get back to you within 24 hours.</p>
						<form action="#" method="POST">
							<div class="form-group">
								<label for="name">Full Name</label>
								<input type="text" id="name" name="name" placeholder="John Doe" required />
							</div>
							<div class="form-group">
								<label for="email">Email Address</label>
								<input type="email" id="email" name="email" placeholder="john@example.com" required />
							</div>
							<div class="form-group">
								<label for="subject">Subject</label>
								<select id="subject" name="subject" required>
									<option value="">Select a topic</option>
									<option value="billing">Billing & Payments</option>
									<option value="technical">Technical Support</option>
									<option value="account">Account Issues</option>
									<option value="feedback">Feedback</option>
									<option value="other">Other</option>
								</select>
							</div>
							<div class="form-group">
								<label for="message">Message</label>
								<textarea id="message" name="message" placeholder="Tell us how we can help..." required></textarea>
							</div>
							<button type="submit" class="btn-submit">Send Message</button>
						</form>
					</div>

					<div class="info-cards">
						<div class="info-card">
							<div class="icon">
								<svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 1 1 18 0Z"/><circle cx="12" cy="10" r="3"/></svg>
							</div>
							<h3>Visit Us</h3>
							<p>123 Business Avenue<br />Accra, Ghana</p>
							<a href="https://maps.google.com" target="_blank">Get directions →</a>
						</div>

						<div class="info-card">
							<div class="icon">
								<svg viewBox="0 0 24 24"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m2 7 10 6 10-6"/></svg>
							</div>
							<h3>Email Us</h3>
							<p>We typically respond within 24 hours</p>
							<a href="mailto:support@utipay.com">support@utipay.com</a>
						</div>

						<div class="info-card">
							<div class="icon">
								<svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92Z"/></svg>
							</div>
							<h3>Call Us</h3>
							<p>Mon-Fri 9AM-6PM GMT</p>
							<a href="tel:+233123456789">+233 123 456 789</a>
						</div>

						<div class="info-card">
							<div class="icon">
								<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
							</div>
							<h3>Office Hours</h3>
							<p>Monday - Friday: 9:00 AM - 6:00 PM<br />Saturday: 10:00 AM - 2:00 PM<br />Sunday: Closed</p>
						</div>
					</div>
				</div>
			</div>
		</section>

		<section class="map-section">
			<div class="container">
				<div class="map-placeholder">
					<!-- Google Maps embed or map component goes here -->
					<p>📍 Map Location (123 Business Avenue, Accra)</p>
				</div>
			</div>
		</section>
	</main>

	<?php include __DIR__ . '/layouts/footer.php'; ?>

	<script>
		// Form submission handler (you can connect to backend later)
		document.querySelector('.contact-form form').addEventListener('submit', function(e) {
			e.preventDefault();
			alert('Thank you for your message! We will get back to you soon.');
			this.reset();
		});
	</script>
</body>
</html>
