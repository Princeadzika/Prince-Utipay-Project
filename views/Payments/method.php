<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Select Payment Method - UtiPay</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
<style>
  :root {
    --muted: #6b6b6b;
    --border: #e6e6e6;
    --panel-bg: #ffffff;
    --text: #222;
    --bg: #fff;
    --soft: #f9fafb;
    --panel-shadow: rgba(0,0,0,0.04);
    --accent: #E50914;
    --accent-hover: #b8070f;
  }
  
  /* Dark theme support */
  body.dark-theme {
    --muted: #9aa0a6;
    --border: #333;
    --panel-bg: #1a1a1a;
    --text: #eee;
    --bg: #0b0b0b;
    --soft: #222;
    --panel-shadow: rgba(0,0,0,0.3);
  }
  
  * { box-sizing: border-box; }
  html, body { height: 100%; }
  body {
    font-family: 'Inter', system-ui, sans-serif;
    color: var(--text);
    background: var(--bg);
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
  }

  .checkout-container {
    max-width: 1100px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 420px 1fr;
    gap: 40px;
    padding: 40px 20px;
    align-items: start;
  }

  .panel {
    background: var(--panel-bg);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 24px;
    box-shadow: 0 1px 3px var(--panel-shadow);
  }

  .summary {
    position: sticky;
    top: 20px;
  }

  .summary h3 {
    margin: 0 0 12px 0;
    font-size: 18px;
    font-weight: 700;
  }
  .price {
    font-size: 40px;
    font-weight: 700;
    letter-spacing: -0.5px;
    margin: 6px 0 14px 0;
  }
  .summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-top: 1px solid var(--border);
    font-size: 14px;
  }
  .summary-row:first-of-type { border-top: 0; padding-top: 0; }
  .summary-row.total {
    padding-top: 16px;
    margin-top: 16px;
    border-top: 2px solid var(--border);
    font-size: 16px;
    font-weight: 600;
  }

  .utility-list {
    margin: 20px 0;
    padding-top: 20px;
    border-top: 1px solid var(--border);
  }
  .utility-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px solid var(--border);
  }
  .utility-item:last-child { border-bottom: none; }
  .utility-icon {
    width: 40px;
    height: 40px;
    background: var(--accent);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    color: #fff;
    flex-shrink: 0;
  }
  .utility-details {
    flex: 1;
  }
  .utility-details h4 {
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 2px;
  }
  .utility-details p {
    font-size: 12px;
    color: var(--muted);
  }

  h2.section-title {
    font-size: 18px;
    margin: 0 0 16px 0;
  }

  .label {
    display: block;
    margin-bottom: 8px;
    font-size: 13px;
    color: var(--text);
  }

  .bold {
    font-weight: 600;
    font-size: 16px;
    margin-bottom: 18px;
    color: var(--text);
  }

  .payment-option {
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 14px 16px;
    margin-bottom: 14px;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: var(--panel-bg);
  }

  .payment-option input[type="radio"] {
    accent-color: var(--accent);
    margin-right: 10px;
    transform: scale(1.1);
    cursor: pointer;
  }

  .payment-option:hover {
    border-color: var(--accent);
    background-color: #fff7f7;
  }
  
  body.dark-theme .payment-option:hover {
    background-color: rgba(229, 9, 20, 0.1);
  }

  .payment-option label {
    display: flex;
    align-items: center;
    font-size: 15px;
    color: var(--text);
    cursor: pointer;
    flex: 1;
  }

  .payment-option .icon {
    margin-right: 12px;
    font-size: 22px;
    width: 32px;
    text-align: center;
  }

  .payment-option .desc {
    display: block;
    font-size: 12px;
    color: var(--muted);
    margin-top: 4px;
    margin-left: 30px;
  }

  .subscribe-btn {
    width: 100%;
    background: var(--accent);
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 13px;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    margin-top: 16px;
  }

  .subscribe-btn:hover {
    background: var(--accent-hover);
  }

  .footer {
    font-size: 12px;
    color: var(--muted);
    text-align: center;
    margin-top: 18px;
    line-height: 1.6;
  }

  .footer a {
    color: var(--text);
    text-decoration: underline;
  }

  /* Responsive - Tablet & Mobile */
  @media (max-width: 1024px) {
    .checkout-container {
      grid-template-columns: 1fr;
      gap: 24px;
      padding: 24px 20px;
    }
    .summary { 
      position: static;
      order: -1;
    }
  }

  @media (max-width: 768px) {
    .checkout-container {
      padding: 20px 16px;
    }

    .panel {
      padding: 20px 16px;
    }

    .panel h3 {
      font-size: 18px;
    }

    .price {
      font-size: 36px;
    }

    .payment-option {
      padding: 18px 16px;
    }
  }

  @media (max-width: 480px) {
    .checkout-container {
      padding: 16px 12px;
    }

    .panel {
      padding: 18px 14px;
    }

    .price {
      font-size: 32px;
    }

    .payment-option h4 {
      font-size: 15px;
    }

    .btn-pay {
      padding: 14px;
      font-size: 15px;
    }
  }
