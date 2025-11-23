<?php
session_start();
$pageTitle = 'Settings';
$pageSubtitle = 'Notification & email preferences';
include 'includes/header.php';
?>

<style>
  .settings-wrapper { max-width: 980px; margin: 0 auto; }
  .panel-dark { background:#1a1a1a; border:1px solid #222; border-radius:12px; padding:28px; margin-bottom:32px; color:#eee; box-shadow:0 4px 14px rgba(0,0,0,.35); }
  .panel-dark h2 { margin:0 0 12px; font-size:24px; font-weight:600; color:#E50914; }
  .panel-dark p.desc { margin:0 0 20px; font-size:14px; color:#bbb; line-height:1.5; }
  .grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:20px; margin-top:16px; }
  .prefBox { background:#141414; border:1px solid #2a2a2a; padding:18px 20px; border-radius:10px; }
  .prefBox h3 { margin:0 0 10px; font-size:16px; font-weight:600; }
  .prefBox label { display:flex; align-items:center; gap:10px; font-size:14px; cursor:pointer; }
  .prefBox input[type=checkbox] { width:18px; height:18px; }
  .help { font-size:12px; color:#777; margin-top:6px; line-height:1.5; }
  .field { margin-bottom:18px; }
  .field label { display:block; font-size:13px; font-weight:600; margin-bottom:6px; color:#ddd; }
  .field input[type=email] { width:100%; background:#111; border:1px solid #333; border-radius:8px; padding:12px 14px; font-size:14px; color:#eee; }
  .actions { display:flex; gap:14px; margin-top:24px; }
  .btn-red { background:#E50914; color:#fff; border:none; padding:12px 22px; font-size:14px; font-weight:600; border-radius:8px; cursor:pointer; letter-spacing:.5px; }
  .btn-grey { background:#333; color:#fff; border:none; padding:12px 22px; font-size:14px; font-weight:600; border-radius:8px; cursor:pointer; }
  .btn-red:disabled, .btn-grey:disabled { opacity:.5; cursor:not-allowed; }
  .status { font-size:13px; margin-top:12px; min-height:22px; }
  .panel-light { background:#fff; border:1px solid #e6e6e6; border-radius:12px; padding:24px 28px; }
  .panel-light h3 { margin:0 0 10px; font-size:18px; font-weight:600; }
  .panel-light p { margin:0 0 12px; font-size:14px; color:#444; line-height:1.5; }
  @media (max-width:720px){ .actions { flex-direction:column; } }
</style>

<div class="settings-wrapper">
  <div class="panel-dark">
    <h2>Notification Emails</h2>
    <p class="desc">Configure which transaction events should trigger an email. These settings apply to admin notifications and can be adapted for user-level messaging later.</p>
    <div class="grid">
      <div class="field">
        <label for="fromName">From Name</label>
        <input type="text" id="fromName" placeholder="UtiPay" style="width:100%; background:#111; border:1px solid #333; border-radius:8px; padding:12px 14px; font-size:14px; color:#eee;" />
        <div class="help">Displayed sender name in emails.</div>
      </div>
      <div class="field">
        <label for="fromAddress">From Address</label>
        <input type="email" id="fromAddress" placeholder="no-reply@yourdomain.com" style="width:100%; background:#111; border:1px solid #333; border-radius:8px; padding:12px 14px; font-size:14px; color:#eee;" />
        <div class="help">The sender email address used in notifications.</div>
      </div>
    </div>
    <div class="field">
      <label for="notifEmail">Admin Notification Email</label>
      <input type="email" id="notifEmail" placeholder="admin@example.com" />
      <div class="help">Override the default admin session email (optional). Must be valid to receive alerts.</div>
    </div>
    <div class="grid">
      <div class="prefBox">
        <h3>Success</h3>
        <label><input type="checkbox" id="prefCompleted" /> Completed / Paid / Received</label>
        <div class="help">Sent when a transaction finishes successfully.</div>
      </div>
      <div class="prefBox">
        <h3>Pending</h3>
        <label><input type="checkbox" id="prefPending" /> Pending status updates</label>
        <div class="help">Track slower bank or crypto confirmations.</div>
      </div>
      <div class="prefBox">
        <h3>Failed</h3>
        <label><input type="checkbox" id="prefFailed" /> Failed / Declined / Reversed</label>
        <div class="help">Get alerted immediately for issues needing attention.</div>
      </div>
      <div class="prefBox">
        <h3>SMS Notifications</h3>
        <label><input type="checkbox" id="prefSMS" /> Enable SMS notifications</label>
        <div class="help">Send SMS to user's phone for transaction updates (completed/failed).</div>
      </div>
    </div>
    <div class="actions">
      <button class="btn-red" id="savePrefsBtn">Save Preferences</button>
      <button class="btn-grey" id="testEmailBtn">Send Test Email</button>
    </div>
    <div class="status" id="statusMsg"></div>
  </div>
  <div class="panel-light">
    <h3>About These Settings</h3>
    <p>Currently emails are dispatched using a basic PHP <code>mail()</code> call. For production usage switch to a reliable transactional provider (SMTP or API: SendGrid, Mailgun, SES). We store preferences in <code>localStorage</code> until database integration lands.</p>
    <p>If you do not receive emails, confirm your SMTP configuration or check spam folders. Success notifications are recommended to stay enabled.</p>
  </div>
</div>

<script>
  async function initPrefs(){
    try{
      const res = await fetch('../src/api/admin/settings.php?action=get', { credentials:'include' });
      if(!res.ok) return;
      const json = await res.json();
      if(!json.success) return;
      const s = json.data || {};
      document.getElementById('fromName').value = s.email_from_name || '';
      document.getElementById('fromAddress').value = s.email_from_address || '';
      document.getElementById('notifEmail').value = s.notif_email || '';
      document.getElementById('prefCompleted').checked = !!s.notif_completed;
      document.getElementById('prefPending').checked = !!s.notif_pending;
      document.getElementById('prefFailed').checked = !!s.notif_failed;
      document.getElementById('prefSMS').checked = !!s.sms_notifications_enabled;
    }catch(e){ console.error('load settings failed', e); }
  }
  async function savePrefs(){
    const btn = document.getElementById('savePrefsBtn'); btn.disabled = true;
    const prefs = {
      fromName: document.getElementById('fromName').value.trim(),
      fromAddress: document.getElementById('fromAddress').value.trim(),
      email: document.getElementById('notifEmail').value.trim(),
      onCompleted: document.getElementById('prefCompleted').checked,
      onPending: document.getElementById('prefPending').checked,
      onFailed: document.getElementById('prefFailed').checked,
      smsEnabled: document.getElementById('prefSMS').checked
    };
    try{
      const res = await fetch('../src/api/admin/settings.php?action=save', { method:'POST', credentials:'include', headers:{'Content-Type':'application/json'}, body: JSON.stringify(prefs) });
      const json = await res.json();
      document.getElementById('statusMsg').textContent = json.success? 'Preferences saved.':'Failed to save.';
    }catch(e){
      document.getElementById('statusMsg').textContent = 'Network error.';
    } finally { btn.disabled = false; }
  }
  async function sendTest(){
    const btn = document.getElementById('testEmailBtn'); btn.disabled = true;
    const email = document.getElementById('notifEmail').value.trim();
    if(!email || !/@/.test(email)){ document.getElementById('statusMsg').textContent = 'Enter a valid email first.'; btn.disabled=false; return; }
    const payload = { to: email, subject: '[UtiPay] Admin Test Notification', html: '<div style="font-family:Inter,Arial,sans-serif;padding:12px;">This is an admin test notification from settings.</div>' };
    try{
      const res = await fetch('../src/api/send_email.php', { method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify(payload) });
      const json = await res.json();
      document.getElementById('statusMsg').textContent = (json && (json.ok || json.success)) ? 'Test email dispatched.' : 'Test failed.';
    }catch(e){ document.getElementById('statusMsg').textContent='Network error.'; }
    finally{ btn.disabled=false; }
  }
  document.getElementById('savePrefsBtn').addEventListener('click', savePrefs);
  document.getElementById('testEmailBtn').addEventListener('click', sendTest);
  initPrefs();
</script>

<?php include 'includes/footer.php'; ?>