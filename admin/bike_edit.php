<?php
$pageTitle = 'Edit Motorcycle';
$pageHeading = 'Edit Motorcycle Details';
require_once __DIR__ . '/header.php';

$bikeId = (int)($_GET['id'] ?? 0);
if ($bikeId <= 0) {
    setFlash('danger', 'Invalid motorcycle identifier specified.');
    redirect('admin/bikes.php');
}

$stmt = $pdo->prepare("SELECT * FROM bikes WHERE id = :id");
$stmt->execute([':id' => $bikeId]);
$bike = $stmt->fetch();

if (!$bike) {
    setFlash('danger', 'Motorcycle not found in database.');
    redirect('admin/bikes.php');
}

$categories = $pdo->query("SELECT id, category_name FROM categories ORDER BY category_name ASC")->fetchAll();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token. Please try again.';
    }

    $bikeName      = trim($_POST['bike_name'] ?? '');
    $brand         = trim($_POST['brand'] ?? '');
    $categoryId    = (int)($_POST['category_id'] ?? 0);
    $price         = (float)($_POST['price'] ?? 0);
    $stock         = (int)($_POST['stock'] ?? 0);
    $isFeatured    = isset($_POST['is_featured']) ? 1 : 0;
    $engine        = trim($_POST['engine'] ?? '');
    $maxPower      = trim($_POST['max_power'] ?? '');
    $maxTorque     = trim($_POST['max_torque'] ?? '');
    $mileage       = trim($_POST['mileage'] ?? '');
    $fuelCapacity  = trim($_POST['fuel_capacity'] ?? '');
    $transmission  = trim($_POST['transmission'] ?? '');
    $brakes        = trim($_POST['brakes'] ?? '');
    $color         = trim($_POST['color'] ?? '');
    $description   = trim($_POST['description'] ?? '');

    // Validation
    if (empty($bikeName))     $errors[] = 'Motorcycle model name is required.';
    if (empty($brand))        $errors[] = 'Brand name is required.';
    if ($categoryId <= 0)     $errors[] = 'Please select a valid motorcycle category.';
    if ($price <= 0)          $errors[] = 'Price must be greater than zero.';
    if ($stock < 0)           $errors[] = 'Stock cannot be negative.';
    if (empty($engine))       $errors[] = 'Engine specifications are required.';

    // Keep existing image by default
    $imagePath = $bike['image'];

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
    // 2. Custom path or web URL
    elseif (!empty($_POST['custom_image_path']) && $_POST['custom_image_path'] !== $bike['image']) {
        $rawPath = trim($_POST['custom_image_path']);
        if (preg_match('/^https?:\/\//i', $rawPath)) {
            $ctx = stream_context_create([
                'http' => ['timeout' => 5, 'user_agent' => 'BikersBond/1.0'],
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
            $upStmt = $pdo->prepare("
                UPDATE bikes SET 
                    category_id   = :cat,
                    bike_name     = :name,
                    brand         = :brand,
                    price         = :price,
                    engine        = :engine,
                    max_power     = :power,
                    max_torque    = :torque,
                    mileage       = :mileage,
                    fuel_capacity = :fuel,
                    transmission  = :trans,
                    brakes        = :brakes,
                    color         = :color,
                    image         = :img,
                    description   = :descr,
                    stock         = :stock,
                    is_featured   = :featured
                WHERE id = :id
            ");

            $upStmt->execute([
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
                ':featured' => $isFeatured,
                ':id'       => $bikeId
            ]);

            setFlash('success', 'Motorcycle "' . $bikeName . '" updated successfully!');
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

<!-- Quick Auto-Fill Assist Bar -->
<div class="admin-card" style="border: 1px dashed var(--color-primary); background: #F8FAFC;">
  <div class="admin-card-body" style="padding: 16px 20px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
    <div style="display:flex; align-items:center; gap:10px;">
      <span style="font-size:1.3rem;">⚡</span>
      <div>
        <span style="font-weight:700; color:var(--text-main); font-size:0.92rem;">Need to reset or load official specs & photo?</span>
        <div style="font-size:0.78rem; color:var(--text-muted);">Choose from the pre-configured real motorcycle library to update all fields instantly.</div>
      </div>
    </div>
    <div style="display:flex; gap:10px; align-items:center;">
      <select id="presetBikeSelect" class="form-control" style="width:auto; padding:7px 12px; font-size:0.85rem;">
        <option value="">-- Load from Preset --</option>
        <option value="himalayan450">Royal Enfield Himalayan 450</option>
        <option value="mt15v2">Yamaha MT-15 V2</option>
        <option value="classic350">Royal Enfield Classic 350</option>
        <option value="speed400">Triumph Speed 400</option>
        <option value="zx10r">Kawasaki Ninja ZX-10R</option>
        <option value="s1000rr">BMW S 1000 RR</option>
        <option value="hunter350">Royal Enfield Hunter 350</option>
        <option value="r15v4">Yamaha R15 V4</option>
        <option value="ninja400">Kawasaki Ninja 400</option>
        <option value="ktm390">KTM 390 Duke</option>
        <option value="cb350">Honda CB350</option>
        <option value="bmwg310">BMW G 310 GS</option>
        <option value="hayabusa">Suzuki Hayabusa</option>
        <option value="gt650">Royal Enfield Continental GT 650</option>
      </select>
      <button type="button" class="btn btn-sm btn-primary" id="btnApplyPreset" style="padding:7px 14px;">Apply Preset</button>
    </div>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <div class="admin-card-title">Editing: <?= e($bike['bike_name']) ?></div>
    <span class="brand-badge"><?= e($bike['brand']) ?></span>
  </div>

  <div class="admin-card-body">
    <form action="<?= SITE_URL ?>/admin/bike_edit.php?id=<?= $bike['id'] ?>" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

      <div class="admin-form-grid-3">
        <div class="form-group">
          <label class="form-label" for="bike_name">Motorcycle Model Name *</label>
          <input type="text" id="bike_name" name="bike_name" class="form-control" value="<?= e($_POST['bike_name'] ?? $bike['bike_name']) ?>" required>
        </div>

        <div class="form-group">
          <label class="form-label" for="brand">Brand / Manufacturer *</label>
          <input type="text" id="brand" name="brand" class="form-control" value="<?= e($_POST['brand'] ?? $bike['brand']) ?>" required>
        </div>

        <div class="form-group">
          <label class="form-label" for="category_id">Category *</label>
          <select id="category_id" name="category_id" class="form-control" required>
            <?php foreach ($categories as $cat): ?>
              <?php $sel = ((int)($_POST['category_id'] ?? $bike['category_id'])) === (int)$cat['id'] ? 'selected' : ''; ?>
              <option value="<?= $cat['id'] ?>" <?= $sel ?>><?= e($cat['category_name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="admin-form-grid-3">
        <div class="form-group">
          <label class="form-label" for="price">Ex-Showroom Price (<?= CURRENCY_SYMBOL ?>) *</label>
          <input type="number" step="0.01" id="price" name="price" class="form-control" value="<?= e($_POST['price'] ?? $bike['price']) ?>" required>
        </div>

        <div class="form-group">
          <label class="form-label" for="stock">Available Stock Units *</label>
          <input type="number" id="stock" name="stock" class="form-control" value="<?= e($_POST['stock'] ?? $bike['stock']) ?>" min="0" required>
        </div>

        <div class="form-group" style="display:flex; flex-direction:column; justify-content:center;">
          <label class="form-label">Promote on Homepage</label>
          <label style="display:inline-flex; align-items:center; gap:10px; cursor:pointer; margin-top:6px;">
            <?php $feat = isset($_POST['is_featured']) ? (bool)$_POST['is_featured'] : (bool)$bike['is_featured']; ?>
            <input type="checkbox" name="is_featured" value="1" <?= $feat ? 'checked' : '' ?> style="width:18px; height:18px; accent-color:var(--color-primary);">
            <span style="font-size:0.9rem; font-weight:600;">Mark as Featured Motorcycle</span>
          </label>
        </div>
      </div>

      <hr style="border:none; border-top:1px solid var(--admin-border); margin:24px 0;">

      <h4 style="font-family:var(--font-heading); margin-bottom:18px; color:var(--text-main);">Technical Specifications</h4>

      <div class="admin-form-grid-3">
        <div class="form-group">
          <label class="form-label" for="engine">Engine Displacement & Details *</label>
          <input type="text" id="engine" name="engine" class="form-control" value="<?= e($_POST['engine'] ?? $bike['engine']) ?>" required>
        </div>

        <div class="form-group">
          <label class="form-label" for="max_power">Max Power</label>
          <input type="text" id="max_power" name="max_power" class="form-control" value="<?= e($_POST['max_power'] ?? $bike['max_power']) ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="max_torque">Max Torque</label>
          <input type="text" id="max_torque" name="max_torque" class="form-control" value="<?= e($_POST['max_torque'] ?? $bike['max_torque']) ?>">
        </div>
      </div>

      <div class="admin-form-grid-3">
        <div class="form-group">
          <label class="form-label" for="mileage">Estimated Mileage (km/l)</label>
          <input type="text" id="mileage" name="mileage" class="form-control" value="<?= e($_POST['mileage'] ?? $bike['mileage']) ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="fuel_capacity">Fuel Tank Capacity</label>
          <input type="text" id="fuel_capacity" name="fuel_capacity" class="form-control" value="<?= e($_POST['fuel_capacity'] ?? $bike['fuel_capacity']) ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="transmission">Transmission</label>
          <input type="text" id="transmission" name="transmission" class="form-control" value="<?= e($_POST['transmission'] ?? $bike['transmission']) ?>">
        </div>
      </div>

      <div class="admin-form-grid-2">
        <div class="form-group">
          <label class="form-label" for="brakes">Braking System</label>
          <input type="text" id="brakes" name="brakes" class="form-control" value="<?= e($_POST['brakes'] ?? $bike['brakes']) ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="color">Standard / Primary Color</label>
          <input type="text" id="color" name="color" class="form-control" value="<?= e($_POST['color'] ?? $bike['color']) ?>">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="description">Vehicle Description & Highlights</label>
        <textarea id="description" name="description" class="form-control" rows="3"><?= e($_POST['description'] ?? $bike['description']) ?></textarea>
      </div>

      <hr style="border:none; border-top:1px solid var(--admin-border); margin:24px 0;">

      <!-- Image -->
      <h4 style="font-family:var(--font-heading); margin-bottom:18px; color:var(--text-main); display:flex; align-items:center; gap:8px;">
        <span>Motorcycle Real Photo & Asset</span>
        <span class="status-pill completed" style="font-size:0.72rem;">Live Preview</span>
      </h4>

      <div style="display:flex; gap:24px; align-items:flex-start; margin-bottom:18px; flex-wrap:wrap;">
        <div id="photoPreviewContainer">
          <label class="form-label" id="photoPreviewLabel">Current Photo Preview</label>
          <div>
            <img id="liveBikePhotoPreview" src="<?= getBikeImage($bike['image']) ?>" alt="<?= e($bike['bike_name']) ?>" class="current-img-preview" style="max-width:260px; max-height:160px;">
          </div>
          <small style="color:var(--text-muted); display:block; margin-top:4px;" id="currentImgText"><?= e($bike['image']) ?></small>
        </div>

        <div style="flex:1; min-width:280px;">
          <div class="form-group">
            <label class="form-label" for="custom_image_path">Photo Asset Path / Preset Image</label>
            <input type="text" id="custom_image_path" name="custom_image_path" class="form-control" value="<?= e($_POST['custom_image_path'] ?? $bike['image']) ?>" oninput="updateLivePhotoPreview(this.value, document.getElementById('bike_name').value)">
            <small style="color:var(--text-muted); display:block; margin-top:4px;">Can be a local path (assets/images/bikes/...) or an image URL</small>
          </div>

          <div class="form-group">
            <label class="form-label">Upload New Photo File (Replaces current)</label>
            <input type="file" id="image_file_input" name="image_file" class="form-control" accept="image/*">
          </div>
        </div>
      </div>

      <div style="margin-top:28px; display:flex; gap:14px;">
        <button type="submit" class="btn btn-primary" style="padding:12px 28px;">
          Save Changes
        </button>
        <a href="<?= SITE_URL ?>/admin/bikes.php" class="btn btn-outline" style="background:#fff;">
          Cancel
        </a>
      </div>
    </form>
  </div>
</div>

<script>
  window.SITE_URL = "<?= SITE_URL ?>";
</script>
<script src="<?= SITE_URL ?>/assets/js/bike-presets.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const select = document.getElementById('presetBikeSelect');
    const applyBtn = document.getElementById('btnApplyPreset');

    if (applyBtn && select) {
      applyBtn.addEventListener('click', () => {
        if (!select.value) {
          alert('Please select a motorcycle preset first.');
          return;
        }
        if (confirm('Load preset specifications & photo into this form? (This will overwrite current inputs)')) {
          applyBikePreset(select.value);
        }
      });
    }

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
