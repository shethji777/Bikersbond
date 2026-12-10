# BikersBond — Visual Design System & Aesthetics Guide

---

## 1. Design Concept & Brand Identity

### 1.1 Brand Philosophy
**BikersBond** embodies the spirit of freedom, mechanical precision, adrenaline, and brotherhood on two wheels. The visual interface is designed to make an unforgettable first impression on college evaluators and riders alike.

* **Core Mood**: Sleek, aggressive, modern, and high-octane.
* **Style Direction**: **Carbon Dark Mode** with vibrant **Flame Amber / Turbo Orange** accents, glowing borders, frosted glass surfaces (glassmorphism), and tactile micro-interactions.

---

## 2. Color Palette & Design Tokens

The application uses custom CSS variables defined at the `:root` level in `assets/css/style.css`.

### 2.1 Primary & Accent Palette
| Token Name | Hex Code | Visual Swatch Role |
| :--- | :--- | :--- |
| `--color-primary` | `#FF5500` | **Turbo Orange**: Primary brand color, main CTA buttons, active links, glow highlights. |
| `--color-primary-hover`| `#FF6B2B` | Lighter flame orange for button hover states. |
| `--color-primary-glow` | `rgba(255, 85, 0, 0.35)`| Soft radiant shadow for buttons and featured cards. |
| `--color-accent` | `#00D2FF` | **Electric Cyan**: Used for technical specification pills, torque tags, and live indicators. |
| `--color-gold` | `#FFB703` | **Racing Gold**: Star ratings, premium badges, and top-tier bike indicators. |

### 2.2 Backgrounds & Elevation Surfaces
| Token Name | Hex Code | Visual Swatch Role |
| :--- | :--- | :--- |
| `--bg-base` | `#0B0E14` | Deepest Carbon Black / Obsidian (main page canvas background). |
| `--bg-surface` | `#141822` | Dark Charcoal Slate (used for cards, navbars, and modal backgrounds). |
| `--bg-surface-elevated`| `#1D2331`| Elevated surface for dropdowns, form controls, and card headers. |
| `--bg-glass` | `rgba(20, 24, 34, 0.75)` | Frosted glass with `backdrop-filter: blur(12px)` for sticky nav and modals. |

### 2.3 Borders & Dividers
| Token Name | Hex Code | Description |
| :--- | :--- | :--- |
| `--border-subtle` | `rgba(255, 255, 255, 0.08)` | Standard card borders and input borders. |
| `--border-focus` | `#FF5500` | Focused input border glow. |
| `--border-glow` | `rgba(255, 85, 0, 0.4)` | Highlighted card perimeter border. |

### 2.4 Typography Colors
| Token Name | Hex Code | Description |
| :--- | :--- | :--- |
| `--text-main` | `#FFFFFF` | Pure white for headers, card titles, and high-contrast text. |
| `--text-secondary`| `#A0AEC0` | Neutral light gray for specifications, subtitles, and descriptions. |
| `--text-muted` | `#64748B` | Subtle slate gray for timestamps, breadcrumbs, and placeholder text. |

### 2.5 Semantic & Status Indicators
| Status | Hex Code | Background Tint | Usage |
| :--- | :--- | :--- | :--- |
| **Success** | `#10B981` (Emerald) | `rgba(16, 185, 129, 0.15)` | In Stock, Confirmed Order, Payment Paid. |
| **Warning** | `#F59E0B` (Amber) | `rgba(245, 158, 11, 0.15)` | Pending Booking, Low Stock Alert (<3 units). |
| **Danger** | `#EF4444` (Crimson) | `rgba(239, 68, 68, 0.15)` | Out of Stock, Order Cancelled, Validation Errors. |
| **Info** | `#3B82F6` (Cobalt) | `rgba(59, 130, 246, 0.15)` | Informational tooltips, In-Transit status. |

---

## 3. Typography & Font Hierarchy

### 3.1 Font Families
* **Heading Font**: `'Outfit', 'Poppins', sans-serif` — Modern, geometric, bold, with high-energy automotive presence.
* **Body Font**: `'Inter', -apple-system, sans-serif` — Extremely clean, highly legible on screens of all densities.
* **Technical & Numeric Font**: `'JetBrains Mono', 'Roboto Mono', monospace` — For prices, CC metrics, engine displacement, and order IDs.

