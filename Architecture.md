# BikersBond — System Architecture & Technical Specifications

---

## 1. System Overview & Architectural Paradigm

**BikersBond** follows a clean, modular **MVC-Lite (Model-View-Controller)** architectural pattern utilizing native PHP 8 and PDO. This approach provides structured separation of concerns while keeping the project lightweight, dependency-free, and directly executable on standard local XAMPP servers without complex build configurations.

```mermaid
graph TD
    subgraph Client ["Client Tier (Browser)"]
        UI["HTML5 / Modern Vanilla CSS3 / JavaScript"]
        Fetch["Fetch API / Form Submissions"]
    end

    subgraph Server ["Server Tier (Apache 2.4 / PHP 8.x)"]
        Router["Entry Points / Web Pages (*.php)"]
        Middleware["Auth & Session Guards (includes/auth_guard.php)"]
        Helpers["Utility Helpers & Sanitizers (includes/functions.php)"]
        Config["Configuration & PDO Database Connector (config/database.php)"]
    end

    subgraph DataTier ["Data Tier (MySQL / MariaDB)"]
        DB[("bikers_bond_db (InnoDB Engine)")]
        Tables["users | categories | bikes | cart | orders | order_items | payments | inquiries"]
    end

    UI --> Fetch
    Fetch --> Router
    Router --> Middleware
    Router --> Helpers
    Helpers --> Config
    Config --> DB
    DB --> Tables
```

---

## 2. Technology Stack

| Layer | Technology | Version | Purpose & Rationale |
| :--- | :--- | :--- | :--- |
| **Frontend Presentation** | Semantic HTML5 | Latest | Clean semantic tags (`<header>`, `<main>`, `<article>`, `<section>`, `<footer>`) for accessibility & structure. |
| **Frontend Styling** | Vanilla CSS3 | Modern Spec | Custom design system using CSS Variables (`:root`), Flexbox, CSS Grid, smooth transitions, and glassmorphism. **Zero external CSS frameworks** required. |
| **Client-Side Logic** | Vanilla JavaScript | ES6+ | Real-time search/filter DOM updates, interactive modals, client-side input validation, dynamic cart counts via Fetch API. |
| **Server Runtime** | PHP | 8.0 - 8.2+ | Native server-side script execution, template rendering, and REST-style POST/GET request handling. |
| **Database Engine** | MySQL / MariaDB | 8.0 / 10.4+ | Relational DBMS using InnoDB engine for foreign key constraints, ACID compliance, and transaction rollbacks. |
| **Database Abstraction**| PHP PDO (PHP Data Objects) | Native | Secure database access with prepared statements, parameter binding, and custom exception handling. |
| **Development Server** | Apache (XAMPP) | 2.4.x | Local web server running on Windows (`http://localhost/BikersBond/`). |

---

## 3. Directory & File Organization

The project is structured logically into dedicated directories for configurations, reusable view components, assets, administrative routes, and database migration scripts:

