<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Select Deposit Method - UtiPay</title>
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
    margin: 0 0 8px 0;
    font-size: 18px;
    font-weight: 700;
  }
  .balance-info {
    margin: 20px 0;
    padding: 16px;
    background: var(--soft);
    border-radius: 8px;
    border: 1px solid var(--border);
  }
  .balance-row {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    font-size: 13px;
  }
  .balance-row .label {
    color: var(--muted);
    font-weight: 500;
  }
  .balance-row .value {
    font-weight: 600;
    color: var(--text);
  }
  .balance-row.main {
    font-size: 32px;
    padding: 12px 0;
  }
  .balance-row.main .value {
    color: var(--accent);
  }

  h2.section-title {
    font-size: 18px;
    margin: 0 0 16px 0;
  }

  .label {
    display: block;
    margin-bottom: 8px;
    font-size: 13px;
    color: var(--muted);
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
    background-color: var(--soft);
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
    font-size: 32px;
    margin-right: 14px;
  }

  .payment-option .text {
    flex: 1;
  }

  .payment-option .text .name {
    font-weight: 600;
    display: block;
    margin-bottom: 2px;
  }

  .payment-option .text .desc {
    font-size: 12px;
    color: var(--muted);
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
    margin-top: 18px;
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
    <h3>Add Funds</h3>
    <div class="balance-info">
      <div class="balance-row main">
        <span class="label">Current Balance</span>
        <span class="value" id="currentBalance">GH₵ 0.00</span>
      </div>
      <div class="balance-row">
        <span class="label">Available</span>
        <span class="value" id="availableBalance">GH₵ 0.00</span>
      </div>
      <div class="balance-row">
        <span class="label">Pending</span>
        <span class="value" id="pendingBalance">GH₵ 0.00</span>
      </div>
    </div>
    
    <div style="margin-top:24px;padding-top:20px;border-top:1px solid var(--border);">
      <p style="font-size:13px;color:var(--muted);line-height:1.6;">
        💡 <strong>Tip:</strong> Deposits are typically processed instantly for mobile money and cards. Bank transfers may take 1-3 business days.
      </p>
    </div>
  </div>

  <!-- Main Content -->
  <div class="panel">
    <a href="../index.php" class="back-link">
      ← Back to Dashboard
    </a>

    <h2 class="section-title">Select Deposit Method</h2>
    <p class="label">Choose how you'd like to add funds to your account</p>

    <form id="depositForm">
      <!-- Bank Transfer -->
      <div class="payment-option" onclick="selectMethod('bank')">
        <label>
          <input type="radio" name="method" value="bank" required />
          <span class="icon">🏦</span>
          <span class="text">
            <span class="name">Bank Deposite</span>
            <span class="desc">Transfer from your linked bank account</span>
          </span>
        </label>
      </div>

      <!-- Card -->
      <div class="payment-option" onclick="selectMethod('card')">
        <label>
          <input type="radio" name="method" value="card" />
          <span class="icon">💳</span>
          <span class="text">
            <span class="name">Card Deposit</span>
            <span class="desc">Use your debit or credit card</span>
          </span>
        </label>
      </div>

      <!-- Mobile Money -->
      <div class="payment-option" onclick="selectMethod('mobile')">
        <label>
          <input type="radio" name="method" value="mobile" />
          <span class="icon">📱</span>
          <span class="text">
            <span class="name">Deposite from Mobile Money</span>
            <span class="desc">MTN, Vodafone, AirtelTigo</span>
          </span>
        </label>
      </div>

      <!-- Crypto -->
      <div class="payment-option" onclick="selectMethod('crypto')">
        <label>
          <input type="radio" name="method" value="crypto" />
          <span class="icon">₿</span>
          <span class="text">
            <span class="name">Fund by Cryptocurrency</span>
            <span class="desc">Bitcoin, Ethereum, USDT</span>
          </span>
        </label>
      </div>

      <button type="submit" class="btn-submit" id="submitBtn" disabled>Continue to Deposit</button>
    </form>
  </div>
</div>

<script>
  // Session-based auth + live balance (replaces old localStorage simulation)
  let currentUser = null;
  const noCache = (url) => url + (url.includes('?')?'&':'?') + '_=' + Date.now();

  const CUR = { GHS:'GH₵', USD:'$', EUR:'€', GBP:'£' };
  const toNum = v => { const n = Number(v); return isFinite(n)? n:0; };
  // Toggle whether to show real balances on the deposit methods page.
  // Set to false to always display 0.00 as requested.
  const SHOW_DEPOSIT_BALANCE = false;

  async function hydrateBalance(){
    try {
      // Fetch aggregated stats + recent list to derive pending volume
      const [statsRes, listRes] = await Promise.all([
        fetch(noCache('../../src/api/transactions.php?action=stats'), { credentials:'include', cache:'no-store' }).then(r=>r.ok?r.json():null).catch(()=>null),
        fetch(noCache('../../src/api/transactions.php?action=list&page=1&per_page=15'), { credentials:'include', cache:'no-store' }).then(r=>r.ok?r.json():null).catch(()=>null)
      ]);

      let currency = 'GHS';
      let totalCompletedVolume = 0; // Sum of completed transactions from stats
      if(statsRes && statsRes.success && Array.isArray(statsRes.data)){
        statsRes.data.forEach(row => {
          if(row.currency) currency = row.currency;
          totalCompletedVolume += toNum(row.total_volume);
        });
      }

      // Derive pending by summing list where status = pending
      let pendingVolume = 0;
      if(listRes && Array.isArray(listRes.data)){
        listRes.data.forEach(t => {
          if(String(t.status).toLowerCase()==='pending'){
            pendingVolume += Math.abs(toNum(t.total_amount ?? t.amount));
          }
        });
      }

      const available = totalCompletedVolume; // Completed funds available
      const overall = available + pendingVolume;

      document.getElementById('currentBalance').textContent = `${CUR[currency]||''} ${overall.toFixed(2)}`;
      document.getElementById('availableBalance').textContent = `${CUR[currency]||''} ${available.toFixed(2)}`;
      document.getElementById('pendingBalance').textContent = `${CUR[currency]||''} ${pendingVolume.toFixed(2)}`;
    } catch(e){
      // Silent fail; keep defaults
      console.warn('Balance hydration failed', e);
    }
  }

  async function ensureAuth(){
    try {
      const resp = await fetch(noCache('../../src/api/auth.php?action=check'), { credentials:'include', cache:'no-store' });
      const data = await resp.json().catch(()=>null);
      if(!data || !data.data || !data.data.authenticated){
  window.location.href = '../login.html';
        return;
      }
      currentUser = data.data.user || null;
      if (SHOW_DEPOSIT_BALANCE) {
        await hydrateBalance();
      } else {
        const currency = 'GHS';
        document.getElementById('currentBalance').textContent = `${CUR[currency]||''} 0.00`;
        document.getElementById('availableBalance').textContent = `${CUR[currency]||''} 0.00`;
        document.getElementById('pendingBalance').textContent = `${CUR[currency]||''} 0.00`;
      }
    } catch(err){
  window.location.href = '../login.html';
    }
  }

  ensureAuth();

  // Method selection
  let selectedMethod = null;

  function selectMethod(method) {
    selectedMethod = method;
    document.querySelector(`input[value="${method}"]`).checked = true;
    document.getElementById('submitBtn').disabled = false;
  }

  // Form submission
  document.getElementById('depositForm').addEventListener('submit', (e) => {
    e.preventDefault();
    
    console.log('Form submitted, selected method:', selectedMethod);
    
    if (!selectedMethod) {
      alert('Please select a deposit method');
      return;
    }

    // Redirect to specific method page
    const methodPages = {
      bank: 'bank_deposit.php',
      card: 'card_deposit.php',
      mobile: 'mobile_deposit.php',
      crypto: 'cripto_walletD.php'
    };

    const targetPage = methodPages[selectedMethod];
    console.log('Redirecting to:', targetPage);
    
    if (targetPage) {
      window.location.href = targetPage;
    } else {
      alert('Invalid method selected');
    }
  });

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
