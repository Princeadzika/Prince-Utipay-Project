<?php
$pageTitle = 'Receipt';
// Server-side fallback: try to preload transaction and ensure auth BEFORE any output
$txServer = null;
try {
  require_once __DIR__ . '/../../src/helpers/Auth.php';
  require_once __DIR__ . '/../../src/models/Transaction.php';
  if (class_exists('Auth')) { Auth::require(); }
  $uid = class_exists('Auth') ? (Auth::id() ?: null) : null;
  $txId = isset($_GET['id']) ? (int)$_GET['id'] : null;
  if ($txId) {
    $m = new Transaction();
    $tx = $m->findById($txId);
    if ($tx && (!$uid || (int)$tx['user_id'] === (int)$uid)) { $txServer = $tx; }
  }
} catch (Throwable $e) { /* non-blocking */ }
include __DIR__ . '/../layouts/header.php';
?>
<style>
  :root{ --bg:#fff; --surface:#fff; --border:#e6e6e6; --text:#222; --text-light:#6b6b6b; --accent:#E50914; --accent-hover:#b8070f }
  body.dark{ --bg:#0b0b0b; --surface:#1a1a1a; --border:#333; --text:#eee; --text-light:#9aa0a6 }
  body{ margin:0; font-family:'Inter',system-ui,sans-serif; background:var(--bg); color:var(--text) }
  .wrap{ max-width:700px; margin:24px auto; padding:0 16px }
  .receipt{ border:1px solid var(--border); border-radius:10px; padding:24px; background:var(--surface) }
  .hdr{ display:flex; align-items:center; justify-content:space-between; margin-bottom:12px }
  .hdr h1{ margin:0; font-size:20px; font-weight:800; color:var(--text) }
  .meta{ font-size:12px; color:var(--text-light) }
  table{ width:100%; border-collapse:collapse; margin-top:10px }
  td{ padding:8px 6px; border-bottom:1px solid var(--border); font-size:14px }
  td:first-child{ width:180px; color:var(--text-light); font-weight:600 }
  .brand-inline{ display:inline-flex; align-items:center; gap:6px }
  .brand-inline img{ width:22px; height:auto; vertical-align:middle }
  /* Buttons */
  .btn{ background:var(--surface); color:var(--text); border:1px solid var(--border); border-radius:10px; padding:10px 12px; cursor:pointer; font-weight:600 }
  .btn:hover{ filter:brightness(0.98); }
  .btn.primary{ background:var(--accent); color:#fff; border-color:var(--accent) }
  .btn.primary:hover{ background:var(--accent-hover) }
  @media print{
    body{ background:#fff }
    .wrap{ max-width:none; margin:0; padding:0 }
    .no-print{ display:none }
    .receipt{ border:none; border-radius:0; box-shadow:none }
  }
</style>
</head>
<body>
  <div class="wrap">
    <div class="receipt" id="receipt">
      <div class="hdr">
        <h1>Transaction Receipt</h1>
        <div class="meta" id="genTime">Generated: —</div>
      </div>
      <table>
        <tbody>
          <tr><td>Reference</td><td id="rRef"><?php echo htmlspecialchars($txServer['reference_id'] ?? ($txServer['id'] ?? '—')); ?></td></tr>
          <tr><td>Date</td><td id="rDate"><?php echo isset($txServer['created_at']) ? htmlspecialchars(date('Y-m-d H:i:s', strtotime($txServer['created_at']))) : '—'; ?></td></tr>
          <tr><td>Type</td><td id="rType"><?php echo htmlspecialchars($txServer['transaction_type'] ?? '—'); ?></td></tr>
          <tr><td>Category</td><td id="rCat"><?php echo htmlspecialchars($txServer['category'] ?? '—'); ?></td></tr>
          <tr><td>Method</td><td id="rMethod"><?php echo htmlspecialchars($txServer['payment_method'] ?? '—'); ?></td></tr>
          <tr><td>Status</td><td id="rStatus"><?php echo isset($txServer['status']) ? strtoupper(htmlspecialchars($txServer['status'])) : '—'; ?></td></tr>
          <tr><td>Fee</td><td id="rFee"><?php echo isset($txServer['fee']) ? htmlspecialchars(number_format((float)$txServer['fee'], 2)) : '—'; ?></td></tr>
          <tr><td>Total</td><td id="rTotal"><?php echo isset($txServer['total_amount']) ? htmlspecialchars(number_format((float)$txServer['total_amount'], 2)) : '—'; ?></td></tr>
        </tbody>
      </table>
      <div class="meta" style="margin-top:16px">Thank you for using UtiPay.</div>
    </div>
    <div class="no-print" style="margin-top:12px; display:flex; gap:10px; justify-content:flex-end">
      <button id="btnPrint" class="btn primary">Print</button>
      <button id="btnBack" class="btn">Back</button>
    </div>
  </div>

  <script src="../assets/app-api.js"></script>
  <?php if ($txServer): ?>
  <script>window.__TX = <?php echo json_encode($txServer); ?>;</script>
  <?php endif; ?>
  <script>
    (async function(){
      // Always set generated time so UI isn't blank if other errors occur
      var genEl = document.getElementById('genTime');
      if (genEl) { genEl.textContent = 'Generated: ' + new Date().toLocaleString(); }
      // Wire buttons (works even if opened in new tab)
      const $ = s=>document.querySelector(s);
      const back = ()=>{
        const p = new URLSearchParams(location.search);
        const ret = p.get('return');
        if (document.referrer && new URL(document.referrer).host === location.host) {
          location.href = document.referrer;
        } else if (ret) {
          location.href = ret;
        } else {
          location.href = '../transactions.php';
        }
      };
      const bp=$('#btnPrint'); if(bp) bp.addEventListener('click', ()=>window.print());
      const bb=$('#btnBack'); if(bb) bb.addEventListener('click', back);

      const p = new URLSearchParams(location.search);
      const id = p.get('id');
      if(!id){ window.location.href = '../transactions.php'; return; }

      const sym = cur => ({USD:'$',GHS:'GH₵',EUR:'€',GBP:'£'}[cur]||'');

      async function fetchDetailsFallback(transactionId){
        const url = '../../src/api/transactions.php?action=details&id=' + encodeURIComponent(transactionId) + '&_=' + Date.now();
        const res = await fetch(url, { credentials: 'include', cache: 'no-store' });
        const data = await res.json();
        if(!res.ok){ throw new Error((data && data.message) || 'Failed to fetch'); }
        return data;
      }

      try {
        // Try auth check if API is available; otherwise attempt direct fetch which will 401 if not logged in
        if (window.UtiPayAPI && UtiPayAPI.checkAuth) {
          const auth = await UtiPayAPI.checkAuth();
          if(!auth || !auth.data || !auth.data.authenticated){ location.href='../login.html'; return; }
        }

        // Prefer UtiPayAPI if present; else fallback direct
        const detailsRes = (window.UtiPayAPI && UtiPayAPI.fetchTransactionDetails)
          ? await UtiPayAPI.fetchTransactionDetails(id)
          : await fetchDetailsFallback(id);

        const t = detailsRes.data || detailsRes; // normalize
        if(!t){ throw new Error('Transaction not found'); }

        const dateStr = t.created_at ? new Date(t.created_at).toLocaleString() : '—';
        const statusNorm = (()=>{ const st=(t.status||'').toLowerCase(); if(st==='completed') return 'PAID'; if(st==='processing') return 'SENT'; return (st||'PENDING').toUpperCase(); })();

        document.getElementById('rRef').textContent = t.reference_id || t.id;
        document.getElementById('rDate').textContent = dateStr;
        document.getElementById('rType').textContent = t.transaction_type || '—';
        document.getElementById('rCat').textContent = t.category || '—';

        const m = t.payment_method || '';
        let methodHTML = m ? (m==='card'?'Card':'bank'===m?'Bank':'momo'===m?'Mobile Money':'crypto'===m?'Crypto':m) : '—';
        if(m==='card'){
          const meta = (()=>{ try{ return t.metadata? (typeof t.metadata==='string'? JSON.parse(t.metadata): t.metadata) : {}; }catch(_){ return {}; }})();
          const brand = (window.UtiPayAPI && UtiPayAPI.detectCardBrand) ? UtiPayAPI.detectCardBrand(meta.brand || meta.card_brand || meta.card_number || t) : '';
          const label = (window.UtiPayAPI && UtiPayAPI.cardBrandLabel) ? UtiPayAPI.cardBrandLabel(brand) : (brand||'CARD');
          const logo = (window.UtiPayAPI && UtiPayAPI.cardBrandLogo) ? UtiPayAPI.cardBrandLogo(brand) : '';
          const last4 = meta.card_last4 || meta.last4 || t.card_last4 || '';
          if(logo){
            methodHTML = `<span class="brand-inline"><img src="${logo}" onerror="this.style.display='none'" alt="${label}"/> <span>${label}${last4?(' • • • • '+last4):''}</span></span>`;
          } else {
            methodHTML = `${label}${last4?(' • • • • '+last4):''}`;
          }
        }
        document.getElementById('rMethod').innerHTML = methodHTML;

        document.getElementById('rStatus').textContent = statusNorm;
        document.getElementById('rFee').textContent = `${sym(t.currency||'USD')} ${(Number(t.fee||0)).toFixed(2)}`;
        document.getElementById('rTotal').textContent = `${sym(t.currency||'USD')} ${(Number(t.total_amount ?? t.amount || 0)).toFixed(2)}`;

        if(p.get('print')==='1'){
          setTimeout(()=>window.print(), 100);
        }
      } catch (e){
        alert((e && e.message) || 'Failed to load receipt');
      }
    })();
  </script>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
