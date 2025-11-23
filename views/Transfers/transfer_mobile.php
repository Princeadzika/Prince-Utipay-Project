<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>UtiPay — Mobile Money Transfer</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    :root { --bg:#ffffff; --surface:#ffffff; --border:#e6e6e6; --text:#222; --text-light:#6b6b6b; --accent:#E50914; --accent-hover:#b8070f; --radius:10px; --muted:#8b8b8b; --soft:#f9fafb; }
    body.dark-theme { --bg:#0b0b0b; --surface:#1a1a1a; --border:#333; --text:#eee; --text-light:#9aa0a6; --muted:#9aa0a6; --soft:#222; }
    *{box-sizing:border-box} body{margin:0;font-family:'Inter',system-ui,sans-serif;background:var(--bg);color:var(--text);} a{color:var(--accent);text-decoration:none}
    .checkout-container{max-width:1100px;margin:32px auto;padding:0 24px;display:grid;grid-template-columns:420px 1fr;gap:24px;}
    .panel{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);box-shadow:0 2px 8px rgba(0,0,0,.04);} .panel .inner{padding:22px;}
    .summary{position:sticky;top:20px;align-self:start} .summary h3{margin:0 0 8px;font-size:18px} .price{font-size:40px;font-weight:700;letter-spacing:-.5px;margin:6px 0 14px}
    .summary-row{display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-top:1px dashed var(--border);font-size:14px;} .summary-row:first-of-type{border-top:0}
    .summary-total{display:flex;align-items:center;justify-content:space-between;padding-top:12px;margin-top:8px;border-top:1px solid var(--border);font-weight:700}
    .meta{display:flex;flex-direction:column;gap:6px;background:var(--soft);border:1px dashed var(--border);border-radius:8px;padding:10px 12px;margin-top:12px;font-size:12px;color:var(--text-light)}
    .section-title{margin:0 0 16px;font-size:16px;font-weight:600}
    .grid{display:grid;grid-template-columns:1fr 1fr;gap:12px} .field{display:flex;flex-direction:column;gap:6px}
    label{font-size:12px;font-weight:600;color:var(--text-light);} input,select,textarea{width:100%;padding:12px 12px;border:1px solid var(--border);border-radius:8px;background:var(--surface);font-size:14px;color:var(--text);} textarea{min-height:80px;resize:vertical}
    input:focus,select:focus,textarea:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px rgba(211,47,47,.18)} body.dark-theme select option{background:#1a1a1a;color:#eee} .hint{font-size:12px;color:var(--muted)}
    .segmented{display:flex;gap:8px;margin-bottom:12px} .seg{flex:1;display:flex;align-items:center;justify-content:center;padding:10px 12px;border:1px solid var(--border);border-radius:8px;cursor:pointer;font-weight:600;background:var(--surface);color:var(--text)}
    .seg.active{border-color:var(--accent);color:var(--accent)}
    .actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:8px} .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:14px 18px;border-radius:10px;border:1px solid var(--border);background:var(--surface);color:var(--text);font-weight:600;cursor:pointer}
    .btn.primary{background:var(--accent);color:#fff;border-color:var(--accent)} .btn.primary:hover{background:var(--accent-hover)} .btn:disabled{opacity:.6;cursor:not-allowed}
    @media (max-width:1024px){.checkout-container{grid-template-columns:1fr;gap:24px}.summary{position:static}}
    @media (max-width:768px){.checkout-container{padding:0 16px}.panel .inner{padding:18px}.price{font-size:36px}}
    @media (max-width:480px){.btn{width:100%}.grid{grid-template-columns:1fr}}
  </style>
</head>
<body>
  <div class="checkout-container">
    <div class="panel summary">
      <div class="inner">
        <h3>Transfer Summary</h3>
        <div class="price" id="totalDisplay">GH₵ 0.00</div>
        <div class="summary-row"><div class="label">Amount</div><div id="amountRow">GH₵ 0.00</div></div>
        <div class="summary-row"><div class="label">Processing Fee</div><div id="feeRow">GH₵ 0.00</div></div>
        <div class="summary-row" id="fxRowWrap" style="display:none"><div class="label">FX Fee</div><div id="fxRow">GH₵ 0.00</div></div>
        <div class="summary-total"><div>Total to Pay</div><div id="grandRow">GH₵ 0.00</div></div>
        <div class="meta">
          <div>From: <span id="fromSource">Select a MoMo source</span></div>
          <div>To: <span id="toTarget">Recipient not set</span></div>
        </div>
      </div>
    </div>
    <div class="panel">
      <div class="inner">
        <div class="section-title">Send money via Mobile Money</div>
        <div class="field">
          <label for="momoSource">Linked Mobile Money source</label>
          <select id="momoSource"></select>
          <div class="hint">Only linked Mobile Money accounts appear here.</div>
          <div id="noSources" class="hint" style="display:none">No mobile money source linked. <a href="../Payments/linkacounts.php">Link one</a>.</div>
        </div>
        <div class="grid">
          <div class="field">
            <label for="recName">Recipient full name</label>
            <input id="recName" type="text" placeholder="e.g., Adjoa Mensah" />
          </div>
          <div class="field">
            <label for="recCountry">Recipient country</label>
            <select id="recCountry">
              <option value="GH">Ghana</option>
              <option value="NG">Nigeria</option>
              <option value="KE">Kenya</option>
              <option value="UG">Uganda</option>
              <option value="RW">Rwanda</option>
              <option value="ZA">South Africa</option>
            </select>
          </div>
        </div>
        <div class="grid">
          <div class="field">
            <label for="recCurrency">Recipient currency</label>
            <select id="recCurrency">
              <option value="GHS">GHS — Ghana Cedi</option>
              <option value="NGN">NGN — Nigerian Naira</option>
              <option value="KES">KES — Kenyan Shilling</option>
              <option value="UGX">UGX — Ugandan Shilling</option>
              <option value="ZAR">ZAR — South African Rand</option>
              <option value="USD">USD — US Dollar</option>
            </select>
          </div>
          <div class="field">
            <label for="recNetwork">Mobile network</label>
            <select id="recNetwork">
              <option value="MTN">MTN</option>
              <option value="Vodafone">Vodafone</option>
              <option value="AirtelTigo">AirtelTigo</option>
              <option value="Telecel">Telecel</option>
              <option value="Safaricom">Safaricom</option>
              <option value="M-Pesa">M-Pesa</option>
            </select>
          </div>
        </div>
        <div class="grid">
          <div class="field">
            <label for="recNumber">Recipient wallet number</label>
            <input id="recNumber" type="text" inputmode="numeric" placeholder="e.g., 0241234567" />
          </div>
          <div class="field">
            <label for="amount">Amount</label>
            <input id="amount" type="number" step="0.01" min="0" placeholder="0.00" />
          </div>
        </div>
        <div class="field">
          <label for="currency">Debit currency (your source)</label>
          <select id="currency">
            <option value="GHS">GHS — Ghana Cedi</option>
            <option value="NGN">NGN — Nigerian Naira</option>
            <option value="KES">KES — Kenyan Shilling</option>
            <option value="USD">USD — US Dollar</option>
            <option value="GBP">GBP — British Pound</option>
            <option value="EUR">EUR — Euro</option>
          </select>
        </div>
        <div class="field">
          <label for="note">Note to recipient (optional)</label>
          <textarea id="note" placeholder="Add a short message"></textarea>
        </div>
        <div class="actions">
          <button class="btn" type="button" onclick="window.location.href='../Payments/linkacounts.php'">Manage linked sources</button>
          <button id="btnTransfer" class="btn primary" type="button" disabled>Transfer Now</button>
        </div>
      </div>
    </div>
  </div>
  <script src="../assets/app-api.js"></script>
  <script>
    const CURRENCY = { GHS:'GH₵', NGN:'₦', KES:'KSh', UGX:'USh', ZAR:'R', USD:'$', GBP:'£', EUR:'€' };
    const MOMO_FEE_RATE = 0.0175; // 1.75%
    const FX_RATE = 0.01; // 1%

    let sources = []; let selectedSource = null;
    const $ = s => document.querySelector(s);
    function fmt(a, c){ const v=isFinite(a)?a:0; return (CURRENCY[c]||'') + ' ' + v.toFixed(2); }
    function maskMomo(num){ if(!num) return '•••••••••'; const d=num.replace(/\D/g,''); return d.slice(0,3)+'•••'+d.slice(-3); }

    async function loadSources(){
      const sel = $('#momoSource'); sel.innerHTML='';
      try {
        const auth = await UtiPayAPI.checkAuth();
  if(!auth.data || !auth.data.authenticated){ window.location.href='../login.html'; return; }
  } catch(e){ window.location.href='../login.html'; return; }

      try {
        const resp = await UtiPayAPI.listSources('momo');
        const list = Array.isArray(resp.data)? resp.data : [];
        if(!list.length){ sel.disabled=true; $('#noSources').style.display='block'; $('#fromSource').textContent='No MoMo source'; return; }
        $('#noSources').style.display='none'; sel.disabled=false;
        list.forEach(src => {
          const opt=document.createElement('option');
          opt.value=src.id; opt.textContent = (src.momo_network? src.momo_network+' ':'') + maskMomo(src.momo_phone||'');
          sel.appendChild(opt);
        });
        selectedSource = list[0]; sel.selectedIndex=0; updateFromLabel();
        sel.addEventListener('change', ()=>{ const idx=sel.selectedIndex; selectedSource = list[idx]||null; updateFromLabel(); recalc(); });
      } catch(err){ console.error(err); sel.disabled=true; $('#noSources').style.display='block'; }
    }
    function updateFromLabel(){ if(!selectedSource){ $('#fromSource').textContent='No MoMo source'; return; } $('#fromSource').textContent = (selectedSource.network||'MoMo') + ' • ' + maskMomo(selectedSource.number||selectedSource.phone||selectedSource.last4); }
    function updateToLabel(){ const name=$('#recName').value.trim(); const num=$('#recNumber').value.trim(); const net=$('#recNetwork').value; $('#toTarget').textContent = name && num ? name + ' • ' + net : 'Recipient not set'; }

    function recalc(){
      const amount = parseFloat($('#amount').value)||0; const cur=$('#currency').value; const recCur=$('#recCurrency').value;
      const fee = amount * MOMO_FEE_RATE;
      const fx = (recCur!==cur)? amount * FX_RATE : 0;
      const total = amount + fee + fx;
      $('#amountRow').textContent = fmt(amount, cur); $('#feeRow').textContent = fmt(fee, cur); $('#fxRow').textContent = fmt(fx, cur); $('#fxRowWrap').style.display = fx>0? 'flex':'none'; $('#grandRow').textContent = fmt(total, cur); $('#totalDisplay').textContent = fmt(total, cur);
      validate();
    }
    function validate(){
      const amount = parseFloat($('#amount').value)||0; const ok = selectedSource && amount>0 && $('#recName').value.trim() && $('#recNumber').value.trim();
      $('#btnTransfer').disabled = !ok; return ok;
    }
    function wire(){ ['#amount','#currency','#recCurrency'].forEach(sel=>{ const el=$(sel); el && el.addEventListener('input', recalc); el && el.addEventListener('change', recalc); });
      ['#recName','#recNumber','#recNetwork'].forEach(sel=>{ const el=$(sel); el && el.addEventListener('input', updateToLabel); el && el.addEventListener('change', updateToLabel); });
      $('#recNumber').addEventListener('input', e=>{ e.target.value=e.target.value.replace(/\D/g,'').slice(0,15); updateToLabel(); });
      $('#btnTransfer').addEventListener('click', async ()=>{
        if(!validate()) return;
        const btn = $('#btnTransfer'); const original = btn.textContent; btn.disabled=true; btn.textContent='Processing...';
        try {
          const payload = {
            transfer_type:'momo',
            source_id: selectedSource && selectedSource.id,
            recipient_name: $('#recName').value.trim(),
            recipient_phone: $('#recNumber').value.trim(),
            network: $('#recNetwork').value,
            recipient_country: $('#recCountry').value,
            amount: parseFloat($('#amount').value)||0,
            source_currency: $('#currency').value,
            recipient_currency: $('#recCurrency').value,
            note: $('#note').value.trim()
          };
          const resp = await UtiPayAPI.makeTransfer(payload);
          const txId = resp.data && resp.data.transaction_id;
          alert('Transfer successful. Reference: '+ (txId||'N/A'));
          window.location.href = '../transactions.php';
        } catch(err){
          console.error(err); alert(err.message || 'Transfer failed');
        } finally {
          btn.textContent=original; btn.disabled=false;
        }
      });
    }
    document.addEventListener('DOMContentLoaded', ()=>{ loadSources(); wire(); recalc(); updateToLabel(); });
  </script>
  <script>
    (function() {
      var savedTheme = localStorage.getItem('utipay_theme');
      if (savedTheme === 'dark') {
        document.body.classList.add('dark-theme');
      }
      window.addEventListener('storage', function(e) {
        if (e.key === 'utipay_theme') {
          if (e.newValue === 'dark') {
            document.body.classList.add('dark-theme');
          } else {
            document.body.classList.remove('dark-theme');
          }
        }
      });
    })();
  </script>
</body>
</html>