### 3.2 Type Scale
```css
--font-h1: clamp(2.25rem, 4vw, 3.5rem);   /* Main Hero Headline (700 Bold) */
--font-h2: clamp(1.75rem, 3vw, 2.25rem);  /* Section Titles (700 Bold) */
--font-h3: clamp(1.25rem, 2vw, 1.5rem);   /* Card Titles & Specs Headers (600 Semi-Bold) */
--font-body: 1rem;                         /* Regular Paragraphs & Form Fields (400 Regular) */
--font-small: 0.875rem;                    /* Badges, Labels & Secondary Text (500 Medium) */
--font-micro: 0.75rem;                     /* Spec labels, Timestamps (600 Bold Uppercase) */
```

---

## 4. UI Components & Visual Patterns

### 4.1 Buttons
* **Primary Button (`.btn-primary`)**:
  - Background: Linear gradient (`linear-gradient(135deg, #FF5500 0%, #E04000 100%)`).
  - Text: `#FFFFFF`, font-weight `600`, letter-spacing `0.5px`.
  - Border-radius: `10px` or `50px` (pill style).
  - Hover effect: `transform: translateY(-2px)`, shadow `0 8px 24px rgba(255, 85, 0, 0.4)`.
* **Secondary / Outline Button (`.btn-outline`)**:
  - Border: `1px solid var(--border-subtle)`.
  - Background: `rgba(255, 255, 255, 0.03)`.
  - Hover: Border color turns to `#FF5500`, background `rgba(255, 85, 0, 0.1)`.

### 4.2 Motorcycle Product Card (`.bike-card`)
* **Geometry**: Rounded corners (`16px`), border `1px solid rgba(255, 255, 255, 0.07)`.
* **Background**: Solid surface `#141822` transitioning smoothly into elevated `#1A202E` on hover.
* **Interactive Hover**:
  - `transform: translateY(-6px)`.
  - Box-shadow: `0 20px 40px rgba(0, 0, 0, 0.6), 0 0 20px rgba(255, 85, 0, 0.15)`.
  - Image zooms smoothly (`transform: scale(1.05); transition: 0.4s ease`).
* **Content Stack**:
  1. Top Badge Row: Brand pill (`Royal Enfield`) + Stock status (`In Stock`).
  2. Motorcycle Photo: 16:10 aspect ratio container with gradient overlay.
  3. Model Title: e.g., *"Hunter 350 Dapper Ash"*.
  4. Quick Specs Bar: 3-column micro-grid:
     - ⚡ Displacement (`349 cc`)
     - ⛽ Mileage (`36 km/l`)
     - ⚙️ Power (`20.2 bhp`)
  5. Price & Booking Row: Formatted price (`₹ 1,74,655`) + "View & Book" button.

### 4.3 Specification Table & Detail Showcase
* Tabular presentation with alternating subtle background stripes.
* Icon prefix for every spec (Engine, Power, Torque, Fuel Tank, Transmission, Brakes).
* Large prominent "Reserve Now" sticky action bar on mobile screens.

### 4.4 Form Controls & Input Fields
* **Input Fields (`.form-control`)**:
  - Background: `#1D2331`.
  - Border: `1px solid rgba(255, 255, 255, 0.1)`.
  - Color: `#FFFFFF`.
  - Padding: `12px 16px`.
  - Focus State: Border color `#FF5500`, outline `none`, subtle glow `0 0 0 3px rgba(255, 85, 0, 0.2)`.

### 4.5 Admin Back-Office Styling
* **Sidebar Layout**: Dark asphalt column with active link indicator (flame accent left border).
* **Metric KPI Cards**: Top border accent strip, large bold statistics numeral, trend badge.
* **Data Tables**:
  - Dark header row with uppercase micro-typography.
  - Hoverable rows with smooth transition.
  - Action buttons (Edit, View, Delete) with color-coded icons.

---

## 5. Animation & Micro-Interactions

* **Transition Timing**: Standard cubic-bezier easing `all 0.25s cubic-bezier(0.16, 1, 0.3, 1)`.
* **Toast Notification**: Slides in from top-right with flame orange progress bar.
* **Hero Pulse**: Subtle glowing radial gradient in hero section simulating automotive stage lighting.
* **Page Load**: Staggered fade-up animation for catalog product cards.

---

## 6. Responsive Breakpoints

| Breakpoint | Screen Width | Layout Behavior |
| :--- | :--- | :--- |
| **Mobile (`xs`)** | `< 640px` | Single column product grid, full-width buttons, collapsible mobile drawer menu. |
| **Tablet (`md`)** | `640px - 1024px` | Two-column product grid, collapsible filter drawer, compact admin sidebar. |
| **Desktop (`lg`)** | `1024px - 1440px`| Three-column product grid, persistent sticky filter sidebar, full admin layout. |
| **Wide Screen (`xl`)**| `> 1440px` | Centered container max-width `1320px` with generous white-space. |
