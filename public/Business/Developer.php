<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>UtiPay — Developer API</title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
	<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet" />
	<script>
		(function(){
			try{
				var saved = localStorage.getItem('utipay_theme');
				if(saved === 'dark'){
					document.documentElement.classList.add('dark-theme');
				}
			}catch(err){
				console.warn('Theme preload failed:', err);
			}
		})();
	</script>
	<style>
		:root{
			--bg:#f5f6fa;
			--surface:#ffffff;
			--surface-soft:#eff2f9;
			--border:#e5e7eb;
			--text:#1f2937;
			--text-light:#6b7280;
			--muted:#8b8b8b;
			--accent:#E50914;
			--accent-hover:#b8070f;
			--radius:12px;
			--shadow:0 18px 46px -24px rgba(15,23,42,0.18);
			--hero-start:#6366f1;
			--hero-end:#8b5cf6;
			--code-bg:#0f172a;
			--code-text:#e2e8f0;
			--code-border:rgba(148,163,184,0.25);
			--inline-code-bg:#f3f4f6;
			--inline-code-text:#1f2937;
		}
		*{box-sizing:border-box}
		html,body{background:var(--bg);color:var(--text);transition:background .25s ease,color .25s ease}
		body{margin:0;font-family:'Inter',system-ui,sans-serif}
		a{color:var(--accent);text-decoration:none;transition:color .2s ease}
		a:hover{color:var(--accent-hover)}
		.page{max-width:1180px;margin:24px auto;padding:0 24px}
		.panel{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow)}
		.panel .inner{padding:24px}
		.topbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px}
		.topbar h1{font-size:22px;margin:0;font-weight:700}
		.topbar .sub{font-size:13px;color:var(--text-light)}

		.hero{background:linear-gradient(135deg,var(--hero-start),var(--hero-end));color:#fff;border-radius:var(--radius);padding:60px 40px;text-align:center;margin-bottom:24px;box-shadow:0 28px 60px -34px rgba(99,102,241,0.4)}
		.hero h1{font-size:48px;font-weight:700;letter-spacing:-1.5px;margin:0 0 16px}
		.hero p{font-size:20px;margin:0 0 32px;opacity:.95;max-width:780px;margin-left:auto;margin-right:auto}
		.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:12px 20px;border-radius:10px;border:1px solid var(--border);background:var(--surface);color:var(--text);font-weight:600;cursor:pointer;text-decoration:none;transition:background .2s ease,color .2s ease,border .2s ease,box-shadow .2s ease}
		.btn.primary{background:var(--accent);border-color:var(--accent);color:#fff;box-shadow:0 12px 30px -18px rgba(229,9,20,0.6)}
		.btn.primary:hover{background:var(--accent-hover)}
		.btn.ghost{background:transparent;color:#fff;border-color:rgba(255,255,255,0.45)}
		.btn.ghost:hover{background:rgba(255,255,255,0.2)}

		.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-top:24px}
		.card{border:1px solid var(--border);border-radius:var(--radius);padding:24px;background:var(--surface);box-shadow:0 12px 36px -26px rgba(15,23,42,0.2)}
		.card h3{margin:0 0 8px;font-weight:600;font-size:16px;color:var(--text)}
		.card p{margin:0;font-size:14px;color:var(--text-light);line-height:1.6}

		.code-section{margin-top:24px}
		.code-tabs{display:flex;gap:2px;border-bottom:2px solid var(--border);margin-bottom:16px}
		.tab{padding:10px 16px;border:none;background:transparent;color:var(--text-light);font:600 14px 'Inter',sans-serif;cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-2px;transition:color .2s ease,border-color .2s ease}
		.tab.active{color:var(--accent);border-bottom-color:var(--accent)}
		.code-block{background:var(--code-bg);color:var(--code-text);border-radius:var(--radius);padding:20px;overflow-x:auto;font:500 13px/1.6 'JetBrains Mono',monospace;position:relative;border:1px solid var(--code-border)}
		.code-block .copy{position:absolute;top:12px;right:12px;background:rgba(15,23,42,0.4);border:1px solid rgba(148,163,184,0.35);color:var(--code-text);padding:6px 12px;border-radius:6px;font:600 12px 'Inter',sans-serif;cursor:pointer;transition:background .2s ease,border .2s ease}
		.code-block .copy:hover{background:rgba(15,23,42,0.55)}
		.code-keyword{color:#8aa9ff}
		.code-string{color:#f0abfc}
		.code-comment{color:#6ee7b7}
		.code-func{color:#facc15}

		.endpoint{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:16px;margin-top:12px;display:flex;align-items:center;gap:12px;box-shadow:0 12px 34px -24px rgba(15,23,42,0.18)}
		.method{font:700 12px 'Inter',sans-serif;padding:4px 10px;border-radius:6px;text-transform:uppercase;letter-spacing:.5px}
		.method.get{background:rgba(16,185,129,0.15);color:#047857}
		.method.post{background:rgba(59,130,246,0.18);color:#1d4ed8}
		.path{font:600 14px 'JetBrains Mono',monospace;color:var(--text)}

		.inline-code{background:var(--inline-code-bg);color:var(--inline-code-text);padding:4px 8px;border-radius:6px;font-family:'JetBrains Mono',monospace;font-size:13px}

		.features-list{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:16px}
		.feature-item{display:flex;gap:12px;align-items:start;padding:14px;background:var(--surface-soft);border-radius:10px;border:1px solid var(--border)}
		.feature-item .ico{width:24px;height:24px;flex-shrink:0;display:flex;align-items:center;justify-content:center;color:var(--accent);font-weight:700}
		.feature-item .txt{font-size:14px;line-height:1.5;color:var(--text-light)}

		html.dark-theme{
			--bg:#0b0b0f;
			--surface:#16161a;
			--surface-soft:#1d1f25;
			--border:#2a2d33;
			--text:#e5e7eb;
			--text-light:#9aa0a6;
			--muted:#a1a8b6;
			--accent:#E50914;
			--accent-hover:#ff3b45;
			--shadow:0 30px 68px -30px rgba(0,0,0,0.72);
			--hero-start:#3730a3;
			--hero-end:#7c3aed;
			--code-bg:#0b1220;
			--code-text:#e2e8f0;
			--code-border:rgba(59,130,246,0.25);
			--inline-code-bg:#111827;
			--inline-code-text:#e5e7eb;
		}
		html.dark-theme .btn{border-color:rgba(229,9,20,0.35);background:var(--surface);color:var(--text)}
		html.dark-theme .btn.ghost{background:rgba(124,58,237,0.12);border-color:rgba(124,58,237,0.22);color:#fff}
		html.dark-theme .btn.ghost:hover{background:rgba(124,58,237,0.2)}
		html.dark-theme .code-block .copy{background:rgba(15,23,42,0.65);border-color:rgba(148,163,184,0.4)}
		html.dark-theme .method.get{background:rgba(34,197,94,0.18);color:#6ee7b7}
		html.dark-theme .method.post{background:rgba(59,130,246,0.22);color:#93c5fd}
		html.dark-theme .feature-item{border-color:rgba(59,68,86,0.6)}

		@media (max-width:768px){.grid{grid-template-columns:1fr}.features-list{grid-template-columns:1fr}.hero h1{font-size:36px}.hero{padding:40px 24px}}
	</style>
</head>
<body>
	<?php include __DIR__ . '/../layouts/header.php'; ?>

	<div class="page">
		<div class="hero">
			<h1>Developer API</h1>
			<p>Build powerful payment integrations with our RESTful API, webhooks, and SDKs.</p>
			<div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
				<a href="#docs" class="btn ghost">View Docs</a>
				<a href="../register.php" class="btn ghost">Get API Key</a>
			</div>
		</div>

		<div class="topbar">
			<h1>Quick Start</h1>
		</div>

		<div class="grid">
			<div class="card">
				<h3>🔑 Authentication</h3>
				<p>Secure your API requests with Bearer tokens. Generate keys from your dashboard and include them in the Authorization header.</p>
			</div>
			<div class="card">
				<h3>📡 RESTful API</h3>
				<p>Standard HTTP methods (GET, POST, PUT, DELETE) with JSON payloads. All endpoints return structured responses with status codes.</p>
			</div>
			<div class="card">
				<h3>🔔 Webhooks</h3>
				<p>Real-time notifications for payment events. Configure webhook URLs and receive signed POST requests for all transaction updates.</p>
			</div>
			<div class="card">
				<h3>💻 SDKs Available</h3>
				<p>Official libraries for PHP, Node.js, Python, and Ruby. Install via composer, npm, pip, or gem with full TypeScript support.</p>
			</div>
			<div class="card">
				<h3>🧪 Sandbox Mode</h3>
				<p>Test your integration risk-free with our sandbox environment. Use test API keys and simulate all payment scenarios.</p>
			</div>
			<div class="card">
				<h3>📊 Rate Limits</h3>
				<p>Standard: 100 req/min. Business: 500 req/min. Enterprise: Custom. Rate limit headers included in all responses.</p>
			</div>
		</div>

		<div class="panel" style="margin-top:32px">
			<div class="inner">
				<h2 style="margin:0 0 16px;font-size:20px">API Endpoints</h2>
				<p style="margin:0 0 16px;color:var(--text-light)">Base URL: <code class="inline-code">https://api.utipay.com/v1</code></p>
				
				<div class="endpoint">
					<span class="method post">POST</span>
					<span class="path">/payments/create</span>
					<span style="margin-left:auto;color:var(--text-light);font-size:13px">Create payment</span>
				</div>
				<div class="endpoint">
					<span class="method get">GET</span>
					<span class="path">/payments/{id}</span>
					<span style="margin-left:auto;color:var(--text-light);font-size:13px">Retrieve payment</span>
				</div>
				<div class="endpoint">
					<span class="method get">GET</span>
					<span class="path">/payments</span>
					<span style="margin-left:auto;color:var(--text-light);font-size:13px">List all payments</span>
				</div>
				<div class="endpoint">
					<span class="method post">POST</span>
					<span class="path">/transfers/create</span>
					<span style="margin-left:auto;color:var(--text-light);font-size:13px">Create transfer</span>
				</div>
				<div class="endpoint">
					<span class="method get">GET</span>
					<span class="path">/balance</span>
					<span style="margin-left:auto;color:var(--text-light);font-size:13px">Get account balance</span>
				</div>
			</div>
		</div>

		<div class="panel" style="margin-top:24px">
			<div class="inner">
				<h2 style="margin:0 0 16px;font-size:20px">Code Examples</h2>
				
				<div class="code-tabs">
					<button class="tab active" onclick="showTab('php')">PHP</button>
					<button class="tab" onclick="showTab('node')">Node.js</button>
					<button class="tab" onclick="showTab('python')">Python</button>
					<button class="tab" onclick="showTab('curl')">cURL</button>
				</div>

				<div id="tab-php" class="code-block">
					<button class="copy" onclick="copyCode('php')">Copy</button>
<pre style="margin:0">&lt;?php
<span class="code-keyword">require</span> <span class="code-string">'vendor/autoload.php'</span>;

<span class="code-keyword">use</span> UtiPay\Client;

<span class="code-comment">// Initialize client with API key</span>
<span class="code-keyword">$client</span> = <span class="code-keyword">new</span> <span class="code-func">Client</span>(<span class="code-string">'your_api_key_here'</span>);

<span class="code-comment">// Create a payment</span>
<span class="code-keyword">$payment</span> = <span class="code-keyword">$client</span>-><span class="code-func">payments</span>()-><span class="code-func">create</span>([
    <span class="code-string">'amount'</span> => 500.00,
    <span class="code-string">'currency'</span> => <span class="code-string">'GHS'</span>,
    <span class="code-string">'method'</span> => <span class="code-string">'momo'</span>,
    <span class="code-string">'description'</span> => <span class="code-string">'ECG Bill Payment'</span>,
    <span class="code-string">'customer'</span> => [
        <span class="code-string">'email'</span> => <span class="code-string">'customer@example.com'</span>,
        <span class="code-string">'phone'</span> => <span class="code-string">'+233501234567'</span>
    ]
]);

<span class="code-func">echo</span> <span class="code-string">"Payment ID: "</span> . <span class="code-keyword">$payment</span>-><span class="code-func">id</span>;
?&gt;</pre>
				</div>

				<div id="tab-node" class="code-block" style="display:none">
					<button class="copy" onclick="copyCode('node')">Copy</button>
<pre style="margin:0"><span class="code-keyword">const</span> UtiPay = <span class="code-func">require</span>(<span class="code-string">'utipay'</span>);

<span class="code-comment">// Initialize client with API key</span>
<span class="code-keyword">const</span> client = <span class="code-keyword">new</span> <span class="code-func">UtiPay</span>(<span class="code-string">'your_api_key_here'</span>);

<span class="code-comment">// Create a payment</span>
<span class="code-keyword">const</span> payment = <span class="code-keyword">await</span> client.payments.<span class="code-func">create</span>({
  amount: 500.00,
  currency: <span class="code-string">'GHS'</span>,
  method: <span class="code-string">'momo'</span>,
  description: <span class="code-string">'ECG Bill Payment'</span>,
  customer: {
    email: <span class="code-string">'customer@example.com'</span>,
    phone: <span class="code-string">'+233501234567'</span>
  }
});

console.<span class="code-func">log</span>(<span class="code-string">'Payment ID:'</span>, payment.id);</pre>
				</div>

				<div id="tab-python" class="code-block" style="display:none">
					<button class="copy" onclick="copyCode('python')">Copy</button>
<pre style="margin:0"><span class="code-keyword">import</span> utipay

<span class="code-comment"># Initialize client with API key</span>
client = utipay.<span class="code-func">Client</span>(<span class="code-string">'your_api_key_here'</span>)

<span class="code-comment"># Create a payment</span>
payment = client.payments.<span class="code-func">create</span>(
    amount=500.00,
    currency=<span class="code-string">'GHS'</span>,
    method=<span class="code-string">'momo'</span>,
    description=<span class="code-string">'ECG Bill Payment'</span>,
    customer={
        <span class="code-string">'email'</span>: <span class="code-string">'customer@example.com'</span>,
        <span class="code-string">'phone'</span>: <span class="code-string">'+233501234567'</span>
    }
)

<span class="code-func">print</span>(<span class="code-string">f'Payment ID: {payment.id}'</span>)</pre>
				</div>

				<div id="tab-curl" class="code-block" style="display:none">
					<button class="copy" onclick="copyCode('curl')">Copy</button>
<pre style="margin:0">curl -X POST https://api.utipay.com/v1/payments/create \
  -H <span class="code-string">"Authorization: Bearer your_api_key_here"</span> \
  -H <span class="code-string">"Content-Type: application/json"</span> \
  -d '{
    "amount": 500.00,
    "currency": "GHS",
    "method": "momo",
    "description": "ECG Bill Payment",
    "customer": {
      "email": "customer@example.com",
      "phone": "+233501234567"
    }
  }'</pre>
				</div>
			</div>
		</div>

		<div class="panel" style="margin-top:24px">
			<div class="inner">
				<h2 style="margin:0 0 16px;font-size:20px">Key Features</h2>
				<div class="features-list">
					<div class="feature-item">
						<div class="ico">✓</div>
						<div class="txt"><strong>Idempotency</strong> — Safely retry requests with unique keys to prevent duplicate charges</div>
					</div>
					<div class="feature-item">
						<div class="ico">✓</div>
						<div class="txt"><strong>Pagination</strong> — List endpoints support cursor-based pagination for efficient data retrieval</div>
					</div>
					<div class="feature-item">
						<div class="ico">✓</div>
						<div class="txt"><strong>Versioning</strong> — API versions pinned per account; upgrade at your own pace</div>
					</div>
					<div class="feature-item">
						<div class="ico">✓</div>
						<div class="txt"><strong>Error Codes</strong> — Detailed error responses with codes, messages, and suggested actions</div>
					</div>
					<div class="feature-item">
						<div class="ico">✓</div>
						<div class="txt"><strong>Metadata</strong> — Attach custom key-value pairs to any payment or transfer</div>
					</div>
					<div class="feature-item">
						<div class="ico">✓</div>
						<div class="txt"><strong>Test Mode</strong> — Separate keys for sandbox testing without affecting live data</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<?php include __DIR__ . '/../layouts/footer.php'; ?>

	<script>
		function showTab(lang) {
			document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
			document.querySelectorAll('.code-block').forEach(b => b.style.display = 'none');
			event.target.classList.add('active');
			document.getElementById('tab-' + lang).style.display = 'block';
		}

		function copyCode(lang) {
			const block = document.getElementById('tab-' + lang);
			const code = block.querySelector('pre').textContent;
			navigator.clipboard.writeText(code).then(() => {
				const btn = block.querySelector('.copy');
				const orig = btn.textContent;
				btn.textContent = 'Copied!';
				setTimeout(() => btn.textContent = orig, 2000);
			});
		}
	</script>
</body>
</html>
