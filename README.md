# Dar El-Tahalel — Medical Laboratory Management System (دار التحاليل)

<p align="center">
  <img src="public/images/logo.jpg" alt="Dar El-Tahalel Logo" width="110">
</p>

A full-stack **Medical Laboratory Management System** built with **Laravel 12**, **Bootstrap 5**, **Yajra DataTables**, **Spatie Laravel Permission**, and **ApexCharts** — featuring a bilingual (**Arabic RTL / English LTR**) and dual-theme (**Light / Dark**) interface, real-time **Live Pulse** updates, **Database Notifications Center**, **Home Visit Bookings**, **Finance & Supplier Ledger**, and **Inventory Tracking**.

---

## Key Features

### 1. Public Website
- **Home Page (`/`):** Laboratory introduction, active medical services showcase, contact details, and call-to-action for home blood-draw bookings.
- **Services Catalog (`/services`):** Browse active lab tests with Arabic & English names, categories, and EGP pricing.
- **Home Visit Booking (`/home-visit-booking`):** Public booking form allowing patients to select multiple lab tests, schedule a date/time, and submit their address — automatically creating a customer record (matched by phone) and notifying active laboratory owners.
- **Contact Form (`/contact`):** Public inquiry form that saves messages and notifies active owners.
- **About Page (`/about`):** Laboratory profile and location details.

### 2. Role-Based Access Control (Spatie Permission)
Three roles with strict route-level middleware and sidebar/card visibility:
- **`owner`:** Full access to all modules, owner analytics dashboard, staff management, settings, campaigns, contact messages, and reverting completed bookings.
- **`accountant`:** Access to **Suppliers**, **Supplier Purchases**, and **Financial Transactions** (income, expenses, net balance). Blocked (`403`) from bookings, inventory, staff, and owner settings.
- **`staff`:** Access to **Home Visit Bookings**, **Inventory Items**, **Stock Movements**, **Customers** (view/create/edit only — delete is owner-only), and **Lab Services** (view-only). Blocked (`403`) from finance, suppliers, campaigns, and staff management.

### 3. Owner Dashboard Overview (`/dashboard`)
- **6 Live Stat Cards:** Today's Bookings, This Month's Income, This Month's Expenses, Net Profit, Low-Stock Items Count, and Unread Contact Messages.
- **Income vs. Expenses Chart:** Interactive 6-month cash flow bar chart powered by **ApexCharts** (automatically adapts to Light/Dark mode and RTL/LTR).
- **Latest Bookings & Low-Stock Alerts:** Quick-access tables/lists with direct links to details pages.

### 4. Home Visit Bookings (`/dashboard/home-visits`)
- **Yajra DataTables (Server-Side):** Search by customer name, phone, address, or assigned staff; filter by status (`pending`, `confirmed`, `completed`, `cancelled`) and scheduled date.
- **Details Page:** Customer info, address, scheduled time, assigned staff, requested tests with booking-time prices (`home_visit_service` pivot), total price, notes, and quick status/staff assignment forms.
- **Finance Link (Atomic):**
  - Marking a booking `completed` atomically creates **one** `income` transaction (`category = home_visit`, `payment_method = cash`, `amount = sum(pivot prices)`) inside a `DB::transaction`.
  - Duplicate prevention: never creates a second transaction for the same completed booking.
  - Zero-total guard: skips transaction creation and flashes a Toastr warning if total is `0`.
  - Status lock: once `completed`, only the `owner` can change the status again (`staff` receives `403`); reverting from `completed` soft-deletes the auto-created income transaction.

### 5. Staff Management (`/dashboard/users`, Owner Only)
- **Yajra DataTables:** Filter by role (`accountant` / `staff`) and status (`active` / `inactive`), search by name/phone/email.
- **Account Lifecycle:** Create staff, edit profile & role, reset password, toggle active/inactive (inactive users cannot log in), and Soft Delete with Bootstrap confirmation modal.
- **Soft-Deleted Collision Protection:** Rejects emails/phones belonging to soft-deleted accounts with a clear localized validation message instead of auto-restoring.
- **Self-Protection:** Owner cannot delete or deactivate her own account.

### 6. Database Notifications Center & Live Pulse
- **Header Bell & Dropdown:** Unread counter badge (hidden at `0`, displays `9+` above `9`), latest 8 notifications with type icons, relative timestamps, "Mark all as read", and "View all".
- **6 Notification Types:**
  - `NewHomeVisitNotification` (new booking → active owners)
  - `NewContactMessageNotification` (new contact message → active owners)
  - `HomeVisitCompletedNotification` (booking completed → active owners except actor)
  - `HomeVisitAssignedNotification` (staff assigned → active assignee except actor)
  - `LowStockNotification` & `ExpiringSoonNotification` (ready for inventory alerts)
