<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Crypto Deposit - UtiPay</title>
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
  
  * { margin: 0; padding: 0; box-sizing: border-box; }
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
    font-size: 18px;
    font-weight: 700;
    color: var(--accent);
  }

  h2.section-title {
    font-size: 18px;
    margin: 0 0 16px 0;
  }

  .form-group {
    margin-bottom: 20px;
  }

  .label {
    display: block;
    margin-bottom: 8px;
    font-size: 13px;
    font-weight: 600;
    color: var(--muted);
  }

  .input {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid var(--border);
    border-radius: 8px;
    font-size: 15px;
    font-family: inherit;
    transition: border-color 0.2s;
    background: var(--panel-bg);
    color: var(--text);
  }

  .input:focus {
    outline: none;
    border-color: var(--accent);
  }

  select.input {
    cursor: pointer;
    appearance: none;
    background: url('data:image/svg+xml;charset=UTF-8,<svg xmlns="http://www.w3.org/2000/svg" width="12" height="8"><path d="M1 1l5 5 5-5" stroke="%23666" stroke-width="2" fill="none"/></svg>') no-repeat right 14px center;
    background-color: var(--panel-bg);
    padding-right: 40px;
  }

  .btn-submit {
    width: 100%;
    padding: 14px;
    background-color: var(--accent);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
    margin-top: 10px;
  }

  .btn-submit:hover:not(:disabled) {
    background-color: var(--accent-hover);
  }

  .btn-submit:disabled {
    opacity: 0.5;
    cursor: not-allowed;
  }

  .back-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--muted);
    font-size: 14px;
    margin-bottom: 20px;
    text-decoration: none;
  }
  .back-link:hover {
    color: var(--accent);
  }

  .info-box {
    background: var(--soft);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 14px;
    font-size: 13px;
    color: var(--muted);
    line-height: 1.6;
    margin-top: 16px;
  }

  .warning-box {
    background: var(--soft);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 14px;
    font-size: 13px;
    color: var(--text);
    line-height: 1.6;
    margin-bottom: 20px;
  }

  .address-box {
    background: var(--soft);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 16px;
    margin-top: 12px;
    position: relative;
  }

  .address-box .address {
    font-family: monospace;
    font-size: 14px;
    word-break: break-all;
    color: var(--text);
    margin-bottom: 12px;
  }

  .address-box .copy-btn {
    padding: 8px 16px;
    background: var(--accent);
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
  }

  .address-box .copy-btn:hover {
    background: var(--accent-hover);
  }

  .qr-placeholder {
    width: 200px;
    height: 200px;
    margin: 16px auto;
    background: var(--soft);
    border: 2px dashed var(--border);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 64px;
    color: var(--muted);
  }

  @media (max-width: 900px) {
    .checkout-container {
      grid-template-columns: 1fr;
      gap: 24px;
      padding: 20px;
    }
    .summary { position: static; }
  }
</style>
</head>
<body>