</style>
</head>
<body>
  <div class="checkout-container">

    <!-- left summary -->
    <div class="panel summary">
      <h3>Payment Summary</h3>
      <div class="price" id="totalDisplay">GH₵ 0.00</div>

      <div id="utilityList" class="utility-list" style="display:none;"></div>

      <div class="summary-row">
        <div>Subtotal</div>
        <div id="subtotalDisplay">GH₵ 0.00</div>
      </div>

      <div class="summary-row">
        <div>Processing Fee</div>
        <div id="feeDisplay">GH₵ 0.00</div>
      </div>

      <div class="summary-row">
        <div>Tax</div>
        <div id="taxDisplay">GH₵ 0.00</div>
      </div>

      <div class="summary-row total">
        <div>Total due</div>
        <div id="grandTotalDisplay">GH₵ 0.00</div>
      </div>
    </div>

    <!-- right payment panel -->
    <div class="panel payment">
      <a href="../index.php" class="back-link" style="display:inline-block; margin-bottom:16px; color:var(--muted); font-size:13px; text-decoration:none;">
      ← Back to Dashboard
      </a>
      <h2 class="section-title">Select your payment method</h2>

  <div class="container">
    <!-- Linked Accounts Section -->
    <div id="linkedAccountsSection" style="display:none; margin-bottom:24px;">
      <label class="label bold">💳 Use a Linked Account</label>
      <div id="linkedAccountsList"></div>
      <div style="text-align:center; margin:16px 0;">
        <span style="color:var(--muted); font-size:13px;">— OR —</span>
      </div>
    </div>

    <label class="label bold">Select your payment method</label>

    <div class="payment-option">
      <label for="card">
        <span class="icon">💳</span>
        <div>
          <span>Card Payment</span>
          <span class="desc">Pay with Visa, Mastercard, or American Express</span>
        </div>
        <input type="radio" name="payment" id="card" value="card">
      </label>
    </div>

    <div class="payment-option">
      <label for="mobile">
        <span class="icon">📱</span>
        <div>
          <span>Mobile Money Payment</span>
          <span class="desc">Pay with MTN, Vodafone, AirtelTigo, or Telecel</span>
        </div>
        <input type="radio" name="payment" id="mobile" value="mobile">
      </label>
    </div>

    <div class="payment-option">
      <label for="bank">
        <span class="icon">🏦</span>
        <div>
          <span>Bank Account Payment</span>
          <span class="desc">Direct debit from your bank account</span>
        </div>
        <input type="radio" name="payment" id="bank" value="bank">
      </label>
    </div>

    <div class="payment-option">
      <label for="crypto">
        <span class="icon">₿</span>
        <div>
          <span>Crypto Wallet Payment</span>
          <span class="desc">Pay with Bitcoin, Ethereum, USDT, or other cryptocurrencies</span>
        </div>
        <input type="radio" name="payment" id="crypto" value="crypto">
      </label>
    </div>

    <button class="subscribe-btn" onclick="proceed()">Continue</button>

    <div class="footer">
      You'll be redirected to complete your payment securely.<br>
      By continuing, you agree to our <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.<br>
      <a href="linkacounts.php" style="color:var(--accent); font-weight:600; margin-top:8px; display:inline-block;">Manage Linked Accounts</a>
    </div>
    </div>
  </div>

  <script src="../assets/app-api.js"></script>
  <script>
    // Resolve absolute paths against "/views/" root to avoid 404s from relative navigation
    function toView(path){
      try{
        const p = window.location.pathname.replace(/\\/g,'/');
        const i = p.indexOf('/views/');
        const base = i !== -1 ? p.substring(0, i + 7) : '/views/';
        return base + String(path).replace(/^\/+/, '');
      }catch(e){ return '/views/' + path.replace(/^\/+/, ''); }
    }
    // Auth guard + load linked sources from backend
    let linkedSources = [];
    (async function(){
      try {
        let st = null;
        try { st = await UtiPayAPI.checkAuth(); } catch(e){ st = null; }
        // Only redirect if API explicitly confirms unauthenticated
        if (st && st.success && st.data && st.data.authenticated === false) {
          window.location.href = toView('login.html');
          return;
        }
        // Load linked sources if available; skip silently on error
        try {
          const res = await UtiPayAPI.listSources();
          linkedSources = Array.isArray(res.data) ? res.data : [];
          renderLinkedSources(linkedSources);
        } catch(e){ /* non-fatal */ }
      } catch(err){ console.error(err); }
    })();

    // Parse URL params for calculation
    const params = new URLSearchParams(window.location.search);
    const total = parseFloat(params.get('total')) || 0;
    const items = params.get('items') ? params.get('items').split(',') : [];
    const feeRate = parseFloat(params.get('fee')) || 0.025;

    const subtotal = total;
    const fee = subtotal * feeRate;
    const tax = 0;
    const grandTotal = subtotal + fee + tax;

    function formatCurrency(amount) {
      return 'GH₵ ' + amount.toFixed(2);
    }

    document.getElementById('totalDisplay').textContent = formatCurrency(grandTotal);
    document.getElementById('subtotalDisplay').textContent = formatCurrency(subtotal);
    document.getElementById('feeDisplay').textContent = formatCurrency(fee);
    document.getElementById('taxDisplay').textContent = formatCurrency(tax);
    document.getElementById('grandTotalDisplay').textContent = formatCurrency(grandTotal);

    const utilityLabels = {
      ecg: 'Electricity (ECG)',
      gwcl: 'Water (GWCL)',
      internet: 'Internet',
      school: 'School Fees',
      property: 'Property Tax',
      tv: 'TV Subscription',
      waste: 'Waste Management'
    };
    const utilityIcons = {
      ecg: '⚡',
      gwcl: '💧',
      internet: '🌐',
      school: '🎓',
      property: '🏠',
      tv: '📺',
      waste: '♻️'
    };

    if (items.length > 0) {
      const listEl = document.getElementById('utilityList');
      listEl.style.display = 'block';
      items.forEach(code => {
        const itemDiv = document.createElement('div');
        itemDiv.className = 'utility-item';
        itemDiv.innerHTML = `
          <div class="utility-icon">${utilityIcons[code] || '📄'}</div>
          <div class="utility-details">
            <h4>${utilityLabels[code] || code.toUpperCase()}</h4>
            <p>Selected service</p>
          </div>
        `;
        listEl.appendChild(itemDiv);
      });
    }

    function renderLinkedSources(sources){
      const linkedSection = document.getElementById('linkedAccountsSection');
      const linkedList = document.getElementById('linkedAccountsList');
      linkedList.innerHTML='';
      if(!sources || !sources.length){ linkedSection.style.display='none'; return; }
      linkedSection.style.display = 'block';
      const mask = {
        momo: num => num ? String(num).slice(0,3) + '••••' + String(num).slice(-3) : '',
        bank: acc => acc ? '••••••' + String(acc).slice(-4) : '',
        card: num => num ? '•••• •••• •••• ' + String(num).replace(/\s/g,'').slice(-4) : '',
        crypto: addr => addr ? String(addr).slice(0,6) + '...' + String(addr).slice(-4) : '••••••••'
      };
      const typeLabels = { momo:'Mobile Money', bank:'Bank Account', card:'Card', crypto:'Crypto Wallet' };
      const typeIcons = { momo:'📱', bank:'🏦', card:'💳', crypto:'₿' };
      sources.forEach(source=>{
        const type = source.source_type || source.type;
        let displayText = '';
        if (type === 'momo') displayText = mask.momo(source.momo_phone || source.phone || '');
        else if (type === 'bank') displayText = mask.bank(source.account_number || '');
        else if (type === 'card') displayText = mask.card(source.card_last4 || source.last4 || '');
        else if (type === 'crypto') displayText = mask.crypto(source.address || '');
        const div = document.createElement('div');
        div.className='payment-option'; div.style.cursor='pointer';
        div.onclick = ()=> proceedWithLinkedAccount(source);
        div.innerHTML = `<label style="width:100%;cursor:pointer;"><span class="icon">${typeIcons[type]||'💳'}</span><div><span>${typeLabels[type]||type}</span><span class="desc">${displayText}</span></div></label>`;
        linkedList.appendChild(div);
      });
    }

    function proceedWithLinkedAccount(source) {
      // Proceed directly to payment with the linked account
      const qs = window.location.search;
      const qsWithSource = qs + (qs.includes('?') ? '&' : '?') + 'source=' + encodeURIComponent(source.id) + '&method=' + encodeURIComponent(source.source_type||source.type||'');
      
      const type = source.source_type || source.type;
      if (type === "card") {
        window.location.href = toView('Payments/card_payment.php') + qsWithSource;
      } else if (type === "momo") {
        window.location.href = toView('Payments/mobile_money.php') + qsWithSource;
      } else if (type === "bank") {
        window.location.href = toView('Payments/bank_payment.php') + qsWithSource;
      } else if (type === "crypto") {
        window.location.href = toView('Payments/crypto_payment.php') + qsWithSource;
      }
    }

    function proceed() {
      const selected = document.querySelector('input[name="payment"]:checked');
      if (!selected) {
        alert("Please select a payment method.");
        return;
      }

      // Preserve query params (e.g. total, items)
      const qs = window.location.search;
      if (selected.value === "card") {
        window.location.href = toView('Payments/card_payment.php') + qs;
      } else if (selected.value === "mobile") {
        window.location.href = toView('Payments/mobile_money.php') + qs;
      } else if (selected.value === "bank") {
        window.location.href = toView('Payments/bank_payment.php') + qs;
      } else if (selected.value === "crypto") {
        window.location.href = toView('Payments/crypto_payment.php') + qs;
      }
    }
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
