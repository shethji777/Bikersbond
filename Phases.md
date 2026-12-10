# BikersBond — Project Implementation Phases & Roadmap

---

## 1. Roadmap Overview

To ensure structured, bug-free development and maintain strict architectural integrity, **BikersBond** is broken down into **6 sequential implementation phases**. Each phase builds directly upon the previous foundation and has clear acceptance criteria.

```mermaid
graph LR
    P1["Phase 1: Foundation & DB"] --> P2["Phase 2: Authentication"]
    P2 --> P3["Phase 3: Catalog & Showcase"]
    P3 --> P4["Phase 4: Cart & Booking"]
    P4 --> P5["Phase 5: Admin Portal"]
    P5 --> P6["Phase 6: Polish & College Submission"]
```

---

## 2. Phase Breakdown

### 🔹 Phase 1: Environment Setup, Database Schema & Core Foundation
**Goal**: Establish the project directory structure, relational database, configuration constants, PDO connection wrapper, and foundational CSS design system.

* **Key Deliverables**:
  1. `config/database.php`: Robust PDO connection class with exception handling and UTF-8 charset.
  2. `config/constants.php`: Application path constants, site URL, and currency configuration.
  3. `database/schema.sql`: Full DDL script creating `users`, `categories`, `bikes`, `cart`, `orders`, `order_items`, `payments`, and `inquiries` tables.
  4. `database/seed.sql`: Initial seed script including default administrator credentials and standard bike categories (Cruiser, Sports, Commuter, Tourer, Adventure).
  5. `includes/functions.php`: Reusable security helpers (`e()`, `redirect()`, `flash()`, `isLoggedIn()`, `isAdmin()`).
  6. `assets/css/style.css` & `assets/css/components.css`: Core design system with CSS custom properties, responsive layout resets, and standard component classes.
  7. `includes/header.php` & `includes/footer.php`: Global responsive header with navigation links and sticky footer.
* **Verification & Acceptance Criteria**:
  - `schema.sql` imports into MySQL without foreign key syntax errors.
  - Test connection via `config/database.php` succeeds.
  - Base layout renders with dark motorcycle theme and responsive navbar.

---

### 🔹 Phase 2: User Authentication & Profile Management
**Goal**: Enable secure customer registration, login, logout, password encryption, session lifecycle handling, and personal profile viewing.

* **Key Deliverables**:
  1. `auth/register.php`:
     - Registration form with validation (name, email format, password length, phone).
     - Unique email verification before insert.
     - `password_hash()` encryption.
  2. `auth/login.php`:
     - Login form with email and password fields.
     - Role-based redirection (Admins -> `/admin/index.php`, Customers -> `index.php` or `cart.php`).
     - Session fixation defense (`session_regenerate_id(true)`).
  3. `auth/logout.php`: Destroys session data and redirects with flash message.
  4. `includes/auth_guard.php`: Protects customer-only routes.
  5. `profile.php`: Customer profile page to view account details and change password.
* **Verification & Acceptance Criteria**:
  - New customer can register and immediately log in.
  - Invalid credentials display friendly error alerts.
  - Passwords stored in database are securely hashed (Bcrypt strings, no plaintext).

---

### 🔹 Phase 3: Public Catalog, Search, Filtering & Bike Details
**Goal**: Build the user-facing digital showroom where customers can explore motorcycles, apply filters, and inspect comprehensive technical specifications.

* **Key Deliverables**:
  1. `index.php` (Homepage):
     - High-impact hero banner with call-to-action ("Explore Showroom").
     - Category showcase cards (Sports, Cruiser, Commuter, Adventure).
     - Featured motorcycles carousel/grid with pricing and key specs badge.
     - Value proposition cards (Certified Showrooms, Instant Booking, Easy Financing).
  2. `bikes.php` (Motorcycle Catalog):
     - Filter sidebar: Category checkboxes, Brand selector, Price range slider.
     - Search bar with live keyword filtering.
     - Sort options (Price: Low to High, Price: High to Low, Name: A-Z).
     - Responsive grid of bike cards displaying specs (cc, power, mileage) and stock status.
  3. `bike_details.php` (Individual Bike Showcase):
     - High-resolution hero image with badge overlays.
     - Comprehensive specifications breakdown table (Engine, Power, Torque, Mileage, Tank Capacity, Transmission, Brakes, Colors).
     - "Add to Booking Cart" and "Direct Booking" action buttons with stock availability checks.
  4. `about.php` & `contact.php`:
     - Company overview, mission, and interactive contact form linked to `inquiries` table.
* **Verification & Acceptance Criteria**:
  - Filtering by category and brand accurately updates product listings.
  - Clicking any bike opens `bike_details.php` with all matching database fields displayed.
  - Contact inquiries are saved into the `inquiries` database table.