<div class="checkout-container">
  <!-- Sidebar Summary -->
  <div class="summary panel">
    <h3>Deposit Details</h3>
    <div class="summary-row">
      <span>Method</span>
      <strong>₿ Cryptocurrency</strong>
    </div>
    <div class="summary-row">
      <span>Currency</span>
      <strong id="summaryCurrency">—</strong>
    </div>
    <div class="summary-row">
      <span>Network</span>
      <strong id="summaryNetwork">—</strong>
    </div>
    <div class="summary-row">
      <span>Expected Amount</span>
      <strong id="summaryAmount">GH₵ 0.00</strong>
    </div>
    <div class="summary-row">
      <span>Status</span>
      <strong id="summaryStatus">Waiting for payment</strong>
    </div>

    <div class="info-box">
      ⏱ <strong>Processing time:</strong> 10-60 minutes<br/>
      ⛓ Send crypto to the address below. Funds will be credited after 3 confirmations.
    </div>
  </div>

  <!-- Main Content -->
  <div class="panel">
    <a href="methods.php" class="back-link">
      ← Back to Methods
    </a>

    <h2 class="section-title">Cryptocurrency Deposit</h2>

    <div class="warning-box">
      ⚠️ <strong>Important:</strong> Only send the selected cryptocurrency on the chosen network to this address. Sending other coins or wrong network may result in permanent loss of funds.
    </div>

    <form id="depositForm">
      <!-- Currency Selection -->
      <div class="form-group">
        <label class="label" for="currency">Select Cryptocurrency</label>
        <select id="currency" class="input" required>
          <option value="">Choose currency...</option>
          <option value="BTC">Bitcoin (BTC)</option>
          <option value="ETH">Ethereum (ETH)</option>
          <option value="USDT">Tether (USDT)</option>
          <option value="USDC">USD Coin (USDC)</option>
          <option value="BNB">Binance Coin (BNB)</option>
        </select>
      </div>

      <!-- Network Selection -->
      <div class="form-group">
        <label class="label" for="network">Select Network</label>
        <select id="network" class="input" required>
          <option value="">Choose network...</option>
          <option value="BTC" data-for="BTC">Bitcoin Network</option>
          <option value="ETH" data-for="ETH">Ethereum (ERC-20)</option>
          <option value="BSC" data-for="ETH,USDT,USDC,BNB">Binance Smart Chain (BEP-20)</option>
          <option value="POLYGON" data-for="ETH,USDT,USDC">Polygon (MATIC)</option>
          <option value="TRC20" data-for="USDT">Tron (TRC-20)</option>
        </select>
      </div>

      <!-- Amount -->
      <div class="form-group">
        <label class="label" for="amount">Expected Deposit Amount (GH₵)</label>
        <input 
          type="number" 
          id="amount" 
          class="input" 
          placeholder="0.00" 
          step="0.01" 
          min="10"
          required 
        />
        <p style="font-size:12px;color:var(--muted);margin-top:6px;">Minimum deposit: GH₵ 10.00</p>
      </div>

      <button type="button" class="btn-submit" id="generateBtn" disabled>Generate Deposit Address</button>
    </form>

    <!-- Deposit Address Section (hidden initially) -->
    <div id="addressSection" style="display:none;margin-top:24px;">
      <h3 style="font-size:16px;margin-bottom:12px;">Send <span id="currencyLabel"></span> to this address:</h3>
      
      <div class="qr-placeholder">📷</div>
      
      <div class="address-box">
        <div class="address" id="depositAddress">—</div>
        <button type="button" class="copy-btn" onclick="copyAddress()">📋 Copy Address</button>
      </div>

      <button type="button" class="btn-submit" onclick="confirmDeposit()" style="margin-top:20px;">I've Sent the Crypto</button>
    </div>
  </div>
</div>

