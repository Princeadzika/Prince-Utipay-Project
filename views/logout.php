<?php
// Unified logout: calls backend API to destroy server session, then clears client storage.
session_start();

// Attempt backend logout via API (server-side include optional if Auth helper accessible)
// Simpler approach: unset session vars here; for full consistency a fetch to auth.php?action=logout can be triggered client-side.
$_SESSION = [];
if (ini_get('session.use_cookies')) {
	$params = session_get_cookie_params();
	setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Logging out...</title>
	<style>
		body{font-family:Inter,system-ui,sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;background:#111;color:#eee}
		.box{padding:32px 40px;border:1px solid #222;border-radius:12px;background:#181818;box-shadow:0 8px 28px rgba(0,0,0,.5);max-width:420px;width:100%;text-align:center}
		h1{margin:0 0 12px;font-size:22px;font-weight:600}
		p{margin:4px 0 18px;font-size:14px;color:#aaa}
		.spinner{width:42px;height:42px;border:5px solid #2e2e2e;border-top-color:#e50914;border-radius:50%;animation:spin 1s linear infinite;margin:0 auto 18px}
		@keyframes spin{to{transform:rotate(360deg)}}
		.note{font-size:12px;color:#666;margin-top:12px}
	</style>
</head>
<body>
	<div class="box">
		<div class="spinner"></div>
		<h1>Signing you out</h1>
		<p>Please wait while we end your session securely.</p>
		<div class="note">You'll be redirected shortly.</div>
	</div>
	<script>
	// Call backend logout endpoint to ensure consistency
	fetch('../src/api/auth.php?action=logout', { credentials:'include' }).catch(()=>{});
	// Redirect to signin page after logout
	setTimeout(()=>{ window.location.href = 'signin.php'; }, 900);
	</script>
</body>
</html>
