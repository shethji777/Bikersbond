# BikersBond — Project Requirements Document (PRD)

---

## 1. Document Overview
* **Project Name**: BikersBond (Online Motorcycle E-Commerce & Booking Platform)
* **Project Type**: User Defined Project (UDP) / Academic Capstone
* **Target Course**: Bachelor of Computer Applications (BCA) / Computer Science
* **Platform**: Responsive Web Application (Desktop, Tablet, Mobile)
* **Primary Stack**: HTML5, CSS3, JavaScript (ES6+), PHP 8.x, MySQL (XAMPP Environment)
* **Document Version**: 1.0.0
* **Status**: Approved for Implementation

---

## 2. Executive Summary & Problem Statement

### 2.1 Background
The motorcycle purchasing journey typically requires customers to visit multiple physical dealerships, make inquiries over phone calls, or browse disjointed websites to compare specifications, prices, colors, and availability. Dealerships frequently face operational bottlenecks due to paper-based customer tracking, manual booking management, and scattered inventory logs.

### 2.2 Problem Statement
* **Scattered Information**: Potential buyers struggle to find standardized, side-by-side technical specifications (engine displacement, mileage, transmission, braking system, pricing) across diverse bike brands.
* **Lack of Online Booking**: Most regional dealerships lack a straightforward digital channel allowing customers to view stock, reserve a motorcycle, or track order status online.
* **Manual Showroom Administration**: Store managers lack an automated, centralized portal for tracking inventory levels, customer profiles, order status, and inquiries.

### 2.3 Proposed Solution
**BikersBond** is a comprehensive, centralized digital motorcycle showroom and e-commerce platform. It provides motorcycle enthusiasts and everyday riders with a visually stunning, responsive portal to browse bikes by category and brand, compare detailed specifications, manage a shopping cart, and place reservations/orders. Concurrently, an administrative back-office provides complete CRUD operations over motorcycles, categories, customer orders, stock alerts, and inquiries.

---

## 3. Target Audience & User Personas

| Persona | Description | Needs & Goals | Pain Points |
| :--- | :--- | :--- | :--- |
| **Enthusiast / Superbike Buyer** | Young riders looking for performance, track bikes, or cruisers (Yamaha, Kawasaki, Royal Enfield, KTM). | High-definition visuals, exact engine/torque specs, color options, direct booking. | Lack of reliable specification sheets and clear booking procedures. |
| **Daily Commuter** | Budget-conscious buyers looking for high mileage, reliability, and economical price points (Honda, Hero, Bajaj). | Clear pricing, mileage (km/l) figures, fuel tank capacity, maintenance cost estimates. | Unclear final on-road pricing and long dealer waiting queues. |
| **Showroom Manager / Admin** | Dealership personnel managing stock and fulfilling customer bookings. | Quick updates to bike pricing/stock, order verification, customer communication records. | Juggling physical notebooks and paper receipts for bike bookings. |

---

## 4. Key Features & Functional Requirements

### 4.1 Customer / Public Module
1. **User Authentication & Profiles**:
   - Secure registration with full name, email, phone number, and password.
   - User login with session management and "Remember Me" capability.
   - Profile management: view booking history, update personal details, and change password.
2. **Motorcycle Discovery & Catalog**:
   - Filter by **Category** (Sports, Cruiser, Commuter, Tourer, Adventure, Electric).
   - Filter by **Brand** (Royal Enfield, Yamaha, Kawasaki, KTM, Honda, BMW, etc.).
   - Dynamic Price Range slider and Sorting (Price Low-to-High, High-to-Low, Newest Arrivals).
   - Real-time keyword search across model name, brand, and category.
3. **Vehicle Specification Showcase**:
   - High-resolution gallery view for every bike.
   - Comprehensive technical spec table:
     - Engine Displacement (cc)
     - Max Power & Max Torque
     - Mileage / Fuel Economy (km/l)
     - Fuel Tank Capacity (L)
     - Transmission (Manual/Automatic, Gears)
     - Braking System (Dual ABS, Disc/Drum)
     - Available Color Variants
   - Stock availability status badge (*In Stock*, *Limited Units*, *Out of Stock*).
4. **Shopping Cart & Booking System**:
   - Add motorcycle to cart with instant feedback.
   - Adjust quantities or remove items from cart.
   - Subtotal, estimated taxes, and grand total calculations.
   - Persistent cart synced with the database for logged-in users.
5. **Checkout & Order Booking Flow**:
   - Delivery/Showroom pickup selection.
   - Customer shipping/contact details entry.
   - Simulated payment gateway / Payment options:
     - Showroom Booking Deposit / Cash on Delivery
     - Mock Credit/Debit Card
     - Mock Net Banking / UPI QR
   - Order confirmation with auto-generated alphanumeric Booking/Order ID.
