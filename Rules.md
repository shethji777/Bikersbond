# BikersBond — AI Development Rules & Guardrails

---

## 1. Core Mission & Technical Constraints

These rules are strict operational boundaries for any AI or developer contributing to the **BikersBond** repository. The project is an academic college project running in a standard **XAMPP environment (Apache + PHP 8 + MySQL on Windows)**.

### 1.1 Permitted Technologies
* **Frontend Structure**: Semantic HTML5 exclusively.
* **Frontend Styling**: **Vanilla CSS3** with modern features (CSS Custom Properties / Variables, Flexbox, CSS Grid, Glassmorphic effects, standard CSS animations).
* **Client Scripting**: **Modern Vanilla JavaScript (ES6+)** without external heavy runtimes.
* **Backend**: **Native PHP 8.x** with standard libraries.
* **Database**: **MySQL / MariaDB** via **PHP PDO (PHP Data Objects)**.
* **Icons**: Inline SVGs or lightweight CDN font icons (FontAwesome / Lucide icons CDN).

### 1.2 Prohibited Technologies & Practices
* ❌ **DO NOT USE Tailwind CSS, Bootstrap, or other CSS frameworks** unless explicitly requested by the user. Rely on the custom Vanilla CSS design system.
* ❌ **DO NOT USE Node.js, npm, Webpack, Vite, or frontend build pipelines** for running the website. The project must be served directly by Apache in `c:/xampp/htdocs/BikersBond/`.
* ❌ **DO NOT USE React, Vue, Angular, or external Single-Page-App frameworks**.
* ❌ **DO NOT USE Composer or external PHP dependencies** that require vendor autoloaders unless explicitly directed. Use native PHP functions and modular includes.
* ❌ **DO NOT USE deprecated PHP database extensions** (e.g., `mysql_connect`, `mysqli` procedural calls). Only use **PDO**.

---

## 2. Database & SQL Integrity Rules

1. **Mandatory Prepared Statements**:
   - **Zero String Concatenation in Queries**: Writing SQL such as `"SELECT * FROM users WHERE email = '$email'"` is **STRICTLY PROHIBITED**.
   - Every query with user inputs must use `$pdo->prepare()` with named parameters (`:param`) and `$stmt->execute([':param' => $value])`.
2. **Transaction Integrity**:
   - Any multi-step data modification (such as placing an order which creates an order record, creates order items, logs payment, and reduces bike inventory) **MUST** be wrapped in:
     ```php
     try {
         $pdo->beginTransaction();
         // ... operations ...
         $pdo->commit();
     } catch (Exception $e) {
         $pdo->rollBack();
         // handle error gracefully
     }
     ```
3. **Database Credentials Safety**:
   - Database credentials (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`) must reside strictly in `config/database.php`.
   - Never hardcode database credentials in controllers, partials, or views.
4. **Relational Constraints**:
   - Foreign keys must be preserved. Never disable foreign key checks (`FOREIGN_KEY_CHECKS = 0`) in application code.

---

## 3. Security & Validation Rules

1. **Cross-Site Scripting (XSS) Prevention**:
   - Every variable rendered in HTML output must pass through a sanitizing helper:
     ```php
     function e($data) {
         return htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8');
     }
     ```
   - Never print raw `$_POST`, `$_GET`, or unescaped database values into HTML tags or attributes.
2. **Authentication & Password Storage**:
   - Passwords must be hashed using `password_hash($password, PASSWORD_DEFAULT)`.
   - Never use MD5, SHA1, or plaintext storage under any circumstances.
   - Verify passwords using `password_verify($password, $storedHash)`.
3. **Session Management & Access Control**:
   - Always call `session_start()` before accessing `$_SESSION`.
   - Call `session_regenerate_id(true)` upon successful user login to prevent session fixation.
   - Guard all `/admin/` scripts with `includes/admin_guard.php`. If `$_SESSION['user_role'] !== 'admin'`, terminate execution immediately and redirect to `admin/login.php`.
4. **File Upload Hardening**:
   - Do not trust `$_FILES['image']['name']`.
   - Validate file MIME type using `mime_content_type($_FILES['image']['tmp_name'])`.
   - Whitelist only `image/jpeg`, `image/png`, and `image/webp`.
   - Generate unique, randomized filenames using `uniqid('bike_', true) . '.' . $extension`.
   - Set maximum file size limit to 5MB.

---

## 4. Code Organization & Architecture Rules

1. **Clean Separation of Concerns**:
   - Handle backend processing (session checks, POST handling, validation, database queries) at the top of the PHP file **before** HTML rendering.
   - If a POST action succeeds, follow the **Post/Redirect/Get (PRG)** pattern: set a session flash message and redirect (`header("Location: ..."); exit;`) to avoid duplicate form submissions on page refresh.
2. **Modular Layouts**:
   - Header, navigation bar, and footer must not be copied across multiple files.
   - Use `require_once __DIR__ . '/includes/header.php'` and `require_once __DIR__ . '/includes/footer.php'`.
3. **User-Friendly Error Handling**:
   - Do not expose raw database errors, stack traces, or server file paths to end-users in production.
   - Catch PDO exceptions and provide helpful flash error messages (e.g., *"Unable to process booking. Please verify your details and try again."*).
   - Log raw errors locally to a log file or PHP error log.

---

## 5. UI/UX & Design Guidelines

1. **Aesthetic Excellence (College Project Standard)**:
   - The design must look state-of-the-art: dark mode motorcycle aesthetic with vibrant accents (Flame Amber / Racing Orange), clean typography, rounded cards, subtle glassmorphism, and micro-interactions on hover.
   - No generic plain white backgrounds with basic default blue buttons.
2. **Responsive Mobile-First Support**:
   - Every page must render seamlessly across smartphone screens (<600px), tablets (600px–1024px), and desktops (>1024px).
   - Navigation bar must support a mobile hamburger toggle.
3. **No Broken Placeholders**:
   - Bike cards must never display broken image icons. Provide a stylish SVG/CSS fallback image if an image file is absent.

---

## 6. What the AI Should & Shouldn't Do

### ✅ What the AI SHOULD Do:
* Write clean, self-documenting code with informative comments explaining logic for college evaluators.
* Test code by verifying syntax and structure.
* Keep files self-contained, easy to understand, and well-organized.
* Ensure every form has matching client-side and server-side validation.
* Provide clear SQL seed data with realistic motorcycle specifications.

### ❌ What the AI SHOULD NOT Do:
* Do not introduce external dependencies that require command-line build tools.
* Do not overwrite working code without checking its dependencies.
* Do not leave TODOs or stub functions for critical workflows (e.g., checkout or admin CRUD). Every feature should be functional and demonstrable.
