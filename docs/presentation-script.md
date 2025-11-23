# Prince Utipay — Presentation Script

Use this script to demo the app in 3–7 minutes. It includes a quick pitch, a standard live demo flow, an admin session, and a prep checklist.

## One‑Minute Pitch
- Welcome: “Prince Utipay is a simple, secure way to deposit funds, transfer money, and pay bills from one dashboard.”
- Value: “Users onboard quickly, choose from multiple payment methods, and get clear receipts and transaction history.”
- Today’s plan: “We’ll sign in, do a quick deposit, make a transfer, pay a utility bill, and view receipts. I’ll also show the admin console.”

## 5–7 Minute Live Demo
- Homepage: “Here’s the homepage with benefits and services.”
  - Path (example public pages): `public/homepage.php`, `public/services.php`, `public/about.php`
- Register + Sign In: “I’ll register a new account, then sign in.”
  - Register: `views/register.php`
  - Sign in: `views/signin.php`
- Dashboard: “The dashboard shows balance, quick actions (Deposit, Transfer, Pay Bills), and recent transactions.”
  - Dashboard: `views/dashboard.php`
- Deposit: “Let’s top up the wallet with a small amount.”
  - Deposit methods: `views/Deposite/methods.php`
  - Method pages: `views/Deposite/bank_deposit.php`, `views/Deposite/card_deposit.php`, `views/Deposite/mobile_deposit.php`, `views/Deposite/cripto_walletD.php`
  - Show success message and updated balance.
- Transfer: “Now I’ll send money.”
  - Transfer methods: `views/Transfers/methods.php`
  - Method pages: `views/Transfers/bank_card.php`, `views/Transfers/transfer_mobile.php`, `views/Transfers/cripto_wallet.php`
  - Enter recipient, amount, note → submit → show success and reference/receipt.
- Pay Bills: “Paying utilities and scheduling is straightforward.”
  - Utilities: `views/Payments/utilities.php`
  - Bill scheduling: `views/Payments/billschdelling.php`
  - Pick a biller, amount/date → confirm → show success toast and transaction entry.
- Transactions & Receipts: “All activity appears here with details and downloadable receipts.”
  - Details: `views/Transactions/details.php`
  - Receipt: `views/Transactions/receipt.php`
- Profile: “Users manage personal details and security.”
  - Profile: `views/profile.php`
- Close: “That’s Utipay: quick onboarding, multiple payment options, clear records.”

## Transfer‑Only Micro Demo (2–3 mins)
- “From Transfers → Methods, I’ll choose Bank Card.”
  - `views/Transfers/methods.php` → `views/Transfers/bank_card.php`
- “Enter recipient/card, amount, and note, then submit.”
- “We get a success state and a receipt, now visible under Transactions.”

## Administration Session (2–3 mins)
Goal: Show how admins monitor activity and manage the system.

- Access: Open admin login and sign in with admin credentials.
  - Login: `admin/login.php`
- Overview Navigation:
  - Users: `admin/users.php` — View users, search/filter, inspect a profile.
  - Transactions: `admin/transactions.php` — Filter by status/date, open a record for details.
  - Scheduled Bills: `admin/scheduled_bills.php` — Review upcoming/recurring bills and statuses.
  - Balance: `admin/balance.php` — Check system-level balances/aggregates.
  - Settings: `admin/settings.php` — Review configurable settings (fees, limits, notifications).
  - Reports: `admin/reports.php` — Summary views for audits and reporting.
- Talk track:
  - “I’m logging into the admin to monitor platform activity.”
  - “Users view supports quick lookups and account oversight.”
  - “Transactions gives real-time visibility; I’ll filter by date and open a record.”
  - “Scheduled Bills shows upcoming payments with statuses.”
  - “Settings centralizes operational configuration.”
  - “Reports support audits and summaries.”
- Close: “That’s the admin console: clear oversight of users, transactions, bill schedules, reports, and settings.”

## Prep Checklist (before presenting)
- Demo data: Create a test user and at least one successful deposit so the dashboard isn’t empty.
- Connectivity: Ensure your local server (e.g., XAMPP/Apache + PHP) is running and DB migrations are applied.
- Paths to use:
  - Register: `views/register.php`
  - Sign in: `views/signin.php`
  - Dashboard: `views/dashboard.php`
  - Deposit: `views/Deposite/methods.php` (Bank/Card/Mobile/Crypto in `views/Deposite/`)
  - Transfer: `views/Transfers/methods.php`
  - Utilities & Scheduling: `views/Payments/utilities.php`, `views/Payments/billschdelling.php`
  - Transactions: `views/Transactions/details.php`, `views/Transactions/receipt.php`
  - Admin: `admin/login.php`, `admin/users.php`, `admin/transactions.php`, `admin/scheduled_bills.php`, `admin/balance.php`, `admin/settings.php`, `admin/reports.php`
