<?php
$pageTitle = 'Add New Motorcycle';
$pageHeading = 'Add Motorcycle to Showroom';
require_once __DIR__ . '/header.php';

$errors = [];
$categories = $pdo->query("SELECT id, category_name FROM categories ORDER BY category_name ASC")->fetchAll();

$geminiKey = getSetting('gemini_api_key', '');
$olxKey    = getSetting('olx_api_key', '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token. Please try again.';
    }

    $bikeName      = trim($_POST['bike_name'] ?? '');
    $brand         = trim($_POST['brand'] ?? '');
    $categoryId    = (int)($_POST['category_id'] ?? 0);
    $price         = (float)($_POST['price'] ?? 0);
    $stock         = (int)($_POST['stock'] ?? 1);
    $isFeatured    = isset($_POST['is_featured']) ? 1 : 0;
    $engine        = trim($_POST['engine'] ?? '');
    $maxPower      = trim($_POST['max_power'] ?? '');
    $maxTorque     = trim($_POST['max_torque'] ?? '');
    $mileage       = trim($_POST['mileage'] ?? '');
    $fuelCapacity  = trim($_POST['fuel_capacity'] ?? '');
    $transmission  = trim($_POST['transmission'] ?? '6-Speed Manual');
    $brakes        = trim($_POST['brakes'] ?? 'Dual Channel ABS');
    $color         = trim($_POST['color'] ?? 'Matte Black');
    $description   = trim($_POST['description'] ?? '');

    // Validation
    if (empty($bikeName))     $errors[] = 'Motorcycle model name is required.';
    if (empty($brand))        $errors[] = 'Brand name is required.';
    if ($categoryId <= 0)     $errors[] = 'Please select a valid motorcycle category.';
    if ($price <= 0)          $errors[] = 'Price must be greater than zero.';
    if ($stock < 0)           $errors[] = 'Stock cannot be negative.';
    if (empty($engine))       $errors[] = 'Engine specifications are required.';

    // Image Handling
    $imagePath = 'assets/images/bikes/placeholder_bike.svg';

    // 1. Direct file upload
    if (!empty($_FILES['image_file']['name'])) {
        $file = $_FILES['image_file'];
        if ($file['error'] === UPLOAD_ERR_OK) {
            $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'svg'];
            $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if (!in_array($fileExt, $allowedExts)) {
                $errors[] = 'Invalid image format. Allowed formats: JPG, PNG, WEBP, SVG.';
            } else {
                $newFilename = 'bike_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $fileExt;
                $targetPath = BASE_PATH . '/assets/images/bikes/' . $newFilename;

                if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                    $imagePath = 'assets/images/bikes/' . $newFilename;
                } else {
                    $errors[] = 'Failed to save uploaded image. Check directory permissions.';
                }
            }
        } else {
            $errors[] = 'Error uploading file. Code: ' . $file['error'];
        }
    } 
    // 2. Custom path or Auto-filled image / URL
    elseif (!empty($_POST['custom_image_path'])) {
        $rawPath = trim($_POST['custom_image_path']);

        // Check if external web URL
        if (preg_match('/^https?:\/\//i', $rawPath)) {
            $ctx = stream_context_create([
                'http' => ['timeout' => 6, 'user_agent' => 'Mozilla/5.0 BikersBond/1.0'],
                'ssl'  => ['verify_peer' => false, 'verify_peer_name' => false]
            ]);
            $downloadedData = @file_get_contents($rawPath, false, $ctx);
            if ($downloadedData !== false && strlen($downloadedData) > 500) {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->buffer($downloadedData);
                $ext = match($mime) {
                    'image/png' => 'png',
                    'image/webp' => 'webp',
                    'image/svg+xml' => 'svg',
                    default => 'jpg'
                };
                $savedName = 'bike_' . time() . '_' . substr(md5(uniqid()), 0, 6) . '.' . $ext;
                file_put_contents(BASE_PATH . '/assets/images/bikes/' . $savedName, $downloadedData);
                $imagePath = 'assets/images/bikes/' . $savedName;
            } else {
                $imagePath = $rawPath;
            }
        } else {
            $imagePath = $rawPath;
        }
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO bikes (
                    category_id, bike_name, brand, price, engine, max_power, max_torque, 
                    mileage, fuel_capacity, transmission, brakes, color, image, description, stock, is_featured
                ) VALUES (
                    :cat, :name, :brand, :price, :engine, :power, :torque, 
                    :mileage, :fuel, :trans, :brakes, :color, :img, :descr, :stock, :featured
                )
            ");

            $stmt->execute([
                ':cat'      => $categoryId,
                ':name'     => $bikeName,
                ':brand'    => $brand,
                ':price'    => $price,
                ':engine'   => $engine,
                ':power'    => $maxPower,
                ':torque'   => $maxTorque,
                ':mileage'  => $mileage,
                ':fuel'     => $fuelCapacity,
                ':trans'    => $transmission,
                ':brakes'   => $brakes,
                ':color'    => $color,
                ':img'      => $imagePath,
                ':descr'    => $description,
                ':stock'    => $stock,
                ':featured' => $isFeatured
            ]);

            setFlash('success', 'Motorcycle "' . $bikeName . '" added successfully to catalog!');
            redirect('admin/bikes.php');
        } catch (Exception $e) {
            $errors[] = 'Database Error: ' . $e->getMessage();
        }
    }
}
?>

