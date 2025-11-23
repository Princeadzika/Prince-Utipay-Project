<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>UtiPay — Bank or Card Transfer</title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
	<style>
		:root {
			--bg:#ffffff; --surface:#ffffff; --border:#e6e6e6; --text:#222; --text-light:#6b6b6b;
			--accent:#E50914; --accent-hover:#b8070f; --muted:#8b8b8b; --radius:10px; --soft:#f9fafb;
		}
		
		/* Dark theme support */
		body.dark-theme {
			--bg:#0b0b0b; --surface:#1a1a1a; --border:#333; --text:#eee; --text-light:#9aa0a6; --muted:#9aa0a6; --soft:#222;
		}
		
		*{box-sizing:border-box} body{margin:0; font-family:'Inter',system-ui,Segoe UI,Roboto,Arial,sans-serif; background:var(--bg); color:var(--text)}
		a{color:var(--accent); text-decoration:none}
		.checkout-container{ max-width:1100px; margin:32px auto; padding:0 24px; display:grid; grid-template-columns:420px 1fr; gap:24px; }
		.panel{ background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); box-shadow:0 2px 8px rgba(0,0,0,.04); }
		.panel .inner{ padding:22px; }

		.summary{ position:sticky; top:20px; align-self:start }
		.summary h3{ margin:0 0 8px; font-size:18px }
		.price{ font-size:40px; font-weight:700; letter-spacing:-.5px; margin:6px 0 14px }
		.summary-row{ display:flex; align-items:center; justify-content:space-between; padding:10px 0; border-top:1px dashed var(--border); font-size:14px; }
		.summary-row:first-of-type{ border-top:0; }
		.summary-row .label{ color:var(--text-light) }
		.summary-total{ display:flex; align-items:center; justify-content:space-between; padding-top:12px; margin-top:8px; border-top:1px solid var(--border); font-weight:700 }
		.meta{ display:flex; flex-direction:column; gap:6px; background:var(--soft); border:1px dashed var(--border); border-radius:8px; padding:10px 12px; margin-top:12px; font-size:12px; color:var(--text-light) }

		.brand-inline{ display:inline-flex; align-items:center; gap:6px }
		.brand-inline img{ width:22px; height:14px; object-fit:contain; vertical-align:middle }

		.section-title{ margin:0 0 16px; font-size:16px; font-weight:600 }
		.grid{ display:grid; grid-template-columns:1fr 1fr; gap:12px }
		.row{ display:flex; gap:12px }
		.field{ display:flex; flex-direction:column; gap:6px }
		label{ font-size:12px; font-weight:600; color:var(--text-light); }
		input, select, textarea{ width:100%; padding:12px 12px; border:1px solid var(--border); border-radius:8px; background:var(--surface); font-size:14px; color:var(--text); }
		textarea{ min-height:88px; resize:vertical }
		input:focus, select:focus, textarea:focus{ outline:none; border-color:var(--accent); box-shadow:0 0 0 3px rgba(211,47,47,.18) }
		body.dark-theme select option{background:#1a1a1a;color:#eee}
		.hint{ font-size:12px; color:var(--muted) }

		.segmented{ display:flex; gap:8px; margin-bottom:12px }
		.segmented .seg{ flex:1; display:flex; align-items:center; justify-content:center; padding:10px 12px; border:1px solid var(--border); border-radius:8px; cursor:pointer; user-select:none; font-weight:600; color:var(--text); background:var(--surface) }
		.segmented .seg.active{ border-color:var(--accent); color:var(--accent); background:var(--surface) }

		.actions{ display:flex; gap:12px; flex-wrap:wrap; margin-top:8px }
		.btn{ display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:14px 18px; border-radius:10px; border:1px solid var(--border); background:var(--surface); color:var(--text); font-weight:600; cursor:pointer }
		.btn.primary{ background:var(--accent); color:#fff; border-color:var(--accent) }
		.btn.primary:hover{ background:var(--accent-hover) }
		.btn:disabled{ opacity:.6; cursor:not-allowed }

		/* Responsive */
		@media (max-width:1024px){ .checkout-container{ grid-template-columns:1fr; gap:24px; } .summary{ position:static } }
		@media (max-width:768px){ .checkout-container{ padding:0 16px } .panel .inner{ padding:18px } .price{ font-size:36px } }
		@media (max-width:480px){ .btn{ width:100% } .grid{ grid-template-columns:1fr } }
	</style>
</head>
<body>
	<div class="checkout-container">
		<!-- Left: Summary -->
		<div class="panel summary">
			<div class="inner">
				<h3>Transfer Summary</h3>
				<div class="price" id="totalDisplay">GH₵ 0.00</div>

				<div class="summary-row"><div class="label">Amount</div><div id="amountRow">GH₵ 0.00</div></div>
				<div class="summary-row"><div class="label">Processing Fee</div><div id="feeRow">GH₵ 0.00</div></div>
				<div class="summary-row" id="fxRowWrap" style="display:none"><div class="label">FX Fee</div><div id="fxRow">GH₵ 0.00</div></div>
				<div class="summary-total"><div>Total to Pay</div><div id="grandRow">GH₵ 0.00</div></div>

				<div class="meta">
					<div>From: <span id="fromSource">Select a linked source</span></div>
					<div>To: <span id="toTarget">Recipient not set</span></div>
				</div>
			</div>
		</div>

		<!-- Right: Form -->
		<div class="panel">
			<div class="inner">
				<div class="section-title">Send money via linked Bank or Card</div>

				<!-- Choose linked source -->
				<div class="field">
					<label for="sourceSelect">Funding source</label>
					<select id="sourceSelect"></select>
					<div class="hint">Manage sources in Link Accounts. Only Bank and Card are supported for this transfer.</div>
					<div id="noSources" class="hint" style="display:none">No bank or card linked. <a href="../Payments/linkacounts.php">Link a source</a>.</div>
				</div>

				<!-- Transfer type -->
				<div class="field">
					<label>Transfer type</label>
					<div class="segmented" role="tablist">
						<div class="seg active" role="tab" id="segBank" data-mode="bank">Bank transfer</div>
						<div class="seg" role="tab" id="segCard" data-mode="card">Card payout</div>
					</div>
				</div>

				<!-- Recipient (Bank) -->
				<div id="bankForm">
					<div class="grid">
						<div class="field">
							<label for="recName">Recipient full name</label>
							<input id="recName" type="text" placeholder="e.g., Adjoa Mensah" />
						</div>
						<div class="field">
							<label for="recCountry">Country</label>
							<select id="recCountry">
								<option value="GH">Ghana</option>
								<option value="NG">Nigeria</option>
								<option value="KE">Kenya</option>
								<option value="GB">United Kingdom</option>
								<option value="US">United States</option>
								<option value="EU">European Union</option>
							</select>
						</div>
					</div>
					<div class="grid">
						<div class="field">
							<label for="recCurrency">Recipient currency</label>
							<select id="recCurrency">
								<option value="GHS">GHS — Ghana Cedi</option>
								<option value="NGN">NGN — Nigerian Naira</option>
								<option value="KES">KES — Kenyan Shilling</option>
								<option value="USD">USD — US Dollar</option>
								<option value="GBP">GBP — British Pound</option>
								<option value="EUR">EUR — Euro</option>
							</select>
						</div>
						<div class="field">
							<label for="recBank">Bank name</label>
							<input id="recBank" type="text" placeholder="e.g., GCB Bank" />
						</div>
					</div>
					<div class="grid">
						<div class="field">
							<label for="recSwift">SWIFT/BIC (optional)</label>
							<input id="recSwift" type="text" placeholder="e.g., GCBLGHAC" />
						</div>
						<div class="field">
							<label for="recAccount">Account / IBAN</label>
							<input id="recAccount" type="text" placeholder="e.g., 0123456789 or GB33BUKB20201555555555" />
						</div>
					</div>
				</div>

				<!-- Recipient (Card) -->
				<div id="cardForm" style="display:none">
					<div class="grid">
						<div class="field">
							<label for="cardName">Recipient full name</label>
							<input id="cardName" type="text" placeholder="e.g., Kofi Asare" />
						</div>
						<div class="field">
							<label for="cardCountry">Country</label>
							<select id="cardCountry">
								<option value="GH">Ghana</option>
								<option value="NG">Nigeria</option>
								<option value="KE">Kenya</option>
								<option value="GB">United Kingdom</option>
								<option value="US">United States</option>
								<option value="EU">European Union</option>
							</select>
						</div>
					</div>
					<div class="grid">
						<div class="field">
							<label for="cardCurrency">Recipient currency</label>
							<select id="cardCurrency">
								<option value="GHS">GHS — Ghana Cedi</option>
								<option value="NGN">NGN — Nigerian Naira</option>
								<option value="KES">KES — Kenyan Shilling</option>
								<option value="USD">USD — US Dollar</option>
								<option value="GBP">GBP — British Pound</option>
								<option value="EUR">EUR — Euro</option>
							</select>
						</div>
						<div class="field">
							<label for="cardNumber">Card number</label>
							<input id="cardNumber" type="text" inputmode="numeric" maxlength="19" placeholder="1234 5678 9012 3456" />
						</div>
					</div>
				</div>

				<div class="grid">
					<div class="field">
						<label for="amount">Amount</label>
						<input id="amount" type="number" step="0.01" min="0" placeholder="0.00" />
					</div>
					<div class="field">
						<label for="currency">Currency</label>
						<select id="currency">
							<option value="GHS">GHS — Ghana Cedi</option>
							<option value="NGN">NGN — Nigerian Naira</option>
							<option value="KES">KES — Kenyan Shilling</option>
							<option value="USD">USD — US Dollar</option>
							<option value="GBP">GBP — British Pound</option>
							<option value="EUR">EUR — Euro</option>
						</select>
					</div>
				</div>

				<div class="field">
					<label for="note">Note to recipient (optional)</label>
					<textarea id="note" placeholder="Add a short message"></textarea>
				</div>

				<div class="actions">
					<button class="btn" type="button" onclick="window.location.href='../Payments/linkacounts.php'">Manage linked sources</button>
					<button id="btnTransfer" class="btn primary" type="button" disabled>Transfer Now</button>
				</div>
			</div>
		</div>
	</div>

	<script src="../assets/app-api.js"></script>
	<script>
		// Currency symbols
		const CURRENCY = { GHS:'GH₵', USD:'$', GBP:'£', EUR:'€', NGN:'₦', KES:'KSh' };
		// Fee rules
		function feeRateFor(kind){ return kind==='card'?0.03:0.015; } // 3% card, 1.5% bank
		const FX_RATE = 0.01; // 1% FX fee when sending in non-base currency

	// State
	let sources = [];
	let selectedSource = null;
	let mode = 'bank';

		// Helpers
		const $ = sel => document.querySelector(sel);
		function fmt(amount, cur){ const v = isFinite(amount)? amount : 0; return (CURRENCY[cur]||'') + ' ' + v.toFixed(2); }
		function kindOf(s){ return s ? (s.kind || s.type || '') : ''; }
		function maskCard(num){ if(!num) return '•••• •••• •••• ••••'; const d=num.replace(/\D/g,''); return '•••• •••• •••• '+d.slice(-4); }
		function maskBank(ac){ if(!ac) return '••••••••'; const d=String(ac).replace(/\s/g,''); return '••••••'+d.slice(-4); }

		async function loadSources(){
			// Auth guard
			try { const st = await UtiPayAPI.checkAuth(); if(!st.data || !st.data.authenticated){ window.location.href='../login.html'; return; } } catch(e){ window.location.href='../login.html'; return; }
			const sel = $('#sourceSelect'); sel.innerHTML='';
			try {
				const resp = await UtiPayAPI.listSources();
				const all = Array.isArray(resp.data)? resp.data : [];
				const list = all.filter(s=> s && (s.source_type==='bank' || s.source_type==='card'));
				if(!list.length){ sel.disabled=true; $('#noSources').style.display='block'; selectedSource=null; $('#fromSource').textContent='No source linked'; return; }
				$('#noSources').style.display='none'; sel.disabled=false;
				list.forEach((s,i)=>{
					const opt = document.createElement('option'); opt.value = s.id;
					if(s.source_type==='card'){
						const b = UtiPayAPI.detectCardBrand({ card_brand: s.card_brand });
						const label = UtiPayAPI.cardBrandLabel(b);
						const last4 = (s.card_last4||'').toString();
						opt.textContent = `${label} •••• ${last4}`;
					} else {
						const last4 = (s.account_number||'').toString().slice(-4); const bankName = s.bank_name||'Bank';
						opt.textContent = `Bank ••••${last4} (${bankName})`;
					}
					sel.appendChild(opt);
				});
				selectedSource = list[0]; sel.selectedIndex=0; updateFromSourceLabel();
				sel.addEventListener('change', ()=>{ const idx=sel.selectedIndex; selectedSource = list[idx]||null; updateFromSourceLabel(); recalc(); });
			} catch(err){ console.error(err); sel.disabled=true; $('#noSources').style.display='block'; }
		}

		function updateFromSourceLabel(){
			if(!selectedSource){ $('#fromSource').textContent='No source linked'; return; }
			const s = selectedSource;
			if(s.source_type==='card'){
				const b = UtiPayAPI.detectCardBrand({ card_brand: s.card_brand });
				const label = UtiPayAPI.cardBrandLabel(b);
				const logo = UtiPayAPI.cardBrandLogo(b);
				const last4 = (s.card_last4||'').toString();
				const text = `${label} •••• ${last4}`;
				$('#fromSource').innerHTML = logo ? `<span class="brand-inline"><img src="${logo}" alt="${label}" onerror="this.style.display='none'">${text}</span>` : text;
			} else {
				const bankName = s.bank_name || 'Bank';
				const last4 = (s.account_number||'').toString().slice(-4);
				$('#fromSource').textContent = `Bank ••••${last4} • ${bankName}`;
			}
		}

		function updateToTargetLabel(){
			const cur = $('#currency').value;
			if(mode==='bank'){
				const name = $('#recName').value.trim();
				const bank = $('#recBank').value.trim();
				$('#toTarget').textContent = name && bank ? `${name} • ${bank}` : 'Bank recipient';
			} else {
				const name = $('#cardName').value.trim();
				const card = $('#cardNumber').value.replace(/\s+/g,'');
				$('#toTarget').textContent = name && card ? `${name} • ${maskCard(card)}` : 'Card recipient';
			}
		}

		function recalc(){
			const amount = parseFloat($('#amount').value)||0;
			const cur = $('#currency').value;
			const baseCur = cur; // compute in chosen currency
			const feeRate = selectedSource? feeRateFor(kindOf(selectedSource)) : 0.02;
			const fee = amount * feeRate;
			const fxFee = (cur !== 'GHS') ? amount * FX_RATE : 0;
			const total = amount + fee + fxFee;
			$('#amountRow').textContent = fmt(amount, baseCur);
			$('#feeRow').textContent = fmt(fee, baseCur);
			$('#fxRow').textContent = fmt(fxFee, baseCur);
			$('#fxRowWrap').style.display = fxFee>0? 'flex':'none';
			$('#grandRow').textContent = fmt(total, baseCur);
			$('#totalDisplay').textContent = fmt(total, baseCur);
			validate();
		}

		function setMode(newMode){
			mode = newMode;
			$('#segBank').classList.toggle('active', mode==='bank');
			$('#segCard').classList.toggle('active', mode==='card');
			$('#bankForm').style.display = mode==='bank'? 'block':'none';
			$('#cardForm').style.display = mode==='card'? 'block':'none';
			updateToTargetLabel();
			validate();
		}

		function validate(){
			const amount = parseFloat($('#amount').value)||0;
			let ok = !!selectedSource && amount>0;
			if(mode==='bank'){
				ok = ok && $('#recName').value.trim() && $('#recAccount').value.trim() && $('#recBank').value.trim();
			} else {
				const num = $('#cardNumber').value.replace(/\D/g,'');
				ok = ok && $('#cardName').value.trim() && num.length>=12; // basic length check
			}
			$('#btnTransfer').disabled = !ok;
			return ok;
		}

		function wire(){
			// Inputs affecting calc
			['#amount','#currency','#recCurrency','#cardCurrency'].forEach(sel=>{
				const el = document.querySelector(sel); if(el) el.addEventListener('input', recalc);
				if(el && el.tagName==='SELECT') el.addEventListener('change', recalc);
			});
			// Recipient labels
			['#recName','#recBank','#recAccount','#cardName','#cardNumber'].forEach(sel=>{
				const el = document.querySelector(sel); if(el) el.addEventListener('input', updateToTargetLabel);
			});
			// Mode switches
			$('#segBank').addEventListener('click', ()=> setMode('bank'));
			$('#segCard').addEventListener('click', ()=> setMode('card'));
			// Card input formatting
			$('#cardNumber').addEventListener('input', (e)=>{
				e.target.value = e.target.value.replace(/\D/g,'').replace(/(.{4})/g,'$1 ').trim();
			});
			// Submit
			$('#btnTransfer').addEventListener('click', async ()=>{
				if(!validate()) return;
				const btn = $('#btnTransfer'); const orig = btn.textContent; btn.disabled=true; btn.textContent='Processing...';
				try {
					let payload = { transfer_type: mode==='card' ? 'card' : 'bank', source_id: selectedSource && selectedSource.id, note: $('#note').value.trim() };
					if(mode==='bank'){
						payload = Object.assign(payload, {
							recipient_name: $('#recName').value.trim(),
							account_number: $('#recAccount').value.trim(),
							bank_name: $('#recBank').value.trim(),
							recipient_country: $('#recCountry').value,
							amount: parseFloat($('#amount').value)||0,
							source_currency: $('#currency').value,
							recipient_currency: $('#recCurrency').value
						});
					} else {
						const cardNum = $('#cardNumber').value.replace(/\D/g,'');
						payload = Object.assign(payload, {
							recipient_name: $('#cardName').value.trim(),
							account_number: cardNum,
							bank_name: 'Card Payout',
							recipient_country: $('#cardCountry').value,
							amount: parseFloat($('#amount').value)||0,
							source_currency: $('#currency').value,
							recipient_currency: $('#cardCurrency').value
						});
					}
					const resp = await UtiPayAPI.makeTransfer(payload);
					const txId = resp.data && resp.data.transaction_id;
					alert('Transfer successful. Reference: '+(txId||'N/A'));
					window.location.href = '../transactions.php';
				} catch(err){ console.error(err); alert(err.message||'Transfer failed'); }
				finally { btn.textContent=orig; btn.disabled=false; }
			});
		}

		// Init
		document.addEventListener('DOMContentLoaded', ()=>{ loadSources(); wire(); recalc(); updateToTargetLabel(); });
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

