<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>UtiPay - Schedule Bill Payments</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    :root {
      --bg:#ffffff;
      --surface:#ffffff;
      --card:#ffffff;
      --border:#e6e6e6;
      --border-strong:#d1d5db;
      --border-soft:#f0f2f5;
      --text:#1f2937;
      --text-muted:#6b7280;
      --accent:#E50914;
      --accent-hover:#b8070f;
      --success:#059669;
      --warning:#f59e0b;
      --danger:#dc2626;
      --radius:10px;
      --shadow:0 10px 30px rgba(15,23,42,0.06);
    }

    body.dark-theme {
      --bg:#0b0b0b;
      --surface:#141414;
      --card:#181818;
      --border:#2c2c2c;
      --border-strong:#3d3d3d;
      --border-soft:#1f1f1f;
      --text:#e5e7eb;
      --text-muted:#9aa0a6;
      --shadow:0 10px 26px rgba(0,0,0,0.35);
    }

    * { box-sizing:border-box; margin:0; padding:0; }
    body {
      font-family:'Inter',system-ui,sans-serif;
      background:var(--bg);
      color:var(--text);
      line-height:1.5;
      padding:40px 24px;
    }

    header { max-width:1100px; margin:0 auto 24px auto; }
    header h1 { font-size:32px; font-weight:600; margin-bottom:8px; }
    header p { font-size:15px; color:var(--text-muted); }

    main.container {
      max-width:1180px;
      margin:0 auto;
      display:grid;
      grid-template-columns:360px 1fr;
      gap:36px;
      align-items:start;
    }

    .panel {
      background:var(--card);
      border:1px solid var(--border);
      border-radius:var(--radius);
      box-shadow:var(--shadow);
      padding:26px;
    }

    .summary-panel { position:sticky; top:32px; }
    .summary-header h2 { font-size:18px; font-weight:600; margin-bottom:12px; }
    .summary-price { font-size:42px; font-weight:700; letter-spacing:-1px; }
    .summary-price .currency { font-size:20px; font-weight:500; margin-right:6px; }
    .summary-subtitle { font-size:13px; color:var(--text-muted); margin-top:6px; }
    .summary-body { margin-top:18px; display:flex; flex-direction:column; gap:10px; font-size:13px; color:var(--text-muted); }
    .summary-body div { display:flex; align-items:center; gap:8px; }
    .summary-badge { font-size:11px; font-weight:600; padding:4px 8px; border-radius:12px; background:var(--border-soft); color:var(--text-muted); }
    .summary-divider { height:1px; background:var(--border); margin:24px 0; }

    .summary-list { display:flex; flex-direction:column; gap:14px; }
    .summary-pill {
      border:1px solid var(--border);
      border-radius:10px;
      padding:14px 16px;
      background:var(--surface);
      display:flex;
      flex-direction:column;
      gap:4px;
      font-size:13px;
    }
    .summary-pill strong { font-size:14px; }

    .payment-panel .payment-header h2,
    .panel-header h2 { font-size:18px; font-weight:600; }
    .payment-panel .payment-header p { font-size:14px; color:var(--text-muted); margin-top:6px; }

    .form-section { margin-top:28px; }
    .form-section:first-of-type { margin-top:0; }
    .section-title { font-size:14px; font-weight:600; margin-bottom:14px; text-transform:uppercase; letter-spacing:.08em; color:var(--text-muted); }

    .input-group { margin-bottom:18px; display:flex; flex-direction:column; gap:8px; }
    .label { font-size:13px; font-weight:600; text-transform:uppercase; letter-spacing:.06em; color:var(--text-muted); }
    input[type="text"], input[type="number"], input[type="date"], input[type="time"], select, textarea {
      width:100%;
      padding:12px 14px;
      border:1px solid var(--border);
      border-radius:8px;
      font-size:14px;
      background:var(--surface);
      color:var(--text);
      transition:border .15s, box-shadow .15s;
    }
    input:focus, select:focus, textarea:focus {
      outline:none;
      border-color:var(--accent);
      box-shadow:0 0 0 3px rgba(229,9,20,0.1);
    }
    textarea { resize:vertical; min-height:96px; }

    .input-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:16px; }

    .helper { font-size:12px; color:var(--text-muted); line-height:1.6; }

    .form-actions { display:flex; gap:12px; justify-content:flex-end; margin-top:24px; }

    .btn {
      border:1px solid var(--border);
      border-radius:8px;
      padding:12px 20px;
      font-size:14px;
      font-weight:600;
      cursor:pointer;
      transition:all .15s;
      display:inline-flex;
      align-items:center;
      gap:8px;
    }
    .btn-primary { background:var(--accent); color:#fff; border-color:var(--accent); }
    .btn-primary:hover { background:var(--accent-hover); }
    .btn-outline { background:transparent; color:var(--text); }
    .btn-outline:hover { border-color:var(--accent); color:var(--accent); }
    .btn[disabled] { opacity:0.6; cursor:not-allowed; }

    .scheduled-table-panel { margin-top:32px; }
    .panel-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; }
    .panel-header small { font-size:12px; color:var(--text-muted); font-weight:500; }

    .scheduled-list { display:flex; flex-direction:column; gap:14px; }
    .schedule-row {
      border:1px solid var(--border);
      border-radius:10px;
      padding:16px 18px;
      background:var(--surface);
      display:flex;
      justify-content:space-between;
      gap:18px;
      align-items:flex-start;
      transition:border .15s, box-shadow .15s;
    }
    .schedule-row:hover { border-color:var(--border-strong); box-shadow:0 6px 20px rgba(15,23,42,0.08); }
    .row-main { flex:1; display:flex; flex-direction:column; gap:6px; }
    .row-title { font-size:15px; font-weight:600; display:flex; align-items:center; gap:8px; }
    .row-meta { font-size:13px; color:var(--text-muted); display:flex; flex-wrap:wrap; gap:8px; }
    .row-actions { display:flex; gap:10px; }

    .status-badge {
      font-size:11px;
      font-weight:600;
      padding:4px 8px;
      border-radius:999px;
      background:var(--border-soft);
      text-transform:uppercase;
      letter-spacing:.08em;
    }
    .status-scheduled { color:var(--success); background:rgba(5,150,105,0.12); }
    .status-cancelled { color:var(--danger); background:rgba(220,38,38,0.12); }
    .status-processing { color:var(--warning); background:rgba(245,158,11,0.15); }

    .empty-state {
      border:1px dashed var(--border);
      border-radius:10px;
      padding:28px 20px;
      text-align:center;
      font-size:13px;
      color:var(--text-muted);
      display:none;
    }

    .error-banner {
      border:1px solid var(--danger);
      background: rgba(220,38,38,0.08);
      color: var(--danger);
      border-radius: 8px;
      padding: 12px 14px;
      font-size: 13px;
      margin-bottom: 14px;
      display:none;
    }

    @media (max-width:1080px) {
      main.container { grid-template-columns:1fr; }
      .summary-panel { position:static; }
    }

    @media (max-width:768px) {
      body { padding:28px 16px; }
      header h1 { font-size:26px; }
      .schedule-row { flex-direction:column; }
      .row-actions { width:100%; justify-content:flex-end; }
    }
  </style>
