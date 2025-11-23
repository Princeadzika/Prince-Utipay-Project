<?php
$pageTitle = 'Transaction Details';
// Server-side fallback: preload transaction and enforce auth BEFORE any output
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
  :root{ --bg:#fafafa; --surface:#fff; --border:#e6e6e6; --text:#222; --text-light:#6b6b6b; --accent:#E50914; --radius:10px; --shadow:0 2px 8px rgba(0,0,0,.04) }
  body{ margin:0; font-family:'Inter',system-ui,sans-serif; background:var(--bg); color:var(--text) }
  .page{ max-width:860px; margin:24px auto; padding:0 24px }
  .panel{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow) }
  .panel .inner{ padding:18px 20px }
  .top{ display:flex; align-items:center; justify-content:space-between; margin-bottom:12px }
  .title{ margin:0; font-size:20px; font-weight:800 }
  .sub{ color:var(--text-light); font-size:13px }
  table{ width:100%; border-collapse:collapse }
  td{ padding:10px 6px; border-bottom:1px solid var(--border); font-size:14px }
  td:first-child{ width:180px; font-weight:600; color:var(--text-light) }
  .actions{ display:flex; gap:10px }
  .btn{ display:inline-flex; align-items:center; gap:8px; padding:10px 12px; border-radius:10px; border:1px solid var(--border); background:var(--surface); color:var(--text); font-weight:600; cursor:pointer }
  .brand-inline{ display:inline-flex; align-items:center; gap:6px }
  .brand-inline img{ width:22px; height:auto; vertical-align:middle }
  .badge{ font-size:11px; font-weight:700; border-radius:999px; padding:4px 8px; display:inline-block }
  .paid{ color:#0f5132; background:#d1e7dd; border:1px solid #badbcc }
  .sent{ color:#1d4ed8; background:#dbeafe; border:1px solid #bfdbfe }
  .failed{ color:#991b1b; background:#fee2e2; border:1px solid #fecaca }
  .pending{ color:#92400e; background:#fef3c7; border:1px solid #fde68a }
</style>
</head>
<body>
  <div class="page">
    <div class="panel"><div class="inner">
      <div class="top">
        <div>
          <h1 class="title">Transaction Details</h1>
          <div id="refLine" class="sub"></div>
        </div>
        <div class="actions">
          <a id="receiptLink" class="btn" href="#" target="_blank" rel="noopener">View Receipt</a>
          <button class="btn" onclick="history.back()">Back</button>
        </div>
      </div>
      <table>
        <tbody id="detailsBody">
          <tr><td>Date</td><td id="dDate"><?php echo isset($txServer['created_at']) ? htmlspecialchars(date('Y-m-d H:i:s', strtotime($txServer['created_at']))) : '—'; ?></td></tr>
          <tr><td>Type</td><td id="dType"><?php echo htmlspecialchars($txServer['transaction_type'] ?? '—'); ?></td></tr>
          <tr><td>Category</td><td id="dCat"><?php echo htmlspecialchars($txServer['category'] ?? '—'); ?></td></tr>
          <tr><td>Method</td><td id="dMethod"><?php echo htmlspecialchars($txServer['payment_method'] ?? '—'); ?></td></tr>
          <tr><td>Status</td><td id="dStatus"><?php echo isset($txServer['status']) ? strtoupper(htmlspecialchars($txServer['status'])) : '—'; ?></td></tr>
          <tr><td>Amount</td><td id="dAmount"><?php echo isset($txServer['amount']) ? htmlspecialchars(number_format((float)$txServer['amount'], 2)) : '—'; ?></td></tr>
          <tr><td>Fee</td><td id="dFee"><?php echo isset($txServer['fee']) ? htmlspecialchars(number_format((float)$txServer['fee'], 2)) : '—'; ?></td></tr>
          <tr><td>Total</td><td id="dTotal"><?php echo isset($txServer['total_amount']) ? htmlspecialchars(number_format((float)$txServer['total_amount'], 2)) : '—'; ?></td></tr>
          <tr><td>Description</td><td id="dDesc"><?php echo htmlspecialchars($txServer['description'] ?? '—'); ?></td></tr>
        </tbody>
      </table>
    </div></div>
  </div>

  <script src="../assets/app-api.js"></script>
  <?php if ($txServer): ?>
  <script>window.__TX = <?php echo json_encode($txServer); ?>;</script>
  <?php endif; ?>
  <script>
    (async function(){
      const p = new URLSearchParams(location.search);
      const id = p.get('id');
      if(!id){ window.location.href = '../transactions.php'; return; }

      const sym = cur => ({USD:'$',GHS:'GH₵',EUR:'€',GBP:'£'}[cur]||'');
      const badgeCls = s => { const st=(s||'').toLowerCase(); if(st==='completed'||st==='paid') return 'paid'; if(st==='processing'||st==='sent') return 'sent'; if(st==='failed') return 'failed'; return 'pending'; };

      async function fetchDetailsFallback(transactionId){
        const url = '../../src/api/transactions.php?action=details&id=' + encodeURIComponent(transactionId) + '&_=' + Date.now();
        const res = await fetch(url, { credentials: 'include', cache: 'no-store' });
        const data = await res.json();
        if(!res.ok){ throw new Error((data && data.message) || 'Failed to fetch'); }
        return data;
      }

      try {
        if (window.UtiPayAPI && UtiPayAPI.checkAuth) {
          const auth = await UtiPayAPI.checkAuth();
          if(!auth || !auth.data || !auth.data.authenticated){ location.href='../login.html'; return; }
        }

        let t = null;
        if (window.__TX) {
          t = window.__TX; // server-preloaded
        } else {
          const detailsRes = (window.UtiPayAPI && UtiPayAPI.fetchTransactionDetails)
            ? await UtiPayAPI.fetchTransactionDetails(id)
            : await fetchDetailsFallback(id);
          t = detailsRes.data || detailsRes;
        }
        if(!t){ throw new Error('Transaction not found'); }

        const dateStr = t.created_at ? new Date(t.created_at).toLocaleString() : '—';
        const statusNorm = (()=>{ const st=(t.status||'').toLowerCase(); if(st==='completed') return 'paid'; if(st==='processing') return 'sent'; return st||'pending'; })();

        document.getElementById('refLine').textContent = `Reference: ${t.reference_id || t.id}`;
        document.getElementById('dDate').textContent = dateStr;
        document.getElementById('dType').textContent = t.transaction_type || '—';
        document.getElementById('dCat').textContent = t.category || '—';

        const m = t.payment_method || '';
        const methodEl = document.getElementById('dMethod');
        let methodHTML = m ? (m==='card'?'Card':'bank'===m?'Bank':'momo'===m?'Mobile Money':'crypto'===m?'Crypto':m) : '—';
        if(m==='card'){
          const meta = (()=>{ try{ return t.metadata? (typeof t.metadata==='string'? JSON.parse(t.metadata): t.metadata) : {}; }catch(_){ return {}; }})();
          const brand = (window.UtiPayAPI && UtiPayAPI.detectCardBrand) ? UtiPayAPI.detectCardBrand(meta.brand || meta.card_brand || meta.card_number || t) : '';
          const label = (window.UtiPayAPI && UtiPayAPI.cardBrandLabel) ? UtiPayAPI.cardBrandLabel(brand) : (brand||'CARD');
          const logo = (window.UtiPayAPI && UtiPayAPI.cardBrandLogo) ? UtiPayAPI.cardBrandLogo(brand) : '';
          const last4 = meta.card_last4 || meta.last4 || t.card_last4 || '';
          if(logo){
            methodHTML = `<span class="brand-inline"><img src="${logo}" onerror="this.style.display='none'" alt="${label}"/> <span>${label}${last4?(' • • • • '+last4):''}</span></span>`;
          }else{
            methodHTML = `${label}${last4?(' • • • • '+last4):''}`;
          }
        }
        methodEl.innerHTML = methodHTML;

        document.getElementById('dStatus').innerHTML = `<span class="badge ${badgeCls(t.status)}">${statusNorm.toUpperCase()}</span>`;
        document.getElementById('dAmount').textContent = `${sym(t.currency||'USD')} ${(Number(t.amount||0)).toFixed(2)}`;
        document.getElementById('dFee').textContent = `${sym(t.currency||'USD')} ${(Number(t.fee||0)).toFixed(2)}`;
        document.getElementById('dTotal').textContent = `${sym(t.currency||'USD')} ${(Number(t.total_amount ?? t.amount || 0)).toFixed(2)}`;
        document.getElementById('dDesc').textContent = t.description || '—';

        const r = document.getElementById('receiptLink');
        r.textContent = 'Print Receipt';
        const ret = encodeURIComponent(location.href);
        r.href = `receipt.php?id=${encodeURIComponent(t.id)}&print=1&return=${ret}`;
      }catch(e){
        alert(e.message || 'Failed to load transaction');
      }
    })();
  </script>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