<div style="margin-bottom: 20px;">
  <a href="<?= SITE_URL ?>/admin/bikes.php" style="color:var(--text-secondary); font-size:0.88rem; display:inline-flex; align-items:center; gap:6px;">
    &larr; Back to Motorcycle Inventory
  </a>
</div>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger" style="margin-bottom:20px;">
    <ul style="margin-left: 20px;">
      <?php foreach ($errors as $e): ?>
        <li><?= e($e) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<!-- ⚡ SMART AUTO-FILL CARD WITH API INTEGRATIONS -->
<div class="admin-card" style="border: 2px solid var(--color-primary); background: #FFFFFF; box-shadow: var(--shadow-md);">
  <div class="admin-card-header" style="background: linear-gradient(90deg, rgba(0,87,255,0.08) 0%, rgba(217,119,6,0.06) 100%); border-bottom: 1px solid var(--admin-border);">
    <div style="display:flex; align-items:center; gap:12px;">
      <span style="font-size:1.5rem;">⚡</span>
      <div>
        <div style="font-weight:800; font-size:1.1rem; color:var(--text-main);">Smart Auto-Fill: Real Specs, Photos & API Hub</div>
        <div style="font-size:0.82rem; color:var(--text-secondary);">Populate all motorcycle details and real photos instantly using Showroom Presets, <strong>Google Gemini AI</strong>, or <strong>OLX Marketplace</strong>.</div>
      </div>
    </div>
    <div style="display:flex; gap:8px;">
      <a href="<?= SITE_URL ?>/admin/settings.php" class="btn btn-sm btn-outline" style="background:#fff; font-size:0.75rem; gap:4px;" title="Configure API Keys">
        ⚙️ Manage API Keys
      </a>
    </div>
  </div>

  <div class="admin-card-body">
    <!-- Mode Switcher Tabs -->
    <div style="display:flex; gap:10px; border-bottom:1px solid var(--admin-border); padding-bottom:14px; margin-bottom:18px; flex-wrap:wrap;">
      <button type="button" class="btn btn-sm btn-primary mode-tab-btn" data-target="tab-presets" style="font-weight:700;">
        ⚡ Built-in Presets (20+ Real Models)
      </button>
      <button type="button" class="btn btn-sm btn-outline mode-tab-btn" data-target="tab-gemini" style="background:#fff; font-weight:700;">
        🤖 Google Gemini AI Auto-Fill
      </button>
      <button type="button" class="btn btn-sm btn-outline mode-tab-btn" data-target="tab-olx" style="background:#fff; font-weight:700;">
        🛒 OLX Marketplace Search
      </button>
    </div>

    <!-- TAB 1: PRESETS -->
    <div id="tab-presets" class="mode-tab-content">
      <div style="display:grid; grid-template-columns: 1.8fr 1fr; gap:16px; align-items:flex-end;">
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label" style="font-weight:700; color:var(--text-main);">Choose Motorcycle from Pre-configured Catalog:</label>
          <select id="presetBikeSelect" class="form-control" style="font-size:0.95rem; padding:11px 14px; font-weight:600; border-color:var(--color-primary);">
            <option value="">-- Select a Motorcycle to Auto-Fill --</option>
            <optgroup label="👑 Royal Enfield & Jawa Cruisers">
              <option value="jawa42bobber">Jawa 42 Bobber Black Mirror (Bobber &bull; 334cc &bull; 29.9 bhp)</option>
              <option value="himalayan450">Royal Enfield Himalayan 450 Sherpa (Adventure &bull; 452cc &bull; 40 bhp)</option>
              <option value="classic350">Royal Enfield Classic 350 Reborn (Cruiser &bull; 349cc &bull; 20.2 bhp)</option>
              <option value="hunter350">Royal Enfield Hunter 350 Dapper (Roadster &bull; 349cc &bull; 20.2 bhp)</option>
              <option value="gt650">Royal Enfield Continental GT 650 Cafe Racer (Twin &bull; 648cc &bull; 47 bhp)</option>
            </optgroup>
            <optgroup label="⚡ Yamaha & Kawasaki (Sport & Superbike)">
              <option value="mt15v2">Yamaha MT-15 V2 Deluxe (Naked Sport &bull; 155cc &bull; 18.4 bhp)</option>
              <option value="r15v4">Yamaha YZF R15 V4 Racing Edition (Track &bull; 155cc &bull; 18.4 bhp)</option>
              <option value="zx10r">Kawasaki Ninja ZX-10R Superbike (WorldSBK &bull; 998cc &bull; 200 bhp)</option>
              <option value="ninja400">Kawasaki Ninja 400 KRT Edition (Twin &bull; 399cc &bull; 45 bhp)</option>
            </optgroup>
            <optgroup label="🏁 BMW Motorrad & KTM">
              <option value="s1000rr">BMW S 1000 RR M Sport (Superbike &bull; 999cc &bull; 206.5 bhp)</option>
              <option value="bmwg310">BMW G 310 GS Adventure (Adventure &bull; 313cc &bull; 34 bhp)</option>
              <option value="ktm390">KTM 390 Duke Gen-3 (Corner Rocket &bull; 399cc &bull; 45.3 bhp)</option>
            </optgroup>
            <optgroup label="🌟 Triumph, Harley & Suzuki">
              <option value="speed400">Triumph Speed 400 Modern Classic (Roadster &bull; 398cc &bull; 39.5 bhp)</option>
              <option value="hdx440">Harley-Davidson X440 Denim (Cruiser &bull; 440cc &bull; 27 bhp)</option>
              <option value="hayabusa">Suzuki Hayabusa GSX1300R Hyper-Tourer (1340cc &bull; 190 bhp)</option>
            </optgroup>
            <optgroup label="🏍️ Honda, TVS & Everyday Commuters">
              <option value="cb350">Honda H'ness CB350 Legacy (Classic &bull; 348cc &bull; 20.8 bhp)</option>
              <option value="rr310">TVS Apache RR 310 BTO (Racing &bull; 312cc &bull; 34 bhp)</option>
              <option value="ns200">Bajaj Pulsar NS200 Dual ABS (Street &bull; 199.5cc &bull; 24.5 bhp)</option>
              <option value="splendor">Hero Splendor Plus XTEC (Mileage 65 km/l &bull; 97cc)</option>
            </optgroup>
          </select>
        </div>

        <div>
          <button type="button" class="btn btn-primary" id="btnApplyPreset" style="width:100%; padding:12px; gap:8px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
            Load Specs & Real Photo
          </button>
        </div>
      </div>

      <!-- Quick Click Model Pills -->
      <div style="margin-top:14px; display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
        <span style="font-size:0.75rem; color:var(--text-muted); font-weight:700; text-transform:uppercase;">Quick Pick:</span>
        <button type="button" class="btn btn-sm btn-outline quick-pill" data-id="jawa42bobber" style="padding:4px 10px; font-size:0.75rem; background:#fff; border-color:var(--color-primary); color:var(--color-primary); font-weight:700;">⚡ Jawa 42 Bobber</button>
        <button type="button" class="btn btn-sm btn-outline quick-pill" data-id="himalayan450" style="padding:4px 10px; font-size:0.75rem; background:#fff;">⚡ Himalayan 450</button>
        <button type="button" class="btn btn-sm btn-outline quick-pill" data-id="mt15v2" style="padding:4px 10px; font-size:0.75rem; background:#fff;">⚡ MT-15 V2</button>
        <button type="button" class="btn btn-sm btn-outline quick-pill" data-id="classic350" style="padding:4px 10px; font-size:0.75rem; background:#fff;">⚡ Classic 350</button>
        <button type="button" class="btn btn-sm btn-outline quick-pill" data-id="speed400" style="padding:4px 10px; font-size:0.75rem; background:#fff;">⚡ Speed 400</button>
        <button type="button" class="btn btn-sm btn-outline quick-pill" data-id="zx10r" style="padding:4px 10px; font-size:0.75rem; background:#fff;">⚡ Ninja ZX-10R</button>
        <button type="button" class="btn btn-sm btn-outline quick-pill" data-id="s1000rr" style="padding:4px 10px; font-size:0.75rem; background:#fff;">⚡ BMW S1000RR</button>
        <button type="button" class="btn btn-sm btn-outline quick-pill" data-id="cb350" style="padding:4px 10px; font-size:0.75rem; background:#fff;">⚡ Honda CB350</button>
      </div>
    </div>

    <!-- TAB 2: GOOGLE GEMINI AI -->
    <div id="tab-gemini" class="mode-tab-content" style="display:none;">
      <div style="background: rgba(0, 87, 255, 0.04); border: 1px solid rgba(0, 87, 255, 0.2); border-radius: var(--radius-sm); padding: 18px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; flex-wrap:wrap; gap:8px;">
          <div style="font-weight:700; color:var(--color-primary); font-size:0.95rem;">
            🤖 Google Gemini 1.5 Flash AI Motorcycle Intelligence
          </div>
          <div>
            <?php if (!empty($geminiKey)): ?>
              <span class="status-pill completed" style="font-size:0.72rem;">Gemini Key Active</span>
            <?php else: ?>
              <a href="<?= SITE_URL ?>/admin/settings.php" class="status-pill pending" style="font-size:0.72rem; text-decoration:underline;">Click to Add Gemini Key</a>
            <?php endif; ?>
          </div>
        </div>

        <div style="display:grid; grid-template-columns: 2fr 1fr; gap:14px; align-items:center;">
          <div>
            <input type="text" id="geminiQueryInput" class="form-control" placeholder="Enter ANY motorcycle model (e.g. Ducati Panigale V4, Ather 450X, Triumph Scrambler 400X, Ninja H2)..." style="font-size:0.95rem;">
          </div>
          <div>
            <button type="button" id="btnRunGemini" class="btn btn-primary" style="width:100%; padding:10px; gap:6px;">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 2v20M2 12h20M4.93 4.93l14.14 14.14M4.93 19.07l14.14-14.14"/></svg>
              Generate with Gemini AI
            </button>
          </div>
        </div>

        <div id="geminiLoading" style="display:none; margin-top:12px; font-size:0.85rem; color:var(--color-primary); font-weight:600;">
          ⏳ Google Gemini AI is compiling motorcycle specifications & pricing... Please wait.
        </div>
      </div>
    </div>

    <!-- TAB 3: OLX MARKETPLACE -->
    <div id="tab-olx" class="mode-tab-content" style="display:none;">
      <div style="background: rgba(217, 119, 6, 0.04); border: 1px solid rgba(217, 119, 6, 0.2); border-radius: var(--radius-sm); padding: 18px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; flex-wrap:wrap; gap:8px;">
          <div style="font-weight:700; color:#B45309; font-size:0.95rem;">
            🛒 OLX Marketplace Live Search & Photos
          </div>
          <div>
            <?php if (!empty($olxKey)): ?>
              <span class="status-pill completed" style="font-size:0.72rem;">OLX Key Active</span>
            <?php else: ?>
              <a href="<?= SITE_URL ?>/admin/settings.php" class="status-pill pending" style="font-size:0.72rem; text-decoration:underline;">Click to Set OLX Key</a>
            <?php endif; ?>
          </div>
        </div>

        <div style="display:grid; grid-template-columns: 2fr 1fr; gap:14px; align-items:center;">
          <div>
            <input type="text" id="olxQueryInput" class="form-control" placeholder="Search OLX for live listings (e.g. Royal Enfield Hunter 350, KTM Duke, Yamaha R15)..." style="font-size:0.95rem;">
          </div>
          <div>
            <button type="button" id="btnRunOlx" class="btn btn-secondary" style="width:100%; padding:10px; gap:6px; background:#D97706; color:#fff; border-color:#D97706;">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
              Search OLX Listings
            </button>
          </div>
        </div>

        <div id="olxResultsContainer" style="display:none; margin-top:16px;"></div>
      </div>
    </div>

    <!-- Feedback notification -->
    <div id="autoFillFeedback" class="alert alert-success" style="display:none; margin-top:14px; margin-bottom:0; font-size:0.88rem; padding:10px 16px;"></div>
  </div>
