<?php
session_start();
$pageTitle = 'Reports';
$pageSubtitle = 'Analytics and breakdowns across all transactions';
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
	.kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-bottom:24px}
	.kpi{background:#fff;border:1px solid var(--border);border-radius:10px;padding:16px 18px;box-shadow:var(--shadow)}
	.kpi h4{margin:0 0 4px;font-size:12px;font-weight:700;color:var(--text-light);letter-spacing:.5px;text-transform:uppercase}
	.kpi .value{font-size:24px;font-weight:800;letter-spacing:-.5px}
	.kpi .sub{font-size:12px;color:var(--text-light)}
	.panel{background:#fff;border:1px solid var(--border);border-radius:10px;box-shadow:var(--shadow)}
	.panel h3{padding:14px 16px;border-bottom:1px solid var(--border);font-size:16px}
	.panel .body{padding:16px}
	.grid-2{display:grid;grid-template-columns:1fr 1fr;gap:16px}
	@media(max-width:1000px){.grid-2{grid-template-columns:1fr}}
	table{width:100%;border-collapse:collapse}
	th,td{padding:10px;border-bottom:1px solid #f3f4f6;font-size:14px;text-align:left}
	th{font-size:11px;color:var(--text-light);font-weight:600;letter-spacing:.5px;text-transform:uppercase}
	.empty{padding:40px;text-align:center;color:var(--text-light)}
	.empty .icon{font-size:48px;margin-bottom:12px}
	/* Tiny bar chart */
	.chart-wrap{padding:6px 10px}
	.bars{display:flex;align-items:flex-end;gap:6px;height:140px;border-left:1px solid #eee;border-bottom:1px solid #eee;padding:8px}
	.bar{flex:1;min-width:8px;background:rgba(229,9,20,.18);border:1px solid rgba(229,9,20,.28);border-radius:4px 4px 0 0;position:relative}
	.bar:hover{background:rgba(229,9,20,.28)}
	.bar::after{content:attr(data-tip);position:absolute;bottom:100%;left:50%;transform:translate(-50%,-6px);background:#111;color:#fff;font-size:10px;padding:4px 6px;border-radius:4px;white-space:nowrap;opacity:0;pointer-events:none}
	.bar:hover::after{opacity:1}
	.bars-x{display:flex;gap:6px;font-size:10px;color:#888;justify-content:space-between;padding:0 8px;margin-top:6px}
	.table-tools{display:flex;gap:10px;margin-bottom:10px}
	.badge{display:inline-block;padding:3px 8px;border-radius:999px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px}
	.badge.ok{background:#d1fae5;color:#065f46;border:1px solid #6ee7b7}
	.badge.warn{background:#fef3c7;color:#92400e;border:1px solid #fde68a}
	.badge.err{background:#fee2e2;color:#991b1b;border:1px solid #fecaca}
	.note{font-size:12px;color:var(--text-light)}
	.right{float:right}
	/* Auto-refresh toast */
	.toast{ position:fixed; right:16px; bottom:16px; background:#fff; color:var(--text); border:1px solid var(--border); border-radius:8px; padding:10px 12px; box-shadow:var(--shadow); opacity:0; transform:translateY(8px); transition:opacity .2s ease, transform .2s ease; z-index:1000 }
	.toast.show{ opacity:1; transform:translateY(0) }
</style>

<div class="page-tools">
	<div class="filter-group">
		<select id="range">
			<option value="30">Last 30 days</option>
			<option value="90">Last 90 days</option>
			<option value="365">Last year</option>
			<option value="all">All time</option>
		</select>
		<select id="successFilter">
			<option value="">All statuses</option>
			<option value="success">Success only</option>
			<option value="failed">Failed only</option>
			<option value="pending">Pending only</option>
		</select>
		<select id="direction">
			<option value="both">Both inflow/outflow</option>
			<option value="out">Outflow (debits)</option>
			<option value="in">Inflow (credits)</option>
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
		<button class="btn-primary" onclick="exportAll()">Export CSV</button>
		<button class="btn-outline" onclick="window.print()">Print</button>
	</div>
  
</div>

<div class="kpis">
	<div class="kpi"><h4>Total Transactions</h4><div class="value" id="kTx">0</div><div class="sub" id="kTxSub">records</div></div>
	<div class="kpi"><h4>Total Outflow</h4><div class="value" id="kOut">GH₵ 0.00</div><div class="sub">debits</div></div>
	<div class="kpi"><h4>Total Inflow</h4><div class="value" id="kIn">GH₵ 0.00</div><div class="sub">credits</div></div>
	<div class="kpi"><h4>Net</h4><div class="value" id="kNet">GH₵ 0.00</div><div class="sub">in - out</div></div>
	<div class="kpi"><h4>Success Rate</h4><div class="value" id="kRate">0%</div><div class="sub note">paid/sent vs total</div></div>
	<div class="kpi"><h4>Avg Ticket</h4><div class="value" id="kAvg">GH₵ 0.00</div><div class="sub">per transaction</div></div>
  
</div>

<div class="panel">
	<h3>30-day Trend</h3>
	<div class="body">
		<div class="chart-wrap">
			<div class="bars" id="bars"></div>
			<div class="bars-x" id="barsx"></div>
		</div>
		<div class="note">Bars show total absolute amount per day after filters. Hover for details.</div>
	</div>
</div>

<div class="grid-2" style="margin-top:16px">
	<div class="panel">
		<h3>By Method <span class="right"><button class="btn-outline" onclick="exportGroup('method')">Export</button></span></h3>
		<div class="body">
			<div class="table-wrap">
				<table>
					<thead><tr><th>Method</th><th>Count</th><th>Total</th></tr></thead>
					<tbody id="tMethod"></tbody>
				</table>
			</div>
		</div>
	</div>
	<div class="panel">
		<h3>By Status <span class="right"><button class="btn-outline" onclick="exportGroup('status')">Export</button></span></h3>
		<div class="body">
			<div class="table-wrap">
				<table>
					<thead><tr><th>Status</th><th>Count</th><th>Total</th></tr></thead>
					<tbody id="tStatus"></tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<div class="panel" style="margin-top:16px">
	<h3>By Type <span class="right"><button class="btn-outline" onclick="exportGroup('type')">Export</button></span></h3>
	<div class="body">
		<div class="table-wrap">
			<table>
				<thead><tr><th>Type</th><th>Count</th><th>Total</th></tr></thead>
				<tbody id="tType"></tbody>
			</table>
		</div>
	</div>
	<div class="body note">Totals represent sum of absolute amounts for entries matching current filters and grouping bucket.</div>
</div>

<div id="emptyState" class="empty" style="display:none">
	<div class="icon">📊</div>
	<h3>No data for the selected period</h3>
	<p>Try expanding the range or removing filters.</p>
</div>

<script src="assets/admin-utils.js"></script>
<script>
	// Helpers
	function parseDate(s){
		if(!s) return new Date(0);
		// Support 'YYYY-MM-DD HH:mm:ss' and ISO
		return new Date(s.includes('T')?s:s.replace(' ','T'));
	}
	function isSuccess(status){ return status==='paid' || status==='sent'; }
	function withinRange(dt, days){ if(days==='all') return true; const now=new Date(); const ms=Number(days)*24*3600*1000; return (now - dt) <= ms; }
	function directionMatch(amount, dir){ return dir==='both' || (dir==='out' && amount<0) || (dir==='in' && amount>0); }
	function applyFilters(rows){
		const range=document.getElementById('range').value;
		const sFilt=document.getElementById('successFilter').value;
		const dir=document.getElementById('direction').value;
		return rows.filter(r=>{
			const dt=parseDate(r.date);
			if(!withinRange(dt, range)) return false;
			if(sFilt==='success' && !isSuccess(r.status)) return false;
			if(sFilt==='failed' && r.status!=='failed') return false;
			if(sFilt==='pending' && r.status!=='pending') return false;
			if(!directionMatch(r.amount||0, dir)) return false;
			return true;
		});
	}
	function sumAbs(list){return list.reduce((a,b)=>a+Math.abs(Number(b)||0),0)}
	function formatAmt(a){return AdminUtils.formatCurrency(a,'GHS')}
	function groupBy(list, key){
		const map={};
		list.forEach(it=>{
			const k=(it[key]||'unknown');
			if(!map[k]) map[k]=[];
			map[k].push(it);
		});
		return map;
	}
	function renderGroups(list, key, bodyId){
		const map=groupBy(list,key);
		const rows=Object.entries(map).map(([k,arr])=>({k, count:arr.length, total: sumAbs(arr.map(x=>x.amount))}));
		rows.sort((a,b)=>b.total-a.total);
		const body=document.getElementById(bodyId);
		body.innerHTML='';
		rows.forEach(r=>{
			const tr=document.createElement('tr');
			tr.innerHTML=`<td>${r.k}</td><td>${r.count}</td><td style='text-align:right;font-weight:700'>${formatAmt(r.total)}</td>`;
			body.appendChild(tr);
		});
	}
	function exportGroup(key){
		const list = applyFilters(window.__raw||[]);
		const map = groupBy(list,key);
		const rows = Object.entries(map).map(([k,arr])=>({[key]:k, count:arr.length, total: sumAbs(arr.map(x=>x.amount))}));
		AdminUtils.exportCSV(rows, `by-${key}.csv`);
	}
	function exportAll(){
		const list = applyFilters(window.__raw||[]);
		AdminUtils.exportCSV(list, 'transactions-filtered.csv');
	}
	function renderKpis(rows){
		const total=rows.length;
		const out=sumAbs(rows.filter(r=>r.amount<0).map(r=>r.amount));
		const inflow=sumAbs(rows.filter(r=>r.amount>0).map(r=>r.amount));
		const success=rows.filter(r=>isSuccess(r.status)).length;
		const rate= total? Math.round((success/total)*100):0;
		const avg= total? (sumAbs(rows.map(r=>r.amount))/total):0;
		document.getElementById('kTx').textContent=total;
		document.getElementById('kTxSub').textContent = total===1?'record':'records';
		document.getElementById('kOut').textContent=formatAmt(out);
		document.getElementById('kIn').textContent=formatAmt(inflow);
		document.getElementById('kNet').textContent=formatAmt(inflow-out);
		document.getElementById('kRate').textContent=rate+'%';
		document.getElementById('kAvg').textContent=formatAmt(avg);
	}
	function buildDays(range){
		const n = range==='all'?30:Number(range);
		const days=[]; const now=new Date();
		for(let i=n-1;i>=0;i--){ const d=new Date(now - i*24*3600*1000); const key=d.toISOString().slice(0,10); days.push(key); }
		return days;
	}
	function renderTrend(rows){
		const range=document.getElementById('range').value;
		const days=buildDays(range);
		const sums=days.map(day=>{
			const dayRows=rows.filter(r=> (parseDate(r.date).toISOString().slice(0,10)===day));
			return sumAbs(dayRows.map(r=>r.amount));
		});
		const max=Math.max(1, ...sums);
		const bars=document.getElementById('bars');
		const barsx=document.getElementById('barsx');
		bars.innerHTML=''; barsx.innerHTML='';
		sums.forEach((v,i)=>{
			const h=Math.round((v/max)*100);
			const b=document.createElement('div'); b.className='bar'; b.style.height=h+'%'; b.setAttribute('data-tip', `${days[i]} • ${formatAmt(v)}`);
			bars.appendChild(b);
		});
		// x labels: show roughly 6 evenly spaced labels
		const labelCount=6; for(let i=0;i<labelCount;i++){ const idx=Math.round((i*(days.length-1))/(labelCount-1)); const span=document.createElement('span'); span.textContent=days[idx].slice(5).replace('-','/'); barsx.appendChild(span); }
	}
	function resetFilters(){ document.getElementById('range').value='30'; document.getElementById('successFilter').value=''; document.getElementById('direction').value='both'; render(); }
	function render(){
		const raw = window.__raw || [];
		const rows = applyFilters(raw);
		const empty = document.getElementById('emptyState');
		empty.style.display = rows.length? 'none':'block';
		renderKpis(rows);
		renderTrend(rows);
		renderGroups(rows,'method','tMethod');
		renderGroups(rows,'status','tStatus');
		renderGroups(rows,'type','tType');
	}
		// Auto-refresh + data loading
		async function loadData(source='manual'){
			try{
				window.__raw = await AdminUtils.aggregateTransactions();
				render();
				if(source==='auto') showToast('Reports updated');
			}catch(e){
				console.error('Failed to load report data', e);
			}
		}

		let autoTimer=null; let autoMs=30000;
		function setAutoRefresh(ms){
			autoMs = ms|0;
			if(autoTimer){ clearInterval(autoTimer); autoTimer=null; }
			if(autoMs>0){ autoTimer=setInterval(()=>loadData('auto'), autoMs); }
		}
		function pauseAuto(){ if(autoTimer){ clearInterval(autoTimer); autoTimer=null; } }
		function resumeAuto(){ if(autoMs>0 && !autoTimer){ autoTimer=setInterval(()=>loadData('auto'), autoMs); } }
		document.addEventListener('visibilitychange', ()=>{ if(document.hidden){ pauseAuto(); } else { resumeAuto(); } });

		// Toast helper
		let toastTimer=null; function showToast(msg){
			let t=document.getElementById('toast');
			if(!t){ t=document.createElement('div'); t.id='toast'; t.className='toast'; document.body.appendChild(t); }
			t.textContent = msg || 'Updated';
			t.classList.add('show');
			if(toastTimer) clearTimeout(toastTimer);
			toastTimer=setTimeout(()=>{ t.classList.remove('show'); }, 1600);
		}

		// Init
		(async function(){
			try{
				['range','successFilter','direction'].forEach(id=>document.getElementById(id).addEventListener('change',render));
				const btn=document.getElementById('btnRefresh'); if(btn) btn.addEventListener('click', ()=>loadData('manual'));
				const sel=document.getElementById('autoRefresh');
				const KEY='admin_reports_auto_ms';
				if(sel){
					sel.addEventListener('change', (e)=>{ const ms=parseInt(e.target.value,10)||0; localStorage.setItem(KEY, String(ms)); setAutoRefresh(ms); });
					let saved=parseInt(localStorage.getItem(KEY)||'',10); if(!Number.isFinite(saved) || saved<0){ saved=30000; }
					sel.value=String(saved); setAutoRefresh(saved);
				}
				await loadData('manual');
			}catch(e){
				console.error('Failed to load report data', e);
			}
		})();
</script>
<div id="toast" class="toast" style="display:none"></div>
<?php include 'includes/footer.php'; ?>

