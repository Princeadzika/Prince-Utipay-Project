<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Our Services - UtiPay</title>
  <meta name="description" content="Explore UtiPay's comprehensive payment services: utility bills, mobile money, bank transfers, card payments, and more." />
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
      --radius:18px;
      --shadow:0 28px 62px -36px rgba(15,23,42,0.22);
      --hero-start:var(--accent);
      --hero-end:#ff6b6b;
      --icon-bg:linear-gradient(135deg,rgba(229,9,20,0.08),rgba(229,9,20,0.14));
  --cta-overlay:rgba(255,255,255,0.06);
  --hero-card-bg:linear-gradient(135deg,#E50914 0%,#ff3b45 45%,#ff6b6b 100%);
  --hero-card-border:rgba(255,255,255,0.28);
  --hero-card-shadow:0 48px 120px -48px rgba(229,9,20,0.55);
  --hero-btn-primary-bg:#ffffff;
  --hero-btn-primary-color:#E50914;
  --hero-btn-outline-bg:transparent;
  --hero-btn-outline-color:#ffffff;
  --hero-btn-outline-border:rgba(255,255,255,0.62);
  --hero-tag-bg:rgba(255,255,255,0.16);
  --hero-tag-border:rgba(255,255,255,0.32);
    }
    html.dark-theme{
      --page-bg:#0b0b10;
      --surface:#16161a;
      --surface-soft:#1d1f25;
      --border:#23262d;
      --text:#e5e7eb;
      --muted:#9aa0a6;
      --accent:#E50914;
      --accent-hover:#ff3b45;
      --shadow:0 36px 80px -40px rgba(0,0,0,0.75);
      --hero-start:#E50914;
      --hero-end:#ff4d4d;
      --icon-bg:linear-gradient(135deg,rgba(229,9,20,0.32),rgba(255,77,77,0.22));
  --cta-overlay:rgba(255,255,255,0.1);
  --hero-card-bg:linear-gradient(140deg,rgba(229,9,20,0.96) 0%,rgba(239,68,68,0.92) 55%,rgba(249,115,22,0.88) 100%);
  --hero-card-border:rgba(255,255,255,0.18);
  --hero-card-shadow:0 60px 130px -54px rgba(229,9,20,0.58);
  --hero-btn-primary-bg:rgba(255,255,255,0.16);
  --hero-btn-primary-color:#ffffff;
  --hero-btn-outline-bg:transparent;
  --hero-btn-outline-color:#ffffff;
  --hero-btn-outline-border:rgba(255,255,255,0.42);
  --hero-tag-bg:rgba(255,255,255,0.14);
  --hero-tag-border:rgba(255,255,255,0.26);
    }
    *{ margin:0; padding:0; box-sizing:border-box }
    html,body{ background:var(--page-bg); color:var(--text); transition:background .25s ease,color .25s ease }
    body{ font-family:'Inter',system-ui,sans-serif; -webkit-font-smoothing:antialiased; line-height:1.6 }
    a{ text-decoration:none; color:var(--accent); transition:color .2s ease }
    a:hover{ color:var(--accent-hover) }

    .container{ max-width:1200px; margin:0 auto; padding:0 30px }

  .hero{ padding:96px 0 72px; }
  .hero-card{ max-width:960px; margin:0 auto; padding:64px 52px; border-radius:26px; background:var(--hero-card-bg); color:#fff; text-align:center; box-shadow:var(--hero-card-shadow); position:relative; overflow:hidden; }
  .hero-card::after{ display:none; }
  .hero-card h1{ font-size:46px; font-weight:800; letter-spacing:-1px; margin:0 0 16px; }
  .hero-card p{ font-size:20px; max-width:700px; margin:0 auto 28px; opacity:.95; line-height:1.6; }
  .hero-actions{ display:flex; justify-content:center; gap:14px; flex-wrap:wrap; margin-bottom:26px; }
  .hero-btn{ display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:12px 26px; border-radius:999px; font-weight:600; font-size:15px; text-decoration:none; border:1.6px solid transparent; transition:transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease, border .2s ease; }
  .hero-btn.primary{ background:var(--hero-btn-primary-bg); color:var(--hero-btn-primary-color); border-color:transparent; box-shadow:0 18px 40px -24px rgba(0,0,0,0.36); }
  .hero-btn.primary:hover{ transform:translateY(-2px); box-shadow:0 20px 46px -24px rgba(0,0,0,0.46); }
  .hero-btn.outline{ background:var(--hero-btn-outline-bg); color:var(--hero-btn-outline-color); border-color:var(--hero-btn-outline-border); }
  .hero-btn.outline:hover{ transform:translateY(-2px); background:rgba(255,255,255,0.24); box-shadow:0 18px 42px -26px rgba(0,0,0,0.42); }
  .hero-tags{ display:flex; gap:10px; justify-content:center; flex-wrap:wrap; }
  .tag{ background:var(--hero-tag-bg); border:1px solid var(--hero-tag-border); border-radius:999px; padding:10px 18px; font-size:14px; font-weight:600; color:#fff; }

    .services-section{ padding:70px 0; background:var(--surface) }
    html.dark-theme .services-section{ background:var(--surface-soft) }
    .section-head{ text-align:center; margin-bottom:48px }
    .section-head h2{ font-size:36px; font-weight:800; letter-spacing:-.8px; margin:0 0 12px }
    .section-head p{ color:var(--muted); font-size:18px; max-width:640px; margin:0 auto }

    .services-grid{ display:grid; grid-template-columns:repeat(3,1fr); gap:28px }
    .service-card{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); padding:32px 28px; box-shadow:var(--shadow); transition:.35s; position:relative; overflow:hidden }
    .service-card::before{ content:""; position:absolute; top:0; left:0; right:0; height:4px; background:linear-gradient(90deg,var(--hero-start),var(--hero-end)); transform:scaleX(0); transform-origin:left; transition:transform .35s ease }
    .service-card:hover::before{ transform:scaleX(1) }
    .service-card:hover{ transform:translateY(-6px); box-shadow:0 28px 70px -32px rgba(15,23,42,0.3) }
    .service-icon{ width:60px; height:60px; border-radius:16px; background:var(--icon-bg); display:flex; align-items:center; justify-content:center; margin-bottom:18px }
    .service-icon svg{ width:28px; height:28px; stroke:var(--accent); stroke-width:2; fill:none; stroke-linecap:round; stroke-linejoin:round }
    .service-card h3{ font-size:20px; font-weight:700; margin:0 0 10px }
    .service-card p{ color:var(--muted); font-size:15px; line-height:1.7; margin-bottom:16px }
    .features{ list-style:none; margin:0; padding:0; display:grid; gap:10px }
    .features li{ display:flex; gap:8px; align-items:flex-start; color:var(--muted); font-size:14px }
    .features li::before{ content:"\\2022"; color:var(--accent); font-size:20px; line-height:.9 }
    .service-link{ margin-top:18px; display:inline-block; font-weight:600 }

    .featured{ padding:70px 0 }
    .featured-grid{ display:grid; grid-template-columns:1.2fr .8fr; gap:48px; align-items:center }
    .featured-card{ background:var(--surface); border-radius:var(--radius); border:1px solid var(--border); padding:36px; box-shadow:var(--shadow); transition:box-shadow .2s ease,transform .2s ease }
    .featured-card:hover{ transform:translateY(-4px); box-shadow:0 32px 70px -40px rgba(15,23,42,0.35) }
    .featured-card h2{ font-size:32px; font-weight:800; margin:0 0 18px }
    .featured-card p{ color:var(--muted); font-size:16px; margin-bottom:24px }
    .featured-points{ display:grid; gap:16px }
    .featured-points li{ list-style:none; display:flex; gap:14px; align-items:center; padding:14px; border-radius:14px; border:1px solid rgba(229,231,235,.35); background:var(--surface-soft) }
    html.dark-theme .featured-points li{ border-color:rgba(88,97,110,0.32) }
    .featured-points svg{ width:20px; height:20px; stroke:var(--accent); stroke-width:2; fill:none; stroke-linecap:round; stroke-linejoin:round }
    .featured-visual{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); padding:32px; box-shadow:var(--shadow); display:flex; flex-direction:column; gap:20px }
    .visual-header{ display:flex; gap:10px }
    .visual-pill{ flex:1; height:8px; border-radius:999px; background:var(--surface-soft) }
    .visual-overview{ display:grid; gap:12px }
    .visual-row{ display:flex; justify-content:space-between; align-items:center; background:var(--surface-soft); border-radius:12px; padding:14px 18px; border:1px solid var(--border) }
    .visual-row span{ font-size:14px; color:var(--muted) }
    .visual-row .value{ font-weight:700; color:var(--text) }
    html.dark-theme .visual-row{ border-color:rgba(88,97,110,0.32) }

    .pricing-section{ padding:70px 0; background:var(--surface) }
    .pricing-grid{ display:grid; grid-template-columns:repeat(4,1fr); gap:24px }
    .pricing-card{ background:var(--surface); border-radius:18px; border:1px solid var(--border); padding:28px; text-align:center; box-shadow:var(--shadow); transition:transform .2s ease, box-shadow .2s ease }
    .pricing-card:hover{ transform:translateY(-4px); box-shadow:0 28px 64px -32px rgba(15,23,42,0.26) }
    .pricing-card .method{ font-weight:700; font-size:16px; margin-bottom:10px; color:var(--text) }
    .pricing-card .rate{ font-weight:800; font-size:32px; color:var(--accent) }
    .pricing-card .desc{ color:var(--muted); font-size:14px; margin-top:6px }

    .cta-section{ padding:80px 0 100px }
    .cta-box{ background:linear-gradient(135deg,var(--hero-start),#18181f); border-radius:24px; padding:48px; color:#fff; position:relative; overflow:hidden; border:1px solid rgba(255,255,255,0.12) }
    .cta-box::after{ content:""; position:absolute; right:-40px; top:-40px; width:220px; height:220px; border-radius:50%; background:var(--cta-overlay) }
    .cta-section h2{ font-size:36px; font-weight:800; margin:0 0 12px }
    .cta-section p{ font-size:18px; max-width:540px; margin:0 0 28px; opacity:.88 }
    .cta-buttons{ display:flex; gap:16px; flex-wrap:wrap }
    .btn{ padding:14px 24px; border-radius:999px; font-weight:600; font-size:16px; border:none; cursor:pointer; transition:.3s }
    .btn.white{ background:#fff; color:var(--accent) }
    .btn.white:hover{ transform:translateY(-2px); filter:brightness(.95) }
    .btn.outline{ background:transparent; border:1px solid rgba(255,255,255,.3); color:#fff }
    .btn.outline:hover{ transform:translateY(-2px); background:rgba(255,255,255,.18) }

    @media (max-width: 1100px){
      .featured-grid{ grid-template-columns:1fr; text-align:center }
      .featured-card{ order:2 }
      .featured-visual{ order:1 }
      .featured-points li{ justify-content:center }
    }
    @media (max-width: 960px){
      .services-grid{ grid-template-columns:repeat(2,1fr) }
      .pricing-grid{ grid-template-columns:repeat(2,1fr) }
    }
    @media (max-width: 720px){
      .hero{ padding:80px 0 60px }
      .hero-card{ padding:56px 40px }
      .hero-card h1{ font-size:36px }
      .container{ padding:0 22px }
    }
    @media (max-width: 640px){
      .hero-card{ padding:48px 28px }
      .hero-card h1{ font-size:32px }
      .hero-card p{ font-size:16px }
      .hero-btn{ width:100%; justify-content:center }
      .services-grid{ grid-template-columns:1fr }
      .pricing-grid{ grid-template-columns:1fr }
      .cta-box{ padding:40px }
    }
  </style>
</head>
<body>
  <?php include __DIR__ . '/layouts/header.php'; ?>

  <main id="main">
    <section class="hero">
      <div class="container">
        <div class="hero-card hero-card--services">
          <h1>Modern Payment Services</h1>
          <p>Handle bills, payouts, collections, and analytics with one unified platform designed for scale.</p>
          <div class="hero-actions">
            <a href="../views/register.php" class="hero-btn primary">Get started</a>
            <a href="../views/payment_form.php" class="hero-btn outline">See pricing</a>
          </div>
          <div class="hero-tags">
            <span class="tag">Utility bills</span>
            <span class="tag">Mobile money</span>
            <span class="tag">Card payments</span>
            <span class="tag">Bulk payouts</span>
          </div>
        </div>
      </div>
    </section>

    <section class="services-section">
      <div class="container">
        <div class="section-head">
          <h2>Everything you need to move money</h2>
          <p>UtiPay combines the tools you need to collect, manage, and automate payments for your team and customers.</p>
        </div>

        <div class="services-grid">
          <div class="service-card">
            <div class="service-icon">
              <svg viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16" /></svg>
            </div>
            <h3>Utility &amp; Bill Payments</h3>
            <p>Pay electricity, water, airtime, data bundles, TV subscriptions, and more in one dashboard.</p>
            <ul class="features">
              <li>Multi-utility support</li>
              <li>Automated reminders</li>
              <li>Smart scheduling</li>
              <li>Instant confirmations</li>
            </ul>
            <a href="#" class="service-link">Explore utility payments &rarr;</a>
          </div>

          <div class="service-card">
            <div class="service-icon">
              <svg viewBox="0 0 24 24"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" /></svg>
            </div>
            <h3>Money Transfers</h3>
            <p>Send money instantly to mobile wallets, bank accounts, or directly to other UtiPay users.</p>
            <ul class="features">
              <li>Mobile money transfers</li>
              <li>Bank account payouts</li>
              <li>Peer-to-peer payments</li>
              <li>Cross-border routes</li>
            </ul>
            <a href="#" class="service-link">Transfer funds &rarr;</a>
          </div>

          <div class="service-card">
            <div class="service-icon">
              <svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2" /><path d="M2 10h20" /></svg>
            </div>
            <h3>Card Payments</h3>
            <p>Accept and make payments with major debit and credit cards using secure authentication.</p>
            <ul class="features">
              <li>Visa, Mastercard, Verve</li>
              <li>Saved cards for quick checkout</li>
              <li>Robust fraud controls</li>
              <li>Real-time settlement</li>
            </ul>
            <a href="#" class="service-link">Link a card &rarr;</a>
          </div>

          <div class="service-card">
            <div class="service-icon">
              <svg viewBox="0 0 24 24"><rect x="7" y="2" width="10" height="20" rx="2" /><circle cx="12" cy="18" r="1" /></svg>
            </div>
            <h3>Mobile Money</h3>
            <p>Integrate with MTN, Vodafone, AirtelTigo and more for fast mobile deposits and withdrawals.</p>
            <ul class="features">
              <li>Unified reconciliation</li>
              <li>Faster KYC onboarding</li>
              <li>Instant reversals</li>
              <li>Flexible limits</li>
            </ul>
            <a href="#" class="service-link">Link mobile wallets &rarr;</a>
          </div>

          <div class="service-card">
            <div class="service-icon">
              <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" /><path d="M12 6v6l4 2" /></svg>
            </div>
            <h3>Scheduled Payments</h3>
            <p>Set up recurring payments for subscriptions, payroll, and supplier invoices with ease.</p>
            <ul class="features">
              <li>Auto-pay rules</li>
              <li>Smart retries</li>
              <li>Team approvals</li>
              <li>In-depth audit trails</li>
            </ul>
            <a href="#" class="service-link">Create schedules &rarr;</a>
          </div>

          <div class="service-card">
            <div class="service-icon">
              <svg viewBox="0 0 24 24"><path d="M3 3v18h18" /><path d="M8 15V9M12 15V5M16 15v-4" /></svg>
            </div>
            <h3>Reports &amp; Analytics</h3>
            <p>Track spending, export receipts, and gain insights into every payment across your organization.</p>
            <ul class="features">
              <li>Real-time dashboards</li>
              <li>Export to CSV &amp; PDF</li>
              <li>Advanced filters</li>
              <li>Alerts &amp; notifications</li>
            </ul>
            <a href="../views/transactions.php" class="service-link">View reports &rarr;</a>
          </div>
        </div>
      </div>
    </section>

    <section class="featured">
      <div class="container">
        <div class="featured-grid">
          <div class="featured-card">
            <h2>One dashboard, every payment workflow</h2>
            <p>Connect bank accounts, mobile wallets, cards, and cash collection - all with unified reconciliation and alerting.</p>
            <ul class="featured-points">
              <li>
                <svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg>
                <span>Real-time tracking on every transaction.</span>
              </li>
              <li>
                <svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg>
                <span>Instant notifications and webhook integrations.</span>
              </li>
              <li>
                <svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg>
                <span>Role-based access for finance and ops teams.</span>
              </li>
            </ul>
          </div>
          <div class="featured-visual">
            <div class="visual-header">
              <span class="visual-pill"></span>
              <span class="visual-pill"></span>
              <span class="visual-pill" style="flex:0.6"></span>
            </div>
            <div class="visual-overview">
              <div class="visual-row"><span>Completed payouts</span><span class="value">GHS 128,400</span></div>
              <div class="visual-row"><span>Pending approvals</span><span class="value">12</span></div>
              <div class="visual-row"><span>Average settlement</span><span class="value">&lt; 2 mins</span></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="pricing-section">
      <div class="container">
  <div class="section-head">
          <h2>Transparent pricing</h2>
          <p>No hidden fees. Pay only a small service charge per transaction.</p>
        </div>
        <div class="pricing-grid">
          <div class="pricing-card">
            <div class="method">Bank Transfer</div>
            <div class="rate">1.5%</div>
            <p class="desc">Per transaction</p>
          </div>
          <div class="pricing-card">
            <div class="method">Mobile Money</div>
            <div class="rate">1.75%</div>
            <p class="desc">Per transaction</p>
          </div>
          <div class="pricing-card">
            <div class="method">Card Payment</div>
            <div class="rate">3.0%</div>
            <p class="desc">Per transaction</p>
          </div>
          <div class="pricing-card">
            <div class="method">Crypto</div>
            <div class="rate">0.5%</div>
            <p class="desc">Per transaction</p>
          </div>
        </div>
      </div>
    </section>

    <section class="cta-section">
      <div class="container">
        <div class="cta-box">
          <h2>Ready to get started?</h2>
          <p>Create your free account today and start making payments in minutes.</p>
          <div class="cta-buttons">
            <a href="../views/register.php" class="btn white">Create Account</a>
            <a href="../views/payment_form.php" class="btn outline">Make a Payment</a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <?php include __DIR__ . '/layouts/footer.php'; ?>
</body>
</html>
