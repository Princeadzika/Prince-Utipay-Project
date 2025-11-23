<?php
session_start();
$pageTitle = 'Schedules';
$pageSubtitle = 'All user scheduled bill payments';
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
  .status-scheduled{background:#dbeafe;color:#1e40af;border:1px solid #93c5fd}
  .status-processing{background:#fef3c7;color:#92400e;border:1px solid #fde68a}
  .status-completed{background:#d1fae5;color:#065f46;border:1px solid #6ee7b7}
  .status-failed{background:#fee2e2;color:#991b1b;border:1px solid #fecaca}
  .status-cancelled{background:#e5e7eb;color:#374151;border:1px solid #d1d5db}
  .actions-cell button{margin-right:6px}
  .mini-btn{background:#fff;border:1px solid var(--border);border-radius:8px;padding:6px 10px;font-size:11px;font-weight:600;cursor:pointer}
  .mini-btn:hover{background:#f3f3f3}
  .mini-btn.danger{color:var(--danger);border-color:var(--danger)}
  .mini-btn.danger:hover{background:#fee2e2}
  .empty{padding:40px;text-align:center;color:var(--text-light)}
  .empty .icon{font-size:48px;margin-bottom:12px}
  /* Toast */
  .toast{ position:fixed; right:16px; bottom:16px; background:#fff; color:var(--text); border:1px solid var(--border); border-radius:8px; padding:10px 12px; box-shadow:var(--shadow); opacity:0; transform:translateY(8px); transition:opacity .2s ease, transform .2s ease; z-index:1000 }
  .toast.show{ opacity:1; transform:translateY(0) }
</style>
<div class="page-tools">
  <div class="filter-group">
    <input type="text" id="search" placeholder="Search ID, user, bill label..." />
    <select id="status">
      <option value="">Status</option>
      <option value="scheduled">Scheduled</option>
      <option value="processing">Processing</option>
      <option value="completed">Completed</option>
      <option value="failed">Failed</option>
      <option value="cancelled">Cancelled</option>
    </select>
    <select id="recurrence">
      <option value="">Recurrence</option>
      <option value="once">One-time</option>
      <option value="weekly">Weekly</option>
      <option value="monthly">Monthly</option>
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
    <button class="btn-outline" onclick="resetFilters()">Reset</button>
    <button class="btn-outline" onclick="window.print()">Print</button>
    <button class="btn-primary" id="refreshBtn" title="Refresh list">Refresh</button>
  </div>
</div>
<div class="summary-bar">
  <div class="summary-box"><h4>Total Schedules</h4><div class="value" id="sumCount">0</div><div class="sub" id="subCount">records</div></div>
  <div class="summary-box"><h4>Next 7 Days</h4><div class="value" id="sumUpcoming">0</div><div class="sub">scheduled</div></div>
  <div class="summary-box"><h4>Active</h4><div class="value" id="sumActive">0</div><div class="sub">not cancelled</div></div>
</div>
<div class="panel" style="background:#fff;border:1px solid var(--border);border-radius:10px;box-shadow:var(--shadow)">
  <div style="overflow-x:auto">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Next Run</th>
          <th>User</th>
          <th>Bill</th>
          <th>Recurrence</th>
          <th>Status</th>
          <th>Amount</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody id="schBody"></tbody>
    </table>
  </div>
  <div id="emptyState" class="empty" style="display:none">
    <div class="icon">🗓️</div>
    <h3>No Schedules Found</h3>
    <p>Adjust filters or wait for new schedules.</p>
    <div style="margin-top:10px;font-size:12px;color:#6b7280">
      Tips:
      <br/>• Ensure users created schedules successfully (future date/time, amount > 0)
      <br/>• Confirm table exists: <code>scheduled_bills</code> in database <code>utipay_db</code>
      <br/>• Try the API directly while logged in: <code>../src/api/admin/scheduled_bills.php?action=list</code>
    </div>
  </div>
</div>
<script src="assets/admin-utils.js?v=1"></script>
<script>
  // Fallbacks if AdminUtils wasn't loaded or missing methods (cache or load issues)
  (function(){
    if (!window.AdminUtils) { window.AdminUtils = {}; }
    if (typeof window.AdminUtils.fetchSchedules !== 'function') {
      window.AdminUtils.fetchSchedules = async function(filters={}){
        try{
          const params = new URLSearchParams();
          Object.entries(filters).forEach(([k,v])=>{ if(v!==undefined && v!==null && v!=='') params.append(k,v); });
          const url = '../src/api/admin/scheduled_bills.php?action=list&'+params.toString();
          const res = await fetch(url + (url.includes('?')?'&':'?') + '_=' + Date.now(), { credentials:'include', cache:'no-store' });
          const json = await res.json();
          if(!res.ok || !json.success){ throw new Error(json && json.message || 'Failed to load schedules'); }
          const items = json.data?.items || json.data || [];
          return { items, total: (json.pagination && json.pagination.total) || items.length };
        }catch(e){ console.error('fetchSchedules fallback error:', e); return { items:[], total:0 }; }
      };
    }
    if (typeof window.AdminUtils.cancelSchedule !== 'function') {
      window.AdminUtils.cancelSchedule = async function(id){
        try{
          const res = await fetch('../src/api/admin/scheduled_bills.php', { method:'POST', credentials:'include', headers:{'Content-Type':'application/json'}, body: JSON.stringify({ id, op:'cancel' }) });
          const json = await res.json();
          return res.ok && json.success;
        }catch(e){ console.error('cancelSchedule fallback error:', e); return false; }
      };
    }
    if (typeof window.AdminUtils.updateScheduleStatus !== 'function') {
      window.AdminUtils.updateScheduleStatus = async function(id,status){
        try{
          const res = await fetch('../src/api/admin/scheduled_bills.php', { method:'POST', credentials:'include', headers:{'Content-Type':'application/json'}, body: JSON.stringify({ id, status }) });
          const json = await res.json();
          return res.ok && json.success;
        }catch(e){ console.error('updateScheduleStatus fallback error:', e); return false; }
      };
    }
  })();
  let raw = [];
  function noCache(url){ return url + (url.includes('?')?'&':'?') + '_=' + Date.now(); }
  async function loadData(source='manual'){
    const filters = {};
    const status = document.getElementById('status').value; if(status) filters.status = status;
    const rec = document.getElementById('recurrence').value; if(rec) filters.recurrence = rec;
    const { items } = await AdminUtils.fetchSchedules(filters);
    raw = items.map(r=>({
      id: r.id,
      next: r.next_run_at || r.scheduled_at,
      user: r.user_name || r.user_email || '',
      bill: (r.bill_label || '').trim() || r.bill_type,
      recurrence: r.recurrence,
      status: r.status,
      amount: Number(r.amount)||0,
      currency: r.currency || 'GHS'
    }));
    render();
    if(source==='auto') showToast('Schedules updated');
  }
  function applyFilters(){
    const q = document.getElementById('search').value.trim().toLowerCase();
    return raw.filter(r=>{
      if(!q) return true;
      return (r.id+" "+r.user+" "+r.bill).toLowerCase().includes(q);
    });
  }
  function statusClass(s){ return 'status-'+(s||'scheduled'); }
  function render(){
    const rows = applyFilters();
    const body = document.getElementById('schBody');
    body.innerHTML = '';
    if(!rows.length){ document.getElementById('emptyState').style.display='block'; }
    else { document.getElementById('emptyState').style.display='none'; }

    let upcoming = 0; let active = 0;
    const now = new Date(); const next7 = new Date(); next7.setDate(now.getDate()+7);

    rows.forEach(r=>{
      const dt = r.next ? new Date(r.next) : null;
      if(r.status !== 'cancelled') active++;
      if(dt && dt >= now && dt <= next7) upcoming++;
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${r.id}</td>
        <td>${r.next ? new Date(r.next).toLocaleString() : ''}</td>
        <td>${r.user}</td>
        <td>${r.bill}</td>
        <td>${(r.recurrence||'once').toUpperCase()}</td>
        <td><span class="status-badge ${statusClass(r.status)}">${(r.status||'scheduled').toUpperCase()}</span></td>
        <td style="text-align:right;font-weight:700;">${AdminUtils.formatCurrency(r.amount, r.currency)}</td>
        <td class="actions-cell">${r.status!=='cancelled'?`<button class="mini-btn" onclick="cancel(${r.id})">Cancel</button>`:''}</td>
      `;
      body.appendChild(tr);
    });

    document.getElementById('sumCount').textContent = rows.length;
    document.getElementById('subCount').textContent = rows.length===1?'record':'records';
    document.getElementById('sumUpcoming').textContent = upcoming;
    document.getElementById('sumActive').textContent = active;
  }
  function resetFilters(){ document.getElementById('search').value=''; document.getElementById('status').value=''; document.getElementById('recurrence').value=''; loadData(); }
  async function cancel(id){
    if(!confirm('Cancel this schedule?')) return;
    const ok = await AdminUtils.cancelSchedule(id);
    if(ok){ await loadData(); }
    else{ alert('Failed to cancel schedule'); }
  }
  document.getElementById('search').addEventListener('keyup', render);
  document.getElementById('status').addEventListener('change', loadData);
  document.getElementById('recurrence').addEventListener('change', loadData);
  document.getElementById('refreshBtn').addEventListener('click', ()=>loadData('manual'));
  // Auto-refresh selector with persistence
  let autoTimer=null; let autoMs=30000;
  function setAutoRefresh(ms){
    autoMs = ms|0;
    if(autoTimer){ clearInterval(autoTimer); autoTimer=null; }
    if(autoMs>0){ autoTimer=setInterval(()=>loadData('auto'), autoMs); }
  }
  function pauseAuto(){ if(autoTimer){ clearInterval(autoTimer); autoTimer=null; } }
  function resumeAuto(){ if(autoMs>0 && !autoTimer){ autoTimer=setInterval(()=>loadData('auto'), autoMs); } }
  document.addEventListener('visibilitychange', ()=>{ if(document.hidden){ pauseAuto(); } else { resumeAuto(); } });
  const sel=document.getElementById('autoRefresh');
  const KEY='admin_schedules_auto_ms';
  if(sel){
    sel.addEventListener('change', (e)=>{ const ms=parseInt(e.target.value,10)||0; localStorage.setItem(KEY, String(ms)); setAutoRefresh(ms); });
    let saved=parseInt(localStorage.getItem(KEY)||'',10); if(!Number.isFinite(saved) || saved<0){ saved=30000; }
    sel.value=String(saved); setAutoRefresh(saved);
  }
  // Toast helper
  let toastTimer=null; function showToast(msg){
    let t=document.getElementById('toast');
    if(!t){ t=document.createElement('div'); t.id='toast'; t.className='toast'; document.body.appendChild(t); }
    t.textContent = msg || 'Updated';
    t.classList.add('show');
    if(toastTimer) clearTimeout(toastTimer);
    toastTimer=setTimeout(()=>{ t.classList.remove('show'); }, 1600);
  }
  loadData('manual');
</script>
<div id="toast" class="toast" style="display:none"></div>
<?php include 'includes/footer.php'; ?>
