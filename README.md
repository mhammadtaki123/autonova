# Autonova — Vehicle Repair Management System

> A full-stack web application for managing vehicle repair bookings, payments, staff, and customer accounts. Built with PHP 8.2, MariaDB 10.4, and vanilla JavaScript on XAMPP.

---

## Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Tech Stack](#tech-stack)
- [Project Structure](#project-structure)
- [Database Schema](#database-schema)
- [Getting Started](#getting-started)
- [Running the Project](#running-the-project)
- [Default Accounts](#default-accounts)
- [How It Works](#how-it-works)
- [API Reference](#api-reference)
- [Known Limitations](#known-limitations)
- [Recent Updates (design-refactor)](#recent-updates-design-refactor)

---

## Recent Updates (design-refactor)

This branch introduces a comprehensive modernization of the Autonova platform, shifting from legacy styles to a premium, glassmorphism-inspired design system.

### Visual & UX Overhaul
- **Brand New Design System**: Implemented a cohesive visual language using CSS variables for high flexibility and performance.
- **Glassmorphism Aesthetic**: Added subtle blurs, translucent backgrounds, and refined borders across all dashboard components.
- **100% SVG Iconography**: Replaced all emojis and legacy icons with professional, theme-aware SVGs from the Lucide/Feather set.
- **Premium Hero Section**: Redesigned the landing page with dynamic mesh gradients, animated orbs, and improved CTA clarity.

### Functional Enhancements
- **Settings Dashboard Tab**: Added a unified "Settings" module to both Admin and Customer dashboards.
  - **Customer Settings**: Manage profile info, avatar uploads, and secure password rotation.
  - **Admin Settings**: Manage administrator profile details and account security.
- **Theme Persistence Engine**: A robust JavaScript engine that saves user theme preferences to `localStorage` and applies them instantly without "flash" on page load.
- **Refined Data Tables**: Standardized badge styles (`badge-active`, `badge-confirmed`) and improved table readability with hover states and subtle borders.

### Architectural Improvements
- **CSS Consolidation**: Extracted fragmented inline styles into a centralized, performant `style.css`.
- **Backend Security**: Reinforced the `backend/auth.php` handler for secure password rotation requiring current credential verification.
- **Code Cleanup**: Removed unused legacy components and directories to streamline the project structure.

---

## Overview

Autonova is a premium vehicle repair shop management system with a modernized, theme-aware design system. Featuring two user roles — **Customer** and **Admin**, customers can browse services, book appointments via an intuitive wizard, track repair progress in real time, and manage their service history. Admins wield full control over the marketplace, technicians, and financial reporting through a high-performance management dashboard.

---

## Features

### Customer
- **Premium UI/UX**: Cohesive glassmorphism-inspired design with persistent Light/Dark mode.
- **100% SVG Icons**: Professional, platform-independent icon set (no OS-native emojis).
- **Booking Wizard**: 3-step high-performance appointment scheduler.
- **Real-Time Tracking**: Live timeline that auto-refreshes every 30 seconds.
- **Vehicle Vault**: Manage up to 5 registered vehicles linked directly to service records.
- **Secure Auth**: bcrypt-secured credentials and on-site password rotation.
- **Financial Control**: Request refunds and download printable invoices (PDF-styled).

### Admin
- Live overview dashboard with modernized KPI stat cards (bookings, revenue, pending, refunds)
- **100% SVG Icons**: Fully standardized management interface (no legacy emojis)
- **Theme-Aware Forms**: Glassmorphism-integrated inputs, selects, and textareas
- **Refined Data Tables**: Improved readability with defined borders and hover states
- Manage all bookings — approve, update status, assign technicians, cancel
- Add progress updates per booking (visible to customer in real time)
- Manage customers — view profiles, booking history, activate/deactivate accounts
- Manage services — add, edit, set pricing, toggle availability
- Manage staff/technicians — add profiles, specialities, active status
- Review moderation — approve or reject customer reviews before publishing
- Broadcast notifications to all customers or a specific user
- Generate reports (booking statistics, revenue, service performance)
- Refund request management with one-click approval

---

## Tech Stack

| Layer | Technology |
|---|---|
| Server | Apache (XAMPP) |
| Backend | PHP 8.2 |
| Database | MariaDB 10.4 |
| Frontend | Vanilla JavaScript (ES2020+), CSS3 with Glassmorphism, Theme Persistence |
| Fonts | Google Fonts — Cormorant Garamond, DM Sans, Questrial |
| Auth | PHP Sessions + bcrypt & Secure Password Change Flow |
| Layout | Responsive, Fixed Navbar with Hero Offset for Clarity |

---

## Project Structure

```
autonova/
│
├── backend/                    # PHP API handlers (JSON endpoints)
│   ├── config.php              # DB connection, session helpers, jsonResponse()
│   ├── auth.php                # Login, register, profile, avatar upload/delete
│   ├── booking.php             # Create, cancel, reschedule, get bookings, time slots
│   ├── payment.php             # Process payments, refunds, payment history
│   ├── reviews.php             # Submit, approve, reject, get reviews & stats
│   ├── services.php            # CRUD for repair services
│   ├── staff.php               # CRUD for technicians, staff assignment
│   ├── vehicles.php            # Customer vehicle management (up to 5 per user)
│   ├── notifications.php       # In-app notification inbox, broadcast
│   ├── progress.php            # Service progress timeline per booking
│   └── reports.php             # Admin dashboard stats and reports
│
├── frontend/
│   ├── index.php (root)        # Public landing page
│   ├── login.php               # Login page
│   ├── register.php            # Registration page
│   ├── forgot_password.php     # Password reset
│   ├── browse_services.php     # Public service listing
│   ├── service_detail.php      # Individual service page with reviews & booking card
│   ├── book_service.php        # Direct booking entry point
│   ├── about.php               # About page
│   ├── contact.php             # Contact form
│   ├── faq.php                 # FAQ page
│   ├── terms.php               # Terms of service
│   ├── privacy.php             # Privacy policy
│   ├── 404.php                 # Error page
│   │
│   ├── customer/
│   │   ├── dashboard.php       # Full customer SPA dashboard
│   │   ├── payment.php         # Checkout page
│   │   ├── payment_success.php # Post-payment confirmation
│   │   ├── invoice.php         # Printable invoice
│   │   └── history.php         # Full service history
│   │
│   └── admin/
│       └── dashboard.php       # Full admin SPA dashboard
│
└── uploads/
    └── avatars/                # User-uploaded profile photos
```

---

## Database Schema

The database `autonova` has approximately **10 tables**:

| Table | Purpose |
|---|---|
| `users` | All accounts (customers + admins). Role: `customer` or `admin` |
| `services` | Repair service catalogue with pricing and duration |
| `vehicles` | Customer-owned vehicles linked to bookings (max 5 per user) |
| `staff` | Technician profiles with speciality and active status |
| `bookings` | Core appointment record — links user, service, vehicle, staff |
| `payments` | One payment record per booking, tracking method and status |
| `reviews` | Customer ratings (1–5 stars) with admin moderation workflow |
| `service_progress` | Timestamped status updates per booking (shown to customer) |
| `notifications` | In-app notification inbox per user |
| `activity_logs` | Immutable audit log of all system events |

### Key Relationships

```
users ──< vehicles
users ──< bookings >── services
users ──< notifications
bookings >── staff (assigned technician)
bookings >── vehicles (optional)
bookings ──── payments  (1:1)
bookings ──── reviews   (1:1)
bookings ──< service_progress
```

---

## Getting Started

### Prerequisites

- [XAMPP](https://www.apachefriends.org/) with PHP 8.2+ and MariaDB 10.4+
- A browser (Chrome, Firefox, Edge)
- Git (optional, for cloning)

### 1. Clone or download the repository

```bash
git clone https://github.com/your-username/autonova.git
```

Or download the ZIP and extract it.

### 2. Place files in XAMPP's web root

Copy the `autonova/` folder to:

```
C:/xampp/htdocs/autonova/
```

### 3. Start XAMPP services

Open **XAMPP Control Panel** and start:
- ✅ **Apache**
- ✅ **MySQL**

### 4. Create the database

1. Open your browser and go to `http://localhost/phpmyadmin`
2. Click **New** in the left sidebar
3. Create a database named exactly: `autonova`
4. Select it, then go to the **SQL** tab

### 5. Run the SQL migrations (in order)

Paste and execute each file's contents in phpMyAdmin → SQL tab, **in this exact order**:

```
1. autonova_add_missing_tables.sql
2. autonova_profile_picture.sql
3. autonova_vehicles_notifications.sql
4. autonova_add_vehicle_to_bookings.sql
5. autonova_new_features.sql
6. autonova_add_refund_requested.sql
```

> Each file adds tables or columns incrementally. Running them out of order will cause errors.

### 6. Configure the database connection

Open `backend/config.php` and verify these lines match your XAMPP setup:

```php
define('DB_HOST',     'localhost');
define('DB_NAME',     'autonova');
define('DB_USER',     'root');
define('DB_PASS',     '');          // empty by default on XAMPP
define('BASE_URL',    'http://localhost/autonova');
define('FRONTEND_URL', BASE_URL . '/frontend');
```

### 7. Create the uploads folder

Make sure this folder exists and is writable:

```
autonova/uploads/avatars/
```

On Windows this is usually fine by default. On Linux/Mac:

```bash
chmod 755 autonova/uploads/avatars/
```

---

## Running the Project

Once setup is complete, open your browser and navigate to:

```
http://localhost/autonova
```

You will see the public landing page. From there you can:

- Click **Sign In** to log into an existing account
- Click **Get Started** to register a new customer account
- Browse services as a guest

---

## Default Accounts

After running the SQL migrations, two accounts are pre-seeded:

| Role | Email | Password |
|---|---|---|
| Admin | `example1@gmail.com` | `password123` |
| Customer | `example2@gmail.com` | `password123` |

> ⚠️ Change these passwords before deploying to any live environment.

---

## How It Works

### Authentication Flow

1. User submits email + password on `/frontend/login.php`
2. `backend/auth.php` validates credentials with `password_verify()` (bcrypt)
3. On success, a PHP session is created with `user_id`, `role`, `full_name`, `email`
4. Customers are redirected to `frontend/customer/dashboard.php`
5. Admins are redirected to `frontend/admin/dashboard.php`

### Theme System

Autonova features a premium design system with built-in theme persistence:
- **`localStorage` Memory**: Your theme choice (Light/Dark) is saved and applied instantly across all pages.
- **Immediate Application**: The `theme.js` engine executes before DOM ready to prevent any "light flash" when loading dark mode.
- **Dynamic Injections**: The theme toggle button is automatically added to the UI of every authenticated page.

### Secure Password Change

Unlike standard forgot-password flows, Autonova includes a secure dashboard-integrated credential update:
- **Verification**: Users must provide their **Current Password** to authorize a change.
- **Seamless UI**: The change happens within a secure modal directly in the dashboard, so you never lose your place.

### Booking Flow

```
Browse Services → Select Service → Choose Date & Time
    → Select Vehicle (optional) → Add Notes
        → Confirm Booking (status: pending)
            → Redirect to Checkout
                → Process Payment
                    → Booking confirmed ✓
```

1. Customer picks a service and date — `backend/booking.php?action=get_slots` returns available 30-minute slots (08:00–17:00, Mon–Sat)
2. On confirm, `booking.php action=create` inserts the booking and a linked `payments` record (status: `pending`)
3. Customer is redirected to `frontend/customer/payment.php?booking_id=X`
4. Payment is processed by `backend/payment.php action=process` using `simulateGateway()` (always succeeds in test mode)
5. On success: booking → `confirmed`, payment → `successful`

### Payment Methods

| Method | Behaviour |
|---|---|
| Credit Card | Card details collected and validated client-side; sent to gateway |
| Debit Card | Same as Credit Card |
| Online Transfer (Whish/OMT) | Booking confirmed; customer is prompted to transfer manually |
| Cash on Arrival | Booking confirmed immediately; payment collected in person |

> **Note:** `simulateGateway()` in `backend/payment.php` always returns success. To accept real payments, replace it with a Stripe, PayPal, or local gateway SDK.

### Review Workflow

```
Booking completed → Customer clicks "⭐ Leave Review"
    → Submits rating (1–5) + comment
        → Review stored as status: pending
            → Admin sees badge on Reviews section
                → Admin approves → Review appears on service detail page
```

### Real-time Progress Tracking

- Admin adds progress entries per booking in the booking detail modal
- Customer sees a live timeline on the **Track Progress** section
- The page auto-refreshes every 30 seconds using `setInterval`
- A `_trackRendering` mutex prevents overlapping concurrent renders

### Notification System

- Events (booking confirmed, payment processed, review submitted) auto-create notifications in the `notifications` table
- The notification badge polls `backend/notifications.php?action=unread_count` every 60 seconds
- Admins can broadcast messages to all customers or one specific user
- Opening the Notifications section marks all as read before loading

---

## API Reference

All backend files accept `action` via `$_POST['action']` (POST) or `$_GET['action']` (GET) and return JSON in the format:

```json
{
  "success": true,
  "message": "Human-readable message",
  "key": "additional data..."
}
```

### `backend/auth.php`

| Action | Method | Description |
|---|---|---|
| `login` | POST | Authenticate user, create session |
| `register` | POST | Create new customer account |
| `logout` | POST | Destroy session |
| `update_profile` | POST | Update name and phone |
| `upload_avatar` | POST | Upload profile photo (max 2MB) |
| `delete_avatar` | POST | Remove profile photo |

### `backend/booking.php`

| Action | Method | Description |
|---|---|---|
| `create` | POST | Create a new booking |
| `cancel` | POST | Cancel a booking with reason |
| `reschedule` | POST | Change booking date/time |
| `get_my` | GET | Get all bookings for logged-in customer |
| `get_one` | GET | Get single booking details |
| `get_slots` | GET | Get available time slots for a service + date |
| `get_all` | GET | Admin: get all bookings |
| `update_status` | POST | Admin: change booking status |

### `backend/payment.php`

| Action | Method | Description |
|---|---|---|
| `process` | POST | Process payment for a booking |
| `get_my` | GET | Get payment history for customer |
| `get_all` | GET | Admin: all payments |
| `refund` | POST | Request or approve a refund |

### `backend/reviews.php`

| Action | Method | Description |
|---|---|---|
| `submit` | POST | Submit a review for a completed booking |
| `get_by_service` | GET | Get approved reviews for a service |
| `get_stats` | GET | Get rating stats for a service |
| `can_review` | GET | Get bookings the customer can review |
| `get_all` | GET | Admin: all reviews |
| `approve` | POST | Admin: approve a review |
| `reject` | POST | Admin: reject a review |

### `backend/staff.php`

| Action | Method | Description |
|---|---|---|
| `get_all` | GET | Get all staff (add `?active_only=1` to filter) |
| `create` | POST | Add a new technician |
| `update` | POST | Edit technician details |
| `toggle` | POST | Toggle active/inactive status |
| `delete` | POST | Remove a staff record |
| `assign` | POST | Assign technician to a booking |

---

## Known Limitations

- **Payment gateway is simulated.** `simulateGateway()` in `backend/payment.php` always returns success. Replace with a real Stripe or PayPal integration before going live.
- **No email notifications.** All notifications are in-app only. A production deployment should add PHP Mailer (SMTP) for confirmation emails.
- **Single timezone.** All timestamps are stored and displayed in the system's local timezone.
- **Fixed Navbar Clearance.** All pages utilize a standardized 160px top-offset to prevent content occlusion.
- **Session-based auth only.** There is no JWT or API token system. The backend is not suitable as a public REST API without adding proper token authentication.
- **5-vehicle limit is enforced client-side.** The backend does not enforce the 5-vehicle maximum — a malicious POST request could exceed it. Add a server-side count check in `vehicles.php`.

---

## License

This project was built for educational purposes. All rights reserved © Mhammad Taki.
