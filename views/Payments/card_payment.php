<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>SmartPay Checkout</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    /* --- Typography & base --- */
    :root {
      --muted: #6b6b6b;
      --border: #e6e6e6;
      --panel-bg: #ffffff;
      --text: #222;
      --bg: #fff;
      --soft: #f9fafb;
      --panel-shadow: rgba(0,0,0,0.04);
      --accent: #E50914; /* red button */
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
    html,body { height:100%; }
    body {
      margin:0;
      font-family: 'Inter', system-ui, sans-serif;
      color:var(--text);
      background:var(--bg);
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
    }

    /* --- Layout --- */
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
      background:var(--panel-bg);
      border:1px solid var(--border);
      border-radius:10px;
      padding:24px;
      box-shadow:0 1px 3px var(--panel-shadow);
      box-sizing:border-box;
    }

    .summary {
      position: sticky;
      top: 20px;
    }

    /* --- Summary --- */
    .summary h3 {
      margin:0 0 12px 0;
      font-size:18px;
      font-weight:700;
    }
    .price {
      font-size:40px;
      font-weight:700;
      letter-spacing:-0.5px;
      margin:6px 0 14px 0;
    }
    .summary-row {
      display:flex;
      justify-content:space-between;
      align-items:center;
      padding:12px 0;
      border-top:1px solid var(--border);
      color:var(--text);
      font-size:14px;
    }
    .summary-row:first-of-type { border-top:0; padding-top:0; }
    .summary-row.total {
      padding-top: 16px;
      margin-top: 16px;
      border-top: 2px solid #e5e7eb;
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
    .utility-amount {
      font-size: 15px;
      font-weight: 600;
    }

    /* --- Form --- */
    h2.section-title {
      font-size:18px;
      margin:0 0 16px 0;
      color:var(--text);
    }

    label.label {
      display:block;
      margin-bottom:8px;
      font-size:13px;
      color:var(--text);
    }

    /* make "Payment method" bold like screenshot */
    .label.bold {
      font-weight:600;
      color:var(--text);
      margin-top:8px;
    }

    input[type="text"],
    input[type="email"],
    select,
    .card-input {
      width:100%;
      box-sizing:border-box;
      padding:12px;
      border-radius:6px;
      border:1px solid var(--border);
      font-size:14px;
      margin-bottom:14px;
      background:var(--panel-bg);
      color:var(--text);
    }
    input:focus,
    select:focus {
      outline:0;
      border-color:var(--accent);
      box-shadow:0 0 0 3px rgba(211, 47, 47, 0.1);
    }
    
    /* Ensure select options have proper background in dark mode */
    body.dark-theme select option {
      background: #1a1a1a;
      color: #eee;
    }
    /* Floating label pattern for email */
    .floating-group{ position:relative; margin-bottom:14px; }
  .floating-group input{ width:100%; padding:20px 12px 8px; border:1px solid var(--border); border-radius:6px; background:var(--panel-bg); font-size:14px; }
  .floating-group label{ position:absolute; left:12px; top:8px; font-size:11px; font-weight:500; color:var(--text-light); pointer-events:none; transition:.15s ease; letter-spacing:.3px; }
  .floating-group input:focus{ outline:0; border-color:var(--accent); }
  .floating-group input:focus + label{ color:var(--text); }
  .floating-group input:not(:placeholder-shown) + label{ color:var(--text); }

    /* Card box - grouped look */
    .card-box {
      border-radius:6px;
      border:1px solid var(--border);
      background:var(--panel-bg);
      margin-bottom:14px;
      position: relative;
    }
    .card-box .card-number {
      padding:12px;
      border:none;
      border-bottom:1px solid var(--border);
      background:transparent;
      font-size:14px;
      outline:0;
      width:100%;
      box-sizing:border-box;
      margin:0;
    }

    .card-row {
      display:flex;
      gap:0;
      box-sizing:border-box;
    }
    .card-row input {
      flex:1;
      padding:12px;
      border:none;
      border-radius:0;
      font-size:14px;
      background:transparent;
      outline:0;
      margin:0;
    }
    .card-row input:first-child { 
      flex:1; 
      border-right:1px solid var(--border);
    }
    .card-row input:last-child { 
      flex:0.6;
    }

    /* Inline brand chip for detected card brand */
    .brand-chip{ position:absolute; top:8px; right:8px; display:none; align-items:center; justify-content:center; gap:6px; padding:4px 8px; border:1px solid var(--border); border-radius:6px; background:var(--panel-bg); font-size:12px; font-weight:700; color:var(--text); }
    .brand-chip img{ width:24px; height:16px; object-fit:contain; display:block; }
    .brand-chip.fallback{ background:#f3f4f6; color:#111827; }
    body.dark-theme .brand-chip.fallback{ background:#222; color:#e5e7eb; }
    /* Inline brand display used in summary */
    .brand-inline{ display:inline-flex; align-items:center; gap:6px }
    .brand-inline img{ width:22px; height:14px; object-fit:contain; vertical-align:middle }

    /* Save info checkbox line */
    .save-info {
      display:flex;
      align-items:flex-start;
      gap:10px;
      margin-bottom:14px;
    }
    .save-info input[type="checkbox"] {
      margin-top:4px;
      width:16px;height:16px;
    }
    .save-info label { font-size:13px; color:var(--muted); margin:0; }

    /* Optional phone box */
    .optional-box {
      border:1px solid #d3d3d3;
      background:var(--panel-bg);
      border-radius:6px;
      padding:6px 12px;
      display:flex;
      gap:8px;
      align-items:center;
      margin-bottom:14px;
      height:48px;
      box-sizing:border-box;
    }
    .optional-box .flag {
      font-size:18px;
      line-height:1;
      display:flex;
      align-items:center;
      justify-content:center;
      width:24px;
      height:24px;
    }
    .optional-box input {
      border:0;
      outline:0;
      font-size:14px;
      padding:0;
      flex:1;
      background:transparent;
      margin:0;
      line-height:1.2;
    }
    .opt-badge {
      font-size:11px;
      line-height:1;
      padding:4px 8px;
      background:var(--soft);
      border:1px solid var(--border);
      border-radius:4px;
      color:var(--text-light);
      flex-shrink:0;
    }

    .optional-note {
      font-size:12px;
      color:var(--muted);
      border:1px solid var(--border);
      background:var(--soft);
      padding:12px;
      border-radius:6px;
      margin-bottom:18px; /* extra gap before button */
      line-height:1.35;
    }
    .optional-note a { color:#0a66c2; text-decoration:underline; }

    /* Subscribe button */
    .btn-red {
      display:block;
      width:100%;
      padding:13px;
      border-radius:8px;
      background:var(--accent);
      color:#fff;
      font-weight:700;
      font-size:15px;
      border:0;
      cursor:pointer;
    }
    .btn-red:hover { background:var(--accent-hover); }

    .small-note {
      margin-top:12px;
      font-size:12px;
      color:var(--muted);
      line-height:1.4;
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

      .form-group label {
        font-size: 12px;
      }

      .form-group input {
        padding: 12px;
        font-size: 14px;
      }

      .row {
        flex-direction: column;
        gap: 0;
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

      <div class="summary-row">
        <div class="label">Method</div>
        <div id="methodRow">Card</div>
      </div>

      <div class="summary-row total">
        <div>Total due</div>
        <div id="grandTotalDisplay">GH₵ 0.00</div>
      </div>
    </div>

    <!-- right payment panel -->
    <div class="panel payment">

      <h2 class="section-title">Pay with card</h2>

      <div id="linkedSourceNotice" style="display:none; padding:10px 12px; margin-bottom:10px; border:1px solid #e5e7eb; border-radius:8px; background:#f9fafb; font-size:13px;"></div>

      <div id="manualCardFields">
      <div class="floating-group">
        <input type="email" name="email" placeholder=" " aria-label="Email" value="" />
        <label>Email</label>
      </div>

      <label class="label bold">Payment method</label>
      <label class="label" style="margin-bottom:6px;">Card information</label>

      <!-- grouped card box -->
      <div class="card-box" role="group" aria-label="card information">
        <div id="brandChip" class="brand-chip" aria-hidden="true"></div>
        <input class="card-number" type="text" placeholder="1234 1234 1234 1234" />
        <div class="card-row">
          <input type="text" placeholder="MM / YY" />
          <input type="text" placeholder="CVC" />
        </div>
      </div>

      <label class="label">Cardholder name</label>
      <input type="text" placeholder="Full name on card" />

      <label class="label">Country or region</label>
      <select>
        <option>Ghana</option>
      <option>Nigeria</option>
      <option>Kenya</option>
      <option>South Africa</option>
      <option>United Kingdom</option>
      <option>United States</option>
      <option>Canada</option>
      <option>Australia</option>
      <option>India</option>
      <option>Singapore</option>
      <option>Japan</option>
      <option>China</option>
      <option>Hong Kong</option>
      <option>Macau</option>
      <option>Germany</option>
      <option>Greece</option>
      <option>France</option>
        <option>Italy</option>
        <option>Spain</option>
        <option>Portugal</option>
        <option>Netherlands</option>
        <option>Belgium</option>
        <option>Switzerland</option>
        <option>Sweden</option>
        <option>Norway</option>
        <option>Denmark</option>
        <option>Finland</option>
        <option>Austria</option>
        <option>Iceland</option>
        <option>Ireland</option>
        <option>New Zealand</option>
        <option>South Korea</option>
        <option>Brazil</option>
        <option>Mexico</option>
        <option>Argentina</option>
        <option>Chile</option>
        <option>Colombia</option>
        <option>Peru</option>
        <option>Venezuela</option>
        <option>Russia</option>
        <option>Turkey</option>
        <option>Saudi Arabia</option>
        <option>United Arab Emirates</option>
        <option>Egypt</option>
        <option>Morocco</option>
        <option>Nigeria</option>
        <option>Kenya</option>
      </select>

      <div class="save-info">
        <input type="checkbox" id="save" />
        <label for="save">Save my payment information for future purchases</label>
      </div>
    <!-- optional phone number box -->
      <div class="optional-box">
        <span class="flag" aria-hidden="true">🇬🇭</span>
        <input type="text" placeholder="023 123 4567" aria-label="phone (optional)" />
        <span class="opt-badge">Optional</span>
      </div>

      <!-- explanatory text under phone like in screenshot -->
      <div class="optional-note">
        By providing my phone number, I agree to create a Link account and save my payment info to Link, according to the
        <a href="#" target="_blank" rel="noopener noreferrer">Link Terms</a> and <a href="#" target="_blank" rel="noopener noreferrer">Privacy Policy</a>.
      </div>
      </div>

  <button id="btnPayCard" class="btn-red" type="button">Pay Now</button>

      <div class="small-note">
        By subscribing, you authorise UtiPay.com to charge you according to the terms until you cancel.
        By placing your order, you agree to our <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.
      </div>

    </div>
  </div>

  <script>
    // Parse URL params for calculation
    const params = new URLSearchParams(window.location.search);
    const total = parseFloat(params.get('total')) || 0;
    const items = params.get('items') ? params.get('items').split(',') : [];
    const feeRate = parseFloat(params.get('fee')) || 0.025; // 2.5% default processing fee

    const subtotal = total;
    const fee = subtotal * feeRate;
    const tax = 0; // placeholder
    const grandTotal = subtotal + fee + tax;

    function formatCurrency(amount) {
      return 'GH₵ ' + amount.toFixed(2);
    }

    // Update summary display
    document.getElementById('totalDisplay').textContent = formatCurrency(grandTotal);
    document.getElementById('subtotalDisplay').textContent = formatCurrency(subtotal);
    document.getElementById('feeDisplay').textContent = formatCurrency(fee);
    document.getElementById('taxDisplay').textContent = formatCurrency(tax);
    document.getElementById('grandTotalDisplay').textContent = formatCurrency(grandTotal);

    // Render utility items if available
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
  </script>
  <script src="../assets/app-api.js"></script>
  <script>
    // Brand detection and chip update
    (function(){
      const numberInput = document.querySelector('.card-number');
      const chip = document.getElementById('brandChip');
      if(!numberInput || !chip) return;
      function updateBrand(){
        const digits = (numberInput.value||'').replace(/\D/g,'');
        let brand = '';
        try { brand = (window.UtiPayAPI && UtiPayAPI.detectCardBrand({ number: digits })) || ''; } catch(_) {}
        const label = (window.UtiPayAPI && UtiPayAPI.cardBrandLabel && UtiPayAPI.cardBrandLabel(brand)) || (brand||'CARD').toUpperCase();
        const logo = (window.UtiPayAPI && UtiPayAPI.cardBrandLogo && UtiPayAPI.cardBrandLogo(brand)) || '';
        chip.classList.remove('fallback');
        if(logo){ chip.innerHTML = `<img src="${logo}" alt="${label}" onerror="this.style.display='none'">`; }
        else { chip.textContent = label; chip.classList.add('fallback'); }
        chip.style.display = brand ? 'inline-flex' : 'none';

        // Update method summary row with brand and last4 if available
        const methodRow = document.getElementById('methodRow');
        if(methodRow){
          const last4 = digits.slice(-4);
          const text = label + (last4 ? ' •••• ' + last4 : '');
          methodRow.innerHTML = logo ? `<span class="brand-inline"><img src="${logo}" alt="${label}" onerror="this.style.display='none'">${text}</span>` : text;
        }
      }
      numberInput.addEventListener('input', function(e){
        // format groups of 4
        const cur = e.target.selectionStart;
        e.target.value = e.target.value.replace(/\D/g,'').replace(/(.{4})/g,'$1 ').trim();
        updateBrand();
      });
      updateBrand();
    })();
  </script>
  <script>
    (function(){
      const btn = document.getElementById('btnPayCard');
      if(!btn) return;
      // Linked source handling: hide manual inputs if source is provided
      (async function initLinkedSource(){
        try {
          const params = new URLSearchParams(window.location.search);
          const sourceId = params.get('source');
          const method = (params.get('method')||'').toLowerCase();
          if(!sourceId) return;
          const st = await UtiPayAPI.checkAuth().catch(()=>null);
          if(!st || !st.data || !st.data.authenticated) return;
          const res = await UtiPayAPI.listSources('card');
          const list = Array.isArray(res.data)?res.data:[];
          const src = list.find(s => String(s.id) === String(sourceId));
          if(!src) return;
          const brand = (src.card_brand||src.brand||'CARD');
          const last4 = src.card_last4 || src.last4 || '';
          const notice = document.getElementById('linkedSourceNotice');
          const manual = document.getElementById('manualCardFields');
          notice.textContent = `Paying with linked ${brand} • •••• ${last4}`;
          notice.style.display = 'block';
          manual.style.display = 'none';
        } catch(e){ console.warn('Linked source init failed:', e); }
      })();
      btn.addEventListener('click', async () => {
        const original = btn.textContent; btn.disabled = true; btn.textContent='Processing...';
        try {
          const st = await UtiPayAPI.checkAuth().catch(()=>null);
          if(!st || !st.data || !st.data.authenticated){ window.location.href='../signin.php'; return; }
          const params = new URLSearchParams(window.location.search);
          const total = parseFloat(params.get('total')) || 0;
          const items = params.get('items') ? params.get('items').split(',') : ['utility'];
          const sourceId = params.get('source');
          const resp = await UtiPayAPI.payUtilities({ utilities: items, currency:'GHS', payment_method:'card', amount: total, source_id: sourceId? Number(sourceId): undefined });
          const txId = resp.data && resp.data.transaction_id;
          alert('Card payment successful. Reference: ' + (txId||'N/A'));
          window.location.href='../transactions.php';
        } catch(e){
          console.error(e); alert(e.message||'Payment failed');
        } finally { btn.disabled=false; btn.textContent=original; }
      });
    })();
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
