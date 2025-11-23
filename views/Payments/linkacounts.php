<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Manage Payment Sources - UtiPay</title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
	<style>
		:root {
			--bg:#ffffff;
			--surface:#ffffff;
			--border:#e5e7eb;
			--border-strong:#d1d5db;
			--text:#1f2937;
			--text-light:#6b7280;
			--accent:#E50914;
			--accent-hover:#b8070f;
			--success:#059669;
			--warning:#f59e0b;
			--danger:#dc2626;
			--radius:10px;
			--focus:0 0 0 3px rgba(211,47,47,.25);
		}
		
		/* Dark theme support */
		body.dark-theme {
			--bg:#0b0b0b;
			--surface:#1a1a1a;
			--border:#333;
			--border-strong:#444;
			--text:#eee;
			--text-light:#9aa0a6;
		}
		
		* { box-sizing:border-box; margin:0; padding:0; }
		body { font-family:'Inter', system-ui, sans-serif; background:var(--bg); color:var(--text); line-height:1.5; padding:40px 24px; }
		.container { max-width:1180px; margin:0 auto; display:grid; grid-template-columns: 340px 1fr; gap:40px; }
		
		/* Responsive - Tablet */
		@media (max-width:1024px){ 
			.container { 
				grid-template-columns:1fr; 
				gap: 24px;
			}
			.preferred-wrapper { 
				position:static; 
				order: -1;
			}
		}

		/* Responsive - Mobile */
		@media (max-width: 768px) {
			body {
				padding: 24px 16px;
			}

			h1 {
				font-size: 26px;
			}

			.page-intro {
				font-size: 14px;
			}

			.panel {
				padding: 20px 16px;
			}

			.panel-header h2,
			.panel-header h3 {
				font-size: 16px;
			}

			.source-item {
				padding: 14px 16px;
				flex-direction: column;
				gap: 12px;
			}

			.actions {
				width: 100%;
			}

			.btn {
				flex: 1;
				justify-content: center;
			}

			.form-row {
				flex-direction: column;
			}
		}

		@media (max-width: 480px) {
			body {
				padding: 20px 12px;
			}

			h1 {
				font-size: 24px;
			}

			.panel {
				padding: 18px 14px;
			}

			.source-title {
				font-size: 14px;
			}

			.btn {
				font-size: 12px;
				padding: 7px 12px;
			}
		}
		
		h1 { font-size:32px; font-weight:600; margin-bottom:8px; }
		.page-intro { font-size:15px; color:var(--text-light); margin-bottom:28px; }
		/* Panels */
		.panel { background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); padding:24px; position:relative; box-shadow:0 2px 4px rgba(0,0,0,.04); }
		.panel + .panel { margin-top:20px; }
		.panel-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:16px; }
		.panel-header h2, .panel-header h3 { font-size:18px; font-weight:600; }
		.panel-header small { font-size:12px; font-weight:500; text-transform:uppercase; letter-spacing:.5px; color:var(--text-light); }
		.divider { height:1px; background:var(--border); margin:24px 0; }
		/* Source list */
		.sources { display:flex; flex-direction:column; gap:12px; }
		.source-item { display:flex; align-items:flex-start; gap:16px; padding:16px 18px; border:1px solid var(--border); border-radius:8px; background:var(--surface); position:relative; transition:.2s; }
		.source-item:hover { border-color:var(--border-strong); box-shadow:0 2px 8px rgba(0,0,0,.06); }
		.source-logo{ width:48px; height:32px; display:flex; align-items:center; justify-content:center; border-radius:6px; overflow:hidden; }
		.source-logo img{ max-width:100%; max-height:100%; object-fit:contain; display:block; }
		.source-logo.fallback{ background:#f3f4f6; color:#111827; font-weight:700; font-size:12px; letter-spacing:.4px; }
		body.dark-theme .source-logo.fallback{ background:#222; color:#e5e7eb; }
		.source-main { flex:1; }
		.source-title { font-size:15px; font-weight:600; margin-bottom:4px; display:flex; align-items:center; gap:8px; }
		.source-meta { font-size:12px; color:var(--text-light); }
		.badge { font-size:11px; font-weight:600; padding:4px 10px; border-radius:14px; background:var(--accent); color:#fff; }
		.badge-default { background:var(--success); }
		.actions { display:flex; gap:8px; flex-wrap:wrap; margin-top:8px; }
		button { font-family:inherit; }
		.btn { border:1px solid var(--border); background:var(--surface); color:var(--text); font-size:13px; font-weight:500; padding:8px 14px; border-radius:6px; cursor:pointer; transition:.2s; display:inline-flex; align-items:center; gap:6px; }
		.btn:hover { border-color:var(--accent); color:var(--accent); }
		.btn-primary { background:var(--accent); color:#fff; border-color:var(--accent); }
		.btn-primary:hover { background:var(--accent-hover); }
		.btn-danger { background:var(--danger); color:#fff; border-color:var(--danger); }
		.btn-danger:hover { background:#b91c1c; }
		.btn-outline { background:var(--surface); }
		.btn[disabled]{ opacity:.55; cursor:not-allowed; }
		.form { display:flex; flex-direction:column; gap:16px; }
		.form-row { display:flex; gap:14px; }
		.form-row .field { flex:1; }
		.field label { display:block; font-size:12px; font-weight:600; margin-bottom:6px; letter-spacing:.4px; color:var(--text-light); }
		.field input, .field select { width:100%; padding:12px 14px; border:1px solid var(--border); border-radius:6px; font-size:14px; background:var(--surface); color:var(--text); }
		.field input:focus, .field select:focus { outline:none; box-shadow:var(--focus); border-color:var(--accent); }
		body.dark-theme select option { background:#1a1a1a; color:#eee; }
		.helper { font-size:11px; color:var(--text-light); margin-top:4px; }
		.section-title { font-size:14px; font-weight:600; text-transform:uppercase; letter-spacing:.5px; color:var(--text-light); margin-bottom:12px; }
		.empty { padding:18px; border:1px dashed var(--border); border-radius:8px; font-size:13px; color:var(--text-light); text-align:center; }
		.toggle-add { margin-top:12px; }
		.hidden { display:none !important; }
		.preferred-wrapper { position:sticky; top:32px; align-self:start; }
		.preferred-card { border:1px solid var(--border); border-radius:var(--radius); padding:20px 22px; background:var(--surface); box-shadow:0 2px 4px rgba(0,0,0,.045); }
		.preferred-card h3 { font-size:16px; font-weight:600; margin-bottom:8px; }
		.preferred-empty { font-size:13px; color:var(--text-light); }
		.footer-note { font-size:11px; color:var(--text-light); margin-top:24px; }
		.inline { display:inline; }
		.source-kind { font-size:11px; font-weight:600; letter-spacing:.5px; color:var(--accent); }
	</style>
</head>
<body>
	<header style="max-width:1180px; margin:0 auto 8px;">
		<h1>Payment Sources</h1>
		<div class="page-intro">Link your mobile money, bank accounts, cards, and crypto wallets. Choose a preferred source for faster checkout—just like setting a primary funding option in PayPal.</div>
	</header>
	<main class="container">
		<!-- Preferred Source Summary -->
		<aside class="preferred-wrapper">
			<div class="panel preferred-card" id="preferredPanel">
				<a href="../index.php" class="back-link" style="display:inline-block; margin-bottom:16px; color:var(--muted); font-size:13px; text-decoration:none;">
      			← Back to Dashboard
      			</a>
				<div class="panel-header"><h3>Preferred Source</h3><small id="preferredStatus">None Selected</small></div>
				<div id="preferredContent" class="preferred-empty">No default payment source yet. Set one from your linked sources.</div>
			</div>
			<div class="footer-note">Your preferred source is automatically suggested during payments. You can still pick any other linked source at checkout.</div>
		</aside>
		<!-- Sources Management -->
		<section>
			<div class="panel" id="sourcesPanel">
				<div class="panel-header">
					<h2>Linked Sources</h2>
					<button class="btn btn-primary" id="btnShowAdd">Add New Source</button>
				</div>
				<div id="sourcesList" class="sources"></div>
				<div id="emptyState" class="empty hidden">No sources linked yet. Add one to get started.</div>
			</div>
			<!-- Add Source Form -->
			<div class="panel hidden" id="addPanel">
				<div class="panel-header">
					<h2>Add Payment Source</h2>
					<button class="btn btn-outline" id="btnHideAdd">Close</button>
				</div>
				<div class="divider"></div>
			<div class="section-title">Choose Type</div>
			<div style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:20px;" id="typeButtons">
				<button class="btn" data-type="momo">Mobile Money</button>
				<button class="btn" data-type="bank">Bank Account</button>
				<button class="btn" data-type="card">Card</button>
				<button class="btn" data-type="crypto">Crypto Wallet</button>
				<button class="btn" data-type="broker">Broker Platform</button>
			</div>
			<form id="addForm" class="form"></form>
		</div>
	</section>
	</main>

<script src="../assets/app-api.js"></script>
<script>
console.log('UtiPay linkacounts.js script loaded!');
window.addEventListener('error', function(e) {
	console.error('Global JS Error:', e.message, e.filename, e.lineno);
});
document.addEventListener('DOMContentLoaded', function() {
	let state = { default:null, sources:[] };
	async function loadState(){
		try {
			const res = await UtiPayAPI.listSources();
			if (res.success && Array.isArray(res.data)) {
				state.sources = res.data.map(s => ({
					id: s.id,
					type: s.source_type || s.type,
					kind: s.source_type || s.type,
					provider: s.provider || s.momo_provider,
					number: s.momo_phone || s.phone || s.card_number || s.card_last4,
					name: s.account_name || s.name,
					bank: s.bank_name,
					account: s.account_number,
					accountName: s.account_name,
					branch: s.branch,
					expiry: s.expiry,
					cvv: s.cvv,
					holder: s.cardholder_name,
					brand: s.card_brand,
					currency: s.currency,
					network: s.network,
					address: s.address || s.wallet_address,
					wallet: s.address || s.wallet_address,
					label: s.label,
					platform: s.platform,
					accountId: s.account_id || s.accountId,
					is_default: s.is_default
				}));
				const def = state.sources.find(s => s.is_default);
				state.default = def ? def.id : null;
			}
		} catch(e){ /* silent fail */ }
	}
	async function saveSource(source){
		try {
			// Map UI fields back to API schema
			const payload = {
				source_type: source.type,
				is_default: state.default === source.id
			};
			if (source.type === 'momo') {
				payload.momo_provider = source.provider;
				payload.momo_phone = source.number;
				payload.account_name = source.name;
			} else if (source.type === 'bank') {
				payload.bank_name = source.bank;
				payload.account_number = source.account;
				payload.account_name = source.accountName;
				payload.branch = source.branch;
			} else if (source.type === 'card') {
				payload.card_number = source.number;
				payload.expiry = source.expiry;
				payload.cvv = source.cvv;
				payload.cardholder_name = source.holder;
				payload.card_brand = source.brand;
			} else if (source.type === 'crypto') {
				payload.currency = source.currency;
				payload.network = source.network;
				payload.wallet_address = source.address || source.wallet;
				payload.label = source.label;
			} else if (source.type === 'broker') {
				payload.platform = source.platform;
				payload.account_id = source.accountId;
				payload.account_name = source.accountName;
				payload.currency = source.currency;
			}
			
			if (source.id && source.id.startsWith('src_')) {
					// New source (local ID) - create on backend
					const res = await UtiPayAPI.addSource(payload);
					if (res.success && res.data && res.data.id) {
						source.id = res.data.id; // replace temp ID with server ID
					}
				} else if (source.id) {
					// Existing source - update
					payload.id = source.id;
					await UtiPayAPI.updateSource(payload);
				}
			} catch(e){ throw e; }
		}
		
		async function deleteSource(id){
			try {
				await UtiPayAPI.deleteSource(id);
			} catch(e){ throw e; }
		}

		// UTIL MASKERS
		const mask = {
			momo: num => num ? num.slice(0,3) + '••••' + num.slice(-3) : '',
			bank: acc => acc ? '••••••' + acc.slice(-4) : '',
			card: num => num ? '•••• •••• •••• ' + num.replace(/\s/g,'').slice(-4) : '',
			crypto: addr => addr ? addr.slice(0,6) + '...' + addr.slice(-4) : '••••••••',
			broker: acc => acc ? '••••' + acc.slice(-4) : '••••••'
		};

		// RENDER FUNCTIONS
		async function renderSources(){
			const list = document.getElementById('sourcesList');
			const empty = document.getElementById('emptyState');
			list.innerHTML='';
			if(!state.sources.length){ empty.classList.remove('hidden'); return; } else { empty.classList.add('hidden'); }
			state.sources.forEach(src => list.appendChild(renderSourceItem(src)));
			renderPreferred();
		}

		function renderPreferred(){
			const panel = document.getElementById('preferredPanel');
			const content = document.getElementById('preferredContent');
			const status = document.getElementById('preferredStatus');
			if(!state.default){
				status.textContent='None';
				content.classList.add('preferred-empty');
				content.innerHTML='No default payment source yet. Set one from your linked sources.';
				return;
			}
			const src = state.sources.find(s=>s.id===state.default);
			if(!src){ state.default=null; return renderPreferred(); }
			status.textContent=src.type.toUpperCase();
			content.classList.remove('preferred-empty');
			content.innerHTML=`
				<div style="display:flex; align-items:center; gap:12px;">
					${logoForSource(src)}
					<div style="display:flex; flex-direction:column; gap:6px;">
						<div style="display:flex; align-items:center; gap:8px;">
							<span class="badge badge-default">DEFAULT</span>
							<strong>${labelForType(src.type)}</strong>
						</div>
						<div style="font-size:13px; color:var(--text-light);">${describeSource(src)}</div>
					</div>
				</div>`;
		}

		function renderSourceItem(src){
			const el = document.createElement('div');
			el.className='source-item';
			el.dataset.id=src.id;
			el.innerHTML=`
	${logoForSource(src)}
	<div class="source-main">
    <div class="source-title">
      <span>${labelForType(src.type)}</span>
      ${state.default===src.id ? '<span class="badge badge-default">Default</span>' : ''}
    </div>
    <div class="source-meta">${describeSource(src)}</div>
    <div class="actions">
      <button class="btn btn-outline" data-action="default">${state.default===src.id?'Default':'Make Default'}</button>
      <button class="btn btn-outline" data-action="edit">Edit</button>
      <button class="btn btn-danger" data-action="remove">Remove</button>
    </div>
  </div>
			   `;
			el.querySelectorAll('button').forEach(b=>b.addEventListener('click', e=>handleSourceAction(e, src)));
			return el;
		}

	function detectCardBrand(src){
		if(window.UtiPayAPI && UtiPayAPI.detectCardBrand){
			return UtiPayAPI.detectCardBrand({ brand: src.brand, number: src.number });
		}
		const b = (src.brand || src.cardType || '').toString().toLowerCase();
		if(b) return b;
		const num = (src.number || '').toString().replace(/\D/g,'');
		if(!num) return '';
		if(/^4\d{0,}/.test(num)) return 'visa';
		const two = parseInt(num.slice(0,2),10);
		const four = parseInt(num.slice(0,4),10);
		if((two>=51 && two<=55) || (four>=2221 && four<=2720)) return 'mastercard';
		if(/^5060|^5061|^6500|^6501|^6502/.test(num)) return 'verve';
		return '';
	}

	function logoForSource(src){
		if(src.type !== 'card') return '';
		const brand = detectCardBrand(src);
		let img = '';
		if(window.UtiPayAPI && UtiPayAPI.cardBrandLogo){ img = UtiPayAPI.cardBrandLogo(brand); }
		if(brand === 'verve' && !img){
			return `<div class="source-logo fallback" aria-label="Verve card">VERVE</div>`;
		}
		if(img){
			const label = (brand || 'CARD').toUpperCase();
			return `<div class="source-logo" data-label="${label}"><img src="${img}" alt="${label}" loading="lazy" onerror="this.onerror=null;var p=this.closest('div.source-logo');if(p){p.classList.add('fallback');p.textContent=p.getAttribute('data-label')||'CARD';}"></div>`;
		}
		const label = (brand || 'CARD').toUpperCase();
		return `<div class="source-logo fallback" aria-label="${label} card">${label}</div>`;
	}

	function labelForType(type){
		return type==='momo'?'Mobile Money': type==='bank'?'Bank Account': type==='crypto'?'Crypto Wallet': type==='broker'?'Broker Platform':'Card';
	}
	function describeSource(src){
		switch(src.type){
			case 'momo': return `${src.provider||'Provider'} · ${mask.momo(src.number)}`;
			case 'bank': return `${src.bank||'Bank'} · ${mask.bank(src.account)}`;
			case 'card': return `${(src.brand||src.cardType||'Card').toUpperCase()} · ${mask.card(src.number)}`;
			case 'crypto': return `${src.currency||'Crypto'} ${src.network?'('+src.network+')':''} · ${mask.crypto(src.address||src.wallet)}`;
			case 'broker': return `${src.platform||'Platform'} · ${src.currency||'USD'} · ${mask.broker(src.accountId||'')}`;
			default: return 'Unknown';
		}
	}		
		async function handleSourceAction(e, src) {
			const action = e.target.dataset.action;
			if(action==='default'){
				if(state.default!==src.id){
					// Clear old default
					state.sources.forEach(s => { s.is_default = false; });
					// Set new default
					src.is_default = true;
					state.default = src.id;
					try {
						await saveSource(src);
						await renderSources();
					} catch(err){ alert('Failed to set default: ' + (err.message||'Unknown error')); }
				}
			} else if(action==='remove'){
				if(confirm('Remove this source?')){
					try {
						await deleteSource(src.id);
						state.sources = state.sources.filter(s=>s.id!==src.id);
						if(state.default===src.id) state.default=null;
						await renderSources();
					} catch(err){ alert('Failed to remove source: ' + (err.message||'Unknown error')); }
				}
			} else if(action==='edit'){
				showAddPanel(); buildForm(src.type, src); document.getElementById('typeButtons').querySelectorAll('button').forEach(btn=>btn.classList.toggle('btn-primary', btn.dataset.type===src.type)); document.getElementById('addForm').dataset.editId=src.id; }
		}

	// ADD SOURCE FLOW
	const btnShowAdd = document.getElementById('btnShowAdd');
	const btnHideAdd = document.getElementById('btnHideAdd');
	const addPanel = document.getElementById('addPanel');
	const sourcesPanel = document.getElementById('sourcesPanel');
	const typeButtons = document.getElementById('typeButtons');
	const addForm = document.getElementById('addForm');

	console.log('=== DEBUGGING ===');
	console.log('btnShowAdd:', btnShowAdd);
	console.log('btnHideAdd:', btnHideAdd);
	console.log('addPanel:', addPanel);
	console.log('typeButtons:', typeButtons);
	console.log('addForm:', addForm);

	if (!btnShowAdd) {
		alert('ERROR: btnShowAdd button not found!');
	}
	if (!addPanel) {
		alert('ERROR: addPanel not found!');
	}

	btnShowAdd.addEventListener('click', showAddPanel);
	btnHideAdd.addEventListener('click', hideAddPanel);
	function showAddPanel(){ 
		console.log('=== showAddPanel CALLED ===');
		addPanel.classList.remove('hidden'); 
		btnShowAdd.disabled=true; 
		console.log('Panel classes after remove:', addPanel.className);
		window.scrollTo({ top:addPanel.offsetTop - 40, behavior:'smooth' }); 
	}
	function hideAddPanel(){ 
		addPanel.classList.add('hidden'); 
		btnShowAdd.disabled=false; 
		addForm.innerHTML=''; 
		addForm.dataset.editId=''; 
		typeButtons.querySelectorAll('button').forEach(b=>b.classList.remove('btn-primary')); 
	}

	typeButtons.querySelectorAll('button').forEach(btn=>{
		btn.addEventListener('click', ()=>{ typeButtons.querySelectorAll('button').forEach(b=>b.classList.remove('btn-primary')); btn.classList.add('btn-primary'); buildForm(btn.dataset.type); });
	});		function buildForm(type, existing){
			const isEdit = !!existing;
			let html='';
			if(type==='momo'){
				   html+=`
			   <div id="accountVerifyResult" class="helper" style="margin-bottom:8px;color:var(--text-light);"></div>
					   <div class="field">
						<label>Provider</label>
						<select name="provider" required>
							<option value="">Select provider</option>
							   <option value="mtn" ${match((existing && existing.provider),'mtn')}>MTN Mobile Money</option>
							   <option value="vodafone" ${match((existing && existing.provider),'vodafone')}>Vodafone Cash</option>
							   <option value="airteltigo" ${match((existing && existing.provider),'airteltigo')}>AirtelTigo Money</option>
							   <option value="telecel" ${match((existing && existing.provider),'telecel')}>Telecel Cash</option>
						</select>
					</div>
					<div class="field">
						<label>MoMo Number</label>
						<input name="number" type="tel" maxlength="10" pattern="\\d{10}" value="${existing?.number||''}" placeholder="0241234567" required />
						<div class="helper">10-digit registered wallet number</div>
					</div>
					<div class="field">
						<label>Account Name</label>
						<input name="name" type="text" value="${existing?.name||''}" required />
					</div>
				
				`;
			} else if(type==='bank') {
				html+=`
					<div class="field">
						<label>Bank</label>
						<select name="bank" required>
							<option value="">Select bank</option>
							${bankOptions(existing?.bank)}
						</select>
					</div>
					<div class="field">
						<label>Account Number</label>
						<input name="account" type="text" value="${existing?.account||''}" required />
					</div>
					<div class="field">
						<label>Account Name</label>
						<input name="accountName" type="text" value="${existing?.accountName||''}" required />
					</div>
					<div class="field">
						<label>Branch</label>
						<input name="branch" type="text" value="${existing?.branch||''}" required />
			       </div>
			       `;
			} else if(type==='card') {
				html+=`
					<div class="field">
						<label>Card Number</label>
						<input name="number" type="text" maxlength="19" value="${existing?.number||''}" placeholder="1234 5678 9012 3456" required />
					</div>
					<div class="form-row">
						<div class="field">
							<label>Expiry (MM/YY)</label>
							<input name="expiry" type="text" maxlength="5" value="${existing?.expiry||''}" placeholder="08/27" required />
						</div>
						<div class="field">
							<label>CVV</label>
							<input name="cvv" type="text" maxlength="3" value="${existing?.cvv||''}" required />
						</div>
					</div>
					<div class="field">
						<label>Cardholder Name</label>
						<input name="holder" type="text" value="${existing?.holder||''}" required />
					</div>
					<div class="field">
						<label>Brand</label>
						<select name="brand" required>
							<option value="">Select brand</option>
							<option value="visa" ${match(existing?.brand,'visa')}>Visa</option>
							<option value="mastercard" ${match(existing?.brand,'mastercard')}>Mastercard</option>
							<option value="verve" ${match(existing?.brand,'verve')}>Verve</option>
						</select>
					</div>
				`;
			} else if(type==='crypto') {
				html+=`
					<div class="field">
						<label>Cryptocurrency</label>
						<select name="currency" required>
							<option value="">Select cryptocurrency</option>
							<option value="BTC" ${match(existing?.currency,'BTC')}>Bitcoin (BTC)</option>
							<option value="ETH" ${match(existing?.currency,'ETH')}>Ethereum (ETH)</option>
							<option value="USDT" ${match(existing?.currency,'USDT')}>Tether (USDT)</option>
							<option value="USDC" ${match(existing?.currency,'USDC')}>USD Coin (USDC)</option>
							<option value="BNB" ${match(existing?.currency,'BNB')}>Binance Coin (BNB)</option>
							<option value="XRP" ${match(existing?.currency,'XRP')}>Ripple (XRP)</option>
							<option value="ADA" ${match(existing?.currency,'ADA')}>Cardano (ADA)</option>
							<option value="SOL" ${match(existing?.currency,'SOL')}>Solana (SOL)</option>
							<option value="DOGE" ${match(existing?.currency,'DOGE')}>Dogecoin (DOGE)</option>
						</select>
					</div>
					<div class="field">
						<label>Network</label>
						<select name="network" required>
							<option value="">Select network</option>
							<option value="ETH" ${match(existing?.network,'ETH')}>Ethereum (ERC-20)</option>
							<option value="BSC" ${match(existing?.network,'BSC')}>Binance Smart Chain (BEP-20)</option>
							<option value="TRX" ${match(existing?.network,'TRX')}>Tron (TRC-20)</option>
							<option value="MATIC" ${match(existing?.network,'MATIC')}>Polygon</option>
							<option value="SOL" ${match(existing?.network,'SOL')}>Solana</option>
						</select>
					</div>
					<div class="field">
						<label>Wallet Address</label>
						<input name="address" type="text" minlength="20" value="${existing?.address||existing?.wallet||''}" placeholder="Enter your wallet address" required />
						<div class="helper">Your cryptocurrency wallet address (minimum 20 characters)</div>
					</div>
					<div class="field">
						<label>Wallet Label (Optional)</label>
						<input name="label" type="text" value="${existing?.label||''}" placeholder="e.g., My BTC Wallet" />
						<div class="helper">A friendly name to identify this wallet</div>
					</div>
				`;
			} else if(type==='broker') {
				html+=`
				<div class="field">
					<label>Broker Platform</label>
					<select name="platform" required>
						<option value="">Select platform</option>
						<optgroup label="Crypto Exchanges">
							<option value="Binance" ${match(existing?.platform,'Binance')}>Binance</option>
							<option value="Coinbase" ${match(existing?.platform,'Coinbase')}>Coinbase</option>
							<option value="Kraken" ${match(existing?.platform,'Kraken')}>Kraken</option>
							<option value="Bybit" ${match(existing?.platform,'Bybit')}>Bybit</option>
							<option value="OKX" ${match(existing?.platform,'OKX')}>OKX</option>
							<option value="KuCoin" ${match(existing?.platform,'KuCoin')}>KuCoin</option>
							<option value="Gate.io" ${match(existing?.platform,'Gate.io')}>Gate.io</option>
							<option value="Huobi" ${match(existing?.platform,'Huobi')}>Huobi</option>
							<option value="Bitfinex" ${match(existing?.platform,'Bitfinex')}>Bitfinex</option>
							<option value="Gemini" ${match(existing?.platform,'Gemini')}>Gemini</option>
						</optgroup>
						<optgroup label="Forex & CFD Brokers">
							<option value="Exness" ${match(existing?.platform,'Exness')}>Exness</option>
							<option value="XM" ${match(existing?.platform,'XM')}>XM</option>
							<option value="IC Markets" ${match(existing?.platform,'IC Markets')}>IC Markets</option>
							<option value="Pepperstone" ${match(existing?.platform,'Pepperstone')}>Pepperstone</option>
							<option value="FBS" ${match(existing?.platform,'FBS')}>FBS</option>
							<option value="HotForex" ${match(existing?.platform,'HotForex')}>HotForex (HFM)</option>
							<option value="Forex.com" ${match(existing?.platform,'Forex.com')}>Forex.com</option>
							<option value="OANDA" ${match(existing?.platform,'OANDA')}>OANDA</option>
							<option value="eToro" ${match(existing?.platform,'eToro')}>eToro</option>
							<option value="Plus500" ${match(existing?.platform,'Plus500')}>Plus500</option>
							<option value="IG" ${match(existing?.platform,'IG')}>IG</option>
							<option value="CMC Markets" ${match(existing?.platform,'CMC Markets')}>CMC Markets</option>
							<option value="Avatrade" ${match(existing?.platform,'Avatrade')}>AvaTrade</option>
							<option value="Admiral Markets" ${match(existing?.platform,'Admiral Markets')}>Admiral Markets</option>
							<option value="FXTM" ${match(existing?.platform,'FXTM')}>FXTM (ForexTime)</option>
							<option value="Roboforex" ${match(existing?.platform,'Roboforex')}>RoboForex</option>
							<option value="Tickmill" ${match(existing?.platform,'Tickmill')}>Tickmill</option>
						</optgroup>
						<optgroup label="Investment Platforms">
							<option value="Interactive Brokers" ${match(existing?.platform,'Interactive Brokers')}>Interactive Brokers</option>
							<option value="TD Ameritrade" ${match(existing?.platform,'TD Ameritrade')}>TD Ameritrade</option>
							<option value="Charles Schwab" ${match(existing?.platform,'Charles Schwab')}>Charles Schwab</option>
							<option value="E*TRADE" ${match(existing?.platform,'E*TRADE')}>E*TRADE</option>
							<option value="Fidelity" ${match(existing?.platform,'Fidelity')}>Fidelity</option>
							<option value="Robinhood" ${match(existing?.platform,'Robinhood')}>Robinhood</option>
							<option value="Webull" ${match(existing?.platform,'Webull')}>Webull</option>
						</optgroup>
					</select>
				</div>
			
				<div class="field">
					<label>Account ID / Email</label>
					<input name="accountId" type="text" value="${existing?.accountId||''}" placeholder="e.g., your-email@example.com or account number" required />
					<div class="helper">Your broker account ID or registered email</div>
				</div>
				<div class="field">
					<label>Account Name</label>
					<input name="accountName" type="text" value="${existing?.accountName||''}" placeholder="e.g., John Doe" required />
					<div class="helper">Name registered on the broker account</div>
				</div>
				<div class="field">
					<label>Asset / Currency</label>
					<select name="currency" required>
						<option value="">Select currency</option>
						<option value="USD" ${match(existing?.currency,'USD')}>USD — US Dollar</option>
						<option value="BTC" ${match(existing?.currency,'BTC')}>BTC — Bitcoin</option>
						<option value="ETH" ${match(existing?.currency,'ETH')}>ETH — Ethereum</option>
						<option value="USDT" ${match(existing?.currency,'USDT')}>USDT — Tether</option>
						<option value="USDC" ${match(existing?.currency,'USDC')}>USDC — USD Coin</option>
						<option value="EUR" ${match(existing?.currency,'EUR')}>EUR — Euro</option>
						<option value="GBP" ${match(existing?.currency,'GBP')}>GBP — British Pound</option>
					</select>
				</div>
		`;
		}
		   addForm.innerHTML = html + `<div><button class="btn btn-primary" type="submit">${isEdit?'Save Changes':'Link Source'}</button></div>`;
			   addForm.dataset.type=type;

		   // Account verification for broker/crypto
		   if(type==='broker'||type==='crypto'){
			   const accountIdInput = addForm.querySelector('[name="accountId"], [name="address"]');
			   const platformInput = addForm.querySelector('[name="platform"], [name="network"]');
			   const verifyDiv = document.getElementById('accountVerifyResult');
			   let lastCheck = '';
			   async function verifyAccount(){
				   const accountId = accountIdInput && accountIdInput.value.trim();
				   const platform = platformInput && platformInput.value.trim();
				   if(!accountId||!platform){ verifyDiv.textContent=''; return; }
				   const params = new URLSearchParams({
					   type,
					   platform,
					   accountId
				   });
				   lastCheck = accountId+platform;
				   verifyDiv.textContent = 'Checking account...';
				   try {
					   let url = '../src/api/account_verify.php?' + params.toString();
					   url = url + (url.includes('?')?'&':'?') + '_=' + Date.now();
					   const res = await fetch(url, { credentials:'include', cache:'no-store' });
					   const data = await res.json();
					   if(accountId+platform!==lastCheck) return; // race
					   if(data.success && data.valid){
						   verifyDiv.innerHTML = `<span style='color:var(--success)'>Account valid.</span> Balance: <b>${data.balance} ${data.currency}</b>`;
						   addForm.dataset.accountValid = '1';
						   addForm.dataset.accountBalance = data.balance;
						   addForm.dataset.accountCurrency = data.currency;
					   }else{
						   verifyDiv.innerHTML = `<span style='color:var(--danger)'>Invalid account.</span>`;
						   addForm.dataset.accountValid = '';
					   }
				   }catch(e){
					   verifyDiv.textContent = 'Could not verify account.';
					   addForm.dataset.accountValid = '';
				   }
			   }
			   if(accountIdInput) accountIdInput.addEventListener('blur', verifyAccount);
			   if(platformInput) platformInput.addEventListener('change', verifyAccount);
			   setTimeout(verifyAccount, 300); // initial check if editing
		   }
		}

		function bankOptions(selected){
			const banks=['GCB Bank','Ecobank','Absa Bank','Stanbic Bank','Zenith Bank','Fidelity Bank','Access Bank','CAL Bank','Prudential Bank','UBA Bank'];
			return banks.map(b=>`<option value="${b}" ${match(selected,b)}>${b}</option>`).join('');
		}
		function match(a,b){ return a===b? 'selected':''; }

		   addForm.addEventListener('submit', async e => {
			   e.preventDefault();
			   const type = addForm.dataset.type; if(!type) return alert('Select a source type first.');
			   if((type==='broker'||type==='crypto') && addForm.dataset.accountValid!=='1'){
				   alert('Please enter a valid account before linking.');
				   return;
			   }
			   const formData = new FormData(addForm); const data = Object.fromEntries(formData.entries());
			   if(type==='card'){ data.number = formatCard(data.number); }
			   let src = buildSourceObject(type, data, addForm.dataset.editId);
			   // Attach balance info if available
			   if((type==='broker'||type==='crypto') && addForm.dataset.accountBalance){
				   src.balance = addForm.dataset.accountBalance;
				   src.balance_currency = addForm.dataset.accountCurrency;
			   }
			   try {
				   if(addForm.dataset.editId){
					   // Update existing
					   await saveSource(src);
					   state.sources = state.sources.map(s=> s.id===addForm.dataset.editId ? src : s);
				   } else {
					   // Add new
					   if(!state.default) src.is_default = true; // auto default if first
					   await saveSource(src); // server will assign real ID
					   state.sources.push(src);
					   if(src.is_default) state.default = src.id;
				   }
				   hideAddPanel();
				   await loadState(); // refresh from backend to sync IDs
				   await renderSources();
			   } catch(err){
				   alert('Failed to save source: ' + (err.message || 'Unknown error'));
			   }
		   });

	function buildSourceObject(type, data, existingId){
		const base = { id: existingId || generateId(), type, kind: type };
		if(type==='momo') return { ...base, provider:data.provider, number:data.number, name:data.name };
		if(type==='bank') return { ...base, bank:data.bank, account:data.account, accountName:data.accountName, branch:data.branch };
		if(type==='card') return { ...base, number:data.number, expiry:data.expiry, cvv:data.cvv, holder:data.holder, brand:data.brand };
		if(type==='crypto') return { ...base, currency:data.currency, network:data.network, address:data.address, wallet:data.address, label:data.label };
		if(type==='broker') return { ...base, platform:data.platform, accountId:data.accountId, accountName:data.accountName, currency:data.currency };
		return base;
	}		function generateId(){ return 'src_' + Math.random().toString(36).slice(2,10); }
		function formatCard(num){ return num.replace(/\D/g,'').match(/.{1,4}/g)?.join(' ') || num; }

		// Card formatting live
		addForm.addEventListener('input', e => {
			if(e.target.name==='number' && addForm.dataset.type==='card'){
				e.target.value = formatCard(e.target.value);
			}
			if(e.target.name==='expiry'){
				let v = e.target.value.replace(/\D/g,'');
				if(v.length>=2) v = v.slice(0,2) + '/' + v.slice(2,4);
				e.target.value = v.slice(0,5);
			}
			if(e.target.name==='cvv'){
				e.target.value = e.target.value.replace(/\D/g,'').slice(0,3);
			}
			if(addForm.dataset.type==='momo' && e.target.name==='number'){
				e.target.value = e.target.value.replace(/\D/g,'').slice(0,10);
			}
		});

		// INIT
		(async function(){
			try {
				console.log('Initializing page...');
				const st = await UtiPayAPI.checkAuth();
				console.log('Auth check result:', st);
				if(!st.data || !st.data.authenticated){ 
					console.log('Not authenticated, redirecting...');
					window.location.href='../login.html'; 
					return; 
				}
				console.log('Loading state...');
				await loadState();
				console.log('State loaded:', state);
				await renderSources();
				console.log('Sources rendered');
			} catch(err){ 
				console.error('Init error:', err); 
			}
		})();
		});
	</script>
	<script>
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
			} catch (err) { /* silent fail */ }
		})();
	</script>
</body>
</html>