- **Notifications Center (`/dashboard/notifications`):** Filter by `all` / `unread` / `read`, pagination, per-item read/unread/delete, and bulk mark-all-read / delete-read with confirmation modals. Enforced by `DatabaseNotificationPolicy` so users only access their own notifications.
- **Live Pulse (`public/js/live-pulse.js`):**
  - Polls `/dashboard/pulse` every **10 seconds** only while the browser tab is visible (pauses when hidden, polls immediately when visible again, exponential backoff on errors).
  - Refreshes owner dashboard stats & ApexCharts series, bell badge/dropdown, DataTables (`ajax.reload(null, false)`), and notifications center without page reloads — **paused automatically while typing in forms or when a modal is open**.
  - Native **Bootstrap 5 Toasts** in the top corner (6s auto-hide, pause on hover, grouped above 3, `prefers-reduced-motion` support) + **Web Audio API** two-tone chime with mute/unmute toggle saved in `localStorage`.

### 7. Additional Dashboard Modules
- **Customers & Patients (`/dashboard/customers`):** Full DataTable + CRUD + visit history.
- **Lab Tests & Pricing (`/dashboard/services`):** Multilingual catalog with category & status filters.
- **Inventory & Stock Movements (`/dashboard/inventory-items`, `/dashboard/stock-movements`):** Tracks `test_kits`, `equipment`, and `raw_materials` with low-stock, expiring-within-30-days, and expired filters, plus atomic `in`, `out`, and `adjustment` stock movements.
- **Suppliers & Purchases (`/dashboard/suppliers`, `/dashboard/supplier-purchases`):** Tracks supplier balances (`total purchases - total expense payments`) and purchase invoices.
- **Financial Transactions (`/dashboard/transactions`):** Income/expense ledger with live summary cards (Total Income, Total Expenses, Net Balance).
- **Message Campaigns (`/dashboard/campaigns`):** Promotional & reminder campaigns (`draft`, `sending`, `sent`, `failed`).
- **Contact Messages (`/dashboard/contact-messages`):** Read/unread status management and deletion.
- **Lab Settings (`/dashboard/settings`):** Key-value configuration for phone, addresses, Facebook URL, and working hours.

---

## Screenshots

> To populate screenshots automatically, add captured PNGs under `docs/screenshots/` (e.g., `home.png`, `login.png`, `dashboard.png`, `bookings.png`, `staff.png`, `notifications.png`).

| Public Home Page | Owner Dashboard |
| :---: | :---: |
| ![Public Home](docs/screenshots/home.png) | ![Owner Dashboard](docs/screenshots/dashboard.png) |

| Home Visit Bookings | Staff Management |
| :---: | :---: |
| ![Bookings](docs/screenshots/bookings.png) | ![Staff](docs/screenshots/staff.png) |

| Financial Transactions | Notifications Center |
| :---: | :---: |
| ![Transactions](docs/screenshots/transactions.png) | ![Notifications](docs/screenshots/notifications.png) |

---

## Tech Stack
- **Backend:** PHP 8.2+, Laravel 12, Spatie Laravel Permission, Yajra DataTables Oracle
- **Frontend:** Blade Templates, Bootstrap 5 (RTL & LTR), Font Awesome, Cairo Font, ApexCharts, Toastr, jQuery (loaded only on DataTables/Toastr pages via `@push`), Vanilla JS (`live-pulse.js`)
- **Database:** MySQL / SQLite with UUID primary keys and Soft Deletes on core entities
- **Testing:** PHPUnit 11 (Feature & Unit tests)

---

## Installation & Setup

```bash
# 1. Install dependencies
composer install
npm install && npm run build

# 2. Configure environment
cp .env.example .env
php artisan key:generate

# 3. Run migrations and base seeders (roles, settings, default users)
php artisan migrate --seed
```

### Development Sample Data (Optional)
To populate realistic Arabic/English Faker sample data across all modules (45 services, 60 customers, 120 bookings, 8 suppliers, 40 inventory items, ~300 stock movements, 8 campaigns, 25 contact messages, and notifications):

```bash
php artisan db:seed --class=DevFullSampleSeeder
```

### Default Login Accounts (Password: `password`)
| Role | Email | Status |
| :--- | :--- | :--- |
| **Owner** | `owner@dareltahalel.com` | Active |
| **Accountant** | `accountant.dev@dareltahalel.com` | Active |
| **Staff 1** | `staff1.dev@dareltahalel.com` | Active |
| **Staff 2** | `staff2.dev@dareltahalel.com` | Active |
| **Inactive Staff** | `staff.inactive@dareltahalel.com` | Inactive (blocked from login) |

---

## Running Tests

```bash
php artisan test
```

All **62 tests (686 assertions)** cover authentication, Spatie permissions, DataTables, booking-to-finance linking, notifications, live pulse endpoints, and seeder consistency.
