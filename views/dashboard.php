<?php
$pageTitle = 'Overview';
include __DIR__ . '/layouts/header.php';
?>
<style>
		:root{
			--bg:#fafafa; --surface:#ffffff; --border:#e6e6e6; --text:#222; --text-light:#6b6b6b;
			--accent:#E50914; --accent-hover:#b8070f; --muted:#8b8b8b; --radius:10px; --shadow:0 2px 8px rgba(0,0,0,.04);
			--soft:#f3f4f6;
			/* semantic amounts */
			--success:#059669; /* credits */
			--danger:#ef4444;  /* debits */
		}
		*{box-sizing:border-box}
		body{margin:0;font-family:'Inter',system-ui,sans-serif;background:var(--bg);color:var(--text)}
		a{color:var(--accent);text-decoration:none}
		.page{max-width:1180px;margin:24px auto;padding:0 24px;display:grid;grid-template-columns:1fr 340px;gap:24px}
		/* Prevent overlap: ensure first column content never spills into sidebar */
		.page > div:first-child{min-width:0}
		.page > aside{min-width:0}
		.panel{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow)}
		.panel .inner{padding:20px}
		.topbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px}
		.topbar h1{font-size:22px;margin:0;font-weight:700;color:var(--text)}
		.topbar .sub{font-size:13px;color:var(--text-light)}

		/* Balance */
		.balance{display:grid;grid-template-columns:minmax(0,1fr) minmax(250px,280px);gap:16px;align-items:stretch}
		@media (max-width:1250px){.balance{grid-template-columns:minmax(0,1fr) minmax(240px,260px)}}
		@media (max-width:1100px){.balance{grid-template-columns:1fr}}
		.balance-amt{display:flex;flex-direction:column;gap:8px}
		.big{font-size:40px;font-weight:700;letter-spacing:-.5px;color:var(--text)}
		.meta{display:flex;gap:12px;color:var(--text-light);font-size:13px}
		.actions{display:flex;gap:10px;flex-wrap:wrap}
		.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:12px 14px;border-radius:10px;border:1px solid var(--border);background:var(--surface);color:var(--text);font-weight:600;cursor:pointer}
		.btn.primary{background:var(--accent);border-color:var(--accent);color:#fff}
		.btn.primary:hover{background:var(--accent-hover)}
		.select{padding:10px 12px;border:1px solid var(--border);border-radius:8px;background:var(--surface);color:var(--text)}

		/* Quick actions */
		.quick{display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:12px;margin-top:12px}
		.quick-wrap{width:100%;}
		.q{position:relative;overflow:hidden;border:1px solid rgba(229,9,20,.28);border-radius:12px;padding:14px;background:linear-gradient(0deg, rgba(229,9,20,.06), rgba(229,9,20,.06));display:flex;flex-direction:column;gap:6px;cursor:pointer;transition:border-color .2s ease, box-shadow .2s ease, transform .12s ease}
		.q:before{content:"";position:absolute;left:0;top:0;bottom:0;width:4px;background:var(--accent)}
		.q:hover{box-shadow:0 6px 18px -10px rgba(229,9,20,.45);border-color:rgba(229,9,20,.5);transform:translateY(-1px)}
		.q .t{font-weight:700;color:var(--text)}
		.q .d{font-size:12px;color:var(--text-light)}
		/* Dark mode support: inline background set by header JS; keep red accent via border/left bar */
		body.dark .q{border-color:rgba(229,9,20,.35)}
		body.dark .q:before{background:var(--accent)}

		/* Cards grid */
		.cards{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-top:16px}
		.card .val{font-size:24px;font-weight:700;color:var(--text)}
		.card .sub{font-size:12px;color:var(--text-light)}
		.card .subtle{font-size:12px;color:var(--text-light)}
		.spark{height:52px;margin-top:8px;background:var(--soft);border:1px dashed var(--border);border-radius:8px}

		/* Activity */
		.activity .row{display:grid;grid-template-columns:48px 1fr auto;gap:12px;align-items:center;padding:12px;border-bottom:1px solid var(--border)}
		.activity .row:last-child{border-bottom:0}
		.ico{width:40px;height:40px;border-radius:8px;background:var(--soft);display:flex;align-items:center;justify-content:center;font-weight:700}
		.title{font-weight:600;color:var(--text)}
		.subtle{font-size:12px;color:var(--text-light)}
		.amt{font-weight:700;color:var(--text)}
		.badge{font-size:11px;font-weight:700;color:#0f5132;background:#d1e7dd;border:1px solid #badbcc;border-radius:999px;padding:4px 8px;margin-left:8px}
		.badge.warn{color:#92400e;background:#fef3c7;border-color:#fde68a}

		/* Sidebar */
		.sidebar{position:sticky;top:20px;align-self:start;min-width:0}
		.list{display:flex;flex-direction:column}
		.item{display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid var(--border)}
		.item:last-child{border-bottom:0}
		.link{display:inline-flex;align-items:center;gap:6px;font-weight:600;color:var(--accent)}
		.link:hover{text-decoration:underline}

		@media (max-width:1024px){.page{grid-template-columns:1fr}.sidebar{position:static}.quick{grid-template-columns:repeat(2,1fr)}.cards{grid-template-columns:1fr 1fr}}
		@media (max-width:768px){.page{padding:0 16px}.big{font-size:34px}.cards{grid-template-columns:1fr}.balance{grid-template-columns:1fr}}
		@media (max-width:480px){.quick{grid-template-columns:1fr}.actions .btn{width:100%}}
	</style>
</head>
<body>
	<div class="page">
		<div>
			<div class="topbar">
				<div>
					<h1>Welcome back</h1>
					<div class="sub" id="todayStr">Today</div>
				</div>
				<div>
					<select id="currencySelect" class="select">
						<option value="GHS">GHS — Ghana Cedi</option>
						<option value="USD">USD — US Dollar</option>
						<option value="EUR">EUR — Euro</option>
						<option value="GBP">GBP — British Pound</option>
					</select>
				</div>
			</div>

			<div class="panel">
				<div class="inner balance">
					<div class="balance-amt">
						<div class="subtle">Total balance</div>
						<div class="big" id="balanceVal">GH₵ 0.00</div>
						<div class="meta"><span>Available: <strong id="availVal">GH₵ 0.00</strong></span><span>Pending: <strong id="pendVal">GH₵ 0.00</strong></span></div>
						<div class="actions">
							<a class="btn primary" id="btnLink" href="Payments/linkacounts.php">Link account</a>
							<a class="btn primary" id="btnReceipt" href="Transactions/receipt.php">Receipt</a>
							<a class="btn primary" id="btnDetails" href="Transactions/details.php">Details</a>
						</div>
					</div>
					<div>
						<div class="subtle" style="margin-bottom:8px">Quick actions</div>
						<div class="quick" id="quickWrap" style="width:100%">
							<div class="q" id="qaPayBill">
								<div class="t">Pay bill</div>
								<div class="d">ECG, GWCL, Internet…</div>
							</div>
							<div class="q" id="qaSend">
								<div class="t">Send money</div>
								<div class="d">Bank, card, mobile</div>
							</div>
							<div class="q" id="qaViewTx">
								<div class="t">View transactions</div>
								<div class="d">History & receipts</div>
							</div>
							<div class="q" id="qaLink">
								<div class="t">Link account <span id="qaLinkBadge" class="badge" style="display:none"></span></div>
								<div class="d">Card, bank, MoMo</div>
							</div>
						</div>
						<div id="quickHint" class="subtle" style="margin-top:8px;display:none">You have no linked accounts yet. Link one to enable sending and fast checkout.</div>
					</div>
				</div>
			</div>

			<div class="cards">
				<div class="panel card"><div class="inner"><div class="subtle">Spending this month</div><div class="val" id="spendVal">GH₵ 0.00</div><div class="spark" id="sparkSpend"></div></div></div>
				<div class="panel card"><div class="inner"><div class="subtle">Incoming transfers</div><div class="val" id="incomingVal">GH₵ 0.00</div><div class="spark" id="sparkIn"></div></div></div>
				<div class="panel card"><div class="inner"><div class="subtle">Fees saved</div><div class="val" id="feesVal">GH₵ 0.00</div><div class="spark" id="sparkFees"></div></div></div>
			</div>

			<div class="panel activity" style="margin-top:16px">
				<div class="inner">
					<div class="topbar" style="margin:0 0 8px 0"><h1 style="font-size:16px">Recent activity</h1><a class="link" href="transactions.php">View all</a></div>
					<div id="activityList"></div>
					<div id="activityEmpty" class="subtle" style="display:none;text-align:center;padding:18px 8px">No activity yet. Try Pay bill or Send money to get started.</div>
				</div>
			</div>
		</div>

		<aside class="sidebar">
			<div class="panel"><div class="inner">
				<div class="topbar" style="margin:0 0 8px 0"><h1 style="font-size:16px">Linked sources</h1><a class="link" href="Payments/linkacounts.php">Manage</a></div>
				<div id="sourcesList" class="list"></div>
				<div class="subtle" id="noSources" style="display:none">No sources linked yet.</div>
			</div></div>

			<div class="panel" style="margin-top:16px"><div class="inner">
				<div class="topbar" style="margin:0 0 8px 0"><h1 style="font-size:16px">Upcoming bills</h1><a class="link" href="Payments/utilities.php">Pay now</a></div>
				<div class="list" id="billsList"></div>
			</div></div>
		</aside>
	</div>

	<script>
		// Live dashboard using backend APIs (replaces previous localStorage mock)
		let currentUser = null;
		const $ = s => document.querySelector(s);
		const CUR = { GHS:'GH₵', USD:'$', EUR:'€', GBP:'£' };
		const today = new Date(); $('#todayStr').textContent = today.toLocaleDateString(undefined,{weekday:'long',year:'numeric',month:'long',day:'numeric'});
		const toNum = v => { const n = Number(v); return isFinite(n)? n:0; };
		let baseCurrency = 'GHS';

		function drawSpark(id){
			const el = document.getElementById(id); if(!el) return; el.innerHTML='';
			const dark = document.body.classList.contains('dark');
			const color = dark? '#2d3238':'#e5e7eb';
			for(let i=0;i<26;i++){ const h = 8+Math.random()*34; const d=document.createElement('div'); d.style.cssText=`height:${h}px;width:3px;display:inline-block;background:${color};margin:0 2px;border-radius:2px 2px 0 0;vertical-align:bottom`; el.appendChild(d);} }

		function setBalance(available,pending,c){ $('#balanceVal').textContent = `${CUR[c]||''} ${(available+pending).toFixed(2)}`; $('#availVal').textContent = `${CUR[c]||''} ${available.toFixed(2)}`; $('#pendVal').textContent = `${CUR[c]||''} ${pending.toFixed(2)}`; }

		function renderSources(list){
			const wrap = document.getElementById('sourcesList'); const empty = document.getElementById('noSources'); const badge = document.getElementById('qaLinkBadge'); const hint = document.getElementById('quickHint');
			wrap.innerHTML='';
			if(!Array.isArray(list) || !list.length){ empty.style.display='block'; if(badge) badge.style.display='none'; if(hint) hint.style.display='block'; return; }
			empty.style.display='none'; if(hint) hint.style.display='none'; if(badge){ badge.style.display='inline-block'; badge.textContent = list.length; }
			list.slice(0,5).forEach(s=>{ const div=document.createElement('div'); div.className='item'; const type=(s.source_type||s.type||'').toLowerCase(); let label='Source'; if(type==='card'){ label = `Card ••••${String(s.last4||'XXXX')}`;} else if(type==='bank'){ label = `Bank ${s.bank||s.bank_name||''}`;} else if(type==='momo'){ label = `MoMo ${s.phone||s.number||''}`;} div.innerHTML=`<div>${label}</div><a class="link" href="Payments/linkacounts.php">Edit</a>`; wrap.appendChild(div); });
		}

		function renderActivity(transactions){
			const list = document.getElementById('activityList'); const empty = document.getElementById('activityEmpty'); list.innerHTML='';
			if(!Array.isArray(transactions) || !transactions.length){ empty.style.display='block'; return; }
			empty.style.display='none'; transactions.slice(0,4).forEach(t=>{ const li=document.createElement('div'); li.className='row'; const type=(t.transaction_type||'').toLowerCase(); const amt=toNum(t.amount??t.total_amount); const neg=['payment','transfer','withdrawal'].includes(type)||amt<0; const status=t.status|| (neg?'Sent':'Received'); const title=t.description|| (type? type.charAt(0).toUpperCase()+type.slice(1):'Transaction'); const method=t.payment_method||'UtiPay'; const dateStr=t.created_at||''; const color = neg? 'var(--danger)' : 'var(--success)'; li.innerHTML=`<div class="ico">${neg?'↗️':'↘️'}</div><div><div class="title">${title} <span class="badge ${neg?'warn':''}">${status}</span></div><div class="subtle">${method} • ${dateStr}</div></div><div class="amt" style="color:${color}">${neg?'-':'+'}${CUR['GHS']} ${Math.abs(amt).toFixed(2)}</div>`; list.appendChild(li); }); }

		async function hydrate(){
			const noCache = (url)=> url + (url.includes('?')?'&':'?') + '_=' + Date.now();
			const [balanceRes, statsRes, listRes, sourcesRes] = await Promise.all([
				fetch(noCache('../src/api/balance.php'), { credentials:'include', cache:'no-store' }).then(r=>r.ok?r.json():null).catch(()=>null),
				fetch(noCache('../src/api/transactions.php?action=stats'), { credentials:'include', cache:'no-store' }).then(r=>r.ok?r.json():null).catch(()=>null),
				fetch(noCache('../src/api/transactions.php?action=list&page=1&per_page=10'), { credentials:'include', cache:'no-store' }).then(r=>r.ok?r.json():null).catch(()=>null),
				fetch(noCache('../src/api/linked_sources.php'), { credentials:'include', cache:'no-store' }).then(r=>r.ok?r.json():null).catch(()=>null)
			]);

			// Stats aggregation
			let totalTx=0, totalCompletedVolume=0, pendingVolume=0; let currency='GHS';
			if(statsRes && statsRes.success && Array.isArray(statsRes.data)){
				statsRes.data.forEach(row=>{ totalTx += toNum(row.total_transactions); if(row.currency) currency=row.currency; totalCompletedVolume += toNum(row.total_volume); });
			}
			if(listRes && listRes.pagination){ totalTx = totalTx || toNum(listRes.pagination.total); }

			// Extract transactions array - handle both {data: {items: []}} and {data: []} shapes
			let transactions = [];
			if(listRes && listRes.success){
				if(Array.isArray(listRes.data?.items)){ transactions = listRes.data.items; }
				else if(Array.isArray(listRes.data)){ transactions = listRes.data; }
			}

			// Prefer server-computed balance if available
			if(balanceRes && balanceRes.success && balanceRes.data){
				const b = balanceRes.data;
				currency = b.currency || currency;
				totalCompletedVolume = toNum(b.available);
				pendingVolume = toNum(b.pending);
			} else {
				// Derive pending by summing list where status = pending
				if(transactions.length){ transactions.forEach(t=>{ if(String(t.status).toLowerCase()==='pending'){ pendingVolume += Math.abs(toNum(t.total_amount??t.amount)); } }); }
			}

			const available = totalCompletedVolume; setBalance(available, pendingVolume, currency);
			const txEl=document.getElementById('spendVal'); if(txEl) txEl.textContent = `${CUR[currency]||''} ${totalCompletedVolume.toFixed(2)}`;
			const incomingEl=document.getElementById('incomingVal'); if(incomingEl) incomingEl.textContent=`${CUR[currency]||''} ${(pendingVolume).toFixed(2)}`;
			const feesEl=document.getElementById('feesVal'); if(feesEl) feesEl.textContent=`${CUR[currency]||''} 0.00`;

			renderActivity(transactions);
			renderSources(sourcesRes?.data||[]);
			drawSpark('sparkSpend'); drawSpark('sparkIn'); drawSpark('sparkFees');
		}

		// Event bindings (guarded to avoid breaking other handlers)
		const on = (id, type, fn) => { const el = document.getElementById(id); if(el) el.addEventListener(type, fn); };
		const bind = (id, fn) => on(id, 'click', fn);
		on('currencySelect','change', e=> { baseCurrency = e.target.value; /* Future: convert displayed currency */ });
		// Quick actions
		bind('qaPayBill', ()=> location.href='Payments/utilities.php');
		bind('qaSend', ()=> location.href='Transfers/methods.php');
		bind('qaViewTx', ()=> location.href='transactions.php');
		bind('qaLink', ()=> location.href='Payments/linkacounts.php');
		// Preserve Link account button
		bind('btnLink', ()=> location.href='Payments/linkacounts.php');

		// Open latest transaction for Receipt/Details using API
		async function openLatest(where){
			const noCache = (url)=> url + (url.includes('?')?'&':'?') + '_=' + Date.now();
			async function fetchOne(status){
				const url = '../src/api/transactions.php?action=list&page=1&per_page=1' + (status? `&status=${encodeURIComponent(status)}`:'');
				const res = await fetch(noCache(url), { credentials:'include', cache:'no-store' });
				const data = await res.json().catch(()=>null);
				let items = [];
				if(data && data.success){
					if(Array.isArray(data.data?.items)) items = data.data.items;
					else if(Array.isArray(data.data)) items = data.data;
				}
				return items && items[0];
			}
			try{
				// Prefer completed transactions for receipts; fallback to any
				let tx = await fetchOne('completed');
				if(!tx) tx = await fetchOne(null);
				if(tx && tx.id){
					if(where==='receipt') location.href = `Transactions/receipt.php?id=${encodeURIComponent(tx.id)}&return=${encodeURIComponent(location.href)}`;
					else location.href = `Transactions/details.php?id=${encodeURIComponent(tx.id)}`;
				}else{
					location.href = 'transactions.php';
				}
			}catch(e){ location.href = 'transactions.php'; }
		}
		bind('btnReceipt', (e)=>{ e.preventDefault(); openLatest('receipt'); });
		bind('btnDetails', (e)=>{ e.preventDefault(); openLatest('details'); });

		// Auth then hydrate
		(async function(){
			try{
				const noCache = (url)=> url + (url.includes('?')?'&':'?') + '_=' + Date.now();
				const resp = await fetch(noCache('../src/api/auth.php?action=check'), { credentials:'include', cache:'no-store' });
				const st = await resp.json().catch(()=>null);
				if(!st || !st.data || !st.data.authenticated){ window.location.href='login.html'; return; }
				currentUser = st.data.user || null;
				const h1=document.querySelector('.topbar h1'); if(h1){ h1.textContent='Welcome back, '+(currentUser.name||currentUser.full_name||currentUser.email||'User'); }
				await hydrate();
			}catch(e){ window.location.href='login.html'; }
		})();
	</script>
<?php include __DIR__ . '/layouts/footer.php'; ?>
