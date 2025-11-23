<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Crypto Payment - UtiPay</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    :root {
      --bg:#ffffff; --surface:#ffffff; --border:#e6e6e6; --text:#222; --text-light:#6b6b6b;
      --accent:#E50914; --accent-hover:#b8070f; --muted:#8b8b8b; --radius:10px;
    }
    
    /* Dark theme support */
    body.dark-theme {
      --bg:#0b0b0b; --surface:#1a1a1a; --border:#333; --text:#eee; --text-light:#9aa0a6; --muted:#9aa0a6;
    }
    
    *{box-sizing:border-box} body{margin:0;font-family:'Inter',system-ui,sans-serif;background:var(--bg);color:var(--text);} a{color:var(--accent);text-decoration:none}
    .checkout-container{max-width:1100px;margin:32px auto;padding:0 24px;display:grid;grid-template-columns:420px 1fr;gap:24px;}
    .panel{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);box-shadow:0 2px 8px rgba(0,0,0,.04);} .panel .inner{padding:22px;}
  .summary{position:sticky;top:20px;align-self:start}
  .summary h3{margin:0 0 8px;font-size:18px;font-weight:700}
  .price{font-size:40px;font-weight:700;letter-spacing:-.5px;margin:6px 0 14px}
    .summary-row{display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-top:1px dashed var(--border);font-size:14px;} .summary-row:first-of-type{border-top:0}
    .summary-total{display:flex;align-items:center;justify-content:space-between;padding-top:12px;margin-top:8px;border-top:1px solid var(--border);font-weight:700}
  .utility-list{margin-top:16px;padding-top:16px;border-top:1px solid var(--border)}
  .utility-item{display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--border);font-size:13px}
    .utility-item:last-child{border-bottom:0}
    .utility-label{flex:1;font-weight:500}
    .section-title{margin:0 0 16px;font-size:16px;font-weight:600}
    .grid{display:grid;grid-template-columns:1fr 1fr;gap:12px} .field{display:flex;flex-direction:column;gap:6px}
  label{font-size:12px;font-weight:600;color:var(--text-light);} input,select{width:100%;padding:12px 12px;border:1px solid var(--border);border-radius:8px;background:var(--surface);font-size:14px;color:var(--text);}
    input:focus,select:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px rgba(211,47,47,.18)} .hint{font-size:12px;color:var(--muted)}
    body.dark-theme select option{background:#1a1a1a;color:#eee}
    .info-box{background:#f9fafb;border:1px solid var(--border);border-radius:8px;padding:14px;margin-bottom:16px;font-size:13px;line-height:1.6}
    .info-box strong{display:block;margin-bottom:6px;color:var(--text)}
  .actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:16px} .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:14px 18px;border-radius:10px;border:1px solid var(--border);background:var(--surface);color:var(--text);font-weight:600;cursor:pointer}
    .btn.primary{background:var(--accent);color:#fff;border-color:var(--accent)} .btn.primary:hover{background:var(--accent-hover)} .btn:disabled{opacity:.6;cursor:not-allowed}
    @media (max-width:1024px){.checkout-container{grid-template-columns:1fr;gap:24px}.summary{position:static;order:-1}}
    @media (max-width:768px){.checkout-container{padding:0 16px}.panel .inner{padding:18px}.price{font-size:36px}}
    @media (max-width:480px){.btn{width:100%}.grid{grid-template-columns:1fr}}
  </style>
</head>
<body>
  <div class="checkout-container">
    <div class="panel summary">
      <div class="inner">
        <h3>Payment Summary</h3>
        <div class="price" id="totalDisplay">$0.00</div>
        <div id="utilityList" class="utility-list" style="display:none;"></div>
        <div class="summary-row"><div>Subtotal</div><div id="subtotalDisplay">$0.00</div></div>
        <div class="summary-row"><div>Network Fee</div><div id="feeDisplay">$0.00</div></div>
        <div class="summary-row"><div>Exchange Fee</div><div id="fxDisplay">$0.00</div></div>
        <div class="summary-total"><div>Total to Pay</div><div id="grandDisplay">$0.00</div></div>
      </div>
    </div>
    <div class="panel">
      <div class="inner">
        <div class="section-title">Pay with Crypto Wallet</div>
        <div class="field">
          <label for="cryptoSource">Linked crypto wallet</label>
          <select id="cryptoSource"></select>
          <div class="hint">Manage your linked wallets in <a href="linkacounts.php">Link Accounts</a>.</div>
          <div id="noWallets" class="hint" style="display:none;color:var(--accent)">No crypto wallet linked. <a href="linkacounts.php">Link one now</a>.</div>
        </div>
        <div class="info-box">
          <strong>How crypto payment works:</strong>
          Your linked wallet will be used to convert the utility payment amount to the selected cryptocurrency. Exchange rates apply and the final amount will be confirmed before transaction.
        </div>
        <div class="grid">
          <div class="field">
            <label for="cryptoCurrency">Cryptocurrency</label>
            <select id="cryptoCurrency">
              <option value="BTC">Bitcoin (BTC)</option>
              <option value="ETH">Ethereum (ETH)</option>
              <option value="USDT">Tether (USDT)</option>
              <option value="USDC">USD Coin (USDC)</option>
              <option value="BNB">Binance Coin (BNB)</option>
            </select>
          </div>
          <div class="field">
            <label for="network">Network</label>
            <select id="network">
              <option value="BTC">Bitcoin Network</option>
              <option value="ETH">Ethereum (ERC-20)</option>
              <option value="BSC">Binance Smart Chain (BEP-20)</option>
              <option value="TRX">Tron (TRC-20)</option>
            </select>
          </div>
        </div>
        <div class="field">
          <label>Estimated crypto amount</label>
          <input type="text" id="cryptoAmount" readonly style="background:#f9fafb;font-weight:600">
          <div class="hint">Live conversion based on current market rate. Final amount confirmed at checkout.</div>
        </div>
        <div class="actions">
          <button class="btn" type="button" onclick="window.location.href='method.php'+window.location.search">Change Method</button>
          <button id="btnPay" class="btn primary" type="button" disabled>Proceed to Payment</button>
        </div>
      </div>
    </div>
  </div>
  <script src="../assets/app-api.js"></script>
  <script>
    const CURRENCY = { BTC:'₿', ETH:'Ξ', USDT:'₮', USDC:'$', BNB:'BNB', GHS:'GH₵', USD:'$' };
    const CRYPTO_RATES = { BTC:45000, ETH:2800, USDT:1, USDC:1, BNB:320 }; // Mock rates USD equivalent
    const CRYPTO_FEE_RATE = 0.005; // 0.5%
    const FX_RATE = 0.01; // 1%

    let wallets = []; let selectedWallet = null;
    const $ = s => document.querySelector(s);
    function fmt(a, c){ const v=isFinite(a)?a:0; return (CURRENCY[c]||c)+' '+v.toFixed(8).replace(/\.?0+$/,''); }
    function fmtFiat(a){ return 'GH₵ '+a.toFixed(2); }
    function maskWallet(addr){ if(!addr) return '••••••••'; return addr.slice(0,6)+'...'+addr.slice(-4); }

    const params = new URLSearchParams(window.location.search);
    const total = parseFloat(params.get('total')) || 0;
    const items = params.get('items') ? params.get('items').split(',') : [];

    async function loadWallets(){
      const sel = $('#cryptoSource'); sel.innerHTML='';
      try {
        const st = await UtiPayAPI.checkAuth().catch(()=>null);
        if(!st || !st.data || !st.data.authenticated){ window.location.href='../login.html'; return; }
        const res = await UtiPayAPI.listSources('crypto');
        wallets = Array.isArray(res.data) ? res.data : [];
      } catch(e){ wallets = []; }
      if(!wallets.length){ sel.disabled=true; $('#noWallets').style.display='block'; $('#btnPay').disabled=true; return; }
      $('#noWallets').style.display='none'; sel.disabled=false;
      wallets.forEach((w,i)=>{ const opt=document.createElement('option'); opt.value=w.id||String(i); opt.textContent = (w.currency||'Wallet')+' • '+maskWallet(w.address||w.wallet||''); sel.appendChild(opt); });
      selectedWallet = wallets[0]; sel.selectedIndex=0;
      sel.addEventListener('change', ()=>{ selectedWallet = wallets[sel.selectedIndex]||null; recalc(); });
    }

    const utilityLabels = { ecg:'Electricity (ECG)', gwcl:'Water (GWCL)', internet:'Internet', school:'School Fees', property:'Property Tax', tv:'TV Subscription', waste:'Waste Management' };

    function recalc(){
      const crypto = $('#cryptoCurrency').value;
      const cryptoRate = CRYPTO_RATES[crypto] || 1;
      const ghsToUsd = 0.082; // mock rate GHS to USD
      const amountUSD = total * ghsToUsd;
      const fee = amountUSD * CRYPTO_FEE_RATE;
      const fx = amountUSD * FX_RATE;
      const grandUSD = amountUSD + fee + fx;
      const cryptoAmount = grandUSD / cryptoRate;

      $('#totalDisplay').textContent = fmtFiat(total);
      $('#subtotalDisplay').textContent = fmtFiat(total);
      $('#feeDisplay').textContent = fmtFiat(fee / ghsToUsd);
      $('#fxDisplay').textContent = fmtFiat(fx / ghsToUsd);
      $('#grandDisplay').textContent = fmtFiat(grandUSD / ghsToUsd);
      $('#cryptoAmount').value = fmt(cryptoAmount, crypto);

      validate();
    }

    function validate(){ $('#btnPay').disabled = !selectedWallet || total<=0; }

    function renderUtilities(){
      if(items.length>0){
        const list = $('#utilityList'); list.style.display='block';
        items.forEach(code=>{ const div=document.createElement('div'); div.className='utility-item'; div.innerHTML=`<div class="utility-label">${utilityLabels[code]||code.toUpperCase()}</div>`; list.appendChild(div); });
      }
    }

    function wire(){
      $('#cryptoCurrency').addEventListener('change', recalc);
      $('#network').addEventListener('change', recalc);
      $('#btnPay').addEventListener('click', async ()=>{
        if(selectedWallet==null || total<=0){ return; }
        const btn = $('#btnPay'); const original = btn.textContent; btn.disabled=true; btn.textContent='Processing...';
        try {
          const st = await UtiPayAPI.checkAuth().catch(()=>null);
          if(!st || !st.data || !st.data.authenticated){ window.location.href='../login.html'; return; }
          const items = (params.get('items') ? params.get('items').split(',') : ['utility']);
          const resp = await UtiPayAPI.payUtilities({ utilities: items, currency:'GHS', payment_method:'crypto', amount: total });
          const txId = resp.data && resp.data.transaction_id;
          alert('Crypto payment successful. Reference: '+(txId||'N/A'));
          window.location.href='../transactions.php';
        } catch(e){ console.error(e); alert(e.message||'Payment failed'); }
        finally { btn.disabled=false; btn.textContent=original; }
      });
    }

    document.addEventListener('DOMContentLoaded', ()=>{ loadWallets(); renderUtilities(); recalc(); wire(); });
  </script>
  <script>
    // Apply saved theme to this standalone page
    (function() {
      try {
        var savedTheme = localStorage.getItem('utipay_theme');
        if (savedTheme === 'dark') {
          document.body.classList.add('dark-theme');
        } else {
          document.body.classList.remove('dark-theme');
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
      } catch (err) {
        console.warn('Theme init failed:', err);
      }
    })();
  </script>
</body>
</html>