- Fallback plan: If live processing is slow, open a pre-completed transaction in Transactions and do a “dry” walk-through.

## Slide Outline (optional)
- Problem → Solution: “Fragmented payments vs. one clean platform.”
- Core Features: “Deposits, transfers, utilities, scheduling, receipts.”
- Live Demo: “5 steps in under 5 minutes.”
- Trust & Security: “Clear records, roles, admin oversight.”
- Call to Action: “Start with a quick deposit and transfer.”

## Appendix: Quick Links (dev)
- API endpoints (examples): `src/api/*.php` (e.g., `process_payment.php`, `process_transfer.php`, `transactions.php`)
- Controllers: `src/controllers/*.php`
- Models: `src/models/*.php`
- Helpers: `src/helpers/*.php`
- DB config & schema: `src/config/database.php`, `src/config/schema.sql`

> Note: Do not demonstrate with real payment details. Use test data only.

---

## Executive Overview (Ghana Focus)
UtiPay is a unified platform for paying utilities and managing everyday payments in Ghana. It consolidates deposits, transfers, and bill payments (ECG, Ghana Water, internet, TV, school fees, property rates, waste) with a clear user dashboard and an admin console for operational oversight.

Key audience outcomes:
- Faster payments: One place to deposit funds, pay, and track receipts.
- Broad coverage: Mobile money (MTN/Vodafone/AirtelTigo), banks (Ecobank, Zenith, etc.), cards (Visa/Mastercard), and crypto wallets.
- Accountability: Receipts, transaction history, admin reporting and audits.

## Technical Architecture (High Level)
- Stack: PHP (views and endpoints), HTML/CSS/JS on the frontend.
- Structure:
  - Public pages: `public/`
  - Views (user flows): `views/`
  - Admin console: `admin/`
  - API endpoints: `src/api/*.php` (payments, transfers, profile, transactions)
  - Controllers: `src/controllers/`
  - Models: `src/models/`
  - Helpers: `src/helpers/` (validation, responses, notifications, fees)
  - DB: `src/config/database.php`, schema in `src/config/schema.sql`
- Typical request flow:
  1) View posts to `src/api/*` →
  2) Controller applies validation/fees →
  3) Model persists/queries database →
  4) Helper sends response/notifications →
  5) View updates UI and receipts.

## Security & Compliance (Talking Points)
- Authentication: Emphasize secure password hashing and session handling.
- Validation: Input validation and server-side checks for all monetary actions.
- CSRF/XSS: Use tokens/escaping for forms and outputs.
- Least privilege: Separate user vs admin capabilities.
- Logging & audit: Transaction logs and admin actions for traceability.
- Data handling: Use HTTPS in production; never store sensitive card data directly; integrate PSPs for tokenized processing.
- Demo hygiene: Use sandbox/test accounts only.

## Demo Environment Setup (Windows/XAMPP)
Prereqs: XAMPP (Apache + MySQL), PHP enabled.

Steps
1) Clone or copy project into `C:\xampp\htdocs\Prince Utipay Project`.
2) Start Apache and MySQL via XAMPP Control Panel.
3) Create database and import schema:
   - Option A (phpMyAdmin): Import `src/config/schema.sql`.
   - Option B (PowerShell):
     ```powershell
     & "C:\xampp\mysql\bin\mysql.exe" -u root -p < "C:\xampp\htdocs\Prince Utipay Project\src\config\schema.sql"
     ```
4) Configure DB in `src/config/database.php` (host, dbname, user, password).
5) Seed a test user or use the register flow: `http://localhost/Prince Utipay Project/views/register.php`.
6) Optional: Create an admin account and login at `http://localhost/Prince Utipay Project/admin/login.php`.

Quick sanity checks
- Visit `public/homepage.php` to confirm routing.
- Do a small test deposit, then verify it appears in `views/Transactions/receipt.php`.

## Future Enhancements (Roadmap)
- Native MoMo integrations: MTN MoMo, Vodafone Cash, AirtelTigo Money with webhooks.
- Bank/PSP integrations: Direct bank transfers, GHIPSS/ACH rails.
- USSD and offline flows for low-connectivity users.
- Notifications: SMS/Email push with retries; configurable reminders for bills.
- Localization: English/Twi support; currency/format settings.
- Observability: Metrics dashboards (success rate, latency), alerting on failures.
- Access control: Roles/permissions granularity; activity logs export.

## Risks & Mitigations (Optional Slide)
- PSP downtime → Queue + retry with exponential backoff; user-facing status.
- Long-running payments → Async callbacks/webhooks with pending states.
- Data integrity → ACID transactions and idempotent endpoints.
- Fraud/abuse → Rate-limiting, velocity checks, anomaly alerts.