---

### 🔹 Phase 4: Shopping Cart, Checkout & Booking Pipeline
**Goal**: Allow customers to reserve motorcycles, manage their cart, input delivery/pickup details, choose simulated payment methods, and receive an official booking receipt.

* **Key Deliverables**:
  1. `cart.php`:
     - View cart items with thumbnail, model name, unit price, quantity, and subtotal.
     - Dynamic update/removal of cart items.
     - Automatic stock availability check against inventory.
  2. `checkout.php`:
     - Customer details collection (Full Name, Phone, Delivery/Showroom Address, City, Pincode).
     - Simulated Payment Options:
       - Showroom Booking Deposit / Cash on Delivery
       - Mock UPI / QR Code
       - Mock Credit / Debit Card
  3. **Order Processing Transaction**:
     - Database transaction inserting records into `orders`, `order_items`, and `payments`.
     - Automatic deduction of bike stock from `bikes` table.
     - Cart cleared upon successful booking.
  4. `order_confirmation.php`:
     - Order success screen displaying unique Order ID (`BB-ORD-XXXXX`).
     - Printable booking receipt / invoice summary.
  5. `my_orders.php`:
     - Customer portal showing historical bookings with live status badges (`Pending`, `Confirmed`, `Ready for Pickup`, `Completed`).
* **Verification & Acceptance Criteria**:
  - Multi-item checkout completes cleanly within a single database transaction.
  - Stock count in `bikes` decreases by the ordered quantity.
  - Customer can view their confirmed order in `my_orders.php`.

---

### 🔹 Phase 5: Administrator Back-Office & Management Portal
**Goal**: Provide showroom administrators with complete control over inventory, categories, customer orders, payment status, and customer inquiries.

* **Key Deliverables**:
  1. `includes/admin_guard.php`: Strict middleware preventing non-admin access.
  2. `admin/index.php` (Admin Dashboard):
     - KPI cards: Total Revenue, Total Bookings, Active Bikes, Registered Users, Low Stock Alerts.
     - Quick-access table of recent orders with status badges.
  3. `admin/categories.php`: Full CRUD management for bike categories.
  4. `admin/bikes.php`, `admin/bike_add.php`, `admin/bike_edit.php`:
     - Complete inventory CRUD.
     - Image file upload handler with MIME validation and unique filename generation.
     - Form controls for all technical specs (Engine CC, Power, Mileage, Fuel Capacity, etc.).
  5. `admin/orders.php` & `admin/order_details.php`:
     - View all customer orders with filtering by status.
     - Update order fulfillment status (`Pending` -> `Confirmed` -> `Completed` / `Cancelled`).
     - Update payment audit status (`Pending` -> `Paid` / `Failed`).
  6. `admin/customers.php`: Searchable list of registered customers with booking counts.
  7. `admin/inquiries.php`: Review messages submitted through the contact form with resolution toggles.
* **Verification & Acceptance Criteria**:
  - Admin can successfully add a new motorcycle with specs and image, which instantly displays on the public website.
  - Admin can change an order from `Pending` to `Confirmed`, reflected immediately on the customer's `my_orders.php` page.
  - Unauthorized visitors attempting to enter `/admin/` are redirected to `admin/login.php`.

---

### 🔹 Phase 6: Polish, Testing, Seed Data & Final Project Submission
**Goal**: Ensure the application is visually stunning, robust against edge cases, pre-seeded with realistic motorcycle models, and presentation-ready for college project evaluation.

* **Key Deliverables**:
  1. **Comprehensive Seed Data**: Populate database with 10+ realistic motorcycle models across major brands (Royal Enfield Hunter 350, Yamaha R15 V4, Kawasaki Ninja 400, KTM Duke 390, Honda CB350, BMW G310R, etc.) with specs and high-quality images.
  2. **Security & Edge-Case Audit**:
     - Verify zero unhandled exceptions on invalid query parameters.
     - Test out-of-stock guardrails (prevent booking if `stock = 0`).
     - Ensure all forms display clean flash alerts on success/failure.
  3. **Responsive UI Review**: Verify pixel-perfect layouts on mobile, tablet, and desktop viewports.
  4. **Documentation & College Submission Pack**:
     - Step-by-step XAMPP import instructions.
     - Default Admin credentials (`admin@bikersbond.com` / `admin123`).
     - Default Customer credentials (`rider@bikersbond.com` / `user123`).
* **Verification & Acceptance Criteria**:
  - Entire application can be imported and launched on any standard XAMPP setup in under 2 minutes.
  - 100% of user workflows (registration, browsing, filtering, booking, admin fulfillment) perform without errors.
