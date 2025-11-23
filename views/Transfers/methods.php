<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Select Transfer Method - UtiPay</title>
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
    color: var(--text);
  }
  .summary-row:first-of-type { border-top: 0; padding-top: 0; }
  .summary-row.total {
    padding-top: 16px;
    margin-top: 16px;
    border-top: 2px solid var(--border);
    font-size: 16px;
    font-weight: 600;
  }

  .transfer-info {
    margin: 20px 0;
    padding: 16px;
    background: var(--soft);
    border-radius: 8px;
    border: 1px solid var(--border);
  }
  .transfer-info-item {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    font-size: 13px;
  }
  .transfer-info-item .label {
    color: var(--muted);
    font-weight: 500;
  }
  .transfer-info-item .value {
    font-weight: 600;
    color: var(--text);
  }

  h2.section-title {
    font-size: 18px;
    margin: 0 0 16px 0;
    color: var(--text);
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
    color: #555;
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
      <h3>Transfer Summary</h3>
      <div class="price" id="totalDisplay">GH₵ 0.00</div>

      <div class="transfer-info" id="transferInfo" style="display:none;">
        <div class="transfer-info-item">
          <span class="label">From</span>
          <span class="value" id="fromSource">Your linked source</span>
        </div>
        <div class="transfer-info-item">
          <span class="label">To</span>
          <span class="value" id="toDestination">Selected method</span>
        </div>
      </div>

      <div class="summary-row">
        <div>Amount</div>
        <div id="subtotalDisplay">GH₵ 0.00</div>
      </div>

      <div class="summary-row">
        <div>Transfer Fee</div>
        <div id="feeDisplay">GH₵ 0.00</div>
      </div>

      <div class="summary-row">
        <div>Exchange Fee</div>
        <div id="fxDisplay">GH₵ 0.00</div>
      </div>

      <div class="summary-row total">
        <div>Total to Pay</div>
        <div id="grandTotalDisplay">GH₵ 0.00</div>
      </div>
    </div>

    <!-- right transfer method panel -->
    <div class="panel payment">
      <a href="../index.php" class="back-link" style="display:inline-block; margin-bottom:16px; color:var(--muted); font-size:13px; text-decoration:none;">
      ← Back to Dashboard
      </a>
      <h2 class="section-title">Choose your transfer destination</h2>

      <div class="container">
        <label class="label bold">Where would you like to send money?</label>

        <div class="payment-option">
          <label for="bank_card">
            <span class="icon">🏦</span>
            <div>
              <span>Bank or Card Transfer</span>
              <span class="desc">Send to bank accounts or card payouts worldwide</span>
            </div>
            <input type="radio" name="transfer" id="bank_card" value="bank_card">
          </label>
        </div>

        <div class="payment-option">
          <label for="mobile">
            <span class="icon">📱</span>
            <div>
              <span>Mobile Money Transfer</span>
              <span class="desc">Send to MTN, Vodafone, AirtelTigo, Telecel & more</span>
            </div>
            <input type="radio" name="transfer" id="mobile" value="mobile">
          </label>
        </div>

        <div class="payment-option">
          <label for="crypto">
            <span class="icon">₿</span>
            <div>
              <span>Crypto & Broker Platforms</span>
              <span class="desc">Send to wallets or broker accounts (Binance, Exness, etc)</span>
            </div>
            <input type="radio" name="transfer" id="crypto" value="crypto">
          </label>
        </div>

        <button class="subscribe-btn" onclick="proceed()">Continue to Transfer</button>

        <div class="footer">
          You'll enter recipient details on the next screen.<br>
          By continuing, you agree to our <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.
        </div>
      </div>
    </div>

  </div>

  <script>
    // Parse URL params for calculation (if passed from another page)
    const params = new URLSearchParams(window.location.search);
    const amount = parseFloat(params.get('amount')) || 0;
    const currency = params.get('currency') || 'GHS';
    const source = params.get('source') || '';
    const feeRate = parseFloat(params.get('fee')) || 0.015; // default 1.5%

    const subtotal = amount;
    const fee = subtotal * feeRate;
    const fx = 0; // will be calculated on next page based on destination
    const grandTotal = subtotal + fee + fx;

    function formatCurrency(amt, cur) {
      const symbols = { GHS:'GH₵', USD:'$', EUR:'€', GBP:'£', NGN:'₦' };
      return (symbols[cur] || cur) + ' ' + amt.toFixed(2);
    }

    document.getElementById('totalDisplay').textContent = formatCurrency(grandTotal, currency);
    document.getElementById('subtotalDisplay').textContent = formatCurrency(subtotal, currency);
    document.getElementById('feeDisplay').textContent = formatCurrency(fee, currency);
    document.getElementById('fxDisplay').textContent = formatCurrency(fx, currency);
    document.getElementById('grandTotalDisplay').textContent = formatCurrency(grandTotal, currency);

    if (source) {
      document.getElementById('transferInfo').style.display = 'block';
      document.getElementById('fromSource').textContent = decodeURIComponent(source);
    }

    function proceed() {
      const selected = document.querySelector('input[name="transfer"]:checked');
      if (!selected) {
        alert("Please select a transfer destination.");
        return;
      }

      // Preserve query params
      const qs = window.location.search;
      if (selected.value === "bank_card") {
        window.location.href = "bank_card.php" + qs;
      } else if (selected.value === "mobile") {
        window.location.href = "transfer_mobile.php" + qs;
      } else if (selected.value === "crypto") {
        window.location.href = "cripto_wallet.php" + qs;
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
