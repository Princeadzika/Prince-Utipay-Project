/* UtiPay Views API Integration Layer
   Provides unified functions for interacting with backend endpoints from view pages.
*/
(function(global){
  const API = {};
  // Helper to bust caches on GETs
  const noCache = (url) => url + (url.includes('?') ? '&' : '?') + '_=' + Date.now();
  // Compute API root robustly regardless of page depth
  function computeBasePath(){
    try {
      if (global.UTI_BASE_PATH) return String(global.UTI_BASE_PATH).replace(/\/$/, '');
      const path = (global.location && global.location.pathname || '').replace(/\\/g,'/');
      const idx = path.lastIndexOf('/views/');
      if (idx !== -1) {
        return path.substring(0, idx); // project base path e.g. /Prince Utipay Project
      }
      // Fallback: use current directory
      return '.';
    } catch(_) { return '.'; }
  }
  const BASE = computeBasePath();
  const ROOT = BASE + '/src/api/';
  const LOGO_BASE = BASE + '/Logo/';
  const BASE_AUTH = ROOT + 'auth.php';
  const BASE_TX   = ROOT + 'transactions.php';
  const BASE_PAY  = ROOT + 'process_payment.php';
  const BASE_TRF  = ROOT + 'process_transfer.php';
  const BASE_DEP  = ROOT + 'process_deposit.php';
  const BASE_SRC  = ROOT + 'linked_sources.php';
  const BASE_SCH  = ROOT + 'scheduled_bills.php';

  function jsonHeaders(){ return { 'Content-Type':'application/json' }; }

  async function handleResponse(res){
    let data = null;
    try { data = await res.json(); } catch(e){ data = { message:'Invalid server response' }; }
    if(!res.ok){
      const msg = (data && (data.message || (data.errors && Object.values(data.errors).filter(Boolean).join('\n')))) || 'Request failed';
      throw new Error(msg);
    }
    return data;
  }

  // Auth
  API.login = async (email, password) => {
    const res = await fetch(BASE_AUTH + '?action=login', {
      method: 'POST',
      headers: jsonHeaders(),
      credentials: 'include',
      body: JSON.stringify({ email, password })
    });
    return handleResponse(res);
  };

  API.register = async (email, password, full_name) => {
    const res = await fetch(BASE_AUTH + '?action=register', {
      method: 'POST',
      headers: jsonHeaders(),
      credentials: 'include',
      body: JSON.stringify({ email, password, full_name })
    });
    return handleResponse(res);
  };

  API.logout = async () => {
    try {
      await fetch(BASE_AUTH + '?action=logout', { credentials: 'include' });
    } catch (e) {}
  };

  API.checkAuth = async () => {
    const res = await fetch(noCache(BASE_AUTH + '?action=check'), { credentials: 'include', cache: 'no-store' });
    return handleResponse(res);
  };

  API.getCsrf = async () => {
    const res = await fetch(noCache(BASE_AUTH + '?action=csrf'), { credentials: 'include', cache: 'no-store' });
    return handleResponse(res);
  };

  // Transactions
  API.fetchTransactions = async (page = 1, perPage = 20, filters = {}) => {
    const params = new URLSearchParams({ action: 'list', page, per_page: perPage });
    Object.entries(filters).forEach(([k, v]) => { if (v) params.append(k, v); });
    const res = await fetch(noCache(BASE_TX + '?' + params.toString()), { credentials: 'include', cache: 'no-store' });
    return handleResponse(res);
  };

  API.fetchTransactionStats = async () => {
    const res = await fetch(noCache(BASE_TX + '?action=stats'), { credentials: 'include', cache: 'no-store' });
    return handleResponse(res);
  };

  API.fetchTransactionDetails = async (id) => {
    const res = await fetch(noCache(BASE_TX + '?action=details&id=' + encodeURIComponent(id)), { credentials: 'include', cache: 'no-store' });
    return handleResponse(res);
  };

  // Payment (utilities)
  API.payUtilities = async ({ utilities = [], currency = 'USD', payment_method = 'wallet', amount = null, source_id = undefined }) => {
    const csrf = await API.getCsrf().catch(() => ({ data: { csrf_token: null } }));
    const token = csrf.data && csrf.data.csrf_token || undefined;
    const body = { utilities, currency, payment_method };
    if (amount != null) body.amount = amount;
    if (source_id != null) body.source_id = source_id;
    if (token) body.csrf_token = token;
    const res = await fetch(BASE_PAY, { method: 'POST', headers: jsonHeaders(), credentials: 'include', body: JSON.stringify(body) });
    return handleResponse(res);
  };

  // Transfers
  API.makeTransfer = async (payload) => {
    const csrf = await API.getCsrf().catch(() => ({ data: { csrf_token: null } }));
    const token = csrf.data && csrf.data.csrf_token || undefined;
    if (token) payload.csrf_token = token;
    const res = await fetch(BASE_TRF, { method: 'POST', headers: jsonHeaders(), credentials: 'include', body: JSON.stringify(payload) });
    return handleResponse(res);
  };

  // Deposits
  API.makeDeposit = async (payload) => {
    const csrf = await API.getCsrf().catch(() => ({ data: { csrf_token: null } }));
    const token = csrf.data && csrf.data.csrf_token || undefined;
    if (token) payload.csrf_token = token;
    const res = await fetch(BASE_DEP, { method: 'POST', headers: jsonHeaders(), credentials: 'include', body: JSON.stringify(payload) });
    return handleResponse(res);
  };

  // Linked Sources
  API.listSources = async (type = null) => {
    const params = type ? ('?type=' + encodeURIComponent(type)) : '';
    const res = await fetch(noCache(BASE_SRC + params), { credentials: 'include', cache: 'no-store' });
    return handleResponse(res);
  };

  API.addSource = async (source) => {
    const csrf = await API.getCsrf().catch(() => ({ data: { csrf_token: null } }));
    const token = csrf.data && csrf.data.csrf_token || undefined;
    if (token) source.csrf_token = token;
    const res = await fetch(BASE_SRC, { method: 'POST', headers: jsonHeaders(), credentials: 'include', body: JSON.stringify(source) });
    return handleResponse(res);
  };

  API.updateSource = async (source) => {
    const res = await fetch(BASE_SRC, { method: 'PUT', headers: jsonHeaders(), credentials: 'include', body: JSON.stringify(source) });
    return handleResponse(res);
  };

  API.deleteSource = async (id) => {
    const res = await fetch(BASE_SRC, { method: 'DELETE', headers: jsonHeaders(), credentials: 'include', body: JSON.stringify({ id }) });
    return handleResponse(res);
  };

  // Scheduled Bills
  API.listScheduledBills = async (filters = {}) => {
    const params = new URLSearchParams();
    Object.entries(filters).forEach(([key, value]) => {
      if (value !== undefined && value !== null && value !== '') {
        params.append(key, value);
      }
    });
    const query = params.toString() ? ('?' + params.toString()) : '';
    const res = await fetch(noCache(BASE_SCH + query), { credentials: 'include', cache: 'no-store' });
    return handleResponse(res);
  };

  API.scheduleBill = async (payload) => {
    const csrf = await API.getCsrf().catch(() => ({ data: { csrf_token: null } }));
    const token = csrf.data && csrf.data.csrf_token || undefined;
    const body = { ...(payload || {}) };
    if (token) body.csrf_token = token;
    const res = await fetch(BASE_SCH, { method: 'POST', headers: jsonHeaders(), credentials: 'include', body: JSON.stringify(body) });
    return handleResponse(res);
  };

  API.updateScheduledBill = async (payload) => {
    if (!payload || !payload.id) {
      throw new Error('Schedule ID is required');
    }
    const csrf = await API.getCsrf().catch(() => ({ data: { csrf_token: null } }));
    const token = csrf.data && csrf.data.csrf_token || undefined;
    const body = { ...(payload || {}) };
    if (token) body.csrf_token = token;
    const res = await fetch(BASE_SCH, { method: 'PUT', headers: jsonHeaders(), credentials: 'include', body: JSON.stringify(body) });
    return handleResponse(res);
  };

  API.cancelScheduledBill = async (id) => {
    const csrf = await API.getCsrf().catch(() => ({ data: { csrf_token: null } }));
    const token = csrf.data && csrf.data.csrf_token || undefined;
    const body = { id };
    if (token) body.csrf_token = token;
    const res = await fetch(BASE_SCH, { method: 'DELETE', headers: jsonHeaders(), credentials: 'include', body: JSON.stringify(body) });
    return handleResponse(res);
  };

  // Utility helpers
  API.formatCurrency = (amt, cur='USD') => {
    const symbols = { USD:'$', GHS:'GH₵', EUR:'€', GBP:'£', NGN:'₦', KES:'KSh', ZAR:'R' };
    return (symbols[cur]||'') + ' ' + Number(amt).toFixed(2);
  };

  // Card brand utilities (shared across views)
  API.detectCardBrand = (input) => {
    try {
      let brand = '';
      if (!input) return '';
      if (typeof input === 'string') {
        brand = input;
      } else if (typeof input === 'object') {
        brand = input.card_brand || input.brand || '';
        if (!brand) {
          const num = String(input.card_number || input.number || '').replace(/\D/g,'');
          if (/^4\d{0,}/.test(num)) return 'visa';
          const two = parseInt(num.slice(0,2),10);
          const four = parseInt(num.slice(0,4),10);
          if ((two>=51 && two<=55) || (four>=2221 && four<=2720)) return 'mastercard';
          if (/^5060|^5061|^6500|^6501|^6502/.test(num)) return 'verve';
          return '';
        }
      }
      brand = String(brand).toLowerCase();
      if (brand.includes('master')) return 'mastercard';
      if (brand.includes('visa')) return 'visa';
      if (brand.includes('verve')) return 'verve';
      return brand;
    } catch(_) { return ''; }
  };

  API.cardBrandLabel = (brand) => {
    const b = String(brand||'').toLowerCase();
    if (b==='visa') return 'Visa';
    if (b==='mastercard' || b==='master card' || b==='master') return 'Mastercard';
    if (b==='verve') return 'Verve';
    return (brand ? String(brand).toUpperCase() : 'CARD');
  };

  API.cardBrandLogo = (brand) => {
    const b = String(brand||'').toLowerCase();
    if (b==='visa') return LOGO_BASE + 'Visa Inc/Visa Inc._id1I_K05EN_5.png';
    if (b==='mastercard' || b==='master card' || b==='master') return LOGO_BASE + 'Mastercard/Mastercard_Symbol_1.png';
    // No Verve asset in repo; return empty so caller can fallback
    return '';
  };

  // Expose
  global.UtiPayAPI = API;
})(window);
