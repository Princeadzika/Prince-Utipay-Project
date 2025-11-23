<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>UtiPay - Utility Payments</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    :root {
      --primary: #222;
      --accent: #E50914;
      --accent-hover: #b8070f;
      --border: #e6e6e6;
      --text: #222;
      --text-light: #6b6b6b;
      --bg: #fff;
      --card-bg: #ffffff;
      --panel-shadow: rgba(0,0,0,0.04);
      --soft: #f9fafb;
    }
    
    /* Dark theme support */
    body.dark-theme {
      --primary: #eee;
      --border: #333;
      --text: #eee;
      --text-light: #9aa0a6;
      --bg: #0b0b0b;
      --card-bg: #1a1a1a;
      --panel-shadow: rgba(0,0,0,0.3);
      --soft: #222;
    }
    
    * { box-sizing: border-box; }
    body {
      font-family: 'Inter', system-ui, sans-serif;
      background: var(--bg);
      color: var(--text);
      line-height: 1.5;
      padding: 40px 20px;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }

    .container {
      max-width: 1100px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 420px 1fr;
      gap: 40px;
      align-items: start;
    }

    /* Left Summary Panel */
    .summary-panel {
      background: var(--card-bg);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 24px;
      position: sticky;
      top: 20px;
      box-shadow: 0 1px 3px var(--panel-shadow);
    }

    .summary-header {
      margin-bottom: 24px;
    }

    .summary-header h2 {
      font-size: 18px;
      color: var(--text);
      font-weight: 700;
      margin-bottom: 12px;
    }

    .summary-price {
      font-size: 40px;
      font-weight: 700;
      letter-spacing: -0.5px;
      color: var(--primary);
      line-height: 1.2;
      margin: 6px 0 14px 0;
    }

    .summary-price .period {
      font-size: 16px;
      font-weight: 400;
      color: var(--text-light);
    }

    .summary-subtitle {
      font-size: 13px;
      color: var(--text-light);
      margin-top: 4px;
    }

    .utility-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 10px 0;
      border-bottom: 1px solid var(--border);
    }

    .utility-item:first-of-type {
      padding-top: 12px;
      margin-top: 12px;
      border-top: 1px solid var(--border);
    }

    .utility-item:last-child {
      border-bottom: none;
    }

    .utility-details {
      flex: 1;
    }

    .utility-details h4 {
      font-size: 14px;
      font-weight: 600;
      color: var(--primary);
      margin-bottom: 2px;
    }

    .utility-details p {
      font-size: 12px;
      color: var(--text-light);
    }

    .utility-amount {
      font-size: 14px;
      font-weight: 600;
      color: var(--primary);
    }

    .summary-rows {
      margin-top: 16px;
      padding-top: 16px;
      border-top: 1px solid var(--border);
    }

    .summary-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 0;
      font-size: 14px;
      color: var(--text);
    }
    
    .summary-row:first-of-type {
      padding-top: 0;
    }

    .summary-row.total {
      padding-top: 16px;
      margin-top: 16px;
      border-top: 1px solid var(--border);
      font-size: 16px;
      font-weight: 600;
      color: var(--text);
    }

    .promo-section {
      margin-top: 16px;
    }

    .promo-button {
      width: 100%;
      padding: 12px;
      background: var(--soft);
      border: 1px solid var(--border);
      border-radius: 6px;
      color: var(--text);
      font-size: 14px;
      font-weight: 500;
      cursor: pointer;
      transition: background 0.2s;
    }

    .promo-button:hover {
      background: var(--border);
    }

    /* Right Payment Panel */
    .payment-panel {
      background: var(--card-bg);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 24px;
      box-shadow: 0 1px 3px var(--panel-shadow);
    }

    .payment-header h1 {
      font-size: 18px;
      font-weight: 600;
      color: var(--text);
      margin-bottom: 20px;
    }

    .form-section {
      margin-bottom: 28px;
    }

    .section-title {
      font-size: 14px;
      font-weight: 600;
      color: var(--text);
      margin-bottom: 12px;
    }

    .label {
      display: block;
      font-size: 13px;
      font-weight: 500;
      color: var(--text);
      margin-bottom: 8px;
    }

    .utility-selector {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
      gap: 12px;
      margin-bottom: 20px;
    }

    .utility-option {
      position: relative;
      border: 2px solid var(--border);
      border-radius: 8px;
      padding: 16px;
      cursor: pointer;
      transition: all 0.2s;
      background: var(--card-bg);
    }

    .utility-option:hover {
      border-color: var(--text-light);
      box-shadow: 0 2px 4px rgba(0,0,0,0.04);
    }

    .utility-option input[type="checkbox"] {
      position: absolute;
      opacity: 0;
    }

    /* Highlight selected option using :has for modern browsers */
    .utility-option:has(input[type="checkbox"]:checked) {
      border-color: var(--accent);
      box-shadow: 0 2px 6px rgba(211, 47, 47, 0.08);
      background: #fff7f7;
    }
    
    body.dark-theme .utility-option:has(input[type="checkbox"]:checked) {
      background: rgba(229, 9, 20, 0.15);
    }

    .utility-option input[type="checkbox"]:checked ~ .option-content::after {
      content: '✓';
      position: absolute;
      top: -8px;
      right: -8px;
      width: 24px;
      height: 24px;
      background: var(--accent);
      color: white;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 13px;
      font-weight: bold;
    }

    .option-content {
      position: relative;
      text-align: center;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }

    .option-label {
      font-size: 14px;
      font-weight: 600;
      color: var(--text);
    }

    .utility-inputs {
      display: none;
      margin-top: 16px;
      padding: 16px;
      background: var(--soft);
      border-radius: 6px;
      animation: slideDown 0.3s ease;
    }

    .utility-inputs.active {
      display: block;
    }

    @keyframes slideDown {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .input-group {
      margin-bottom: 16px;
    }

    .input-group:last-child {
      margin-bottom: 0;
    }

    input[type="text"],
    input[type="number"],
    input[type="email"],
    select {
      width: 100%;
      padding: 12px;
      border: 1px solid var(--border);
      border-radius: 6px;
      font-size: 14px;
      font-family: inherit;
      color: var(--text);
      transition: all 0.2s;
      background: var(--card-bg);
    }

    input:focus,
    select:focus {
      outline: none;
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(211, 47, 47, 0.1);
    }
    
    /* Ensure select options have proper background in dark mode */
    body.dark-theme select option {
      background: #1a1a1a;
      color: #eee;
    }

    .grouped-inputs {
      border: 1px solid var(--border);
      border-radius: 6px;
      overflow: hidden;
      background: var(--card-bg);
    }

    .grouped-inputs input {
      border: none;
      border-radius: 0;
      margin: 0;
    }

    .grouped-inputs input:focus {
      box-shadow: none;
      border-color: transparent;
      position: relative;
      z-index: 1;
    }

    .grouped-inputs input:not(:last-child) {
      border-bottom: 1px solid var(--border);
    }

    .input-row {
      display: flex;
      gap: 12px;
    }

    .input-row input {
      flex: 1;
    }

    .checkbox-wrapper {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      margin: 16px 0;
    }

    .checkbox-wrapper input[type="checkbox"] {
      width: 18px;
      height: 18px;
      margin-top: 2px;
      cursor: pointer;
      accent-color: var(--accent);
    }

    .checkbox-wrapper label {
      font-size: 13px;
      color: var(--text);
      cursor: pointer;
      line-height: 1.4;
    }

    .submit-button {
      width: 100%;
      padding: 14px;
      background: var(--accent);
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s;
      margin-top: 24px;
    }

    .submit-button:hover {
      background: var(--accent-hover);
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(211, 47, 47, 0.2);
    }

    .submit-button:active {
      transform: translateY(0);
    }

    .submit-button:disabled {
      background: var(--border);
      cursor: not-allowed;
      transform: none;
      box-shadow: none;
    }

    .info-note {
      font-size: 12px;
      color: var(--text-light);
      margin-top: 16px;
      line-height: 1.6;
    }

    .info-note a {
      color: var(--accent);
      text-decoration: none;
    }

    .info-note a:hover {
      text-decoration: underline;
    }

    /* Responsive - Tablet */
    @media (max-width: 1024px) {
      .container {
        grid-template-columns: 1fr;
        gap: 24px;
      }

      .summary-panel {
        position: static;
        order: 2;
      }
    }

    /* Responsive - Mobile */
    @media (max-width: 768px) {
      body {
        padding: 20px 16px;
      }

      .summary-panel h2 {
        font-size: 18px;
      }

      .summary-price {
        font-size: 36px;
      }

      .utility-selector {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
      }

      .option {
        padding: 16px 12px;
      }

      .input-section {
        padding: 20px 16px;
      }
    }

    @media (max-width: 480px) {
      body {
        padding: 16px 12px;
      }

      .utility-selector {
        grid-template-columns: 1fr;
      }

      .summary-price {
        font-size: 32px;
      }

      .btn {
        width: 100%;
        justify-content: center;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Left Summary Panel -->
    <div class="summary-panel">
      <div class="summary-header">
        <h2>Utility Payment</h2>
        <div class="summary-price">
          GHS <span id="totalAmount">0.00</span>
        </div>
        <p class="summary-subtitle">Total amount due</p>
      </div>

      <div id="selectedUtilitiesList"></div>

      <div class="summary-rows" id="summaryRows" style="display: none;">
        <div class="summary-row">
          <span>Subtotal</span>
          <span id="subtotalAmount">GHS 0.00</span>
        </div>
        <div class="summary-row">
          <span>Processing Fee</span>
          <span id="feeAmount">GHS 0.00</span>
        </div>
        <div class="summary-row total">
          <span>Total due</span>
          <span id="totalDue">GHS 0.00</span>
        </div>
      </div>

      <div class="promo-section">
        <button class="promo-button" type="button">Add promotion code</button>
      </div>
    </div>

    <!-- Right Payment Panel -->
    <div class="payment-panel">
      <a href="../index.php" class="back-link" style="display:inline-block; margin-bottom:16px; color:var(--muted); font-size:13px; text-decoration:none;">
      ← Back to Dashboard
      </a>
      <div class="payment-header">
        <h1>Pay Utilities</h1>
      </div>

      <form id="utilityPaymentForm">
        <!-- Select Utilities -->
        <div class="form-section">
          <div class="section-title">Select Utilities</div>
          <div class="utility-selector">
            <!-- Electricity -->
            <label class="utility-option">
              <input type="checkbox" name="utility" value="electricity" data-name="Electricity">
              <div class="option-content">
                <div class="option-label">Electricity</div>
              </div>
            </label>

            <!-- Water -->
            <label class="utility-option">
              <input type="checkbox" name="utility" value="water" data-name="Water">
              <div class="option-content">
                <div class="option-label">Water</div>
              </div>
            </label>

            <!-- Internet Broadband -->
            <label class="utility-option">
              <input type="checkbox" name="utility" value="internet_broadband" data-name="Internet Broadband">
              <div class="option-content">
                <div class="option-label">Internet Broadband</div>
              </div>
            </label>

            <!-- School Fees -->
            <label class="utility-option">
              <input type="checkbox" name="utility" value="school_fees" data-name="School Fees">
              <div class="option-content">
                <div class="option-label">School Fees</div>
              </div>
            </label>

            <!-- Property Rates -->
            <label class="utility-option">
              <input type="checkbox" name="utility" value="property_rates" data-name="Property Rates">
              <div class="option-content">
                <div class="option-label">Property Rates</div>
              </div>
            </label>

            <!-- TV Subscription -->
            <label class="utility-option">
              <input type="checkbox" name="utility" value="tv_subscription" data-name="TV Subscription">
              <div class="option-content">
                <div class="option-label">TV Subscription</div>
              </div>
            </label>

            <!-- Waste Management -->
            <label class="utility-option">
              <input type="checkbox" name="utility" value="waste" data-name="Waste/Garbage">
              <div class="option-content">
                <div class="option-label">Waste/Garbage</div>
              </div>
            </label>
          </div>
        </div>

        <!-- Dynamic Utility Input Sections -->
        <div id="utilityInputSections"></div>

        <button type="submit" class="submit-button" id="submitButton" disabled>
          Pay Now
        </button>

        <div class="info-note">
          By placing your order, you agree to our <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>. 
          Your payment will be processed securely.
        </div>
      </form>
    </div>
  </div>

  <script>
    const utilities = {};
    const processingFeeRate = 0.025; // 2.5% processing fee

    // Utility field configurations
    const utilityFields = {
      electricity: [
        { name: 'meter_number', label: 'ECG Meter Number', type: 'text', placeholder: 'e.g., 0123456789' },
        { name: 'amount', label: 'Amount (GHS)', type: 'number', placeholder: '0.00', step: '0.01' }
      ],
      water: [
        { name: 'account_number', label: 'GWCL Account Number', type: 'text', placeholder: 'e.g., 0123456789' },
        { name: 'amount', label: 'Amount (GHS)', type: 'number', placeholder: '0.00', step: '0.01' }
      ],
      internet_broadband: [
        { name: 'network_provider', label: 'Network / Provider', type: 'select', options: ['MTN Broadband','Vodafone Fixed','Telecel 4G',
            'AirtelTigo Home','Surfline','Busy Internet','FibreOne','iBust','IPMC Fibre'] },
        { name: 'broadband_number', label: 'Account / Ref Number', type: 'text', placeholder: 'e.g., 0201234567 or ACC123456' },
        { name: 'amount', label: 'Amount (GHS)', type: 'number', placeholder: '0.00', step: '0.01' }
      ],
      property_rates: [
        { name: 'account_number', label: 'Property Account / Invoice No.', type: 'text', placeholder: 'e.g., GA-123-4567 or INV-000123' },
        { name: 'amount', label: 'Amount (GHS)', type: 'number', placeholder: '0.00', step: '0.01' }
      ],
      school_fees: [
        { name: 'university', label: 'University / Institution', type: 'select', options: ['University of Ghana','KNUST',
            'University of Cape Coast','University of Education, Winneba','Ashesi University','Lancaster University Ghana',
            'Central University','GIMPA','UPS Accra','Valley View University','Academic City','Regional Maritime University',
            'UENR','UDS','GTUC','BlueCrest'] },
        { name: 'phone_number', label: 'Student ID / Account Number', type: 'text', placeholder: 'e.g., UG1234567' },
        { name: 'amount', label: 'Amount (GHS)', type: 'number', placeholder: '0.00', step: '0.01' }
      ],
      tv_subscription: [
        { name: 'smartcard_number', label: 'Smartcard / IUC Number', type: 'text', placeholder: 'e.g., 1234567890' },
        { name: 'amount', label: 'Amount (GHS)', type: 'number', placeholder: '0.00', step: '0.01' }
      ],
      waste: [
        { name: 'account_number', label: 'Customer Account Number', type: 'text', placeholder: 'e.g., 0012345' },
        { name: 'amount', label: 'Amount (GHS)', type: 'number', placeholder: '0.00', step: '0.01' }
      ]
    };

    // Initialize checkboxes
    document.querySelectorAll('input[name="utility"]').forEach(checkbox => {
      checkbox.addEventListener('change', function() {
        const utilityType = this.value;
        const utilityName = this.dataset.name;
        const utilityIcon = this.dataset.icon;

        if (this.checked) {
          // Add utility to tracking
          utilities[utilityType] = {
            name: utilityName,
            icon: utilityIcon,
            fields: {},
            amount: 0
          };

          // Create input section
          createUtilityInputSection(utilityType, utilityName, utilityIcon);
        } else {
          // Remove utility
          delete utilities[utilityType];
          
          // Remove input section
          const section = document.getElementById(`inputs-${utilityType}`);
          if (section) section.remove();
        }

        updateSummary();
      });
    });

    function createUtilityInputSection(type, name, icon) {
      const container = document.getElementById('utilityInputSections');
      const fields = utilityFields[type];

      const section = document.createElement('div');
      section.className = 'utility-inputs active';
      section.id = `inputs-${type}`;

      let html = `
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
          <div>
            <div style="font-weight: 600; font-size: 16px; color: var(--primary);">${name}</div>
            <div style="font-size: 13px; color: var(--text-light);">Enter your details</div>
          </div>
        </div>
      `;

      fields.forEach(field => {
        html += `<div class="input-group">`;
        html += `<label class="label">${field.label}</label>`;
        if(field.type === 'select') {
          html += `<select name="${type}_${field.name}" data-utility="${type}" data-field="${field.name}" required>`;
          html += `<option value="" disabled selected>Select...</option>`;
          (field.options || []).forEach(opt => {
            html += `<option value="${opt}">${opt}</option>`;
          });
          html += `</select>`;
        } else {
          html += `<input type="${field.type}" name="${type}_${field.name}" placeholder="${field.placeholder || ''}" ${field.step ? `step="${field.step}"` : ''} ${field.name === 'amount' ? 'min="0"' : ''} data-utility="${type}" data-field="${field.name}" required>`;
        }
        html += `</div>`;
      });

      section.innerHTML = html;
      container.appendChild(section);

      // Add event listeners to inputs
      section.querySelectorAll('input,select').forEach(el => {
        el.addEventListener('input', function() {
          const utilityType = this.dataset.utility;
          const fieldName = this.dataset.field;
          if (utilities[utilityType]) {
            utilities[utilityType].fields[fieldName] = this.value;
            if (fieldName === 'amount') {
              utilities[utilityType].amount = parseFloat(this.value) || 0;
              updateSummary();
            } else if (fieldName === 'network_provider' || fieldName === 'university') {
              updateSummary();
            }
          }
        });
      });
    }

    function updateSummary() {
      const selectedList = document.getElementById('selectedUtilitiesList');
      const summaryRows = document.getElementById('summaryRows');
      const submitButton = document.getElementById('submitButton');
      
      const selectedUtilities = Object.keys(utilities);

      if (selectedUtilities.length === 0) {
        selectedList.innerHTML = `
          <div style="padding: 40px 20px; text-align: center; color: var(--text-light); font-size: 14px;">
            <p>Select utilities to get started</p>
          </div>
        `;
        summaryRows.style.display = 'none';
        submitButton.disabled = true;
        document.getElementById('totalAmount').textContent = '0.00';
        return;
      }

      // Build utility list
      let listHtml = '';
      let subtotal = 0;

      selectedUtilities.forEach(key => {
        const util = utilities[key];
        subtotal += util.amount;

        const idVal = util.fields.meter_number || util.fields.account_number || util.fields.broadband_number || util.fields.phone_number || util.fields.smartcard_number || '';
        const parts = [];
        if (util.fields.university) parts.push(util.fields.university);
        if (util.fields.network_provider) parts.push(util.fields.network_provider);
        if (idVal) parts.push(idVal);
        const meta = parts.length ? parts.join(' • ') : 'Pending';

        listHtml += `
          <div class="utility-item">
            <div class="utility-details">
              <h4>${util.name}</h4>
              <p>${meta}</p>
            </div>
            <div class="utility-amount">GHS ${util.amount.toFixed(2)}</div>
          </div>
        `;
      });

      selectedList.innerHTML = listHtml;

      // Calculate totals
      const processingFee = subtotal * processingFeeRate;
      const total = subtotal + processingFee;

      document.getElementById('totalAmount').textContent = total.toFixed(2);
      document.getElementById('subtotalAmount').textContent = `GHS ${subtotal.toFixed(2)}`;
      document.getElementById('feeAmount').textContent = `GHS ${processingFee.toFixed(2)}`;
      document.getElementById('totalDue').textContent = `GHS ${total.toFixed(2)}`;

      summaryRows.style.display = 'block';

      // Enable submit button if any utility has amount > 0
      const hasAmount = selectedUtilities.some(key => utilities[key].amount > 0);
      submitButton.disabled = !hasAmount;
    }

    // Form submission
    document.getElementById('utilityPaymentForm').addEventListener('submit', function(e) {
      e.preventDefault();

      const selectedUtilities = Object.keys(utilities);
      if (selectedUtilities.length === 0) {
        alert('Please select at least one utility.');
        return;
      }

      const hasAmount = selectedUtilities.some(key => utilities[key].amount > 0);
      if (!hasAmount) {
        alert('Please enter an amount for at least one utility.');
        return;
      }

      const subtotal = selectedUtilities.reduce((sum, key) => sum + utilities[key].amount, 0);
      const processingFee = subtotal * processingFeeRate;
      const total = subtotal + processingFee;

      let summary = 'Payment Summary:\n\n';
      selectedUtilities.forEach(key => {
        const util = utilities[key];
        if (util.amount > 0) {
          summary += `${util.name}: GHS ${util.amount.toFixed(2)}\n`;
          Object.keys(util.fields).forEach(field => {
            if (field !== 'amount') {
              summary += `  ${field.replace('_', ' ')}: ${util.fields[field]}\n`;
            }
          });
        }
      });

      summary += `\nSubtotal: GHS ${subtotal.toFixed(2)}\n`;
      summary += `Processing Fee: GHS ${processingFee.toFixed(2)}\n`;
      summary += `Total: GHS ${total.toFixed(2)}\n`;

      // Redirect to payment methods page with total as query param
      window.location.href = '../Payments/method.php?total=' + encodeURIComponent(total.toFixed(2));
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
        // React to theme changes from other tabs/pages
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
