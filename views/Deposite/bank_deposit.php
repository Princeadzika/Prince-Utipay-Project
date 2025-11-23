<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bank Deposit - UtiPay</title>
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
    color: var(--text);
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

  .account-card {
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 14px 16px;
    margin-bottom: 12px;
    cursor: pointer;
    transition: all 0.2s;
    background: var(--panel-bg);
  }

  .account-card:hover {
    border-color: var(--accent);
    background-color: var(--soft);
  }

  .account-card input[type="radio"] {
    accent-color: var(--accent);
    margin-right: 12px;
    transform: scale(1.1);
    cursor: pointer;
  }

  .account-card label {
    display: flex;
    align-items: center;
    cursor: pointer;
  }

  .account-icon {
    font-size: 28px;
    margin-right: 12px;
  }

  .account-details {
    flex: 1;
  }

  .account-details .name {
    font-weight: 600;
    font-size: 15px;
    margin-bottom: 2px;
  }

  .account-details .meta {
    font-size: 12px;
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
      <strong>🏦 Bank Transfer</strong>
    </div>
    <div class="summary-row">
      <span>From Account</span>
      <strong id="summaryAccount">—</strong>
    </div>
    <div class="summary-row">
      <span>Amount</span>
      <strong id="summaryAmount">GH₵ 0.00</strong>
    </div>
    <div class="summary-row">
      <span>Fee</span>
      <strong id="summaryFee">GH₵ 0.00</strong>
    </div>
    <div class="summary-row total">
      <span>You will receive</span>
      <strong id="summaryTotal">GH₵ 0.00</strong>
    </div>

    <div class="info-box">
      ⏱ <strong>Processing time:</strong> 1-3 business days<br/>
      🏦 Funds will be transferred from your linked bank account.
    </div>
  </div>

  <!-- Main Content -->
  <div class="panel">
    <a href="methods.php" class="back-link">
      ← Back to Methods
    </a>

    <h2 class="section-title">Bank Deposit</h2>

    <form id="depositForm">
      <!-- Bank Account Selection -->
      <div class="form-group">
        <label class="label">Select Bank Account</label>
        <div id="accountList">
          <p style="color:var(--muted);font-size:14px;">No bank accounts linked. <a href="../Payments/linkacounts.php" style="color:var(--accent)">Link one now</a></p>
        </div>
      </div>

      <!-- Amount -->
      <div class="form-group">
        <label class="label" for="amount">Deposit Amount</label>
        <input 
          type="number" 
          id="amount" 
          class="input" 
          placeholder="0.00" 
          step="0.01" 
          min="1"
          required 
        />
        <p style="font-size:12px;color:var(--muted);margin-top:6px;">Minimum deposit: GH₵ 1.00</p>
      </div>

      <!-- Note (optional) -->
      <div class="form-group">
        <label class="label" for="note">Note (optional)</label>
        <input 
          type="text" 
          id="note" 
          class="input" 
          placeholder="e.g., Monthly funding" 
        />
      </div>

      <button type="submit" class="btn-submit" id="submitBtn" disabled>Confirm Deposit</button>
    </form>
  </div>
</div>

<script src="../assets/app-api.js"></script>
<script>
  // Session auth + optional live balance (placeholder UI summary already shows deposit specifics)
  async function ensureAuth(){
    try {
      const st = await UtiPayAPI.checkAuth();
  if(!st.data || !st.data.authenticated){ window.location.href='../login.html'; }
  } catch(e){ window.location.href='../login.html'; }
  }
  ensureAuth();

  let selectedAccount = null;

  // Load linked accounts
  async function loadAccounts() {
    const list = document.getElementById('accountList');
    list.innerHTML='';
    try {
      const resp = await UtiPayAPI.listSources('bank');
      const accounts = Array.isArray(resp.data)? resp.data : [];
      if(!accounts.length){
        list.innerHTML = '<p style="color:var(--muted);font-size:14px;">No bank accounts linked. <a href="../Payments/linkacounts.php" style="color:var(--accent)">Link one now</a></p>';
        return;
      }
      accounts.forEach((acc, idx) => {
        const card = document.createElement('div');
        card.className = 'account-card';
        card.onclick = () => selectAccount(idx, acc);
        const last4 = String(acc.account_number || '').slice(-4) || '••••';
        const bankName = acc.bank_name || 'Bank';
        card.innerHTML = `
          <label>
            <input type="radio" name="account" value="${idx}" />
            <span class="account-icon">🏦</span>
            <span class="account-details">
              <div class="name">${bankName}</div>
              <div class="meta">••••${last4}</div>
            </span>
          </label>
        `;
        list.appendChild(card);
      });
    } catch(err){
      list.innerHTML = '<p style="color:var(--accent);font-size:14px;">Failed to load accounts</p>';
      console.error(err);
    }
  }

  function selectAccount(idx, acc) {
    selectedAccount = acc;
    document.querySelector(`input[value="${idx}"]`).checked = true;
    updateSummary();
    checkFormValidity();
  }

  // Update summary
  function updateSummary() {
    const amountInput = document.getElementById('amount');
    const amount = parseFloat(amountInput.value) || 0;
    const fee = 0; // No fee for deposits
    const total = amount - fee;

    console.log('Updating summary - Amount:', amount, 'Fee:', fee, 'Total:', total);

    document.getElementById('summaryAccount').textContent = selectedAccount ? 
      (selectedAccount.bank || selectedAccount.bankName || 'Bank') : '—';
    document.getElementById('summaryAmount').textContent = `GH₵ ${amount.toFixed(2)}`;
    document.getElementById('summaryFee').textContent = `GH₵ ${fee.toFixed(2)}`;
    document.getElementById('summaryTotal').textContent = `GH₵ ${total.toFixed(2)}`;
  }

  // Validate form
  function checkFormValidity() {
    const amount = parseFloat(document.getElementById('amount').value) || 0;
    const valid = selectedAccount && amount >= 1;
    document.getElementById('submitBtn').disabled = !valid;
  }

  // Form submission
  document.getElementById('depositForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const amount = parseFloat(document.getElementById('amount').value);
    const note = document.getElementById('note').value.trim();
    if (!selectedAccount || amount < 1) { alert('Please check your deposit details'); return; }
    const btn = document.getElementById('submitBtn'); const orig = btn.textContent; btn.disabled=true; btn.textContent='Submitting...';
    try {
      const payload = { amount, currency:'GHS', source_type:'bank', source_id: selectedAccount.id, note, fee_waived:true };
      const resp = await UtiPayAPI.makeDeposit(payload);
      const txId = resp.data && resp.data.transaction_id;
      alert(`✓ Deposit submitted!\nReference: ${txId || 'N/A'}\nAmount: GH₵ ${amount.toFixed(2)}\nProcessing: 1-3 business days`);
      window.location.href='../transactions.php';
    } catch(err){ console.error(err); alert(err.message || 'Deposit failed'); }
    finally { btn.disabled=false; btn.textContent=orig; }
  });

  // Event listeners
  document.getElementById('amount').addEventListener('input', () => {
    updateSummary();
    checkFormValidity();
  });

  // Initialize accounts + summary once auth passes
  loadAccounts();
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