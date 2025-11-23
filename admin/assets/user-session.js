/**
 * User Session Management Utilities (Admin)
 * Full logic centralized here; Views will load this via a compatibility stub.
 */

// Get current logged-in user
function getCurrentUser() {
  try { return JSON.parse(localStorage.getItem('utipay_currentUser')); } catch (e) { return null; }
}

// Check if user is logged in, redirect to signin if not
function requireAuth(redirectUrl = 'signin.php') {
  const user = getCurrentUser();
  if (!user) { window.location.href = redirectUrl; return false; }
  return true;
}

// Get user data from storage
function getUserData() {
  const currentUser = getCurrentUser();
  if (!currentUser) return null;
  try {
    const users = JSON.parse(localStorage.getItem('utipay_users') || '{}');
    return users[currentUser.email] || null;
  } catch (e) { return null; }
}

// Update user data in storage
function updateUserData(updates) {
  const currentUser = getCurrentUser();
  if (!currentUser) return false;
  try {
    const users = JSON.parse(localStorage.getItem('utipay_users') || '{}');
    if (!users[currentUser.email]) {
      users[currentUser.email] = {
        userId: currentUser.userId,
        username: currentUser.username,
        email: currentUser.email,
        transactions: [],
        linkedAccounts: [],
        balance: 0
      };
    }
    users[currentUser.email] = { ...users[currentUser.email], ...updates };
    localStorage.setItem('utipay_users', JSON.stringify(users));
    return true;
  } catch (e) { console.error('Error updating user data:', e); return false; }
}

// Add transaction to user's history
function addTransaction(transaction) {
  const userData = getUserData(); if (!userData) return false;
  const transactions = userData.transactions || [];
  if (!transaction.id) {
    const txCount = transactions.length + 1;
    transaction.id = 'TX-' + String(10000 + txCount).padStart(5, '0');
  }
  if (!transaction.date) {
    const now = new Date();
    transaction.date = now.toISOString().slice(0, 16).replace('T', ' ');
  }
  transactions.unshift(transaction);
  let newBalance = userData.balance || 0;
  if (transaction.amount < 0) { newBalance += transaction.amount; }
  const ok = updateUserData({ transactions, balance: newBalance });
  try { if (ok) maybeSendTxEmail(transaction, userData); } catch(e){}
  return ok;
}

// Linked accounts
function getLinkedAccounts() { const u = getUserData(); return u ? (u.linkedAccounts || []) : []; }
function addLinkedAccount(account) {
  const userData = getUserData(); if (!userData) return false;
  const linkedAccounts = userData.linkedAccounts || [];
  if (!account.id) { account.id = 'ACC-' + Date.now() + '-' + Math.random().toString(36).substr(2, 9); }
  linkedAccounts.push(account);
  return updateUserData({ linkedAccounts });
}

// Logout
function logoutUser() {
  clearEphemeralState();
  localStorage.removeItem('utipay_currentUser');
  window.location.href = 'signin.php';
}

// Export
window.UserSession = {
  getCurrentUser, requireAuth, getUserData, updateUserData, addTransaction,
  getLinkedAccounts, addLinkedAccount, logoutUser, getNotificationPrefs, saveNotificationPrefs
};

// Isolation helpers
function clearEphemeralState() {
  const preserve = new Set(['utipay_users','utipay_currentUser','utipay_services']);
  const ephemeralPrefixes = ['utipay_tmp_','utipay_draft_','utipay_session_','utipay_cache_','utipay_selected_'];
  const removeList = ['fundingSources_v1','selected_payment_method','selected_transfer_method','last_tx_form'];
  const keys = []; for (let i=0;i<localStorage.length;i++){ keys.push(localStorage.key(i)); }
  keys.forEach(k=>{
    if (preserve.has(k)) return;
    if (removeList.includes(k)) { localStorage.removeItem(k); return; }
    if (ephemeralPrefixes.some(p => k && k.startsWith(p))) { localStorage.removeItem(k); }
  });
}
function onLogin(email, userOverride){
  try{
    const users = JSON.parse(localStorage.getItem('utipay_users') || '{}');
    const user = userOverride || users[email];
    if (!user) return false;
    localStorage.setItem('utipay_currentUser', JSON.stringify({
      userId: user.userId, username: user.username, email: user.email,
      provider: user.provider || undefined, avatar: user.avatar || undefined
    }));
    clearEphemeralState();
    localStorage.setItem('fundingSources_v1', JSON.stringify(user.linkedAccounts || []));
    return true;
  }catch(e){ return false; }
}
window.UserSession.clearEphemeralState = clearEphemeralState;
window.UserSession.onLogin = onLogin;