```
c:/xampp/htdocs/BikersBond/
│
├── assets/                          # Static Frontend Resources
│   ├── css/
│   │   ├── style.css                # Global design system, resets, typography, navbar, footer
│   │   ├── components.css           # Buttons, bike cards, badges, modal dialogs, forms, alerts
│   │   └── admin.css                # Dedicated styling for admin sidebar, tables, and KPI cards
│   ├── js/
│   │   ├── main.js                  # Global UI interactions (nav toggle, toast notifications)
│   │   ├── catalog.js               # Client-side filtering, sorting, and live search logic
│   │   └── cart.js                  # Dynamic cart calculations and quantity adjustment
│   └── images/
│       ├── bikes/                   # Product showcase images (uploaded and seeded)
│       └── ui/                      # Logos, hero banners, category icons
│
├── config/                          # Application Configuration
│   ├── database.php                 # PDO database connection singleton / helper
│   └── constants.php                # Global constants (SITE_URL, CURRENCY, UPLOAD_PATH)
│
├── includes/                        # Reusable PHP Partial Templates & Helpers
│   ├── header.php                   # Global HTML head, top bar, dynamic navigation & auth links
│   ├── footer.php                   # Global footer with quick links, copyright, and script inclusions
│   ├── functions.php                # Helper library (input sanitization, flash messages, formatters)
│   ├── auth_guard.php               # Route protection middleware for logged-in users
│   ├── admin_guard.php              # Route protection middleware for administrators
│   ├── admin_header.php             # Admin layout top bar and sidebar navigation
│   └── admin_footer.php             # Admin layout footer
│
├── auth/                            # Authentication Controllers & Views
│   ├── login.php                    # User login form and authentication processing
│   ├── register.php                 # Customer registration and account creation
│   └── logout.php                   # Session termination and redirect
│
├── admin/                           # Protected Administrative Portal
│   ├── index.php                    # Admin Dashboard (KPI metrics, recent orders, inventory summary)
│   ├── login.php                    # Admin-specific login gateway
│   ├── bikes.php                    # Motorcycle inventory table (view, search, delete)
│   ├── bike_add.php                 # Add new motorcycle form with spec inputs & image upload
│   ├── bike_edit.php                # Edit existing motorcycle specifications and stock
│   ├── categories.php               # Category management (add, edit, list, delete)
│   ├── orders.php                   # Order & booking pipeline (status update, filter by state)
│   ├── order_details.php            # Detailed view of single customer order and billing items
│   ├── customers.php                # Registered customer list and booking statistics
│   ├── inquiries.php                # Review contact submissions and test-ride queries
│   └── logout.php                   # Admin session destruction
│
├── database/                        # Database Schemas & Seed Data
│   ├── schema.sql                   # Complete DDL script with table definitions, constraints, indexes
│   └── seed.sql                     # Seed records (initial categories, realistic bikes, default admin)
│
├── index.php                        # Homepage (Hero showcase, featured bikes, categories, value props)
├── bikes.php                        # Motorcycle Catalog (browse, filter by brand/category/price, search)
├── bike_details.php                 # Individual Bike Showcase (specs sheet, image gallery, booking CTA)
├── cart.php                         # Shopping cart & booking overview
├── checkout.php                     # Booking checkout form & simulated payment method selection
├── order_confirmation.php           # Order success screen with printable booking receipt
├── my_orders.php                    # Logged-in customer order history and live status
├── profile.php                      # Customer account profile management
├── contact.php                      # Contact form / test-ride inquiry page
├── about.php                        # Project background, company vision, and features
│
├── PRD.md                           # Project Requirements Document
├── Architecture.md                  # System Architecture & Technical Specifications
├── Rules.md                         # AI Development Rules & Guardrails
├── Phases.md                        # Step-by-Step Implementation Roadmap
└── Design.md                        # Visual Design System & Aesthetics Specification
```

---

## 4. Database Architecture & Schema Specification

The relational database `bikers_bond_db` is designed in Third Normal Form (3NF) to ensure zero data redundancy and maximum referential integrity.

```mermaid
erDiagram
    USERS ||--o{ ORDERS : "places"
    USERS ||--o{ CART : "maintains"
    USERS ||--o{ INQUIRIES : "submits"
    CATEGORIES ||--o{ BIKES : "classifies"
    BIKES ||--o{ CART : "contains"
    BIKES ||--o{ ORDER_ITEMS : "included_in"
    ORDERS ||--|{ ORDER_ITEMS : "comprises"
    ORDERS ||--|| PAYMENTS : "generates"

    USERS {
        int id PK
        varchar name
        varchar email UK
        varchar password
        varchar phone
        enum role
        timestamp created_at
    }

    CATEGORIES {
        int id PK
        varchar category_name
        varchar slug UK
        text description
        varchar image
        timestamp created_at
    }

    BIKES {
        int id PK
        int category_id FK
        varchar bike_name
        varchar brand
        decimal price
        varchar engine
        varchar max_power
        varchar max_torque
        varchar mileage
        varchar fuel_capacity
        varchar transmission
        varchar brakes
        varchar color
        varchar image
        text description
        int stock
        boolean is_featured
        timestamp created_at
    }

    CART {
        int id PK
        int user_id FK
        int bike_id FK
        int quantity
        timestamp added_at
    }

    ORDERS {
        int id PK
        varchar order_number UK
        int user_id FK
        decimal total_amount
        enum order_status
        enum payment_status
        text shipping_address
        varchar city
        varchar pincode
        varchar phone
        text notes
        timestamp created_at
    }

    ORDER_ITEMS {
        int id PK
        int order_id FK
        int bike_id FK
        int quantity
        decimal price
    }

    PAYMENTS {
        int id PK
        int order_id FK
        varchar payment_method
        varchar transaction_id
        decimal amount
        enum payment_status
        timestamp paid_at
    }

    INQUIRIES {
        int id PK
        varchar name
        varchar email
        varchar phone
        varchar subject
        text message
        enum status
        timestamp created_at
    }
```