</head>
<body>
  <header>
    <h1>Schedule Your Bills</h1>
    <p>Automate recurring utilities and never miss a payment. Choose a bill, set the amount, and we handle the reminders.</p>
  </header>
  <main class="container">
    <aside class="summary-panel panel">
      <div class="summary-header">
        <h2>Upcoming Payment</h2>
        <div class="summary-price"><span class="currency">GHS</span><span id="scheduledAmount">0.00</span></div>
        <p class="summary-subtitle" id="summarySubtitle">No payment scheduled yet</p>
      </div>
      <div id="scheduledSummary" class="summary-body"></div>
      <div class="summary-divider"></div>
      <div class="section-title">Quick Overview</div>
      <div id="summaryList" class="summary-list"></div>
    </aside>

    <section class="payment-panel">
      <div class="panel payment-header">
        <h2>Schedule a Bill Payment</h2>
        <p>Select a utility, add the reference details, then pick when and how often we should pay it.</p>
        <div id="formErrorBanner" class="error-banner"></div>
        <form id="billScheduleForm" novalidate>
          <div class="form-section">
            <div class="section-title">Bill Details</div>
            <div class="input-group">
              <label class="label" for="billType">Bill Type</label>
              <select name="bill_type" id="billType" required>
                <option value="" disabled selected>Select bill type</option>
                <option value="electricity">Electricity</option>
                <option value="water">Water</option>
                <option value="internet_broadband">Internet Broadband</option>
                <option value="school_fees">School Fees</option>
                <option value="property_rates">Property Rates</option>
                <option value="tv_subscription">TV Subscription</option>
                <option value="waste">Waste / Garbage</option>
              </select>
            </div>
            <div class="input-group">
              <label class="label" for="billLabel">Friendly Label (optional)</label>
              <input type="text" id="billLabel" name="bill_label" maxlength="120" placeholder="e.g., Apartment ECG" autocomplete="off" />
              <p class="helper">Give this schedule a nickname so it’s easy to recognise later.</p>
            </div>
            <div id="billInputFields" class="dynamic-fields"></div>
            <div class="input-group">
              <label class="label" for="billNotes">Notes (optional)</label>
              <textarea id="billNotes" name="notes" placeholder="Add any reminder or reference that should appear next time."></textarea>
            </div>
          </div>

          <div class="form-section">
            <div class="section-title">Payment Source</div>
            <div class="input-group">
              <label class="label" for="paymentSource">Linked Source</label>
              <select id="paymentSource" name="source_id">
                <option value="">Use default wallet</option>
              </select>
              <p class="helper">Select a linked mobile money, bank, or card. Leave blank to charge your default wallet when the bill runs.</p>
            </div>
          </div>

          <div class="form-section">
            <div class="section-title">Schedule Details</div>
            <div class="input-grid">
              <div class="input-group">
                <label class="label" for="paymentDate">Payment Date</label>
                <input type="date" name="payment_date" id="paymentDate" required />
              </div>
              <div class="input-group">
                <label class="label" for="paymentTime">Payment Time</label>
                <input type="time" name="payment_time" id="paymentTime" required />
              </div>
              <div class="input-group">
                <label class="label" for="recurrence">Recurrence</label>
                <select name="recurrence" id="recurrence" required>
                  <option value="once">One-time</option>
                  <option value="weekly">Weekly</option>
                  <option value="monthly">Monthly</option>
                </select>
              </div>
            </div>
          </div>

          <div class="form-actions">
            <button type="button" class="btn btn-outline" id="btnCancelEdit" hidden>Cancel Edit</button>
            <button type="submit" class="btn btn-primary" id="scheduleButton" disabled>Schedule Payment</button>
          </div>
        </form>
      </div>

      <div class="panel scheduled-table-panel">
        <div class="panel-header">
          <h2>Scheduled Payments</h2>
          <small id="scheduleCount">0 active</small>
        </div>
        <div id="scheduledList" class="scheduled-list"></div>
        <div id="noSchedulesMessage" class="empty-state">No scheduled bills yet. Create your first schedule above.</div>
      </div>
    </section>
  </main>

  <script src="../assets/app-api.js"></script>
  <script>
    (function(){
      'use strict';

      const billTypeSelect = document.getElementById('billType');
      const billLabelInput = document.getElementById('billLabel');
      const notesInput = document.getElementById('billNotes');
      const billFieldsContainer = document.getElementById('billInputFields');
      const paymentSourceSelect = document.getElementById('paymentSource');
      const paymentDateInput = document.getElementById('paymentDate');
      const paymentTimeInput = document.getElementById('paymentTime');
      const recurrenceSelect = document.getElementById('recurrence');
      const scheduleButton = document.getElementById('scheduleButton');
      const cancelEditBtn = document.getElementById('btnCancelEdit');
      const scheduleForm = document.getElementById('billScheduleForm');
      const amountDisplay = document.getElementById('scheduledAmount');
      const summarySubtitle = document.getElementById('summarySubtitle');
      const summaryBody = document.getElementById('scheduledSummary');
      const summaryList = document.getElementById('summaryList');
      const scheduleList = document.getElementById('scheduledList');
      const scheduleCount = document.getElementById('scheduleCount');
      const emptyState = document.getElementById('noSchedulesMessage');
      const errorBanner = document.getElementById('formErrorBanner');

      const billTypeLabels = {
        electricity:'Electricity',
        water:'Water',
        internet_broadband:'Internet Broadband',
        school_fees:'School Fees',
        property_rates:'Property Rates',
        tv_subscription:'TV Subscription',
        waste:'Waste / Garbage'
      };

      const recurrenceLabels = {
        once:'One-time',
        weekly:'Weekly',
        monthly:'Monthly'
      };

      const billFields = {
        electricity:[
          { name:'meter_number', label:'ECG Meter Number', type:'text', placeholder:'e.g., 0123456789' },
          { name:'amount', label:'Amount (GHS)', type:'number', placeholder:'0.00', step:'0.01' }
        ],
        water:[
          { name:'account_number', label:'GWCL Account Number', type:'text', placeholder:'e.g., 0123456789' },
          { name:'amount', label:'Amount (GHS)', type:'number', placeholder:'0.00', step:'0.01' }
        ],
        internet_broadband:[
          { name:'network_provider', label:'Network / Provider', type:'select', options:['MTN Broadband','Vodafone Fixed','Telecel 4G','AirtelTigo Home','Surfline','Busy Internet','FibreOne','iBust','IPMC Fibre'] },
          { name:'broadband_number', label:'Account / Ref Number', type:'text', placeholder:'e.g., 0201234567 or ACC123456' },
          { name:'amount', label:'Amount (GHS)', type:'number', placeholder:'0.00', step:'0.01' }
        ],
        property_rates:[
          { name:'account_number', label:'Property Account / Invoice No.', type:'text', placeholder:'e.g., GA-123-4567 or INV-000123' },
          { name:'amount', label:'Amount (GHS)', type:'number', placeholder:'0.00', step:'0.01' }
        ],
        school_fees:[
          { name:'university', label:'University / Institution', type:'select', options:['University of Ghana','KNUST','University of Cape Coast','University of Education, Winneba','Ashesi University','Lancaster University Ghana','Central University','GIMPA','UPS Accra','Valley View University','Academic City','Regional Maritime University','UENR','UDS','GTUC','BlueCrest'] },
          { name:'student_id', label:'Student ID / Account Number', type:'text', placeholder:'e.g., UG1234567' },
          { name:'amount', label:'Amount (GHS)', type:'number', placeholder:'0.00', step:'0.01' }
        ],
        tv_subscription:[
          { name:'smartcard_number', label:'Smartcard / IUC Number', type:'text', placeholder:'e.g., 1234567890' },
          { name:'amount', label:'Amount (GHS)', type:'number', placeholder:'0.00', step:'0.01' }
        ],
        waste:[
          { name:'account_number', label:'Customer Account Number', type:'text', placeholder:'e.g., 0012345' },
          { name:'amount', label:'Amount (GHS)', type:'number', placeholder:'0.00', step:'0.01' }
        ]
      };

      const state = {
        sources:[],
        scheduled:[],
        editing:null
      };

      function init(){
        setDefaultScheduleInputs();
        attachListeners();
        buildBillFields(billTypeSelect.value || '');
        loadInitialData();
      }

      function setDefaultScheduleInputs(){
        refreshDateBounds();
        if (!paymentDateInput.value) {
          paymentDateInput.value = paymentDateInput.min;
        } else {
          enforceMinDate();
        }
        if (!paymentTimeInput.value) {
          const now = new Date();
          // Default a little in the future to avoid race with server time
          now.setMinutes(now.getMinutes() + 10);
          const hours = String(now.getHours()).padStart(2,'0');
          const minutes = String(now.getMinutes()).padStart(2,'0');
          paymentTimeInput.value = `${hours}:${minutes}`;
        }
      }

      function attachListeners(){
        billTypeSelect.addEventListener('change', () => {
          if (state.editing) {
            state.editing = null;
            scheduleForm.dataset.editId = '';
            scheduleButton.textContent = 'Schedule Payment';
            cancelEditBtn.hidden = true;
          }
          buildBillFields(billTypeSelect.value || '');
          updateSummary();
          hideError();
        });

        scheduleForm.addEventListener('input', () => { updateSummary(); hideError(); });
        scheduleForm.addEventListener('change', () => { updateSummary(); hideError(); });
        scheduleForm.addEventListener('submit', handleSubmit);
        cancelEditBtn.addEventListener('click', resetForm);

        scheduleList.addEventListener('click', handleListAction);

        paymentDateInput.addEventListener('focus', refreshDateBounds);
        paymentDateInput.addEventListener('change', enforceMinDate);
        paymentDateInput.addEventListener('input', enforceMinDate);
        paymentDateInput.addEventListener('keydown', blockPastNavigation);
      }

      async function loadInitialData(){
        try {
          const auth = await UtiPayAPI.checkAuth();
          if (!auth.success || !auth.data || !auth.data.authenticated) {
            window.location.href = '../signin.php';
            return;
          }
        } catch (err) {
          console.error('Authentication check failed:', err);
          alert('Could not confirm your session. Please sign in again.');
          window.location.href = '../signin.php';
          return;
        }

        await Promise.all([loadSources(), loadSchedules()]);
        updateSummary();
      }

      async function loadSources(){
        try {
          const res = await UtiPayAPI.listSources();
          state.sources = Array.isArray(res.data) ? res.data : [];
        } catch (err) {
          console.warn('Failed to load payment sources:', err);
          state.sources = [];
        }
        renderSourceOptions();
      }

      function renderSourceOptions(){
        const opts = ['<option value="">Use default wallet</option>'];
        state.sources.forEach(src => {
          const label = formatSourceLabel(src);
          opts.push(`<option value="${src.id}">${label}</option>`);
        });
        paymentSourceSelect.innerHTML = opts.join('');
        if (state.editing && state.editing.source_id) {
          paymentSourceSelect.value = String(state.editing.source_id);
        }
      }

      function formatSourceLabel(src){
        const type = (src.type || src.source_type || '').toUpperCase();
        const name = src.label || src.name || src.accountName || src.provider || src.bank || src.platform || 'Payment Source';
        const masked = src.number || src.account || src.accountId || src.wallet || src.address;
        const maskedDisplay = masked ? maskValue(masked) : '';
        return `${type} • ${name}${maskedDisplay ? ' • ' + maskedDisplay : ''}`;
      }

      function maskValue(value){
        const clean = String(value).replace(/\s+/g,'');
        if (clean.length <= 4) return clean;
        return clean.slice(0,2) + '••••' + clean.slice(-2);
      }

      async function loadSchedules(){
        try {
          const res = await UtiPayAPI.listScheduledBills();
          state.scheduled = Array.isArray(res.data) ? res.data : [];
        } catch (err) {
          console.error('Failed to load scheduled bills:', err);
          state.scheduled = [];
        }
        renderSchedules();
      }

      function buildBillFields(type, existingMeta = {}, amountValue = null){
        billFieldsContainer.innerHTML = '';
        const fields = billFields[type] || [];
        fields.forEach(field => {
          const group = document.createElement('div');
          group.className = 'input-group';

          const label = document.createElement('label');
          label.className = 'label';
          label.textContent = field.label;
          group.appendChild(label);

          if (field.type === 'select') {
            const select = document.createElement('select');
            select.name = field.name;
            select.required = true;
            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = 'Select...';
            placeholder.disabled = true;
            placeholder.selected = true;
            select.appendChild(placeholder);
            (field.options || []).forEach(opt => {
              const option = document.createElement('option');
              option.value = opt;
              option.textContent = opt;
              if (existingMeta[field.name] && existingMeta[field.name] === opt) {
                option.selected = true;
                placeholder.selected = false;
              }
              select.appendChild(option);
            });
            group.appendChild(select);
          } else {
            const input = document.createElement('input');
            input.type = field.type;
            input.name = field.name;
            input.required = true;
            if (field.placeholder) input.placeholder = field.placeholder;
            if (field.step) input.step = field.step;
            if (field.name === 'amount') {
              input.min = '0';
              if (amountValue !== null) {
                input.value = Number(amountValue).toFixed(2);
              }
            } else if (existingMeta[field.name]) {
              input.value = existingMeta[field.name];
            }
            group.appendChild(input);
          }

          billFieldsContainer.appendChild(group);
        });
      }

      function gatherAmount(){
        const amountInput = billFieldsContainer.querySelector('input[name="amount"]');
        if (!amountInput) return 0;
        const amount = parseFloat(amountInput.value || '0');
        return isNaN(amount) ? 0 : amount;
      }

      function refreshDateBounds(){
        const today = new Date();
        const iso = today.toISOString().split('T')[0];
        paymentDateInput.min = iso;
      }

      function enforceMinDate(){
        if (!paymentDateInput.value) return;
        refreshDateBounds();
        if (paymentDateInput.value < paymentDateInput.min) {
          paymentDateInput.value = paymentDateInput.min;
        }
        // If user picked today, ensure time is not in the past (grace: +2 minutes)
        try {
          const today = new Date();
          const selectedDate = new Date(paymentDateInput.value + 'T00:00:00');
          if (selectedDate.toDateString() === today.toDateString()) {
            const [hh, mm] = (paymentTimeInput.value || '00:00').split(':').map(x=>parseInt(x,10)||0);
            const selected = new Date(); selected.setHours(hh, mm, 0, 0);
            const minTime = new Date(); minTime.setMinutes(minTime.getMinutes() - 2);
            if (selected < minTime) {
              const bump = new Date(); bump.setMinutes(bump.getMinutes() + 10);
              const h = String(bump.getHours()).padStart(2,'0');
              const m = String(bump.getMinutes()).padStart(2,'0');
              paymentTimeInput.value = `${h}:${m}`;
            }
          }
        } catch (_) { /* noop */ }
      }

      function blockPastNavigation(event){
        if (event.key === 'ArrowDown' || event.key === 'PageDown') {
          event.preventDefault();
          return;
        }
        if (event.key === 'ArrowLeft' && !event.altKey && !event.ctrlKey && !event.metaKey) {
          const current = paymentDateInput.value || paymentDateInput.min;
          if (current <= paymentDateInput.min) {
            event.preventDefault();
          }
        }
      }

      function updateSummary(){
        const amount = gatherAmount();
        amountDisplay.textContent = amount.toFixed(2);

        const type = billTypeSelect.value;
        const meta = [];

        if (!type) {
          summarySubtitle.textContent = 'Choose a bill to preview its schedule';
          summaryBody.innerHTML = '';
        } else {
          summarySubtitle.textContent = 'Live preview of the schedule you are creating';
          const fields = billFields[type] || [];
          fields.forEach(field => {
            if (field.name === 'amount') return;
            const element = scheduleForm.querySelector(`[name="${field.name}"]`);
            if (!element) return;
            const value = element.value.trim();
            if (value) {
              meta.push(`<div><span class="summary-badge">${field.label}</span> ${escapeHtml(value)}</div>`);
            }
          });

          const notes = notesInput.value.trim();
          if (notes) {
            meta.push(`<div><span class="summary-badge">Notes</span> ${escapeHtml(notes)}</div>`);
          }

          const date = paymentDateInput.value;
          const time = paymentTimeInput.value;
          const recurrence = recurrenceSelect.value;
          const humanRecurrence = recurrenceLabels[recurrence] || recurrence;

          if (date && time) {
            const pretty = formatDateTime(`${date}T${time}:00`);
            meta.push(`<div><span class="summary-badge">Next Run</span> ${escapeHtml(pretty)}</div>`);
          }
          meta.push(`<div><span class="summary-badge">Recurrence</span> ${escapeHtml(humanRecurrence)}</div>`);

          const sourceId = paymentSourceSelect.value;
          if (sourceId) {
            const src = state.sources.find(s => String(s.id) === sourceId);
            if (src) {
              meta.push(`<div><span class="summary-badge">Source</span> ${escapeHtml(formatSourceLabel(src))}</div>`);
            }
          }

          summaryBody.innerHTML = meta.join('');
        }

        const hasRequiredFields = Boolean(type && paymentDateInput.value && paymentTimeInput.value && gatherAmount() > 0);
        scheduleButton.disabled = !hasRequiredFields || !scheduleForm.checkValidity();
      }

      function handleListAction(event){
        const action = event.target.dataset.action;
        if (!action) return;
        const row = event.target.closest('.schedule-row');
        if (!row) return;
        const id = parseInt(row.dataset.id, 10);
        const schedule = state.scheduled.find(item => Number(item.id) === id);
        if (!schedule) return;

        if (action === 'edit') {
          startEdit(schedule);
        } else if (action === 'cancel') {
          cancelSchedule(schedule);
        }
      }

      function startEdit(schedule){
        state.editing = schedule;
        scheduleForm.dataset.editId = schedule.id;
        billTypeSelect.value = schedule.bill_type;
        billLabelInput.value = schedule.bill_label || '';
        notesInput.value = (schedule.metadata && schedule.metadata.notes) ? schedule.metadata.notes : '';
        paymentDateInput.value = schedule.schedule_date;
        paymentTimeInput.value = (schedule.schedule_time || '').slice(0,5);
        recurrenceSelect.value = schedule.recurrence || 'once';
        paymentSourceSelect.value = schedule.source_id ? String(schedule.source_id) : '';

  enforceMinDate();

        const metadata = Object.assign({}, schedule.metadata || {});
        delete metadata.notes;
        buildBillFields(schedule.bill_type, metadata, schedule.amount);
        renderSourceOptions();
        updateSummary();

        scheduleButton.textContent = 'Save Changes';
        cancelEditBtn.hidden = false;
        scheduleButton.disabled = false;
        window.scrollTo({ top:scheduleForm.offsetTop - 80, behavior:'smooth' });
      }

      async function cancelSchedule(schedule){
        if (!confirm('Cancel this scheduled payment?')) return;
        try {
          await UtiPayAPI.cancelScheduledBill(schedule.id);
          if (state.editing && state.editing.id === schedule.id) {
            resetForm();
          }
          await loadSchedules();
          alert('Scheduled bill cancelled.');
        } catch (err) {
          console.error('Cancel failed:', err);
          alert(err.message || 'Could not cancel the scheduled bill.');
        }
      }

      function resetForm(){
        scheduleForm.reset();
        state.editing = null;
        delete scheduleForm.dataset.editId;
        billTypeSelect.value = '';
        billFieldsContainer.innerHTML = '';
        billLabelInput.value = '';
        notesInput.value = '';
        scheduleButton.textContent = 'Schedule Payment';
        scheduleButton.disabled = true;
        cancelEditBtn.hidden = true;
        renderSourceOptions();
        setDefaultScheduleInputs();
        updateSummary();
        hideError();
      }

      async function handleSubmit(event){
        event.preventDefault();
        if (!scheduleForm.reportValidity()) {
          return;
        }

        hideError();

        // Final guard: ensure selected time is not effectively in the past
        enforceMinDate();

        const type = billTypeSelect.value;
        const fields = billFields[type] || [];
        const amount = gatherAmount();
        if (amount <= 0) {
          alert('Please enter an amount greater than zero.');
          return;
        }

        const metadata = {};
        fields.forEach(field => {
          if (field.name === 'amount') return;
          const el = scheduleForm.querySelector(`[name="${field.name}"]`);
          if (el && el.value.trim()) {
            metadata[field.name] = el.value.trim();
          }
        });
        if (notesInput.value.trim()) {
          metadata.notes = notesInput.value.trim();
        }

        const payload = {
          bill_type: type,
          bill_label: billLabelInput.value.trim() || undefined,
          amount: Number(amount.toFixed(2)),
          currency: 'GHS',
          // Provide both keys for maximum API compatibility
          schedule_date: paymentDateInput.value,
          payment_date: paymentDateInput.value,
          payment_time: paymentTimeInput.value,
          schedule_time: paymentTimeInput.value,
          recurrence: recurrenceSelect.value,
          metadata
        };

        const sourceId = paymentSourceSelect.value;
        if (sourceId) {
          payload.source_id = Number(sourceId);
        }

        const isEdit = Boolean(scheduleForm.dataset.editId);
        if (isEdit) {
          payload.id = Number(scheduleForm.dataset.editId);
        }

        scheduleButton.disabled = true;
        const originalText = scheduleButton.textContent;
        scheduleButton.textContent = isEdit ? 'Saving…' : 'Scheduling…';

        // Helper to bump the time forward by 15 minutes
        const bumpTime = () => {
          try {
            const now = new Date(); now.setMinutes(now.getMinutes() + 15);
            const h = String(now.getHours()).padStart(2,'0');
            const m = String(now.getMinutes()).padStart(2,'0');
            paymentTimeInput.value = `${h}:${m}`;
            payload.payment_time = paymentTimeInput.value;
          } catch(_){}
        };

        let retried = false;
        try {
          if (isEdit) {
            await UtiPayAPI.updateScheduledBill(payload);
            alert('Scheduled bill updated successfully.');
          } else {
            await UtiPayAPI.scheduleBill(payload);
            alert('Bill scheduled successfully.');
          }
          await loadSchedules();
          resetForm();
        } catch (err) {
          console.error('Save failed:', err);
          // Auto-retry once if server complains about time being in the past
          const msg = (err && err.message) ? String(err.message).toLowerCase() : '';
          if (!retried && (msg.includes('future') || msg.includes('date/time'))) {
            retried = true;
            bumpTime();
            try {
              if (isEdit) {
                await UtiPayAPI.updateScheduledBill(payload);
                alert('Scheduled bill updated successfully.');
              } else {
                await UtiPayAPI.scheduleBill(payload);
                alert('Bill scheduled successfully.');
              }
              await loadSchedules();
              resetForm();
            } catch (err2) {
              console.error('Retry failed:', err2);
              showError(err2.message || 'Failed to save the scheduled bill.');
              scheduleButton.disabled = false;
            }
          } else {
            showError(err.message || 'Failed to save the scheduled bill.');
            scheduleButton.disabled = false;
          }
        } finally {
          scheduleButton.textContent = originalText;
        }
      }

      function renderSchedules(){
        const active = state.scheduled.filter(item => item.status !== 'cancelled');
        scheduleCount.textContent = `${active.length} active`;

        if (!state.scheduled.length) {
          scheduleList.innerHTML = '';
          emptyState.style.display = 'block';
        } else {
          emptyState.style.display = 'none';
          const fragments = state.scheduled.map(item => createScheduleRow(item));
          scheduleList.innerHTML = fragments.join('');
        }

        renderSummaryPanel();
      }

      function createScheduleRow(item){
        const label = billTypeLabels[item.bill_type] || item.bill_type;
        const amount = UtiPayAPI.formatCurrency(item.amount || 0, item.currency || 'GHS');
        const nextRun = item.next_run_at ? formatDateTime(item.next_run_at) : 'No upcoming run';
        const recurrence = recurrenceLabels[item.recurrence] || item.recurrence;
  const statusClass = `status-${item.status}`;
  const statusLabel = (item.status || 'scheduled').replace(/_/g,' ');
        const source = item.source_id ? formatSourceLabelById(item.source_id) : 'Default wallet';

        let actions = '';
        if (item.status !== 'cancelled') {
          actions = `
            <button class="btn btn-outline" data-action="edit">Edit</button>
            <button class="btn btn-outline" data-action="cancel">Cancel</button>
          `;
        } else {
          actions = `<span class="helper">Cancelled</span>`;
        }

        return `
          <div class="schedule-row" data-id="${item.id}">
            <div class="row-main">
              <div class="row-title">${escapeHtml(label)} • ${escapeHtml(amount)}<span class="status-badge ${statusClass}">${escapeHtml(statusLabel)}</span></div>
              <div class="row-meta">Next run: ${escapeHtml(nextRun)} • ${escapeHtml(recurrence)}</div>
              <div class="row-meta">Source: ${escapeHtml(source)}</div>
            </div>
            <div class="row-actions">${actions}</div>
          </div>
        `;
      }

      function renderSummaryPanel(){
        if (!state.scheduled.length) {
          summaryList.innerHTML = '<div class="summary-pill">No scheduled bills yet. Your upcoming payments will show here.</div>';
          return;
        }

        const preview = state.scheduled
          .filter(item => item.status !== 'cancelled')
          .slice(0,3)
          .map(item => {
            const dateStr = formatDateTime(item.next_run_at || item.scheduled_at);
            const amount = UtiPayAPI.formatCurrency(item.amount || 0, item.currency || 'GHS');
            return `<div class="summary-pill"><strong>${escapeHtml(billTypeLabels[item.bill_type] || item.bill_type)}</strong><div>${escapeHtml(dateStr)}</div><div>${escapeHtml(amount)}</div></div>`;
          });

        summaryList.innerHTML = preview.length ? preview.join('') : '<div class="summary-pill">No active schedules.</div>';
      }

      function formatSourceLabelById(id){
        const src = state.sources.find(item => Number(item.id) === Number(id));
        return src ? formatSourceLabel(src) : 'Linked source';
      }

      function formatDateTime(value){
        if (!value) return '';
        const date = new Date(value);
        if (isNaN(date.getTime())) return value;
        return date.toLocaleString(undefined, {
          weekday:'short',
          month:'short',
          day:'numeric',
          hour:'2-digit',
          minute:'2-digit'
        });
      }

      function escapeHtml(str){
        return String(str)
          .replace(/&/g,'&amp;')
          .replace(/</g,'&lt;')
          .replace(/>/g,'&gt;')
          .replace(/"/g,'&quot;')
          .replace(/'/g,'&#39;');
      }

      function showError(message){
        try {
          if (!errorBanner) return;
          errorBanner.textContent = String(message || 'An error occurred');
          errorBanner.style.display = 'block';
        } catch(_) {}
      }

      function hideError(){
        try {
          if (!errorBanner) return;
          errorBanner.textContent = '';
          errorBanner.style.display = 'none';
        } catch(_) {}
      }

      init();
    })();
  </script>
  <script>
    (function(){
      try {
        var savedTheme = localStorage.getItem('utipay_theme');
        var root = document.documentElement;
        var apply = function(mode){
          if (mode === 'dark') {
            root.classList.add('dark-theme');
            document.body.classList.add('dark-theme');
          } else {
            root.classList.remove('dark-theme');
            document.body.classList.remove('dark-theme');
          }
        };
        apply(savedTheme || 'light');
        window.addEventListener('storage', function(e){
          if (e.key === 'utipay_theme') {
            apply(e.newValue || 'light');
          }
        });
      } catch (err) {
        console.warn('Theme sync failed:', err);
      }
    })();
  </script>
</body>
</html>
