<?php
session_start();
$pageTitle = 'Payments';
$pageSubtitle = 'All user payment & transfer transactions';
include 'includes/header.php';
?>
<style>
  .page-tools{display:flex;flex-wrap:wrap;gap:12px;align-items:center;margin-bottom:20px}
  .filter-group{display:flex;flex-wrap:wrap;gap:10px;align-items:center}
  .filter-group select,.filter-group input{padding:10px 12px;border:1px solid var(--border);border-radius:8px;background:#fff;font:inherit;font-size:14px}
  .filter-group select:focus,.filter-group input:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px rgba(229,9,20,.12)}
  .btn-primary{background:var(--accent);color:#fff;border:none;padding:10px 16px;border-radius:8px;font-weight:600;font-size:14px;cursor:pointer}
  .btn-primary:hover{background:var(--accent-hover)}
  .btn-outline{background:#fff;color:var(--accent);border:1px solid var(--accent);padding:10px 16px;border-radius:8px;font-weight:600;font-size:14px;cursor:pointer}
  .btn-outline:hover{background:#fff5f5}
  .summary-bar{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:24px}
  .summary-box{background:#fff;border:1px solid var(--border);border-radius:10px;padding:16px 18px;box-shadow:var(--shadow)}
  .summary-box h4{margin:0 0 4px;font-size:12px;font-weight:700;color:var(--text-light);letter-spacing:.5px;text-transform:uppercase}
  .summary-box .value{font-size:24px;font-weight:800;letter-spacing:-.5px}
  .summary-box .sub{font-size:12px;color:var(--text-light)}
  table{width:100%;border-collapse:collapse}
  th,td{padding:12px 10px;border-bottom:1px solid #f3f4f6;font-size:14px;text-align:left}
  th{font-size:11px;color:var(--text-light);font-weight:600;letter-spacing:.5px;text-transform:uppercase}
  tbody tr:hover{background:#f9fafb}
  .status-badge{display:inline-block;padding:4px 10px;border-radius:999px;font-size:11px;font-weight:700;text-transform:uppercase}
  .status-paid{background:#d1fae5;color:#065f46;border:1px solid #6ee7b7}
  .status-sent{background:#dbeafe;color:#1e40af;border:1px solid #93c5fd}
  .status-failed{background:#fee2e2;color:#991b1b;border:1px solid #fecaca}
  .status-pending{background:#fef3c7;color:#92400e;border:1px solid #fde68a}
  .actions-cell button{margin-right:6px}
  .mini-btn{background:#fff;border:1px solid var(--border);border-radius:8px;padding:6px 10px;font-size:11px;font-weight:600;cursor:pointer}
  .mini-btn:hover{background:#f3f3f3}
  .mini-btn.danger{color:var(--danger);border-color:var(--danger)}
  .mini-btn.danger:hover{background:#fee2e2}
  .empty{padding:40px;text-align:center;color:var(--text-light)}
  .empty .icon{font-size:48px;margin-bottom:12px}
  .help-box{background:#fff;border:1px solid var(--border);border-radius:10px;padding:16px 18px;box-shadow:var(--shadow);margin-top:28px;font-size:13px;color:var(--text-light)}
  /* Toast */
  .toast{ position:fixed; right:16px; bottom:16px; background:#fff; color:var(--text); border:1px solid var(--border); border-radius:8px; padding:10px 12px; box-shadow:var(--shadow); opacity:0; transform:translateY(8px); transition:opacity .2s ease, transform .2s ease; z-index:1000 }
  .toast.show{ opacity:1; transform:translateY(0) }
  @media(max-width:860px){.filter-group{flex-direction:column;align-items:stretch}.filter-group select,.filter-group input{width:100%}}
</style>
<div class="page-tools">
  <div class="filter-group">
    <input type="text" id="search" placeholder="Search ID, title, user..." />
    <select id="method">
      <option value="">Method</option>
      <option value="momo">Mobile Money</option>
      <option value="bank">Bank</option>
      <option value="card">Card</option>
      <option value="crypto">Crypto</option>
    </select>
    <select id="type">
      <option value="">Type</option>
      <option value="bill">Bill</option>
      <option value="transfer">Transfer</option>
      <option value="payout">Payout</option>
      <option value="refund">Refund</option>
    </select>
    <select id="status">
      <option value="">Status</option>
      <option value="paid">Paid</option>
      <option value="sent">Sent</option>
      <option value="failed">Failed</option>
      <option value="pending">Pending</option>
    </select>
    <select id="range">
      <option value="30">Last 30d</option>
      <option value="90">90d</option>
      <option value="365">1y</option>
      <option value="all">All</option>
    </select>
  </div>
  <div style="display:flex;gap:10px;align-items:center">
    <label class="note" style="display:flex;align-items:center;gap:6px">
      <span style="font-weight:700;color:var(--text)">Auto-refresh</span>
      <select id="autoRefresh" style="padding:8px 10px;border:1px solid var(--border);border-radius:8px;background:#fff;color:var(--text)">
        <option value="0">Off</option>
        <option value="15000">15s</option>
        <option value="30000" selected>30s</option>
        <option value="60000">60s</option>
      </select>
    </label>
    <button class="btn-outline" id="btnRefresh">Refresh</button>
    <button class="btn-outline" onclick="resetFilters()">Reset</button>
    <button class="btn-primary" onclick="exportFiltered()">Export CSV</button>
    <button class="btn-outline" onclick="window.print()">Print</button>
  </div>
</div>
<div class="summary-bar">
  <div class="summary-box"><h4>Total Transactions</h4><div class="value" id="sumTx">0</div><div class="sub" id="subTx">records</div></div>
  <div class="summary-box"><h4>Total Volume</h4><div class="value" id="sumVol">GH₵ 0.00</div><div class="sub" id="subVol">debits only</div></div>
  <div class="summary-box"><h4>Average Amount</h4><div class="value" id="avgAmt">GH₵ 0.00</div><div class="sub" id="subAvg">per transaction</div></div>
  <div class="summary-box"><h4>Pending Items</h4><div class="value" id="pendCount">0</div><div class="sub" id="pendSub">need action</div></div>
</div>
<div class="panel" style="background:#fff;border:1px solid var(--border);border-radius:10px;box-shadow:var(--shadow)">
  <div style="overflow-x:auto">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Date</th>
          <th>User</th>
          <th>Title</th>
          <th>Method</th>
          <th>Status</th>
          <th>Amount</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody id="txBody"></tbody>
    </table>
  </div>
  <div id="emptyState" class="empty" style="display:none">
    <div class="icon">📄</div>
    <h3>No Transactions Found</h3>
    <p>Adjust filters or wait for new activity.</p>
  </div>
</div>
<div class="help-box">
  <strong>Tip:</strong> Use status actions to mark <em>pending</em> items as paid or failed. Export applies to currently filtered rows only.
</div>
<script src="assets/admin-utils.js"></script>
<script>
  let raw = [];
  const now = new Date();
  
  async function loadData(source='manual'){
    raw = await AdminUtils.aggregateTransactions();
    render();
    if(source==='auto') showToast('Transactions updated');
  }
  
  function applyFilters(){
    const q = document.getElementById('search').value.trim().toLowerCase();
    const method = document.getElementById('method').value;
    const type = document.getElementById('type').value;
    const status = document.getElementById('status').value;
    const range = document.getElementById('range').value;
    const sinceDays = range==='30'?30:range==='90'?90:range==='365'?365:100000;
    return raw.filter(r=>{
      const dt = new Date(r.date.replace(' ','T'));
      const ageDays = (now - dt)/(1000*60*60*24);
      if(ageDays>sinceDays) return false;
      if(q && !(r.id+' '+(r.title||'')+' '+(r.username||'')).toLowerCase().includes(q)) return false;
      if(method && r.method!==method) return false;
      if(type && r.type!==type) return false;
      if(status && r.status!==status) return false;
      return true;
    });
  }
  function formatAmt(a){return AdminUtils.formatCurrency(Math.abs(a), 'GHS');}
  function statusClass(s){return 'status-'+(s||'pending');}
  function render(){
    const rows = applyFilters();
    const body = document.getElementById('txBody');
    body.innerHTML='';
    if(!rows.length){document.getElementById('emptyState').style.display='block'} else {document.getElementById('emptyState').style.display='none'}
    let debitTotal=0; let pendingCount=0;
    rows.forEach(r=>{ if(r.amount<0) debitTotal += Math.abs(r.amount); if(r.status==='pending') pendingCount++; });
    rows.forEach(r=>{
      const tr=document.createElement('tr');
      tr.innerHTML=`<td>${r.id||''}</td>
        <td>${r.date||''}</td>
        <td>${r.username||r.userEmail}</td>
        <td>${r.title||'(no title)'}</td>
        <td>${r.method||''}</td>
        <td><span class='status-badge ${statusClass(r.status)}'>${(r.status||'pending').toUpperCase()}</span></td>
        <td style='text-align:right;font-weight:700;color:${r.amount<0?'#111':'#059669'}'>${formatAmt(r.amount)}</td>
        <td class='actions-cell'>${r.status==='pending'?`<button class='mini-btn' onclick='markPaid("${r.id}")'>Mark Paid</button><button class='mini-btn danger' onclick='markFailed("${r.id}")'>Fail</button>`:''}<button class='mini-btn' onclick='viewTx("${r.id}")'>View</button></td>`;
      body.appendChild(tr);
    });
    // Summary
    document.getElementById('sumTx').textContent = rows.length;
    document.getElementById('subTx').textContent = rows.length===1?'record':'records';
    document.getElementById('sumVol').textContent = AdminUtils.formatCurrency(debitTotal,'GHS');
    document.getElementById('avgAmt').textContent = rows.length? AdminUtils.formatCurrency(debitTotal/rows.length,'GHS'):'GH₵ 0.00';
    document.getElementById('pendCount').textContent = pendingCount;
    document.getElementById('pendSub').textContent = pendingCount? 'need action':'none pending';
  }
  function resetFilters(){['search','method','type','status','range'].forEach(id=>{if(id==='range') return; document.getElementById(id).value=''}); document.getElementById('range').value='30'; render(); }
  function exportFiltered(){ const rows=applyFilters(); AdminUtils.exportCSV(rows,'filtered-transactions.csv'); }
  async function markPaid(id){ const ok = await AdminUtils.updateTransaction(id, 'completed'); if(ok){ await loadData(); }}
  async function markFailed(id){ const ok = await AdminUtils.updateTransaction(id, 'failed'); if(ok){ await loadData(); }}
  function viewTx(id){ const tx = raw.find(t=>t.id===id); if(!tx){alert('Transaction not found');return;} alert(`Transaction Detail\n\nID: ${tx.id}\nUser: ${tx.username}\nTitle: ${tx.title}\nMethod: ${tx.method}\nStatus: ${tx.status}\nAmount: ${tx.amount}\nDate: ${tx.date}`); }
  ['search','method','type','status','range'].forEach(id=>document.getElementById(id).addEventListener('change',render));
  document.getElementById('search').addEventListener('keyup',render);
  document.getElementById('btnRefresh').addEventListener('click', ()=>loadData('manual'));

  // Auto-refresh logic with persistence and pause on hidden
  let autoTimer=null; let autoMs=30000; const KEY='admin_payments_auto_ms';
  function setAutoRefresh(ms){
    autoMs = ms|0;
    if(autoTimer){ clearInterval(autoTimer); autoTimer=null; }
    if(autoMs>0){ autoTimer=setInterval(()=>loadData('auto'), autoMs); }
  }
  function pauseAuto(){ if(autoTimer){ clearInterval(autoTimer); autoTimer=null; } }
  function resumeAuto(){ if(autoMs>0 && !autoTimer){ autoTimer=setInterval(()=>loadData('auto'), autoMs); } }
  document.addEventListener('visibilitychange', ()=>{ if(document.hidden){ pauseAuto(); } else { resumeAuto(); } });
  const sel=document.getElementById('autoRefresh');
  if(sel){
    sel.addEventListener('change', (e)=>{ const ms=parseInt(e.target.value,10)||0; localStorage.setItem(KEY, String(ms)); setAutoRefresh(ms); });
    let saved=parseInt(localStorage.getItem(KEY)||'',10); if(!Number.isFinite(saved) || saved<0){ saved=30000; }
    sel.value=String(saved); setAutoRefresh(saved);
  }

  // Toast helper
  let toastTimer=null; function showToast(msg){
    let t=document.getElementById('toast');
    if(!t){ t=document.createElement('div'); t.id='toast'; t.className='toast'; document.body.appendChild(t); }
    t.style.display = 'block';
    t.textContent = msg || 'Updated';
    t.classList.add('show');
    if(toastTimer) clearTimeout(toastTimer);
    toastTimer=setTimeout(()=>{ t.classList.remove('show'); }, 1600);
  }

  loadData('manual');
</script>
<div id="toast" class="toast" style="display:none"></div>
<?php include 'includes/footer.php'; ?>
