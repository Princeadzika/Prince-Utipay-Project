<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bank Payment - UtiPay</title>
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
    margin-bottom: 12px;
    color: var(--text);
  }

  input, select {
    width: 100%;
    padding: 12px;
    border: 1px solid var(--border);
    border-radius: 6px;
    font-size: 14px;
    margin-bottom: 14px;
    background: var(--panel-bg);
    color: var(--text);
  }
  input:focus, select:focus {
    outline: 0;
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(211,47,47,.1);
  }
  
  /* Ensure select options have proper background in dark mode */
  body.dark-theme select option {
    background: #1a1a1a;
    color: #eee;
  }

  .checkbox-row {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 18px;
    font-size: 13px;
  }

  .checkbox-row input[type="checkbox"] {
    width: 18px;
    height: 18px;
    margin-top: 2px;
  }

  .optional-row {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 14px;
  }

  .optional-row input {
    flex: 1;
    margin-bottom: 0;
  }

  .optional-row span {
    font-size: 12px;
    color: var(--muted);
    padding: 4px 8px;
    background: var(--soft);
    border-radius: 4px;
  }

  .disclaimer {
    font-size: 12px;
    color: var(--muted);
    line-height: 1.4;
    margin-bottom: 18px;
    padding: 12px;
    background: var(--soft);
    border: 1px solid var(--border);
    border-radius: 6px;
  }
  .disclaimer a {
    color: #0a66c2;
    text-decoration: underline;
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

    .form-group label {
      font-size: 12px;
    }

    .form-group input,
    .form-group select {
      padding: 12px;
      font-size: 14px;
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

      <div class="summary-row total">
        <div>Total due</div>
        <div id="grandTotalDisplay">GH₵ 0.00</div>
      </div>
    </div>

    <!-- right payment panel -->
    <div class="panel payment">
      <h2 class="section-title">Pay with Bank Account</h2>

  <div class="container">
    <label class="label bold">Payment method</label>

    <!-- Bank Payment Info -->
    <label class="label">Bank Information</label>
    <div id="linkedSourceNotice" style="display:none; padding:10px 12px; margin-bottom:10px; border:1px solid #e5e7eb; border-radius:8px; background:#f9fafb; font-size:13px;"></div>
    <div id="manualBankFields">
    <select>
      <option>Select Bank</option>
      <option>Absa Bank Ghana</option>
      <option>Access Bank</option>
      <option>Ecobank Ghana</option>
      <option>Fidelity Bank</option>
      <option>GCB Bank</option>
      <option>Stanbic Bank</option>
      <option>Zenith Bank</option>
      <option>UBA Bank</option>
      <option>First Atlantic Bank</option>
        <option>CalBank</option>
        <option>GT Bank</option>
        <option>Union Bank</option>
        <option>Standard Chartered Bank</option>
        <option>Citibank Ghana</option>
        <option>Bank of Africa</option>
        <option>Societe Generale Ghana</option>
        <option>National Investment Bank</option>
        <option>Bank of Ghana</option>
        <option>HFC Bank</option>
        <option>Capital Bank</option>
        <option>Prudential Bank</option>
        <option>OmniBank</option>
        <option>SAIL Bank</option>
        <option>Heritage Bank Ghana</option>
        <option>Consolidated Bank Ghana</option>
        <option>AG Bank</option>
        <option>Bank of Baroda Ghana</option>
        <option>GT Bank Ghana</option>
        <option>Union Bank Ghana</option>
        <option>Standard Chartered Bank Ghana</option>
    </select>

    <label class="label">Account Number</label>
    <input type="text" placeholder="e.g. 1234567890" />

    <label class="label">Account Holder Name</label>
    <input type="text" placeholder="Full name on account" />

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

    </div>

    <div class="checkbox-row">
      <input type="checkbox" id="saveinfo" />
      <label for="saveinfo">Save my payment information for future purchases</label>
    </div>

    <div class="optional-row">
      <input type="text" placeholder="Enter contact number" />
      <span>Optional</span>
    </div>

    <div class="disclaimer">
      By providing my account details, I agree to create a Link account and save my payment info to Link, according to the Link <a href="#">Terms</a> and <a href="#">Privacy Policy</a>.
    </div>

    <button class="subscribe-btn">Pay Now</button>

    <div class="footer">
      By paying now, you authorise UtiPay to charge you according to the terms until you cancel.<br>
      By placing your order, you agree to our <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.<br>
      <a href="#">Eligible for a refund</a>
    </div>
    </div>
  </div>

  <script src="../assets/app-api.js"></script>
  <script>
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

    // Linked source handling: hide manual inputs if source is provided
    (async function initLinkedSource(){
      try {
        const sourceId = params.get('source');
        const method = (params.get('method')||'').toLowerCase();
        if (!sourceId) return;
        const auth = await UtiPayAPI.checkAuth();
        if (!auth.data || !auth.data.authenticated) return;
        const res = await UtiPayAPI.listSources('bank');
        const list = Array.isArray(res.data)?res.data:[];
        const src = list.find(s => String(s.id) === String(sourceId));
        if (!src) return;
        const notice = document.getElementById('linkedSourceNotice');
        const manual = document.getElementById('manualBankFields');
        const mask = (acc)=> acc? '••••••' + String(acc).slice(-4):'';
        const bank = src.bank_name || src.bank || src.provider || 'Bank Account';
        const account = src.account_number || src.account || '';
        notice.textContent = `Paying with linked ${bank} • ${mask(account)}`;
        notice.style.display = 'block';
        manual.style.display = 'none';
      } catch(e){ console.warn('Linked source init failed:', e); }
    })();

    // Hook up backend payment processing
    const payBtn = document.querySelector('.subscribe-btn');
    payBtn.addEventListener('click', async () => {
      payBtn.disabled = true; const original = payBtn.textContent; payBtn.textContent = 'Processing...';
      try {
        // Ensure user is authenticated
  try { const st = await UtiPayAPI.checkAuth(); if(!st.data || !st.data.authenticated){ location.href='../signin.php'; return; } } catch(e){ location.href='../signin.php'; return; }

        // Build utilities array and payload
        const utilities = items && items.length ? items : ['utility'];
        const currency = 'GHS'; // page uses GH₵ formatting
        const amount = subtotal; // send base amount; backend will compute fees
        const payment_method = 'bank';

        const sourceId = params.get('source');
        const resp = await UtiPayAPI.payUtilities({ utilities, currency, payment_method, amount, source_id: sourceId? Number(sourceId): undefined });
        const txId = resp.data && (resp.data.transaction_id);
        alert('Payment successful. Reference: ' + (txId || 'N/A'));
        window.location.href = '../transactions.php';
      } catch(err){
        console.error(err);
        alert(err.message || 'Payment failed. Please try again.');
      } finally {
        payBtn.disabled = false; payBtn.textContent = original;
      }
    });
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
