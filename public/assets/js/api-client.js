/**
 * API Client for UtiPay Frontend
 * Handles all API communication with backend
 */

class UtiPayAPI {
    constructor() {
        this.baseURL = '/src/api';
        this.csrfToken = localStorage.getItem('csrf_token') || null;
    }

    /**
     * Make API request
     */
    async request(endpoint, options = {}) {
        const noCache = (url) => url + (url.includes('?') ? '&' : '?') + '_=' + Date.now();
        let url = `${this.baseURL}/${endpoint}`;
        
        const config = {
            method: options.method || 'GET',
            headers: {
                'Content-Type': 'application/json',
                ...options.headers
            },
            credentials: options.credentials || 'include',
            ...options
        };

        // Bust caches for GETs to ensure freshness
        if ((config.method || 'GET').toUpperCase() === 'GET') {
            url = noCache(url);
            if (!config.cache) config.cache = 'no-store';
        }

        // Add CSRF token to POST requests
        if (config.method !== 'GET' && this.csrfToken) {
            if (config.body && typeof config.body === 'string') {
                const data = JSON.parse(config.body);
                data.csrf_token = this.csrfToken;
                config.body = JSON.stringify(data);
            }
        }

        try {
            const response = await fetch(url, config);
            const data = await response.json();
            
            // Store CSRF token if provided
            if (data.data && data.data.csrf_token) {
                this.csrfToken = data.data.csrf_token;
                localStorage.setItem('csrf_token', this.csrfToken);
            }
            
            return data;
        } catch (error) {
            console.error('API Request Error:', error);
            return {
                success: false,
                message: 'Network error. Please check your connection.'
            };
        }
    }

    /**
     * Authentication Methods
     */
    async login(email, password) {
        return await this.request('auth.php?action=login', {
            method: 'POST',
            body: JSON.stringify({ email, password })
        });
    }

    async register(userData) {
        return await this.request('auth.php?action=register', {
            method: 'POST',
            body: JSON.stringify(userData)
        });
    }

    async logout() {
        const result = await this.request('auth.php?action=logout', {
            method: 'POST'
        });
        localStorage.removeItem('csrf_token');
        return result;
    }

    async checkAuth() {
        return await this.request('auth.php?action=check');
    }

    async getCsrfToken() {
        const result = await this.request('auth.php?action=csrf');
        if (result.success && result.data.csrf_token) {
            this.csrfToken = result.data.csrf_token;
            localStorage.setItem('csrf_token', this.csrfToken);
        }
        return result;
    }

    /**
     * Payment Methods
     */
    async processUtilityPayment(paymentData) {
        return await this.request('process_payment.php', {
            method: 'POST',
            body: JSON.stringify(paymentData)
        });
    }

    /**
     * Transfer Methods
     */
    async processBankTransfer(transferData) {
        return await this.request('process_transfer.php', {
            method: 'POST',
            body: JSON.stringify({ ...transferData, transfer_type: 'bank' })
        });
    }

    async processMobileMoneyTransfer(transferData) {
        return await this.request('process_transfer.php', {
            method: 'POST',
            body: JSON.stringify({ ...transferData, transfer_type: 'momo' })
        });
    }

    async processCryptoTransfer(transferData) {
        return await this.request('process_transfer.php', {
            method: 'POST',
            body: JSON.stringify({ ...transferData, transfer_type: 'crypto' })
        });
    }

    /**
     * Transaction Methods
     */
    async getTransactions(page = 1, perPage = 20, filters = {}) {
        const params = new URLSearchParams({
            action: 'list',
            page,
            per_page: perPage,
            ...filters
        });
        return await this.request(`transactions.php?${params}`);
    }

    async getTransactionDetails(transactionId) {
        return await this.request(`transactions.php?action=details&id=${transactionId}`);
    }

    async getTransactionStats() {
        return await this.request('transactions.php?action=stats');
    }

    /**
     * Payment Sources Methods
     */
    async getPaymentSources(type = null) {
        const params = type ? `?type=${type}` : '';
        return await this.request(`linked_sources.php${params}`);
    }

    async addPaymentSource(sourceData) {
        return await this.request('linked_sources.php', {
            method: 'POST',
            body: JSON.stringify(sourceData)
        });
    }

    async updatePaymentSource(sourceId, updates) {
        return await this.request('linked_sources.php', {
            method: 'PUT',
            body: JSON.stringify({ id: sourceId, ...updates })
        });
    }

    async deletePaymentSource(sourceId) {
        return await this.request('linked_sources.php', {
            method: 'DELETE',
            body: JSON.stringify({ id: sourceId })
        });
    }
}

// Create global API instance
const API = new UtiPayAPI();

/**
 * Example: Utility Payment Form Integration
 */