6. **Order History & Tracking**:
   - View historical orders with status tracking: `Pending`, `Confirmed`, `Ready for Pickup / In Transit`, `Completed`, `Cancelled`.
   - Printable HTML receipt / invoice summary.
7. **Contact & Customer Inquiries**:
   - Interactive contact form for test ride bookings or general queries.
   - Direct storage of inquiries in the database for admin review.

### 4.2 Administrator Module
1. **Admin Authentication**:
   - Protected admin login with role-based access control (`role = 'admin'`).
   - Auto-redirection of unauthorized users attempting to access `/admin/`.
2. **Interactive Admin Dashboard**:
   - Key Performance Indicator (KPI) metric cards:
     - Total Revenue / Bookings Value
     - Total Confirmed Orders
     - Active Motorcycles in Catalog
     - Registered Customers Count
     - Low Stock Alerts (< 3 units)
   - Recent orders table with quick-action status updates.
3. **Motorcycle Inventory Management (CRUD)**:
   - **Create**: Add new bike with name, brand, category, price, detailed specs, stock count, and image upload.
   - **Read**: Searchable and paginated table of all motorcycles in inventory.
   - **Update**: Edit specifications, change prices, update stock levels, or replace images.
   - **Delete**: Soft/hard delete bikes with safeguard checks against active orders.
4. **Category Management (CRUD)**:
   - Create, view, update, and delete bike categories.
5. **Order & Booking Fulfillment**:
   - View complete order details, customer contact info, and ordered items.
   - Update order status (`Pending` -> `Confirmed` -> `Completed` / `Cancelled`).
   - Update payment status (`Pending`, `Paid`, `Failed`, `Refunded`).
6. **Customer Management**:
   - View registered users, registration dates, and their order totals.
7. **Inquiry Management**:
   - Review incoming messages and test-ride requests from the contact form.

---

## 5. Non-Functional Requirements

### 5.1 Security
* **SQL Injection Prevention**: 100% of database queries must use PHP Data Objects (PDO) with prepared statements and parameter binding.
* **Cross-Site Scripting (XSS) Prevention**: All dynamic user-supplied data must be sanitized with `htmlspecialchars()` before output rendering.
* **Password Hashing**: Industry-standard `password_hash()` utilizing `PASSWORD_DEFAULT` (Bcrypt/Argon2); plain text passwords are never stored.
* **Session Management**: Session fixation protection using `session_regenerate_id(true)` upon login. Secure session handling across all protected routes.
* **File Upload Validation**: Strict whitelisting of image mime types (`image/jpeg`, `image/png`, `image/webp`), size limits (< 5MB), and randomized file naming.

### 5.2 Performance & Reliability
* Clean, modular PHP code without unnecessary framework overhead.
* CSS and JS minification/optimization for fast load times (< 1.5s on local Apache).
* Relational database integrity enforced through foreign keys and cascading constraints.
* Atomic database transactions for multi-step order checkout.

### 5.3 Usability & Aesthetics
* 100% responsive design across smartphone, tablet, laptop, and 4K displays.
* Modern dark-themed motorcycle visual style with vibrant accents (Electric Orange / Sunset Ember).
* Smooth UI interactions, toast notifications for cart actions, and intuitive navigation.

---

## 6. Project Scope & Boundaries

### 6.1 In Scope (Academic Delivery)
* Full local execution via XAMPP (Apache + MySQL/MariaDB).
* Complete frontend (HTML5/CSS3/Vanilla JS) and backend (PHP 8 + PDO).
* Customer catalog, filtering, search, cart, checkout simulation, and order tracking.
* Full admin control panel with CRUD for bikes, categories, orders, and inquiries.
* Pre-seeded realistic motorcycle database with images and specifications.

### 6.2 Out of Scope (Future Enhancements)
* Real production bank gateway integration (Stripe/Razorpay API keys) — handled via simulated payment flows.
* GPS-based live motorcycle delivery tracking on Google Maps.
* Native mobile applications (iOS/Android) — web platform is fully mobile-responsive instead.

---

## 7. Success Criteria & College Evaluation Checklist
1. [ ] **Working Database**: Clean 3NF schema in `bikers_bond_db` importable via phpMyAdmin.
2. [ ] **Role Separation**: Clear boundary between Customer and Admin portals.
3. [ ] **Seamless Order Flow**: Customer can register, log in, browse, add to cart, and book a motorcycle successfully.
4. [ ] **Robust Admin CRUD**: Showroom administrator can create, edit, update stock, and fulfill orders without error.
5. [ ] **Modern Visual Appeal**: Professional, premium UI that impresses academic evaluators and project reviewers.