</div>

<!-- MAIN FORM -->
<div class="admin-card">
  <div class="admin-card-header">
    <div class="admin-card-title">Motorcycle Specifications & Pricing</div>
  </div>

  <div class="admin-card-body">
    <form action="<?= SITE_URL ?>/admin/bike_add.php" method="POST" enctype="multipart/form-data" id="bikeAddForm">
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

      <!-- Basic Specs -->
      <div class="admin-form-grid-3">
        <div class="form-group">
          <label class="form-label" for="bike_name">Motorcycle Model Name *</label>
          <input type="text" id="bike_name" name="bike_name" class="form-control" placeholder="e.g. Hunter 350 Dapper" value="<?= e($_POST['bike_name'] ?? '') ?>" required>
        </div>

        <div class="form-group">
          <label class="form-label" for="brand">Brand / Manufacturer *</label>
          <input type="text" id="brand" name="brand" class="form-control" placeholder="e.g. Royal Enfield, Yamaha, Kawasaki" value="<?= e($_POST['brand'] ?? '') ?>" required>
        </div>

        <div class="form-group">
          <label class="form-label" for="category_id">Category *</label>
          <select id="category_id" name="category_id" class="form-control" required>
            <option value="">Select Category</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= $cat['id'] ?>" <?= (int)($_POST['category_id'] ?? 0) === (int)$cat['id'] ? 'selected' : '' ?>>
                <?= e($cat['category_name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="admin-form-grid-3">
        <div class="form-group">
          <label class="form-label" for="price">Ex-Showroom Price (<?= CURRENCY_SYMBOL ?>) *</label>
          <input type="number" step="0.01" id="price" name="price" class="form-control" placeholder="174655.00" value="<?= e($_POST['price'] ?? '') ?>" required>
        </div>

        <div class="form-group">
          <label class="form-label" for="stock">Available Stock Units *</label>
          <input type="number" id="stock" name="stock" class="form-control" placeholder="5" value="<?= e($_POST['stock'] ?? '5') ?>" min="0" required>
        </div>

        <div class="form-group" style="display:flex; flex-direction:column; justify-content:center;">
          <label class="form-label">Promote on Homepage</label>
          <label style="display:inline-flex; align-items:center; gap:10px; cursor:pointer; margin-top:6px;">
            <input type="checkbox" name="is_featured" value="1" <?= isset($_POST['is_featured']) ? 'checked' : '' ?> style="width:18px; height:18px; accent-color:var(--color-primary);">
            <span style="font-size:0.9rem; font-weight:600;">Mark as Featured Motorcycle</span>
          </label>
        </div>
      </div>

      <hr style="border:none; border-top:1px solid var(--admin-border); margin:24px 0;">

      <h4 style="font-family:var(--font-heading); margin-bottom:18px; color:var(--text-main);">Technical Specifications</h4>

      <div class="admin-form-grid-3">
        <div class="form-group">
          <label class="form-label" for="engine">Engine Displacement & Details *</label>
          <input type="text" id="engine" name="engine" class="form-control" placeholder="e.g. 349.34 cc, Single Cylinder, 4-Stroke" value="<?= e($_POST['engine'] ?? '') ?>" required>
        </div>

        <div class="form-group">
          <label class="form-label" for="max_power">Max Power</label>
          <input type="text" id="max_power" name="max_power" class="form-control" placeholder="e.g. 20.2 bhp @ 6100 rpm" value="<?= e($_POST['max_power'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="max_torque">Max Torque</label>
          <input type="text" id="max_torque" name="max_torque" class="form-control" placeholder="e.g. 27 Nm @ 4000 rpm" value="<?= e($_POST['max_torque'] ?? '') ?>">
        </div>
      </div>

      <div class="admin-form-grid-3">
        <div class="form-group">
          <label class="form-label" for="mileage">Estimated Mileage (km/l)</label>
          <input type="text" id="mileage" name="mileage" class="form-control" placeholder="e.g. 36.2 km/l" value="<?= e($_POST['mileage'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="fuel_capacity">Fuel Tank Capacity</label>
          <input type="text" id="fuel_capacity" name="fuel_capacity" class="form-control" placeholder="e.g. 13 Litres" value="<?= e($_POST['fuel_capacity'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="transmission">Transmission</label>
          <input type="text" id="transmission" name="transmission" class="form-control" placeholder="e.g. 5-Speed Manual" value="<?= e($_POST['transmission'] ?? '6-Speed Manual') ?>">
        </div>
      </div>

      <div class="admin-form-grid-2">
        <div class="form-group">
          <label class="form-label" for="brakes">Braking System</label>
          <input type="text" id="brakes" name="brakes" class="form-control" placeholder="e.g. Dual Channel ABS with Disc Brakes" value="<?= e($_POST['brakes'] ?? 'Dual Channel ABS') ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="color">Standard / Primary Color</label>
          <input type="text" id="color" name="color" class="form-control" placeholder="e.g. Racing Blue, Dapper Ash" value="<?= e($_POST['color'] ?? 'Matte Black') ?>">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="description">Vehicle Description & Highlights</label>
        <textarea id="description" name="description" class="form-control" rows="3" placeholder="Overview of handling, styling, ergonomics, and technology..."><?= e($_POST['description'] ?? '') ?></textarea>
      </div>

      <hr style="border:none; border-top:1px solid var(--admin-border); margin:24px 0;">

      <!-- Image Upload & Real Photo Live Preview -->
      <h4 style="font-family:var(--font-heading); margin-bottom:18px; color:var(--text-main); display:flex; align-items:center; gap:8px;">
        <span>Motorcycle Real Photo & Asset</span>
        <span class="status-pill completed" style="font-size:0.72rem;">Live Preview</span>
      </h4>

      <!-- Live Photo Preview Box -->
      <div id="photoPreviewContainer" style="display:none; margin-bottom:20px; padding:16px; background:#F8FAFC; border:1px solid var(--admin-border); border-radius:var(--radius-md);">
        <div style="font-size:0.8rem; font-weight:700; color:var(--color-primary); margin-bottom:8px; display:flex; align-items:center; gap:6px;">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 14 14"></polyline></svg>
          <span id="photoPreviewLabel">Real Motorcycle Photo Preview</span>
        </div>
        <div style="display:flex; align-items:center; gap:20px; flex-wrap:wrap;">
          <img id="liveBikePhotoPreview" src="" alt="Real Motorcycle Preview" style="max-width:280px; max-height:160px; object-fit:contain; border-radius:var(--radius-sm); background:#fff; padding:6px; border:1px solid var(--admin-border); box-shadow:var(--shadow-sm);">
          <div style="font-size:0.85rem; color:var(--text-secondary); line-height:1.6;">
            <div>✅ <strong>Photo Confirmed:</strong> Ready to be showcased in digital showroom</div>
            <div style="font-size:0.78rem; color:var(--text-muted); margin-top:4px;">You can also upload a custom file or change the path below at any time.</div>
          </div>
        </div>
      </div>

      <div class="admin-form-grid-2">
        <div class="form-group">
          <label class="form-label" for="custom_image_path">Photo Asset Path / Preset Image / URL</label>
          <input type="text" id="custom_image_path" name="custom_image_path" class="form-control" placeholder="assets/images/bikes/bike_hunter350.jpg" value="<?= e($_POST['custom_image_path'] ?? '') ?>" oninput="updateLivePhotoPreview(this.value, document.getElementById('bike_name').value)">
          <small style="color:var(--text-muted); display:block; margin-top:4px;">Auto-filled from preset/Gemini/OLX, or paste any image path or web URL</small>
        </div>

        <div class="form-group">
          <label class="form-label">Or Upload Custom Photo File (JPG, PNG, WEBP)</label>
          <input type="file" id="image_file_input" name="image_file" class="form-control" accept="image/*">
          <small style="color:var(--text-muted); display:block; margin-top:4px;">Direct upload replaces the preset photo</small>
        </div>
      </div>

      <div style="margin-top:28px; display:flex; gap:14px;">
        <button type="submit" class="btn btn-primary" style="padding:13px 32px; font-size:1rem; font-weight:700;">
          Save Motorcycle to Showroom
        </button>
        <a href="<?= SITE_URL ?>/admin/bikes.php" class="btn btn-outline" style="background:#fff;">
          Cancel
        </a>
      </div>
    </form>
  </div>
</div>

<!-- Include Presets Engine -->
<script>
  window.SITE_URL = "<?= SITE_URL ?>";
</script>
<script src="<?= SITE_URL ?>/assets/js/bike-presets.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    // 1. Tab Switching
    document.querySelectorAll('.mode-tab-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.mode-tab-btn').forEach(b => {
          b.classList.remove('btn-primary');
          b.classList.add('btn-outline');
        });
        btn.classList.remove('btn-outline');
        btn.classList.add('btn-primary');

        const target = btn.getAttribute('data-target');
        document.querySelectorAll('.mode-tab-content').forEach(c => {
          c.style.display = 'none';
        });
        const targetEl = document.getElementById(target);
        if (targetEl) targetEl.style.display = 'block';
      });
    });

    // 2. Presets Dropdown
    const select = document.getElementById('presetBikeSelect');
    const applyBtn = document.getElementById('btnApplyPreset');

    function triggerAutoFill(presetId) {
      if (!presetId) return;
      applyBikePreset(presetId);
    }

    if (select) {
      select.addEventListener('change', () => {
        triggerAutoFill(select.value);
      });
    }

    if (applyBtn && select) {
      applyBtn.addEventListener('click', () => {
        if (!select.value) {
          alert('Please select a motorcycle model from the dropdown first!');
          select.focus();
          return;
        }
        triggerAutoFill(select.value);
      });
    }

    // Quick pick pill buttons
    document.querySelectorAll('.quick-pill').forEach(btn => {
      btn.addEventListener('click', () => {
        const id = btn.getAttribute('data-id');
        if (select) select.value = id;
        triggerAutoFill(id);
      });
    });

    // 3. Google Gemini AI Generator Handler
    const btnGemini = document.getElementById('btnRunGemini');
    const geminiInput = document.getElementById('geminiQueryInput');
    const geminiLoading = document.getElementById('geminiLoading');

    if (btnGemini && geminiInput) {
      btnGemini.addEventListener('click', async () => {
        const query = geminiInput.value.trim();
        if (!query) {
          alert('Please type a motorcycle model name for Gemini AI.');
          geminiInput.focus();
          return;
        }

        geminiLoading.style.display = 'block';
        btnGemini.disabled = true;

        try {
          const res = await fetch('<?= SITE_URL ?>/admin/ajax_gemini.php?query=' + encodeURIComponent(query));
          const result = await res.json();
          geminiLoading.style.display = 'none';
          btnGemini.disabled = false;

          if (result.success && result.data) {
            const d = result.data;
            if (document.getElementById('bike_name')) document.getElementById('bike_name').value = d.bike_name || query;
            if (document.getElementById('brand')) document.getElementById('brand').value = d.brand || '';
            if (document.getElementById('price')) document.getElementById('price').value = d.price ? parseFloat(d.price).toFixed(2) : '150000.00';
            if (document.getElementById('stock')) document.getElementById('stock').value = d.stock || 5;
            if (document.getElementById('engine')) document.getElementById('engine').value = d.engine || '';
            if (document.getElementById('max_power')) document.getElementById('max_power').value = d.max_power || '';
            if (document.getElementById('max_torque')) document.getElementById('max_torque').value = d.max_torque || '';
            if (document.getElementById('mileage')) document.getElementById('mileage').value = d.mileage || '';
            if (document.getElementById('fuel_capacity')) document.getElementById('fuel_capacity').value = d.fuel_capacity || '';
            if (document.getElementById('transmission')) document.getElementById('transmission').value = d.transmission || '6-Speed Manual';
            if (document.getElementById('brakes')) document.getElementById('brakes').value = d.brakes || 'Dual Channel ABS';
            if (document.getElementById('color')) document.getElementById('color').value = d.color || 'Matte Black';
            if (document.getElementById('description')) document.getElementById('description').value = d.description || '';
            if (document.getElementById('custom_image_path')) document.getElementById('custom_image_path').value = d.image || 'assets/images/bikes/placeholder_bike.svg';

            // Match Category
            const catSelect = document.getElementById('category_id');
            if (catSelect && d.category) {
              for (let i = 0; i < catSelect.options.length; i++) {
                if (catSelect.options[i].text.toLowerCase().trim() === d.category.toLowerCase().trim()) {
                  catSelect.selectedIndex = i;
                  break;
                }
              }
            }

            if (d.image) updateLivePhotoPreview(d.image, d.bike_name);

            const feedback = document.getElementById('autoFillFeedback');
            if (feedback) {
              feedback.innerHTML = `✨ <strong>Gemini AI Auto-Filled Specs:</strong> Generated full details for <em>${d.bike_name}</em> (${d.brand || ''}).`;
              feedback.style.display = 'block';
            }
          } else {
            alert(result.message || 'Gemini could not generate details. Please check your API key in Settings.');
          }
        } catch (err) {
          geminiLoading.style.display = 'none';
          btnGemini.disabled = false;
          alert('Network or API Error: ' + err.message);
        }
      });
    }

    // 4. OLX Marketplace Search Handler
    const btnOlx = document.getElementById('btnRunOlx');
    const olxInput = document.getElementById('olxQueryInput');
    const olxContainer = document.getElementById('olxResultsContainer');

    if (btnOlx && olxInput && olxContainer) {
      btnOlx.addEventListener('click', async () => {
        const query = olxInput.value.trim() || document.getElementById('bike_name')?.value.trim();
        if (!query) {
          alert('Please enter a motorcycle name to search on OLX.');
          olxInput.focus();
          return;
        }

        olxContainer.style.display = 'block';
        olxContainer.innerHTML = '<div style="color:#B45309; font-size:0.85rem;">⏳ Searching OLX for live listings and photos...</div>';

        try {
          const res = await fetch('<?= SITE_URL ?>/admin/ajax_olx.php?query=' + encodeURIComponent(query));
          const result = await res.json();

          if (result.success && result.listings && result.listings.length > 0) {
            let html = '<div style="margin-top:10px;"><strong style="font-size:0.85rem; color:#B45309;">Found OLX Listings & Photos (Click to Use):</strong><div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:10px; margin-top:10px;">';
            result.listings.forEach(item => {
              const photo = item.main_image || 'assets/images/bikes/placeholder_bike.svg';
              html += `
                <div style="background:#fff; border:1px solid rgba(0,0,0,0.1); border-radius:6px; padding:10px; font-size:0.8rem; display:flex; flex-direction:column; justify-content:space-between;">
                  <img src="${photo}" alt="OLX Listing" style="width:100%; height:90px; object-fit:contain; background:#f8fafc; border-radius:4px; margin-bottom:6px;">
                  <div style="font-weight:700; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${item.title}</div>
                  <div style="color:var(--status-success); font-weight:700; font-size:0.85rem; margin:3px 0;">${typeof item.price === 'number' ? '₹ ' + item.price.toLocaleString('en-IN') : item.price}</div>
                  <div style="color:var(--text-muted); font-size:0.75rem;">📍 ${item.location}</div>
                  <button type="button" class="btn btn-sm btn-outline use-olx-photo-btn" data-img="${photo}" data-title="${item.title}" style="margin-top:8px; font-size:0.72rem; padding:4px;">
                    Use This Photo
                  </button>
                </div>
              `;
            });
            html += '</div></div>';
            olxContainer.innerHTML = html;

            // Bind click to use photo
            document.querySelectorAll('.use-olx-photo-btn').forEach(b => {
              b.addEventListener('click', () => {
                const img = b.getAttribute('data-img');
                const title = b.getAttribute('data-title');
                if (img) {
                  document.getElementById('custom_image_path').value = img;
                  updateLivePhotoPreview(img, title);
                  alert('Photo selected from OLX listing!');
                }
              });
            });
          } else {
            olxContainer.innerHTML = '<div style="color:var(--text-muted); font-size:0.85rem;">No listings returned. Make sure your OLX key or query is valid.</div>';
          }
        } catch (err) {
          olxContainer.innerHTML = '<div style="color:red; font-size:0.85rem;">Error searching OLX: ' + err.message + '</div>';
        }
      });
    }

    // 5. File input preview handler
    const fileInput = document.getElementById('image_file_input');
    if (fileInput) {
      fileInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (file) {
          const reader = new FileReader();
          reader.onload = (event) => {
            updateLivePhotoPreview(event.target.result, file.name);
          };
          reader.readAsDataURL(file);
        }
      });
    }
  });
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