### Table Definitions Summary:
1. **`users`**: Stores user profiles. Role flag differentiates `customer` and `admin`.
2. **`categories`**: Classifies motorcycles (e.g., Cruiser, Sports, Commuter, Adventure, Tourer).
3. **`bikes`**: Core product table containing comprehensive mechanical specifications, pricing, stock count, and images.
4. **`cart`**: Persistent shopping cart linking customer IDs to bikes with quantity limits.
5. **`orders`**: Master booking table holding customer shipping details, totals, and overall fulfillment status.
6. **`order_items`**: Line items capturing bike ID, historical purchase price, and quantity at the time of booking.
7. **`payments`**: Payment audit records capturing simulated gateway response, transaction reference, and timestamp.
8. **`inquiries`**: Feedback, test-ride bookings, and contact inquiries for administrator follow-up.

---

## 5. Request Lifecycle & Application Flow

### 5.1 Public / Customer Order Flow
1. **Catalog Browsing**: Customer navigates `bikes.php`. The controller fetches active bikes using dynamic SQL filters (`WHERE category_id = :cat AND brand = :brand AND price BETWEEN :min AND :max`).
2. **Cart Management**: Customer clicks "Add to Booking Cart". The server checks if the user is authenticated; if logged in, records or updates the item in `cart`.
3. **Checkout Initiation**: In `checkout.php`, the server calculates order totals, verifies inventory (`stock >= quantity`), and presents payment options.
4. **Atomic Order Placement**:
   - Begins a database transaction: `$pdo->beginTransaction()`.
   - Inserts master record into `orders`.
   - Inserts each cart item into `order_items`.
   - Decrements `stock` in `bikes` table (`stock = stock - :quantity`).
   - Inserts record into `payments`.
   - Clears customer's items from `cart`.
   - Commits transaction: `$pdo->commit()`.
5. **Order Confirmation**: Customer is redirected to `order_confirmation.php?id={order_id}` with full booking receipt.

### 5.2 Admin Authentication & Route Protection
1. All files under `/admin/` (except `admin/login.php`) require `includes/admin_guard.php`.
2. `admin_guard.php` inspects `$_SESSION['user_role'] === 'admin'`.
3. If unauthorized, the user is redirected to `admin/login.php` with a flash error alert.

---

## 6. Security Architecture

1. **Defense-in-Depth against SQL Injection**:
   - Zero raw query concatenation.
   - All dynamic parameters passed via PDO prepared statements:
     ```php
     $stmt = $pdo->prepare("SELECT * FROM bikes WHERE id = :id AND stock > 0");
     $stmt->execute(['id' => $bikeId]);
     $bike = $stmt->fetch();
     ```
2. **XSS Protection**:
   - Output helper function `e($string)` wrapping `htmlspecialchars($string, ENT_QUOTES, 'UTF-8')` applied to all dynamic variables printed into HTML.
3. **Credential Storage**:
   - Safe hashing using `password_hash($password, PASSWORD_DEFAULT)` and verification with `password_verify($password, $hash)`.
4. **Secure File Upload Pipeline**:
   - File extensions validated against strict whitelist (`jpg`, `jpeg`, `png`, `webp`).
   - MIME type verified with `mime_content_type()`.
   - Cryptographically random unique filenames generated via `bin2hex(random_bytes(8))` to prevent file overwrite attacks and path traversal.
