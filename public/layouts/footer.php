<?php
// UtiPay global footer (premium)
// Compute relative paths similar to public header for path-agnostic links
$script = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '';
$isPublic = strpos($script, '/public/') !== false;
$isViews  = strpos($script, '/views/') !== false;
$inPublicSubdir = $isPublic && preg_match('#/public/[^/]+/#', $script);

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
<footer class="utp-footer" role="contentinfo">
  <div class="utp-footer__inner">
    <div class="ft-brand">
      <div class="brand-block">
        <div class="brand-name">UtiPay</div>
        <div class="brand-tag">Fast, secure utility & bill payments</div>
      </div>
      <div class="social">
        <a href="#" aria-label="Twitter" class="social-icon">
          <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/></svg>
        </a>
        <a href="#" aria-label="Facebook" class="social-icon">
          <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
        </a>
        <a href="#" aria-label="LinkedIn" class="social-icon">
          <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></svg>
        </a>
        <a href="#" aria-label="Instagram" class="social-icon">
          <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1.5"/></svg>
        </a>
      </div>
    </div>
    <div class="ft-col">
      <div class="ft-title">Product</div>
      <a href="<?= $toPublic ?>services.php">Payments</a>
      <a href="<?= $toViews ?>transactions.php">Transactions</a>
      <a href="<?= $toViews ?>dashboard.php">Dashboard</a>
      <a href="<?= $toPublic ?>pricing.php">Pricing</a>
    </div>
    <div class="ft-col">
      <div class="ft-title">Company</div>
      <a href="<?= $toPublic ?>about.php">About</a>
      <a href="<?= $toPublic ?>contacts.php">Contact</a>
      <a href="#">Careers</a>
      <a href="#">Press Kit</a>
    </div>
    <div class="ft-col">
      <div class="ft-title">Resources</div>
      <a href="#">Help Center</a>
      <a href="#">API Docs</a>
      <a href="#">Terms</a>
      <a href="#">Privacy</a>
    </div>
    <div class="ft-col">
      <div class="ft-title">Connect</div>
      <a href="#">Blog</a>
      <a href="#">Community</a>
      <a href="#">Newsletter</a>
      <a href="#">Support</a>
    </div>
  </div>
  <div class="ft-bottom">
    <div class="ft-bottom__inner">
      <div class="legal">&copy; <?php echo date('Y'); ?> UtiPay. All rights reserved.</div>
      <div class="lang">
        <button class="lang-btn">🌐 English</button>
      </div>
    </div>
  </div>
</footer>

<style>
  .utp-footer{ background:var(--utp-surface, #ffffff); color:var(--utp-muted, #6b7280); border-top:1px solid var(--utp-border, #e5e7eb); margin-top:60px; }
  .utp-footer__inner{ max-width:1180px; margin:0 auto; padding:40px 24px 32px; display:grid; grid-template-columns:1.4fr 1fr 1fr 1fr 1fr; gap:32px; }
  .ft-brand{ display:flex; flex-direction:column; gap:18px; }
  .brand-block .brand-name{ font:800 24px/1.2 'Inter', system-ui, sans-serif; color:var(--utp-accent, #d32f2f); letter-spacing:.3px; }
  .brand-block .brand-tag{ font:500 14px/1.5 'Inter', system-ui, sans-serif; color:var(--utp-muted, #6b7280); margin-top:6px; max-width:260px; }
  .social{ display:flex; gap:10px; margin-top:4px; }
  .social-icon{ width:38px; height:38px; border-radius:8px; background:var(--utp-surface-soft, #f9fafb); border:1px solid var(--utp-border, #e5e7eb); display:flex; align-items:center; justify-content:center; color:var(--utp-muted, #6b7280); text-decoration:none; transition:.2s; }
  .social-icon:hover{ background:var(--utp-surface, #f3f4f6); color:var(--utp-text, #111827); border-color:var(--utp-border, #d1d5db); }
  .ft-col .ft-title{ color:var(--utp-text, #111827); font:700 14px/1 'Inter', system-ui, sans-serif; margin-bottom:12px; }
  .ft-col a{ color:var(--utp-muted, #6b7280); text-decoration:none; display:block; padding:7px 0; font:500 14px/1.4 'Inter', system-ui, sans-serif; transition:.2s; }
  .ft-col a:hover{ color:var(--utp-text, #111827); }
  .ft-col a.active{ color:var(--utp-accent, #d32f2f); font-weight:700; }
  .ft-bottom{ border-top:1px solid var(--utp-border, #e5e7eb); }
  .ft-bottom__inner{ max-width:1180px; margin:0 auto; padding:20px 24px; display:flex; justify-content:space-between; align-items:center; }
  .legal{ font:500 13px/1 'Inter', system-ui, sans-serif; color:var(--utp-muted, #6b7280); }
  .lang-btn{ background:var(--utp-surface-soft, #f9fafb); border:1px solid var(--utp-border, #e5e7eb); border-radius:8px; padding:8px 14px; color:var(--utp-muted, #6b7280); font:500 13px/1 'Inter', system-ui, sans-serif; cursor:pointer; transition:.2s; }
  .lang-btn:hover{ background:var(--utp-surface, #f3f4f6); color:var(--utp-text, #111827); border-color:var(--utp-border, #d1d5db); }
  /* Tablet adjustments */
  @media (max-width: 1024px){
    .utp-footer__inner{ grid-template-columns: 1.2fr 1fr 1fr; gap:24px; padding:32px 18px; }
    .brand-block .brand-tag{ max-width:220px; }
  }
  @media (max-width: 900px){
    .utp-footer__inner{ grid-template-columns:1fr 1fr; gap:22px; padding:28px 18px; }
    .social-icon{ width:34px; height:34px; }
    .ft-col a{ padding:6px 0; }
  }
  /* Phone: keep it short and simple */
  @media (max-width: 640px){
    .utp-footer{ margin-top:40px; }
    .utp-footer__inner{ grid-template-columns:1fr; gap:16px; padding:24px 16px; }
    /* Hide less critical columns (Resources, Connect) on small screens */
    .utp-footer__inner > .ft-col:nth-child(4),
    .utp-footer__inner > .ft-col:nth-child(5){ display:none; }
    .brand-block .brand-tag{ font-size:13px; }
    .social{ gap:8px }
    .social-icon{ width:30px; height:30px; border-radius:6px; }
    .ft-col .ft-title{ margin-bottom:8px; }
    .ft-bottom__inner{ flex-direction:column; gap:10px; text-align:center; padding:14px 16px; }
  }
</style>
<script>
  (function(){
    try{
      var path = (window.location && window.location.pathname || '').toLowerCase();
      document.querySelectorAll('.utp-footer .ft-col a').forEach(function(a){
        var href = a.getAttribute('href') || '';
        if(!href) return;
        var link = document.createElement('a');
        link.href = href;
        var lp = (link.pathname || href).toLowerCase();
        if(!lp) return;
        // Consider exact match, endsWith, and filename match for robustness
        var filename = lp.split('/').pop();
        if (path === lp || path.endsWith(lp) || (filename && path.endsWith('/'+filename))) {
          a.classList.add('active');
        }
      });
    }catch(e){ /* noop */ }
  })();
  </script>
