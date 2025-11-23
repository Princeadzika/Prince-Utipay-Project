<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>UtiPay — Crypto & Broker Transfer</title>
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
    label{font-size:12px;font-weight:600;color:var(--text-light);} input,select,textarea{width:100%;padding:12px 12px;border:1px solid var(--border);border-radius:8px;background:var(--surface);font-size:14px;color:var(--text);} textarea{min-height:70px;resize:vertical}
    input:focus,select:focus,textarea:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px rgba(211,47,47,.18)} body.dark-theme select option{background:#1a1a1a;color:#eee} .hint{font-size:12px;color:var(--muted)}
    .segmented{display:flex;gap:8px;margin-bottom:12px} .seg{flex:1;display:flex;align-items:center;justify-content:center;padding:10px 12px;border:1px solid var(--border);border-radius:8px;cursor:pointer;font-weight:600;background:var(--surface);color:var(--text);user-select:none}
    .seg.active{border-color:var(--accent);color:var(--accent);background:rgba(229, 9, 20, 0.1)}
    .actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:16px} .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:14px 18px;border-radius:10px;border:1px solid var(--border);background:var(--surface);color:var(--text);font-weight:600;cursor:pointer}
    .btn.primary{background:var(--accent);color:#fff;border-color:var(--accent)} .btn.primary:hover{background:var(--accent-hover)} .btn:disabled{opacity:.6;cursor:not-allowed}
    .platform-badge{display:inline-flex;align-items:center;gap:6px;padding:5px 10px;border-radius:6px;background:var(--soft);font-size:12px;font-weight:600;color:var(--text);margin-top:4px}
    @media (max-width:1024px){.checkout-container{grid-template-columns:1fr;gap:24px}.summary{position:static}}
    @media (max-width:768px){.checkout-container{padding:0 16px}.panel .inner{padding:18px}.price{font-size:36px}}
    @media (max-width:480px){.btn{width:100%}.grid{grid-template-columns:1fr}}
    .brand-inline{display:inline-flex;align-items:center;gap:6px}
    .brand-inline img{width:22px;height:14px;object-fit:contain;vertical-align:middle}
  </style>
</head>
<body>
  <div class="checkout-container">
    <div class="panel summary">
      <div class="inner">
        <h3>Transfer Summary</h3>
        <div class="price" id="totalDisplay">$0.00</div>
        <div class="summary-row"><div class="label">Amount</div><div id="amountRow">$0.00</div></div>
        <div class="summary-row"><div class="label">Network Fee</div><div id="feeRow">$0.00</div></div>
        <div class="summary-row" id="fxRowWrap" style="display:none"><div class="label">Exchange Fee</div><div id="fxRow">$0.00</div></div>
        <div class="summary-total"><div>Total to Pay</div><div id="grandRow">$0.00</div></div>
        <div class="meta">
          <div>From: <span id="fromSource">Select a funding source</span></div>
          <div>To: <span id="toTarget">Recipient not set</span></div>
          <div>Platform: <span id="platformLabel">Not selected</span></div>
        </div>
      </div>
    </div>
    <div class="panel">
      <div class="inner">
        <div class="section-title">Send to Crypto Wallet or Broker Platform</div>
        <div class="field">
          <label for="sourceSelect">Funding source</label>
          <select id="sourceSelect"></select>
          <div class="hint">Choose linked bank, card, or mobile money to fund the transfer.</div>
          <div id="noSources" class="hint" style="display:none">No sources linked. <a href="../Payments/linkacounts.php">Link one</a>.</div>
        </div>
        <div class="field">
          <label>Transfer destination type</label>
          <div class="segmented" role="tablist">
            <div class="seg active" role="tab" id="segWallet" data-mode="wallet">Crypto Wallet</div>
            <div class="seg" role="tab" id="segBroker" data-mode="broker">Broker Platform</div>
          </div>
        </div>

        <!-- Crypto Wallet Form -->
        <div id="walletForm">
          <div class="grid">
            <div class="field">
              <label for="cryptoCurrency">Cryptocurrency</label>
              <select id="cryptoCurrency">
                <option value="BTC">Bitcoin (BTC)</option>
                <option value="ETH">Ethereum (ETH)</option>
                <option value="USDT">Tether (USDT)</option>
                <option value="USDC">USD Coin (USDC)</option>
                <option value="BNB">Binance Coin (BNB)</option>
                <option value="XRP">Ripple (XRP)</option>
                <option value="ADA">Cardano (ADA)</option>
                <option value="SOL">Solana (SOL)</option>
                <option value="DOGE">Dogecoin (DOGE)</option>
              </select>
            </div>
            <div class="field">
              <label for="cryptoNetwork">Network</label>
              <select id="cryptoNetwork">
                <option value="BTC">Bitcoin Network</option>
                <option value="ETH">Ethereum (ERC-20)</option>
                <option value="BSC">Binance Smart Chain (BEP-20)</option>
                <option value="TRX">Tron (TRC-20)</option>
                <option value="MATIC">Polygon (MATIC)</option>
                <option value="SOL">Solana Network</option>
              </select>
            </div>
          </div>
          <div class="field">
            <label for="walletAddress">Recipient wallet address</label>
            <input id="walletAddress" type="text" placeholder="e.g., 0x742d35Cc6634C0532925a3b844Bc9e7595f0bEb" />
            <div class="hint">Double-check the address. Crypto transactions are irreversible.</div>
          </div>
          <div class="grid">
            <div class="field">
              <label for="walletName">Recipient name (optional)</label>
              <input id="walletName" type="text" placeholder="e.g., John Doe" />
            </div>
            <div class="field">
              <label for="walletAmount">Amount</label>
              <input id="walletAmount" type="number" step="0.00000001" min="0" placeholder="0.00" />
            </div>
          </div>
        </div>

        <!-- Broker Platform Form -->
        <div id="brokerForm" style="display:none">
          <div class="grid">
            <div class="field">
              <label for="brokerPlatform">Broker platform</label>
              <select id="brokerPlatform">
                <option value="">Select platform</option>
                <optgroup label="Crypto Exchanges">
                  <option value="Binance">Binance</option>
                  <option value="Coinbase">Coinbase</option>
                  <option value="Kraken">Kraken</option>
                  <option value="Bybit">Bybit</option>
                  <option value="OKX">OKX</option>
                  <option value="KuCoin">KuCoin</option>
                  <option value="Gate.io">Gate.io</option>
                  <option value="Huobi">Huobi</option>
                  <option value="Bitfinex">Bitfinex</option>
                  <option value="Gemini">Gemini</option>
                </optgroup>
                <optgroup label="Forex & CFD Brokers">
                  <option value="Exness">Exness</option>
                  <option value="XM">XM</option>
                  <option value="IC Markets">IC Markets</option>
                  <option value="Pepperstone">Pepperstone</option>
                  <option value="FBS">FBS</option>
                  <option value="HotForex">HotForex (HFM)</option>
                  <option value="Forex.com">Forex.com</option>
                  <option value="OANDA">OANDA</option>
                  <option value="eToro">eToro</option>
                  <option value="Plus500">Plus500</option>
                  <option value="IG">IG</option>
                  <option value="CMC Markets">CMC Markets</option>
                  <option value="Avatrade">AvaTrade</option>
                  <option value="Admiral Markets">Admiral Markets</option>
                  <option value="FXTM">FXTM (ForexTime)</option>
                  <option value="Roboforex">RoboForex</option>
                  <option value="Tickmill">Tickmill</option>
                </optgroup>
                <optgroup label="Investment Platforms">
                  <option value="Interactive Brokers">Interactive Brokers</option>
                  <option value="TD Ameritrade">TD Ameritrade</option>
                  <option value="Charles Schwab">Charles Schwab</option>
                  <option value="E*TRADE">E*TRADE</option>
                  <option value="Fidelity">Fidelity</option>
                  <option value="Robinhood">Robinhood</option>
                  <option value="Webull">Webull</option>
                </optgroup>
              </select>
            </div>
            <div class="field">
              <label for="brokerCurrency">Asset / Currency</label>
              <select id="brokerCurrency">
                <option value="USD">USD — US Dollar</option>
                <option value="BTC">BTC — Bitcoin</option>
                <option value="ETH">ETH — Ethereum</option>
                <option value="USDT">USDT — Tether</option>
                <option value="USDC">USDC — USD Coin</option>
                <option value="EUR">EUR — Euro</option>
              </select>
            </div>
          </div>
          <div class="grid">
            <div class="field">
              <label for="brokerAccountId">Account ID / Email</label>
              <input id="brokerAccountId" type="text" placeholder="e.g., your-email@example.com or 12345678" />
            </div>
            <div class="field">
              <label for="brokerRecName">Recipient name</label>
              <input id="brokerRecName" type="text" placeholder="e.g., Jane Smith" />
            </div>
          </div>
          <div class="grid">
            <div class="field">
              <label for="brokerAmount">Amount</label>
              <input id="brokerAmount" type="number" step="0.01" min="0" placeholder="0.00" />
            </div>
            <div class="field">
              <label for="brokerMemo">Memo / Tag (optional)</label>
              <input id="brokerMemo" type="text" placeholder="e.g., deposit-ref-123" />
            </div>
          </div>
        </div>

        <div class="field">
          <label for="debitCurrency">Debit from (your currency)</label>
          <select id="debitCurrency">
            <option value="USD">USD — US Dollar</option>
            <option value="GHS">GHS — Ghana Cedi</option>
            <option value="EUR">EUR — Euro</option>
            <option value="GBP">GBP — British Pound</option>
            <option value="NGN">NGN — Nigerian Naira</option>
          </select>
        </div>

        <div class="field">
          <label for="note">Internal note (optional)</label>
          <textarea id="note" placeholder="Personal note for your records"></textarea>
        </div>

        <div class="actions">
          <button class="btn" type="button" onclick="window.location.href='../Payments/linkacounts.php'">Manage sources</button>
          <button id="btnTransfer" class="btn primary" type="button" disabled>Transfer Now</button>
        </div>
      </div>
    </div>
  </div>
  <script src="../assets/app-api.js"></script>
  <script>
    const CURRENCY = { USD:'$', GHS:'GH₵', EUR:'€', GBP:'£', NGN:'₦', BTC:'₿', ETH:'Ξ', USDT:'₮', USDC:'$', BNB:'BNB', XRP:'XRP', ADA:'₳', SOL:'SOL', DOGE:'Ð' };
    const CRYPTO_FEE_RATE = 0.005; // 0.5%
    const BROKER_FEE_RATE = 0.008; // 0.8%
    const FX_RATE = 0.01; // 1%

  let sources = []; let selectedSource = null; let mode = 'wallet';
    const $ = s => document.querySelector(s);
    function fmt(a, c){ const v=isFinite(a)?a:0; const sym=CURRENCY[c]||c; return sym + ' ' + v.toFixed(8).replace(/\.?0+$/, ''); }
  function maskCard(num){ if(!num) return '•••• ••••'; const d=String(num).replace(/\D/g,''); return '•••• '+d.slice(-4); }
  function maskBank(ac){ if(!ac) return '••••••'; const d=String(ac).replace(/\s/g,''); return '••••'+d.slice(-4); }
  function maskMomo(num){ if(!num) return '•••••'; const d=String(num).replace(/\D/g,''); return d.slice(0,3)+'•••'+d.slice(-3); }
  function kindOf(s){ return s ? (s.kind || s.type || '') : ''; }

    async function loadSources(){
      // Auth guard
  try { const st = await UtiPayAPI.checkAuth(); if(!st.data || !st.data.authenticated){ window.location.href='../login.html'; return; } } catch(e){ window.location.href='../login.html'; return; }
      const sel = $('#sourceSelect'); sel.innerHTML='';
      try {
        const resp = await UtiPayAPI.listSources();
        const all = Array.isArray(resp.data)? resp.data : [];
        const list = all.filter(s=> ['bank','card','momo'].includes(s.source_type));
        if(!list.length){ sel.disabled=true; $('#noSources').style.display='block'; $('#fromSource').textContent='No source'; return; }
        $('#noSources').style.display='none'; sel.disabled=false;
        list.forEach(src => {
          const opt=document.createElement('option'); opt.value=src.id;
          if(src.source_type==='card') {
            const b = UtiPayAPI.detectCardBrand({ card_brand: src.card_brand });
            const label = UtiPayAPI.cardBrandLabel(b);
            opt.textContent = label + ' •••• ' + (src.card_last4||'');
          }
          else if(src.source_type==='bank') opt.textContent = 'Bank ••••'+String(src.account_number||'').slice(-4);
          else opt.textContent = 'MoMo '+(src.momo_phone||'');
          sel.appendChild(opt);
        });
        selectedSource = list[0]; sel.selectedIndex=0; updateFromLabel();
        sel.addEventListener('change', ()=>{ const idx=sel.selectedIndex; selectedSource=list[idx]||null; updateFromLabel(); recalc(); });
      } catch(err){ console.error(err); sel.disabled=true; $('#noSources').style.display='block'; }
    }
    function updateFromLabel(){ if(!selectedSource){ $('#fromSource').textContent='No source'; return; }
      const s=selectedSource; let html='';
      if(s.source_type==='card') {
        const b = UtiPayAPI.detectCardBrand({ card_brand: s.card_brand });
        const label = UtiPayAPI.cardBrandLabel(b);
        const logo = UtiPayAPI.cardBrandLogo(b);
        const text = label + ' •••• ' + (s.card_last4||'');
        html = logo ? `<span class="brand-inline"><img src="${logo}" alt="${label}" onerror="this.style.display='none'">${text}</span>` : text;
      }
      else if(s.source_type==='bank') html='Bank ••••'+String(s.account_number||'').slice(-4);
      else html='MoMo • '+(s.momo_phone||'');
      $('#fromSource').innerHTML = html;
    }
    function updateToLabel(){
      if(mode==='wallet'){
        const addr = $('#walletAddress').value.trim();
        const cur = $('#cryptoCurrency').value;
        const net = $('#cryptoNetwork').value;
        $('#toTarget').textContent = addr? (cur + ' • ' + net + ' • ' + addr.slice(0,6)+'...'+addr.slice(-4)) : 'Wallet not set';
        $('#platformLabel').textContent = 'Crypto Wallet';
      } else {
        const plat = $('#brokerPlatform').value;
        const acct = $('#brokerAccountId').value.trim();
        const name = $('#brokerRecName').value.trim();
        $('#toTarget').textContent = name && acct? name+' • '+acct : 'Broker account not set';
        $('#platformLabel').textContent = plat;
      }
    }

    function recalc(){
      const debitCur = $('#debitCurrency').value;
      let amount = 0, cur = debitCur, feeRate = 0;
      if(mode==='wallet'){
        amount = parseFloat($('#walletAmount').value)||0;
        cur = $('#cryptoCurrency').value;
        feeRate = CRYPTO_FEE_RATE;
      } else {
        amount = parseFloat($('#brokerAmount').value)||0;
        cur = $('#brokerCurrency').value;
        feeRate = BROKER_FEE_RATE;
      }
      const fee = amount * feeRate;
      const fx = (cur!==debitCur)? amount * FX_RATE : 0;
      const total = amount + fee + fx;
      $('#amountRow').textContent = fmt(amount, cur);
      $('#feeRow').textContent = fmt(fee, cur);
      $('#fxRow').textContent = fmt(fx, cur);
      $('#fxRowWrap').style.display = fx>0? 'flex':'none';
      $('#grandRow').textContent = fmt(total, cur);
      $('#totalDisplay').textContent = fmt(total, cur);
      validate();
    }

    function setMode(newMode){
      mode = newMode;
      $('#segWallet').classList.toggle('active', mode==='wallet');
      $('#segBroker').classList.toggle('active', mode==='broker');
      $('#walletForm').style.display = mode==='wallet'? 'block':'none';
      $('#brokerForm').style.display = mode==='broker'? 'block':'none';
      updateToLabel(); recalc();
    }

    function validate(){
      let ok = !!selectedSource;
      if(mode==='wallet'){
        const amount = parseFloat($('#walletAmount').value)||0;
        const addr = $('#walletAddress').value.trim();
        ok = ok && amount>0 && addr.length>=20; // basic wallet address length
      } else {
        const amount = parseFloat($('#brokerAmount').value)||0;
        const acct = $('#brokerAccountId').value.trim();
        const name = $('#brokerRecName').value.trim();
        ok = ok && amount>0 && acct && name;
      }
      $('#btnTransfer').disabled = !ok;
      return ok;
    }

    function wire(){
      ['#walletAmount','#brokerAmount','#debitCurrency','#cryptoCurrency','#brokerCurrency','#cryptoNetwork'].forEach(sel=>{ const el=$(sel); el && el.addEventListener('input', recalc); el && el.addEventListener('change', recalc); });
      ['#walletAddress','#cryptoCurrency','#cryptoNetwork','#brokerPlatform','#brokerAccountId','#brokerRecName'].forEach(sel=>{ const el=$(sel); el && el.addEventListener('input', updateToLabel); el && el.addEventListener('change', updateToLabel); });
      const segWallet = $('#segWallet');
      const segBroker = $('#segBroker');
      if (segWallet && segBroker) {
        segWallet.addEventListener('click', ()=> { console.log('Switching to wallet mode'); setMode('wallet'); });
        segBroker.addEventListener('click', ()=> { console.log('Switching to broker mode'); setMode('broker'); });
      } else {
        console.warn('Segmented buttons not found:', segWallet, segBroker);
      }
      const btnTransfer = $('#btnTransfer');
      if (btnTransfer) {
        btnTransfer.addEventListener('click', async ()=>{
          if(!validate()) return;
          const btn = $('#btnTransfer'); const orig=btn.textContent; btn.disabled=true; btn.textContent='Processing...';
          try {
            let payload = { transfer_type: mode==='wallet' ? 'crypto' : 'bank', source_id: selectedSource && selectedSource.id, note: $('#note').value.trim() };
            if(mode==='wallet'){
              payload = Object.assign(payload, {
                wallet_address: $('#walletAddress').value.trim(),
                crypto_currency: $('#cryptoCurrency').value,
                network: $('#cryptoNetwork').value,
                amount: parseFloat($('#walletAmount').value)||0,
                source_currency: $('#debitCurrency').value,
                recipient_currency: $('#cryptoCurrency').value
              });
            } else {
              payload = Object.assign(payload, {
                recipient_name: $('#brokerRecName').value.trim(),
                account_number: $('#brokerAccountId').value.trim(),
                bank_name: $('#brokerPlatform').value + ' Broker',
                amount: parseFloat($('#brokerAmount').value)||0,
                source_currency: $('#debitCurrency').value,
                recipient_currency: $('#brokerCurrency').value
              });
            }
            const resp = await UtiPayAPI.makeTransfer(payload);
            const txId = resp.data && resp.data.transaction_id;
            alert('Transfer successful. Reference: '+(txId||'N/A'));
            window.location.href='../transactions.php';
          } catch(err){ console.error(err); alert(err.message||'Transfer failed'); }
          finally { btn.textContent=orig; btn.disabled=false; }
        });
      }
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