async function handleUtilityPaymentSubmit(event) {
    event.preventDefault();
    
    const form = event.target;
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalBtnText = submitBtn.textContent;
    
    // Disable button and show loading
    submitBtn.disabled = true;
    submitBtn.textContent = 'Processing...';
    
    // Get selected utilities
    const selectedUtilities = Array.from(form.querySelectorAll('input[name="utilities[]"]:checked'))
        .map(checkbox => checkbox.value);
    
    // Get form data
    const paymentData = {
        utilities: selectedUtilities,
        amount: parseFloat(form.querySelector('#amount').value),
        currency: form.querySelector('#currency').value,
        payment_method: form.querySelector('input[name="payment_method"]:checked')?.value || 'bank'
    };
    
    try {
        const result = await API.processUtilityPayment(paymentData);
        
        if (result.success) {
            // Show success message
            showNotification('success', result.message);
            
            // Reset form
            form.reset();
            
            // Redirect or update UI
            setTimeout(() => {
                window.location.href = '/views/payment_success.php?tx=' + result.data.transaction_id;
            }, 1500);
        } else {
            // Show error message
            if (result.errors) {
                const errorMessages = Object.values(result.errors).join('<br>');
                showNotification('error', errorMessages);
            } else {
                showNotification('error', result.message || 'Payment failed');
            }
        }
    } catch (error) {
        console.error('Payment error:', error);
        showNotification('error', 'An unexpected error occurred');
    } finally {
        // Re-enable button
        submitBtn.disabled = false;
        submitBtn.textContent = originalBtnText;
    }
}

/**
 * Example: Bank Transfer Form Integration
 */
async function handleBankTransferSubmit(event) {
    event.preventDefault();
    
    const form = event.target;
    const submitBtn = form.querySelector('button[type="submit"]');
    
    submitBtn.disabled = true;
    submitBtn.textContent = 'Processing Transfer...';
    
    const transferData = {
        amount: parseFloat(form.querySelector('#amount').value),
        source_currency: form.querySelector('#sourceCurrency').value,
        recipient_currency: form.querySelector('#recipientCurrency').value,
        recipient_name: form.querySelector('#recipientName').value,
        account_number: form.querySelector('#accountNumber').value,
        bank_name: form.querySelector('#bankName').value,
        recipient_country: form.querySelector('#country').value,
        note: form.querySelector('#note')?.value || ''
    };
    
    try {
        const result = await API.processBankTransfer(transferData);
        
        if (result.success) {
            showNotification('success', result.message);
            form.reset();
            setTimeout(() => {
                window.location.href = '/views/transfer_success.php?tx=' + result.data.transaction_id;
            }, 1500);
        } else {
            handleAPIError(result);
        }
    } catch (error) {
        console.error('Transfer error:', error);
        showNotification('error', 'Transfer failed. Please try again.');
    } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Transfer Now';
    }
}

/**
 * Example: Load Payment Sources
 */
async function loadPaymentSources(type = null) {
    const container = document.getElementById('paymentSourcesList');
    if (!container) return;
    
    container.innerHTML = '<div class="loading">Loading payment sources...</div>';
    
    try {
        const result = await API.getPaymentSources(type);
        
        if (result.success && result.data.length > 0) {
            container.innerHTML = result.data.map(source => `
                <div class="payment-source-card" data-id="${source.id}">
                    <div class="source-info">
                        <strong>${source.nickname || source.source_type.toUpperCase()}</strong>
                        <span>${source.account_number || source.momo_phone || source.card_display}</span>
                    </div>
                    <div class="source-actions">
                        <button onclick="selectSource(${source.id})">Select</button>
                        <button onclick="deleteSource(${source.id})">Remove</button>
                    </div>
                </div>
            `).join('');
        } else {
            container.innerHTML = '<div class="empty-state">No payment sources found. Add one to get started.</div>';
        }
    } catch (error) {
        console.error('Load sources error:', error);
        container.innerHTML = '<div class="error">Failed to load payment sources.</div>';
    }
}

/**
 * Utility Functions
 */
function showNotification(type, message) {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <span class="notification-icon">${type === 'success' ? '✓' : '✕'}</span>
            <span class="notification-message">${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        notification.classList.add('fade-out');
        setTimeout(() => notification.remove(), 300);
    }, 5000);
}

function handleAPIError(result) {
    if (result.errors) {
        const errorMessages = Object.entries(result.errors)
            .map(([field, message]) => `<strong>${field}:</strong> ${message}`)
            .join('<br>');
        showNotification('error', errorMessages);
    } else {
        showNotification('error', result.message || 'Operation failed');
    }
}

/**
 * Initialize CSRF token on page load
 */
document.addEventListener('DOMContentLoaded', async () => {
    // Get CSRF token if not already stored
    if (!localStorage.getItem('csrf_token')) {
        await API.getCsrfToken();
    }
    
    // Check authentication status
    const authResult = await API.checkAuth();
    if (!authResult.data?.authenticated) {
        // Redirect to login if on protected page
        const protectedPages = ['/views/Payments/', '/views/Transfers/', '/admin/'];
        if (protectedPages.some(path => window.location.pathname.includes(path))) {
            window.location.href = '/views/login.html';
        }
    }
});
