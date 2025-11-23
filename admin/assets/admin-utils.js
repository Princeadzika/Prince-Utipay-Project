// Admin Utilities for UtiPay
(function(){
  const CURRENCY_SYMBOLS = { GHS:'GH₵', USD:'$', EUR:'€', GBP:'£' };
  const noCache = (url) => url + (url.includes('?') ? '&' : '?') + '_=' + Date.now();

  function loadAllUsers() {
    try { return JSON.parse(localStorage.getItem('utipay_users') || '{}'); } catch(e){ return {}; }
  }

  async function aggregateTransactions() {
    try {
      const res = await fetch(noCache('../src/api/admin/transactions.php?action=list&page=1&per_page=1000'), { credentials: 'include', cache: 'no-store' });
      if(!res.ok) {
        console.error('Admin API error:', res.status, res.statusText);
        return [];
      }
      const json = await res.json();
      if(!json.success) {
        console.error('Admin API returned unsuccessful response:', json);
        return [];
      }
      const items = json.data?.items || json.data || [];
      return items.map(t => {
        const type = (t.transaction_type || '').toLowerCase();
        const rawAmount = parseFloat(t.total_amount || t.amount || 0) || 0;
        const signed = (type === 'payment' || type === 'transfer') ? -Math.abs(rawAmount) : Math.abs(rawAmount);
        const backendStatus = (t.status || '').toLowerCase();
        let status;
        if (backendStatus === 'completed') {
          status = (type === 'transfer') ? 'sent' : 'paid';
        } else if (backendStatus === 'failed') {
          status = 'failed';
        } else {
          status = 'pending';
        }
        return {
          id: t.reference_id || t.id,
          date: t.created_at || t.date,
          userEmail: t.email || t.user_email || '',
          username: t.full_name || t.user_name || t.email || '',
          title: t.description || t.category || t.transaction_type,
          method: t.payment_method || '',
          type,
          status,
          amount: signed,
          currency: t.currency || 'GHS'
        };
      });
    } catch(e){
      console.error('aggregateTransactions error:', e);
      return [];
    }
  }

  async function fetchSchedules(filters={}) {
    try {
      const params = new URLSearchParams();
      Object.entries(filters).forEach(([k,v])=>{ if(v!==undefined && v!==null && v!=='') params.append(k,v); });
      const res = await fetch(noCache('../src/api/admin/scheduled_bills.php?action=list&'+params.toString()), { credentials: 'include', cache: 'no-store' });
      if(!res.ok){ console.error('Admin schedules API error:', res.status, res.statusText); return { items:[], total:0 }; }
      const json = await res.json();
      if(!json.success){ console.error('Admin schedules API unsuccessful:', json); return { items:[], total:0 }; }
      const items = json.data?.items || json.data || [];
      return { items, total: (json.pagination && json.pagination.total) || items.length };
    } catch(e){
      console.error('fetchSchedules error:', e); return { items:[], total:0 };
    }
  }

  async function cancelSchedule(id){
    try{
      const res = await fetch('../src/api/admin/scheduled_bills.php', {
        method: 'POST', credentials: 'include', headers: { 'Content-Type':'application/json' },
        body: JSON.stringify({ id, op: 'cancel' })
      });
      const json = await res.json();
      return res.ok && json.success;
    }catch(e){ console.error('cancelSchedule error:', e); return false; }
  }

  async function updateScheduleStatus(id, status){
    try{
      const res = await fetch('../src/api/admin/scheduled_bills.php', {
        method: 'POST', credentials: 'include', headers: { 'Content-Type':'application/json' },
        body: JSON.stringify({ id, status })
      });
      const json = await res.json();
      return res.ok && json.success;
    }catch(e){ console.error('updateScheduleStatus error:', e); return false; }
  }

  function formatCurrency(amount, currency='GHS') {
    const sym = CURRENCY_SYMBOLS[currency] || '';
    return sym + ' ' + (Number(amount)||0).toFixed(2);
  }

  function exportCSV(rows, filename='transactions.csv') {
    if(!rows.length) { alert('No rows to export'); return; }
    const header = Object.keys(rows[0]);
    const escape = v => '"'+String(v).replace(/"/g,'""')+'"';
    const csv = [header.map(escape).join(',')]
      .concat(rows.map(r => header.map(k => escape(r[k] ?? '')).join(',')))
      .join('\n');
    const blob = new Blob([csv], {type:'text/csv;charset=utf-8;'});
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url; a.download = filename; a.click();
    URL.revokeObjectURL(url);
  }

  async function updateTransaction(id, newStatus) {
    try{
      const res = await fetch('../src/api/admin/transactions.php?action=update_status', {
        method: 'POST',
        credentials: 'include',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id, status: newStatus })
      });
      const json = await res.json();
      if(!res.ok || !json.success){
        console.error('Failed to update status', json);
        return false;
      }
      return true;
    }catch(e){
      console.error('updateTransaction error:', e);
      return false;
    }
  }

  // Fetch a user's balance (admin-scoped)
  async function fetchUserBalance(userId){
    try{
      const res = await fetch(noCache('../src/api/admin/balance.php?user_id='+encodeURIComponent(userId)), { credentials:'include', cache: 'no-store' });
      const json = await res.json();
      if(!res.ok || !json.success){
        return { currency:'GHS', available:0, pending:0, total:0, linked_count:0 };
      }
      return json.data || { currency:'GHS', available:0, pending:0, total:0, linked_count:0 };
    }catch(e){
      console.error('fetchUserBalance error:', e);
      return { currency:'GHS', available:0, pending:0, total:0, linked_count:0 };
    }
  }

  window.AdminUtils = {
    loadAllUsers,
    aggregateTransactions,
    fetchSchedules,
    cancelSchedule,
    updateScheduleStatus,
    formatCurrency,
    exportCSV,
    updateTransaction,
    fetchUserBalance
  };
})();