<script src="../assets/app-api.js"></script>
<script>
  // Session auth
  async function ensureAuth(){
    try {
      const st = await UtiPayAPI.checkAuth();
  if(!st.data || !st.data.authenticated){ window.location.href='../login.html'; }
  } catch(e){ window.location.href='../login.html'; }
  }
  ensureAuth();

  let generatedAddress = null;
  let depositData = {};

  // Update summary
  function updateSummary() {
    const currency = document.getElementById('currency').value;
    const network = document.getElementById('network').value;
    const amount = parseFloat(document.getElementById('amount').value) || 0;

    document.getElementById('summaryCurrency').textContent = currency || '—';
    document.getElementById('summaryNetwork').textContent = network || '—';
    document.getElementById('summaryAmount').textContent = `GH₵ ${amount.toFixed(2)}`;
  }

  // Dynamic network filtering
  document.getElementById('currency').addEventListener('change', (e) => {
    const selected = e.target.value;
    const networkSelect = document.getElementById('network');
    const options = networkSelect.querySelectorAll('option[data-for]');
    
    options.forEach(opt => {
      const supports = opt.getAttribute('data-for').split(',');
      opt.style.display = supports.includes(selected) ? 'block' : 'none';
    });
    
    networkSelect.value = '';
    updateSummary();
    checkFormValidity();
  });

  // Validate form
  function checkFormValidity() {
    const currency = document.getElementById('currency').value;
    const network = document.getElementById('network').value;
    const amount = parseFloat(document.getElementById('amount').value) || 0;
    const valid = currency && network && amount >= 10;
    document.getElementById('generateBtn').disabled = !valid;
  }

  // Generate deposit address (mock)
  document.getElementById('generateBtn').addEventListener('click', () => {
    const currency = document.getElementById('currency').value;
    const network = document.getElementById('network').value;
    const amount = parseFloat(document.getElementById('amount').value);

    if (!currency || !network || amount < 10) {
      alert('Please complete all fields');
      return;
    }

    // Generate mock address (in production, this would be an API call)
    const mockAddresses = {
      BTC: '1A1zP1eP5QGefi2DMPTfTL5SLmv7DivfNa',
      ETH: '0x742d35Cc6634C0532925a3b844Bc9e7595f0bEb',
      BSC: '0x8894E0a0c962CB723c1976a4421c95949bE2D4E3',
      POLYGON: '0xd8dA6BF26964aF9D7eEd9e03E53415D37aA96045',
      TRC20: 'TYASr5UV6HEcXatwdFQfmLVUqQQQMUxHLS'
    };

    generatedAddress = mockAddresses[network] || 'MOCK_ADDRESS_' + Date.now();
    depositData = { currency, network, amount };

    document.getElementById('depositAddress').textContent = generatedAddress;
    document.getElementById('currencyLabel').textContent = currency;
    document.getElementById('addressSection').style.display = 'block';
    document.getElementById('summaryStatus').textContent = 'Awaiting payment';

    // Scroll to address section
    document.getElementById('addressSection').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  });

  // Copy address
  function copyAddress() {
    if (!generatedAddress) return;
    navigator.clipboard.writeText(generatedAddress).then(() => {
      alert('✓ Address copied to clipboard!');
    }).catch(() => {
      // Fallback for older browsers
      const input = document.createElement('input');
      input.value = generatedAddress;
      document.body.appendChild(input);
      input.select();
      document.execCommand('copy');
      document.body.removeChild(input);
      alert('✓ Address copied!');
    });
  }

  // Confirm deposit
  async function confirmDeposit() {
    if (!generatedAddress || !depositData.amount) { alert('Please generate a deposit address first'); return; }
    const btns = document.querySelectorAll('.btn-submit'); btns.forEach(b=>b.disabled=true);
    try {
      const payload = { amount: depositData.amount, currency:'GHS', source_type:'crypto', note:`Crypto ${depositData.currency} via ${depositData.network}`, fee_waived:true };
      const resp = await UtiPayAPI.makeDeposit(payload);
      const txId = resp.data && resp.data.transaction_id;
      alert(`✓ Deposit recorded!\nReference: ${txId || 'N/A'}\nAmount (GH₵): ${depositData.amount.toFixed(2)}\nCurrency: ${depositData.currency}\nNetwork: ${depositData.network}\nAwaiting blockchain confirmations.`);
      window.location.href='../transactions.php';
    } catch(err){ console.error(err); alert(err.message||'Crypto deposit failed'); }
    finally { btns.forEach(b=>b.disabled=false); }
  }

  // Event listeners
  document.getElementById('network').addEventListener('change', () => {
    updateSummary();
    checkFormValidity();
  });
  document.getElementById('amount').addEventListener('input', () => {
    updateSummary();
    checkFormValidity();
  });

  // Initialize
  updateSummary();
  
  // Apply saved theme
  (function() {
    const theme = localStorage.getItem('utipay_theme') || 'light';
    if (theme === 'dark') {
      document.body.classList.add('dark-theme');
    }
  })();
</script>

</body>
</html>