// Social auth simulation
(function(){
  const PROVIDERS = ['google','facebook','apple'];
  function simulate(provider){
    const base = Date.now().toString(36);
    const profiles = {
      google:   { email:`user_${base}@gmail.com`,   name:'Google User',   avatar:'G' },
      facebook: { email:`fb_${base}@example.com`,   name:'Facebook User', avatar:'F' },
      apple:    { email:`apple_${base}@example.com`,name:'Apple User',    avatar:'A' }
    };
    return new Promise(resolve=> setTimeout(()=> resolve(profiles[provider]), 500));
  }
  function ensureUsers(){ try { return JSON.parse(localStorage.getItem('utipay_users')||'{}'); } catch(e){ return {}; } }
  function saveUsers(obj){ localStorage.setItem('utipay_users', JSON.stringify(obj)); }
  function signIn(provider){
    if(!PROVIDERS.includes(provider)) return Promise.reject(new Error('Unsupported provider'));
    return simulate(provider).then(profile=>{
      const users = ensureUsers();
      if(!users[profile.email]){
        users[profile.email] = {
          userId: 'social_'+provider+'_'+Math.random().toString(36).slice(2,10),
          username: profile.name, email: profile.email, password: null, provider,
          createdAt: new Date().toISOString(), transactions: [], linkedAccounts: [], balance: 0, avatar: profile.avatar
        };
      }
      saveUsers(users);
      if(window.UserSession && typeof window.UserSession.onLogin === 'function'){
        window.UserSession.onLogin(profile.email, users[profile.email]);
      }
      return users[profile.email];
    });
  }
  window.SocialAuth = { signIn };
})();

// Email notifications
function appRoot(){
  try{
    const p = window.location.pathname.replace(/\\/g,'/');
    const lower = p.toLowerCase();
    const markers = ['/admin/','/views/','/public/'];
    for (let i=0;i<markers.length;i++){
      const m = markers[i];
      const idx = lower.indexOf(m);
      if(idx>=0){ return p.substring(0, idx); }
    }
    return p.split('/').slice(0,-1).join('/');
  }catch(e){ return ''; }
}
function getNotificationPrefs(){
  const user = getCurrentUser(); if(!user) return { onCompleted:true, onPending:false, onFailed:true };
  try{
    const all = JSON.parse(localStorage.getItem('utipay_notificationPrefs')||'{}');
    return all[user.email] || { onCompleted:true, onPending:false, onFailed:true };
  }catch(e){ return { onCompleted:true, onPending:false, onFailed:true }; }
}
function saveNotificationPrefs(prefs){
  const user = getCurrentUser(); if(!user) return false;
  try{
    const all = JSON.parse(localStorage.getItem('utipay_notificationPrefs')||'{}');
    all[user.email] = { onCompleted:true, onPending:false, onFailed:true, ...(prefs||{}) };
    localStorage.setItem('utipay_notificationPrefs', JSON.stringify(all));
    return true;
  }catch(e){ return false; }
}
function isValidCompletion(status){ const s = String(status||'').toLowerCase(); return ['completed','paid','received','success','successful'].includes(s); }
function isPending(status){ return String(status||'').toLowerCase()==='pending'; }
function isFailed(status){ const s=String(status||'').toLowerCase(); return ['failed','declined','canceled','cancelled','reversed'].includes(s); }
function maybeSendTxEmail(tx, userData){
  const prefs = getNotificationPrefs();
  if(!(prefs && (prefs.onCompleted||prefs.onPending||prefs.onFailed))) return;
  const status = tx.status || '';
  if(isValidCompletion(status) && !prefs.onCompleted) return;
  if(isPending(status) && !prefs.onPending) return;
  if(isFailed(status) && !prefs.onFailed) return;
  const user = getCurrentUser();
  const to = (prefs.email && /@/.test(prefs.email)) ? prefs.email : (user?.email||'');
  if(!to) return;
  const amount = Number(tx.amount)||0; const sign = amount<0?'-':'+'; const abs = Math.abs(amount).toFixed(2);
  const title = tx.title || (tx.type? tx.type.charAt(0).toUpperCase()+tx.type.slice(1): 'Transaction');
  const subjStatus = isValidCompletion(status) ? 'Completed' : isPending(status)? 'Pending':'Update';
  const subject = `[UtiPay] ${subjStatus}: ${title} ${sign}GH₵ ${abs}`;
  const html = `
    <div style="font-family:Inter,Arial,sans-serif;max-width:520px;margin:auto;padding:16px">
      <h2 style="color:#E50914;margin:0 0 12px">UtiPay Transaction ${subjStatus}</h2>
      <p style="color:#333;margin:0 0 12px">Hi ${userData?.username||'there'},</p>
      <p style="color:#333;margin:0 0 12px">Your transaction has an update:</p>
      <ul style="color:#333;line-height:1.6">
        <li><strong>Title:</strong> ${title}</li>
        <li><strong>Amount:</strong> ${sign}GH₵ ${abs}</li>
        <li><strong>Status:</strong> ${tx.status||'—'}</li>
        <li><strong>Method:</strong> ${tx.method||'UtiPay'}</li>
        <li><strong>Date:</strong> ${tx.date || new Date().toLocaleString()}</li>
        ${tx.id?`<li><strong>Reference:</strong> ${tx.id}</li>`:''}
      </ul>
      <p style="color:#6b6b6b;font-size:12px">You can view details and receipt in your UtiPay dashboard.</p>
    </div>`;
  const payload = { to, subject, html };
  const url = appRoot()+"/src/api/send_email.php";
  try{
    fetch(url, { method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify(payload) })
      .then(r=>r.json()).then(()=>{})
      .catch(()=>{});
  }catch(e){}
}
