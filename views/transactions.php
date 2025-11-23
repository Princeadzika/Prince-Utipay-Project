<?php
$pageTitle = 'Transactions';
include __DIR__ . '/layouts/header.php';
?>
<style>
		:root{ --bg:#fafafa; --surface:#fff; --border:#e6e6e6; --text:#222; --text-light:#6b6b6b; --accent:#E50914; --accent-hover:#b8070f; --radius:10px; --shadow:0 2px 8px rgba(0,0,0,.04); --soft:#f3f4f6; --success:#059669; --danger:#ef4444; }
		*{ box-sizing:border-box }
		body{ margin:0; font-family:'Inter',system-ui,sans-serif; background:var(--bg); color:var(--text); }
		.page{ max-width:1180px; margin:24px auto; padding:0 24px; }
		.topbar{ display:flex; align-items:center; justify-content:space-between; margin-bottom:16px; }
		.topbar h1{ margin:0; font-size:22px; font-weight:700; color:var(--text) }
		.sub{ font-size:13px; color:var(--text-light) }
		.panel{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow) }
		.panel .inner{ padding:16px 18px }
		.filters{ display:grid; grid-template-columns: 1fr 200px 200px 180px 180px; gap:10px; }
		.filters input, .filters select{ width:100%; padding:10px 12px; border:1px solid var(--border); border-radius:8px; background:var(--surface); color:var(--text) }
		.actions{ display:flex; gap:10px; flex-wrap:wrap }
		.btn{ display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:10px 12px; border-radius:10px; border:1px solid var(--border); background:var(--surface); color:var(--text); font-weight:600; cursor:pointer; transition:.2s }
		.btn:hover{ background:var(--soft); border-color:var(--accent) }
		.btn.primary{ background:var(--accent); border-color:var(--accent); color:#fff }
		.btn.primary:hover{ background:var(--accent-hover) }

		table{ width:100%; border-collapse:collapse; background:var(--surface) }
		th, td{ text-align:left; padding:12px 10px; border-bottom:1px solid var(--border); font-size:14px; color:var(--text) }
		th{ font-size:12px; color:var(--text-light); font-weight:600; text-transform:uppercase; letter-spacing:.4px }
		.badge{ font-size:11px; font-weight:700; border-radius:999px; padding:4px 8px; display:inline-block }
		.paid{ color:#0f5132; background:#d1e7dd; border:1px solid #badbcc }
		.sent{ color:#1d4ed8; background:#dbeafe; border:1px solid #bfdbfe }
		.failed{ color:#991b1b; background:#fee2e2; border:1px solid #fecaca }
		.pending{ color:#92400e; background:#fef3c7; border:1px solid #fde68a }
		.amount.negative{ color:var(--danger); font-weight:700 }
		.amount.positive{ color:var(--success); font-weight:700 }
		.mini-btn{ background:var(--surface); border:1px solid var(--border); border-radius:8px; padding:6px 10px; font-size:11px; font-weight:600; cursor:pointer; color:var(--text) }
		.mini-btn:hover{ background:#f3f3f3 }

		/* Empty state */
		.empty{ padding:34px 16px; text-align:center; color:var(--text-light) }
		.empty h3{ margin:0 0 6px; font-size:16px; color:var(--text) }
		.empty p{ margin:0; font-size:13px }

		/* Mobile cards */
		.table-wrap{ overflow:auto }
		@media (max-width: 880px){
			.filters{ grid-template-columns:1fr 1fr; }
		}
		@media (max-width: 640px){
			.filters{ grid-template-columns:1fr; }
			.table-wrap{ display:none }
			.cards{ display:flex; flex-direction:column; gap:12px }
			.card{ background:var(--surface); border:1px solid var(--border); border-radius:10px; box-shadow:var(--shadow); padding:12px }
			.row{ display:flex; justify-content:space-between; margin:4px 0; font-size:14px; color:var(--text) }
			.label{ font-size:12px; color:var(--text-light) }
		}
				#printArea{ display:none }
				@media print {
					body{ background:#fff }
					.page, .panel, .topbar, .filters, .cards, .table-wrap, .actions{ display:none !important }
					#printArea{ display:block !important }
				}

					/* Toast for auto-refresh updates */
					.toast{ position:fixed; right:16px; bottom:16px; background:var(--surface); color:var(--text); border:1px solid var(--border); border-radius:8px; padding:10px 12px; box-shadow:var(--shadow); opacity:0; transform:translateY(8px); transition:opacity .2s ease, transform .2s ease; z-index:1000 }
					.toast.show{ opacity:1; transform:translateY(0) }
	</style>
</head>
<body>
	<div class="page">
		<div class="topbar">
			<div>
				<h1>Transactions</h1>
				<div class="sub">Search, filter and export your activity</div>
			</div>
			<div class="actions">
				<label for="autoRefresh" class="sub" style="display:flex;align-items:center;gap:6px">
					<span style="font-weight:600;color:var(--text)">Auto-refresh</span>
					<select id="autoRefresh" style="padding:8px 10px;border:1px solid var(--border);border-radius:8px;background:var(--surface);color:var(--text)">
						<option value="0">Off</option>
						<option value="15000">15s</option>
						<option value="30000" selected>30s</option>
						<option value="60000">60s</option>
					</select>
				</label>
				<button class="btn" id="btnRefresh">Refresh</button>
				<button class="btn" id="btnExport">Export CSV</button>
			</div>
		</div>

		<div class="panel"><div class="inner">
			<div class="filters">
				<input id="q" type="search" placeholder="Search by name, memo, id" />
				<select id="type">
					<option value="">All types</option>
					<option value="deposit">Deposit</option>
					<option value="payment">Payment</option>
					<option value="transfer">Transfer</option>
					<option value="refund">Refund</option>
				</select>
				<select id="method">
					<option value="">Any method</option>
					<option value="card">Card</option>
					<option value="bank">Bank</option>
					<option value="momo">Mobile Money</option>
					<option value="crypto">Crypto</option>
				</select>
				<select id="status">
					<option value="">Any status</option>
					<option value="paid">Paid</option>
					<option value="sent">Sent</option>
					<option value="pending">Pending</option>
					<option value="failed">Failed</option>
				</select>
				<select id="range">
					<option value="30">Last 30 days</option>
					<option value="90">Last 90 days</option>
					<option value="365">Last 12 months</option>
					<option value="all">All time</option>
				</select>
			</div>
		</div></div>

		<div class="panel" style="margin-top:12px"><div class="inner">
			<div class="table-wrap">
				<table id="txTable">
					<thead>
						<tr>
							<th>Date</th>
							<th>Details</th>
							<th>Method</th>
							<th>Status</th>
										<th>Receipt</th>
							<th style="text-align:right">Amount</th>
						</tr>
					</thead>
					<tbody id="txBody"></tbody>
				</table>
			</div>
			<div class="cards" id="txCards" style="display:none"></div>
			<div id="emptyState" class="empty" style="display:none">
				<h3>No Transactions</h3>
				<p>You haven't made any transactions yet. Use Pay Bill or Transfer to create one.</p>
			</div>
		</div></div>
	</div>

		<script src="assets/app-api.js"></script>
		<script>
			const $ = s => document.querySelector(s);
			const badgeCls = s => {
				const st = (s||'').toLowerCase();
				if(st==='completed'||st==='paid') return 'paid';
				if(st==='processing'||st==='sent') return 'sent';
				if(st==='failed') return 'failed';
				return 'pending';
			};
			const methodLabel = m => m==='card'?'Card':m==='bank'?'Bank':m==='momo'?'Mobile Money':m==='crypto'?'Crypto':m||'—';
			const normalizeStatus = s => {
				const st = (s||'').toLowerCase();
				if(st==='completed') return 'paid';
				if(st==='processing') return 'sent';
				return st || 'pending';
			};

			const model = { rows: [], currency:'USD' };

			async function ensureAuth(){
				try { const r = await UtiPayAPI.checkAuth(); if(!r.data || !r.data.authenticated){ location.href='login.html'; } } catch(e){ location.href='login.html'; }
			}

			function render(){
				const q=$('#q').value.trim().toLowerCase();
				const type=$('#type').value; const method=$('#method').value; const status=$('#status').value; const range=$('#range').value;
				const since = (range==='30')? 30 : (range==='90')? 90 : (range==='365')? 365 : 36500;
				const now = new Date();
				const rows = model.rows.filter(r=>{
					const dt = new Date(r.created_at||r.date||'');
					if(!dt.getTime()) return false;
					const days = (now-dt)/(1000*60*60*24);
					if(days>since) return false;
					if(q && !(`${r.reference_id||r.id||''} ${r.category||''} ${r.description||''}`.toLowerCase().includes(q))) return false;
					if(type && r.transaction_type!==type) return false;
					if(method && (r.payment_method||'')!==method) return false;
					const normStatus = normalizeStatus(r.status);
					if(status && normStatus!==status) return false;
					return true;
				});

				const tb = $('#txBody'); tb.innerHTML='';
				rows.forEach(r => {
					const tr=document.createElement('tr');
					const dateStr = new Date(r.created_at).toLocaleString();
					const normStatus = normalizeStatus(r.status);
					const typeStr = (r.transaction_type||'').toLowerCase();
					const rawAmt = Number(r.total_amount||r.amount||0);
					const isNeg = ['payment','transfer','withdrawal'].includes(typeStr) || rawAmt < 0;
					const amtTxt = `${isNeg?'-':'+'}${UtiPayAPI.formatCurrency(Math.abs(rawAmt), r.currency||model.currency)}`;
					const ret = encodeURIComponent(location.href);
					tr.innerHTML = `
						<td>${dateStr}</td>
						<td>
							<a href="Transactions/details.php?id=${encodeURIComponent(r.id)}" style="text-decoration:none;color:inherit">
								<div style="font-weight:600">${r.category||r.transaction_type||'—'}</div>
								<div class="sub">${r.description||''}</div>
							</a>
						</td>
						<td>${methodLabel(r.payment_method||'')}</td>
						<td><span class="badge ${badgeCls(r.status)}">${normStatus.toUpperCase()}</span></td>
						<td><a class="mini-btn" href="Transactions/receipt.php?id=${encodeURIComponent(r.id)}&print=1&return=${ret}" target="_blank" rel="noopener">Print</a></td>
						<td style="text-align:right" class="amount ${isNeg?'negative':'positive'}">${amtTxt}</td>`;
					tb.appendChild(tr);
				});

				const cardsWrap=$('#txCards'); cardsWrap.innerHTML='';
				rows.forEach(r=>{
					const d=document.createElement('div'); d.className='card';
					const dateStr = new Date(r.created_at).toLocaleString();
					const normStatus = normalizeStatus(r.status);
					const typeStr = (r.transaction_type||'').toLowerCase();
					const rawAmt = Number(r.total_amount||r.amount||0);
					const isNeg = ['payment','transfer','withdrawal'].includes(typeStr) || rawAmt < 0;
					const amtTxt = `${isNeg?'-':'+'}${UtiPayAPI.formatCurrency(Math.abs(rawAmt), r.currency||model.currency)}`;
					const ret = encodeURIComponent(location.href);
					d.innerHTML = `
						<div class="row"><div class="label">Date</div><div>${dateStr}</div></div>
						<div class="row"><div class="label">Details</div><div><strong>${r.category||r.transaction_type||'—'}</strong><br/><span class="sub">${r.description||''}</span></div></div>
						<div class="row"><div class="label">Method</div><div>${methodLabel(r.payment_method||'')}</div></div>
						<div class="row"><div class="label">Status</div><div><span class="badge ${badgeCls(r.status)}">${normStatus.toUpperCase()}</span></div></div>
						<div class="row"><div class="label">Receipt</div><div><a class="mini-btn" href="Transactions/receipt.php?id=${encodeURIComponent(r.id)}&print=1&return=${ret}" target="_blank" rel="noopener">Print</a></div></div>
						<div class="row"><div class="label">Amount</div><div class="amount ${isNeg?'negative':'positive'}">${amtTxt}</div></div>
					`;
					cardsWrap.appendChild(d);
				});

				const tableWrap = document.querySelector('.table-wrap');
				const empty = document.getElementById('emptyState');
				if(rows.length === 0){
					if(tableWrap) tableWrap.style.display='none';
					cardsWrap.style.display='none';
					if(empty) empty.style.display='block';
				} else {
					if(empty) empty.style.display='none';
					if(window.matchMedia('(max-width: 640px)').matches){
						if(tableWrap) tableWrap.style.display='none';
						cardsWrap.style.display='flex';
					} else {
						if(tableWrap) tableWrap.style.display='block';
						cardsWrap.style.display='none';
					}
				}
			}

			async function loadTransactions(source='manual'){
				try {
					const filters = {};
					const res = await UtiPayAPI.fetchTransactions(1, 200, filters);
					if(res && res.success && res.data){
						model.rows = res.data.items || res.data || [];
					} else {
						model.rows = [];
					}
					console.log('Loaded transactions:', model.rows.length);
					render();
					if(source==='auto'){ showToast('Transactions updated'); }
				} catch (e){
					console.error('Load transactions error:', e);
					model.rows = [];
					document.getElementById('emptyState').style.display='block';
				}
			}

			// Auto-refresh logic
			let autoTimer = null; let autoMs = 15000; // default 15s
			function setAutoRefresh(ms){
				autoMs = ms|0;
				if(autoTimer){ clearInterval(autoTimer); autoTimer = null; }
				if(autoMs > 0){
					autoTimer = setInterval(()=>{ loadTransactions('auto'); }, autoMs);
				}
			}
			function pauseAuto(){ if(autoTimer){ clearInterval(autoTimer); autoTimer=null; } }
			function resumeAuto(){ if(autoMs>0 && !autoTimer){ autoTimer=setInterval(()=>{ loadTransactions('auto'); }, autoMs); } }
			document.addEventListener('visibilitychange', ()=>{ if(document.hidden){ pauseAuto(); } else { resumeAuto(); } });

			// Toast helper
			let toastTimer=null; function showToast(msg){
				let t = document.getElementById('toast');
				if(!t){ t = document.createElement('div'); t.id='toast'; t.className='toast'; document.body.appendChild(t); }
				t.textContent = msg || 'Updated';
				t.classList.add('show');
				if(toastTimer) clearTimeout(toastTimer);
				toastTimer = setTimeout(()=>{ t.classList.remove('show'); }, 1600);
			}

			// Receipt rendering moved to dedicated printable page

			['#q','#type','#method','#status','#range'].forEach(sel=>{ const el=$(sel); el.addEventListener('input', render); el.addEventListener('change', render); });
			document.getElementById('btnRefresh').addEventListener('click', ()=>loadTransactions('manual'));
			const autoSel = document.getElementById('autoRefresh');
			if(autoSel){
				const KEY='utipay_tx_auto_ms';
				autoSel.addEventListener('change', (e)=>{ const ms = parseInt(e.target.value,10)||0; localStorage.setItem(KEY, String(ms)); setAutoRefresh(ms); });
				// initialize from saved or default
				let saved = parseInt(localStorage.getItem(KEY)||'',10);
				if(!Number.isFinite(saved) || saved<0){ saved = 15000; }
				autoSel.value = String(saved);
				setAutoRefresh(saved);
			}
			document.getElementById('btnExport').addEventListener('click', ()=>{
				const headers=['Reference','Date','Type','Category','Method','Status','Amount','Currency'];
				const lines=[headers.join(',')];
				const q=$('#q').value.trim().toLowerCase(); const type=$('#type').value; const method=$('#method').value; const status=$('#status').value; const range=$('#range').value;
				const since = (range==='30')?30:(range==='90')?90:(range==='365')?365:36500; const now=new Date();
				let count=0;
				model.rows.forEach(r=>{
					const dt=new Date(r.created_at||''); const days=(now-dt)/(1000*60*60*24);
					if(days>since) return; 
					if(q && !(`${r.reference_id||r.id} ${r.category||''} ${r.description||''}`.toLowerCase().includes(q))) return; 
					if(type&&r.transaction_type!==type) return; 
					if(method&&(r.payment_method||'')!==method) return; 
					const normStatus = normalizeStatus(r.status);
					if(status&&normStatus!==status) return;
					lines.push([r.reference_id||r.id, dt.toLocaleString(), r.transaction_type||'', r.category||'', r.payment_method||'', normStatus.toUpperCase(), r.total_amount||r.amount||0, r.currency||'USD'].map(v=>`"${String(v).replace(/"/g,'""')}"`).join(','));
					count++;
				});
				if(count===0){ alert('No transactions to export for the selected filters.'); return; }
				const blob=new Blob([lines.join('\n')], {type:'text/csv;charset=utf-8;'}); const url=URL.createObjectURL(blob);
				const a=document.createElement('a'); a.href=url; a.download='transactions.csv'; a.click(); URL.revokeObjectURL(url);
			});

			(async function init(){
				await ensureAuth();
				loadTransactions('manual');
			})();
		</script>
		<div id="printArea"></div>
		<div id="toast" class="toast" style="display:none"></div>
<?php include __DIR__ . '/layouts/footer.php'; ?>
