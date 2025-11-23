<footer style="margin-top:60px;padding:40px 20px;background:#ffffff;border-top:1px solid #e5e7eb;color:#6b7280;font-size:13px;">
	<div class="ft-wrap" style="max-width:1100px;margin:0 auto;display:flex;flex-wrap:wrap;gap:30px;align-items:flex-start;">
		<div style="flex:1 1 240px;min-width:200px;">
			<h3 style="margin:0 0 12px;font-size:16px;color:#1f2937;letter-spacing:.5px;">UtiPay</h3>
			<p style="margin:0 0 14px;line-height:1.5;color:#6b7280;">Fast, secure and modern payments experience. Send, receive and manage your transactions with a Netflix-inspired UI.</p>
			<p style="margin:0;font-size:12px;color:#9ca3af;">&copy; <?= date('Y'); ?> UtiPay. All rights reserved.</p>
		</div>
		<div style="flex:1 1 160px;min-width:140px;">
			<h4 style="margin:0 0 10px;font-size:14px;color:#1f2937;">Links</h4>
			<ul style="list-style:none;margin:0;padding:0;line-height:1.8;">
				<li><a href="home.php" style="color:#6b7280;">Home</a></li>
				<li><a href="services.php" style="color:#6b7280;">Services</a></li>
				<li><a href="about.php" style="color:#6b7280;">About</a></li>
				<li><a href="contact.php" style="color:#6b7280;">Contact</a></li>
				<li><a href="payment_form.php" style="color:#6b7280;">Payments</a></li>
			</ul>
		</div>
		<div style="flex:1 1 220px;min-width:180px;">
			<h4 style="margin:0 0 10px;font-size:14px;color:#1f2937;">Status</h4>
			<p id="footerSession" style="margin:0 0 6px;color:#6b7280;">Checking session...</p>
			<p style="margin:0;font-size:12px;color:#9ca3af;">Design theme: <span style="color:#E50914;font-weight:600;">Netflix Red</span></p>
		</div>
		<div style="flex:1 1 200px;min-width:160px;">
			<h4 style="margin:0 0 10px;font-size:14px;color:#1f2937;">Newsletter</h4>
			<form onsubmit="return false" id="nlForm">
				<input type="email" id="nlEmail" placeholder="Email" required style="width:100%;padding:10px 12px;border-radius:8px;border:1px solid #e5e7eb;background:#fff;color:#1f2937;font-size:13px;margin-bottom:8px;">
				<button type="submit" style="width:100%;background:#E50914;color:#fff;border:none;padding:10px 12px;border-radius:8px;font-weight:600;cursor:pointer;">Subscribe</button>
				<div id="nlStatus" style="margin-top:6px;font-size:12px;color:#6b7280;"></div>
			</form>
		</div>
	</div>
	<style>
		/* Responsive compaction for app views footer */
		@media (max-width: 1024px){
			#appFooter{ padding:32px 18px !important; margin-top:48px !important; }
			#appFooter .ft-wrap{ gap:20px !important; }
			#appFooter .ft-wrap > div{ flex:1 1 200px !important; min-width:160px !important; }
		}
		@media (max-width: 780px){
			#appFooter{ padding:28px 16px !important; margin-top:40px !important; }
			#appFooter .ft-wrap{ gap:16px !important; }
			#appFooter .ft-wrap > div{ flex:1 1 48% !important; min-width:220px !important; }
			#appFooter h3{ font-size:15px !important; }
			#appFooter h4{ font-size:13px !important; }
		}
		@media (max-width: 620px){
			#appFooter .ft-wrap{ gap:14px !important; }
			#appFooter .ft-wrap > div{ flex:1 1 100% !important; min-width:0 !important; }
			/* Hide the Status column on small phones to keep footer short */
			#appFooter .ft-wrap > div:nth-child(3){ display:none !important; }
			/* Tighten newsletter controls */
			#appFooter input[type="email"]{ padding:9px 10px !important; font-size:12px !important; }
			#appFooter button{ padding:9px 10px !important; font-size:12px !important; }
		}
	</style>
	<script>
		(function(){
			function cu(){ try{return JSON.parse(localStorage.getItem('utipay_currentUser'));}catch(e){return null;} }
			var user = cu();
			var el = document.getElementById('footerSession');
			if(el){ el.textContent = user ? ('Logged in as ' + (user.username||user.email)) : 'Not logged in'; }
			var f = document.getElementById('nlForm');
			if(f){ f.addEventListener('submit', function(){
				var email = document.getElementById('nlEmail').value.trim();
				var st = document.getElementById('nlStatus');
				if(!email || !/@/.test(email)){ st.textContent='Enter a valid email.'; return; }
				st.textContent='Subscribed (demo).';
			}); }
		})();
	</script>
</footer>
