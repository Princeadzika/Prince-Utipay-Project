<?php
session_start();
$pageTitle = 'Services';
$pageSubtitle = 'Configure billable services & fee rules';
include 'includes/header.php';
?>
<style>
  .layout{display:grid;grid-template-columns:280px 1fr;gap:24px}
  @media(max-width:960px){.layout{grid-template-columns:1fr}}
  .panel{background:#fff;border:1px solid var(--border);border-radius:10px;padding:20px 22px;box-shadow:var(--shadow);}
  h3{margin:0 0 14px;font-size:18px;font-weight:700}
  label{display:block;font-size:12px;font-weight:600;letter-spacing:.5px;text-transform:uppercase;color:var(--text-light);margin-bottom:4px}
  input[type=text],input[type=number],select{width:100%;padding:10px 12px;border:1px solid var(--border);border-radius:8px;background:#fff;font:inherit;font-size:14px;margin-bottom:14px}
  input:focus,select:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px rgba(229,9,20,.12)}
  .btn-primary{background:var(--accent);color:#fff;border:none;padding:11px 18px;border-radius:8px;font-weight:600;font-size:14px;cursor:pointer}
  .btn-primary:hover{background:var(--accent-hover)}
  .btn-outline{background:#fff;color:var(--accent);border:1px solid var(--accent);padding:10px 18px;border-radius:8px;font-weight:600;font-size:14px;cursor:pointer}
  .btn-outline:hover{background:#fff5f5}
  .list-toolbar{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:14px}
  .services-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:16px}
  .service-card{border:1px solid var(--border);background:#fff;border-radius:12px;padding:14px 16px;display:flex;flex-direction:column;gap:8px;position:relative;box-shadow:var(--shadow);}
  .service-card h4{margin:0;font-size:16px;font-weight:700;letter-spacing:-.3px}
  .badge{display:inline-block;padding:3px 10px;border-radius:999px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px}
  .badge.active{background:#d1fae5;color:#065f46;border:1px solid #6ee7b7}
  .badge.inactive{background:#fee2e2;color:#991b1b;border:1px solid #fecaca}
  .fee-pill{background:#1f2937;color:#fff;font-size:11px;font-weight:600;padding:4px 8px;border-radius:6px;display:inline-flex;align-items:center;gap:4px}
  .actions{display:flex;flex-wrap:wrap;gap:6px;margin-top:6px}
  .mini-btn{background:#fff;border:1px solid var(--border);border-radius:8px;padding:6px 10px;font-size:11px;font-weight:600;cursor:pointer}
  .mini-btn:hover{background:#f3f3f3}
  .mini-btn.danger{color:var(--danger);border-color:var(--danger)}
  .mini-btn.danger:hover{background:#fee2e2}
  .empty{padding:40px;text-align:center;color:var(--text-light)}
  .empty .icon{font-size:48px;margin-bottom:12px}
  .switcher{display:flex;gap:16px;margin-bottom:14px}
  .switcher button{flex:1}
  .filter-input{flex:1;min-width:220px}
  .help{font-size:12px;color:var(--text-light);line-height:1.5;margin-top:4px}
  .modal-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.45);display:flex;align-items:flex-start;justify-content:center;padding-top:60px;z-index:300}
  .modal{background:#fff;border-radius:14px;width:100%;max-width:520px;padding:24px 26px;border:1px solid var(--border);box-shadow:var(--shadow-md)}
  .modal h3{margin-top:0}
  .close-x{position:absolute;top:14px;right:16px;font-size:20px;font-weight:700;cursor:pointer;color:#444}
  .close-x:hover{color:#000}
</style>
<div class="layout">
  <div class="panel">
    <h3>Create / Edit Service</h3>
    <form id="serviceForm">
      <input type="hidden" id="svcId" />
      <label>Name</label>
      <input type="text" id="svcName" placeholder="e.g. Electricity Bill" required />
      <label>Category</label>
      <select id="svcCategory" required>
        <option value="utilities">Utilities</option>
        <option value="telecom">Telecom</option>
        <option value="government">Government</option>
        <option value="commerce">Commerce</option>
        <option value="other">Other</option>
      </select>
      <label>Fee Type</label>
      <select id="svcFeeType" required>
        <option value="flat">Flat</option>
        <option value="percent">Percent</option>
        <option value="tiered">Tiered</option>
      </select>
      <div id="tierContainer" style="display:none">
        <label>Tier JSON (min,max,fee)</label>
        <input type="text" id="svcTierJson" placeholder='[{"min":0,"max":100,"fee":2},{"min":100,"max":500,"fee":5}]' />
        <div class="help">Provide an array of bracket objects for tiered fee calculations.</div>
      </div>
      <label>Fee Value</label>
      <input type="number" id="svcFeeValue" step="0.01" placeholder="e.g. 2.5" required />
      <label>Status</label>
      <select id="svcActive" required>
        <option value="1">Active</option>
        <option value="0">Inactive</option>
      </select>
      <div class="help">Percent fees apply to transaction amount. Flat is a fixed charge. Tiered uses the first matching bracket.</div>
      <div style="display:flex;gap:10px;margin-top:6px">
        <button type="submit" class="btn-primary" style="flex:1">Save Service</button>
        <button type="button" onclick="resetForm()" class="btn-outline">Clear</button>
      </div>
    </form>
  </div>
  <div class="panel" style="position:relative">
    <h3>Services Catalog</h3>
    <div class="list-toolbar">
      <input type="text" id="filter" class="filter-input" placeholder="Search name or category" />
      <select id="filterCategory">
        <option value="">All Categories</option>
        <option value="utilities">Utilities</option>
        <option value="telecom">Telecom</option>
        <option value="government">Government</option>
        <option value="commerce">Commerce</option>
        <option value="other">Other</option>
      </select>
      <select id="filterStatus">
        <option value="">All Status</option>
        <option value="1">Active</option>
        <option value="0">Inactive</option>
      </select>
      <button class="btn-outline" onclick="exportServices()">Export CSV</button>
      <button class="btn-primary" onclick="openPricingModal()">Bulk Pricing</button>
    </div>
    <div id="servicesGrid" class="services-grid"></div>
    <div id="emptyState" class="empty" style="display:none">
      <div class="icon">📦</div>
      <h3>No Services Found</h3>
      <p>Create new services or adjust filters.</p>
    </div>
  </div>
</div>
<div id="pricingModal" style="display:none"></div>
<script>
  const STORAGE_KEY = 'utipay_services';
  function loadServices(){
    try{return JSON.parse(localStorage.getItem(STORAGE_KEY))||[]}catch(e){return []}
  }
  function saveServices(list){localStorage.setItem(STORAGE_KEY,JSON.stringify(list));}
  function resetForm(){document.getElementById('serviceForm').reset();document.getElementById('svcId').value='';document.getElementById('tierContainer').style.display='none';}
  function randId(){return 'SVC'+Math.random().toString(36).slice(2,9).toUpperCase();}
  function exportServices(){
    const rows = applyFilters();
    const header = ['id','name','category','feeType','feeValue','active'];
    const csv = [header.join(',')].concat(rows.map(r=>[r.id,r.name,r.category,r.feeType,r.feeValue,r.active?'active':'inactive'].join(','))).join('\n');
    const blob = new Blob([csv],{type:'text/csv'});const a=document.createElement('a');a.href=URL.createObjectURL(blob);a.download='services.csv';a.click();
  }
  function openPricingModal(){
    const modal=document.getElementById('pricingModal');
    modal.innerHTML=`<div class='modal-backdrop' onclick='closePricingModal(event)'>
      <div class='modal' onclick='event.stopPropagation()'>
        <div class='close-x' onclick='closePricingModal()'>&times;</div>
        <h3>Bulk Pricing Adjustments</h3>
        <p style='font-size:13px;color:var(--text-light)'>Apply a percent increase/decrease or override for a category.</p>
        <label>Category Scope</label>
        <select id='bulkCategory'><option value=''>All</option><option value='utilities'>Utilities</option><option value='telecom'>Telecom</option><option value='government'>Government</option><option value='commerce'>Commerce</option><option value='other'>Other</option></select>
        <label>Operation</label>
        <select id='bulkOp'><option value='increase'>Increase %</option><option value='decrease'>Decrease %</option><option value='override'>Override Flat</option></select>
        <label>Value</label>
        <input type='number' id='bulkValue' step='0.01' placeholder='e.g. 5' />
        <div style='display:flex;gap:10px;margin-top:10px'>
          <button class='btn-primary' onclick='applyBulk()' style='flex:1'>Apply</button>
          <button class='btn-outline' onclick='closePricingModal()'>Cancel</button>
        </div>
      </div>
    </div>`;
    modal.style.display='block';
  }
  function closePricingModal(){document.getElementById('pricingModal').style.display='none';}
  function applyBulk(){
    const cat=document.getElementById('bulkCategory').value;const op=document.getElementById('bulkOp').value;const val=parseFloat(document.getElementById('bulkValue').value||'0');
    if(!val && op!=='override'){alert('Enter a value');return;}
    let list=loadServices();
    list=list.map(s=>{if(cat && s.category!==cat) return s; const copy={...s}; if(op==='increase'){copy.feeValue = parseFloat((copy.feeValue*(1+val/100)).toFixed(2));} else if(op==='decrease'){copy.feeValue = parseFloat((copy.feeValue*(1-val/100)).toFixed(2));} else if(op==='override'){copy.feeValue = val;} return copy;});
    saveServices(list);closePricingModal();renderServices();}
  function applyFilters(){
    const text=document.getElementById('filter').value.trim().toLowerCase();
    const cat=document.getElementById('filterCategory').value;
    const status=document.getElementById('filterStatus').value;
    return loadServices().filter(s=>{
      if(text && !(s.name+' '+s.category).toLowerCase().includes(text)) return false;
      if(cat && s.category!==cat) return false;
      if(status && String(s.active?1:0)!==status) return false;
      return true;
    });
  }
  function renderServices(){
    const list=applyFilters();
    const grid=document.getElementById('servicesGrid');
    grid.innerHTML='';
    if(!list.length){document.getElementById('emptyState').style.display='block';return;} else {document.getElementById('emptyState').style.display='none';}
    list.forEach(s=>{
      const card=document.createElement('div');card.className='service-card';
      card.innerHTML=`<h4>${s.name}</h4>
        <div><span class='badge ${s.active?'active':'inactive'}'>${s.active?'Active':'Inactive'}</span></div>
        <div style='display:flex;flex-wrap:wrap;gap:6px;margin-top:4px'>
          <span class='fee-pill'>${s.feeType==='percent'?s.feeValue+'%':'GH₵ '+s.feeValue}</span>
          <span class='fee-pill' style='background:#374151'>${s.category}</span>
        </div>
        <div class='actions'>
          <button class='mini-btn' onclick='editService("${s.id}")'>Edit</button>
          <button class='mini-btn' onclick='toggleActive("${s.id}")'>${s.active?'Deactivate':'Activate'}</button>
          <button class='mini-btn danger' onclick='deleteService("${s.id}")'>Delete</button>
        </div>`;
      grid.appendChild(card);
    });
  }
  function editService(id){const svc=loadServices().find(s=>s.id===id);if(!svc){alert('Service not found');return;}document.getElementById('svcId').value=svc.id;document.getElementById('svcName').value=svc.name;document.getElementById('svcCategory').value=svc.category;document.getElementById('svcFeeType').value=svc.feeType;document.getElementById('svcFeeValue').value=svc.feeValue;document.getElementById('svcActive').value=svc.active?1:0; if(svc.feeType==='tiered'){document.getElementById('tierContainer').style.display='block';document.getElementById('svcTierJson').value=JSON.stringify(svc.tiers||[]);} else {document.getElementById('tierContainer').style.display='none';}}
  function toggleActive(id){let list=loadServices();list=list.map(s=>{if(s.id===id){s.active=!s.active;} return s;});saveServices(list);renderServices();}
  function deleteService(id){if(!confirm('Delete service?')) return; let list=loadServices().filter(s=>s.id!==id);saveServices(list);renderServices();}
  document.getElementById('svcFeeType').addEventListener('change',e=>{const v=e.target.value;document.getElementById('tierContainer').style.display=v==='tiered'?'block':'none';});
  document.getElementById('serviceForm').addEventListener('submit',e=>{
    e.preventDefault();
    const id=document.getElementById('svcId').value||randId();
    const name=document.getElementById('svcName').value.trim();
    const category=document.getElementById('svcCategory').value;
    const feeType=document.getElementById('svcFeeType').value;
    const feeValue=parseFloat(document.getElementById('svcFeeValue').value||'0');
    const active=document.getElementById('svcActive').value==='1';
    let tiers=[]; if(feeType==='tiered'){const raw=document.getElementById('svcTierJson').value.trim(); if(raw){try{tiers=JSON.parse(raw);}catch(err){alert('Invalid tier JSON');return;}}}
    if(!name){alert('Name required');return;}
    if(feeType!=='tiered' && !feeValue){alert('Fee value required');return;}
    let list=loadServices();
    const existingIdx=list.findIndex(s=>s.id===id);
    const svc={id,name,category,feeType,feeValue,active,tiers};
    if(existingIdx>-1){list[existingIdx]=svc;} else {list.push(svc);} 
    saveServices(list);resetForm();renderServices();
  });
  ['filter','filterCategory','filterStatus'].forEach(id=>document.getElementById(id).addEventListener('input',renderServices));
  renderServices();
</script>
<?php include 'includes/footer.php'; ?>
