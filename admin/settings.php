<?php
$pageTitle = 'API & Integrations Settings';
$pageHeading = 'API Keys & AI Configuration';
require_once __DIR__ . '/header.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token. Please try again.';
    }

    $geminiKey    = trim($_POST['gemini_api_key'] ?? '');
    $olxKey       = trim($_POST['olx_api_key'] ?? '');
    $olxEndpoint  = trim($_POST['olx_api_endpoint'] ?? 'https://www.olx.in/api/relevance/v2/search');

    if (empty($errors)) {
        setSetting('gemini_api_key', $geminiKey);
        setSetting('olx_api_key', $olxKey);
        setSetting('olx_api_endpoint', $olxEndpoint);

        setFlash('success', 'API Keys and settings updated successfully!');
        redirect('admin/settings.php');
    }
}

$curGeminiKey   = getSetting('gemini_api_key', '');
$curOlxKey      = getSetting('olx_api_key', '');
$curOlxEndpoint = getSetting('olx_api_endpoint', 'https://www.olx.in/api/relevance/v2/search');
?>

<div style="max-width: 900px;">

  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger" style="margin-bottom:20px;">
      <ul style="margin-left:20px;">
        <?php foreach ($errors as $e): ?>
          <li><?= e($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form action="<?= SITE_URL ?>/admin/settings.php" method="POST">
    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

    <!-- 1. GOOGLE GEMINI AI CARD -->
    <div class="admin-card" style="border: 2px solid #0057FF; margin-bottom: 24px;">
      <div class="admin-card-header" style="background: rgba(0, 87, 255, 0.04);">
        <div style="display:flex; align-items:center; gap:12px;">
          <div class="admin-kpi-icon blue" style="width:40px; height:40px;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 2v20M2 12h20M4.93 4.93l14.14 14.14M4.93 19.07l14.14-14.14"/></svg>
          </div>
          <div>
            <div class="admin-card-title" style="color:var(--color-primary);">Google Gemini AI Integration</div>
            <div style="font-size:0.8rem; color:var(--text-secondary);">Powers instant AI auto-generation of motorcycle specifications, displacement, torque, and descriptions.</div>
          </div>
        </div>

        <?php if (!empty($curGeminiKey)): ?>
          <span class="status-pill completed" style="font-weight:700;">✅ Key Configured</span>
        <?php else: ?>
          <span class="status-pill pending" style="font-weight:700;">⚠️ Key Not Set</span>
        <?php endif; ?>
      </div>

      <div class="admin-card-body">
        <div class="form-group">
          <label class="form-label" for="gemini_api_key">Google Gemini API Key *</label>
          <div style="position:relative;">
            <input type="password" id="gemini_api_key" name="gemini_api_key" class="form-control" placeholder="AIzaSy..." value="<?= e($curGeminiKey) ?>" style="font-family:var(--font-mono); letter-spacing:1px; padding-right:100px;">
            <button type="button" onclick="toggleSecretVisibility('gemini_api_key')" class="btn btn-sm btn-outline" style="position:absolute; right:8px; top:50%; transform:translateY(-50%); font-size:0.75rem; padding:4px 8px; background:#fff;">Show / Hide</button>
          </div>
          <div style="display:flex; justify-content:space-between; align-items:center; margin-top:8px; flex-wrap:wrap; gap:8px;">
            <small style="color:var(--text-secondary); font-size:0.8rem;">
              🔑 Need a free key? Get one instantly at <a href="https://aistudio.google.com/app/apikey" target="_blank" style="color:var(--color-primary); font-weight:700; text-decoration:underline;">Google AI Studio</a>.
            </small>
            <button type="button" id="btnTestGemini" class="btn btn-sm btn-outline" style="background:#fff; font-size:0.78rem;">
              ⚡ Test Gemini Connection
            </button>
          </div>
          <div id="geminiTestResult" style="display:none; margin-top:10px; font-size:0.85rem; padding:8px 12px; border-radius:var(--radius-sm);"></div>
        </div>
      </div>
    </div>

    <!-- 2. OLX MARKETPLACE CARD -->
    <div class="admin-card" style="border: 2px solid #D97706; margin-bottom: 24px;">
      <div class="admin-card-header" style="background: rgba(217, 119, 6, 0.04);">
        <div style="display:flex; align-items:center; gap:12px;">
          <div class="admin-kpi-icon amber" style="width:40px; height:40px;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
          </div>
          <div>
            <div class="admin-card-title" style="color:#B45309;">OLX Marketplace Integration</div>
            <div style="font-size:0.8rem; color:var(--text-secondary);">Enables live motorcycle marketplace pricing lookups, dealer market benchmarks, and photo scraping.</div>
          </div>
        </div>

        <?php if (!empty($curOlxKey)): ?>
          <span class="status-pill completed" style="font-weight:700;">✅ Key Configured</span>
        <?php else: ?>
          <span class="status-pill pending" style="font-weight:700;">⚠️ Key Not Set</span>
        <?php endif; ?>
      </div>

      <div class="admin-card-body">
        <div class="form-group">
          <label class="form-label" for="olx_api_key">OLX API Key / Access Token</label>
          <div style="position:relative;">
            <input type="password" id="olx_api_key" name="olx_api_key" class="form-control" placeholder="Enter OLX / RapidAPI OLX key..." value="<?= e($curOlxKey) ?>" style="font-family:var(--font-mono); letter-spacing:1px; padding-right:100px;">
            <button type="button" onclick="toggleSecretVisibility('olx_api_key')" class="btn btn-sm btn-outline" style="position:absolute; right:8px; top:50%; transform:translateY(-50%); font-size:0.75rem; padding:4px 8px; background:#fff;">Show / Hide</button>
          </div>
          <small style="color:var(--text-muted); display:block; margin-top:4px;">Supports official OLX developer token or RapidAPI OLX Data Search key.</small>
        </div>

        <div class="form-group">
          <label class="form-label" for="olx_api_endpoint">OLX API Endpoint URL</label>
          <input type="text" id="olx_api_endpoint" name="olx_api_endpoint" class="form-control" value="<?= e($curOlxEndpoint) ?>">
        </div>

        <div style="display:flex; justify-content:flex-end;">
          <button type="button" id="btnTestOlx" class="btn btn-sm btn-outline" style="background:#fff; font-size:0.78rem;">
            ⚡ Test OLX Connection
          </button>
        </div>
        <div id="olxTestResult" style="display:none; margin-top:10px; font-size:0.85rem; padding:8px 12px; border-radius:var(--radius-sm);"></div>
      </div>
    </div>

    <!-- SAVE BUTTON -->
    <div style="display:flex; gap:14px; margin-top:20px;">
      <button type="submit" class="btn btn-primary" style="padding:13px 32px; font-size:1rem; font-weight:700;">
        Save API Settings
      </button>
      <a href="<?= SITE_URL ?>/admin/index.php" class="btn btn-outline" style="background:#fff;">
        Cancel
      </a>
    </div>
  </form>
</div>

<script>
  function toggleSecretVisibility(inputId) {
    const el = document.getElementById(inputId);
    if (el) {
      el.type = el.type === 'password' ? 'text' : 'password';
    }
  }

  // Test Gemini
  document.getElementById('btnTestGemini')?.addEventListener('click', async () => {
    const key = document.getElementById('gemini_api_key').value.trim();
    const resultBox = document.getElementById('geminiTestResult');
    resultBox.style.display = 'block';
    resultBox.style.background = '#F1F5F9';
    resultBox.style.color = '#334155';
    resultBox.innerHTML = '⏳ Testing connection to Google Gemini API...';

    if (!key) {
      resultBox.style.background = '#FEE2E2';
      resultBox.style.color = '#991B1B';
      resultBox.innerHTML = '❌ Please enter a Google Gemini API Key first.';
      return;
    }

    try {
      const res = await fetch('<?= SITE_URL ?>/admin/ajax_test_api.php?service=gemini&key=' + encodeURIComponent(key));
      const data = await res.json();
      if (data.success) {
        resultBox.style.background = '#D1FAE5';
        resultBox.style.color = '#065F46';
        resultBox.innerHTML = '✅ <strong>Connected!</strong> ' + (data.message || 'Gemini API is online and responding.');
      } else {
        resultBox.style.background = '#FEE2E2';
        resultBox.style.color = '#991B1B';
        resultBox.innerHTML = '❌ <strong>Connection Failed:</strong> ' + (data.message || 'Invalid key or quota exceeded.');
      }
    } catch (err) {
      resultBox.style.background = '#FEE2E2';
      resultBox.style.color = '#991B1B';
      resultBox.innerHTML = '❌ <strong>Error:</strong> ' + err.message;
    }
  });

  // Test OLX
  document.getElementById('btnTestOlx')?.addEventListener('click', async () => {
    const key = document.getElementById('olx_api_key').value.trim();
    const endpoint = document.getElementById('olx_api_endpoint').value.trim();
    const resultBox = document.getElementById('olxTestResult');
    resultBox.style.display = 'block';
    resultBox.style.background = '#F1F5F9';
    resultBox.style.color = '#334155';
    resultBox.innerHTML = '⏳ Testing connection to OLX API...';

    try {
      const res = await fetch('<?= SITE_URL ?>/admin/ajax_test_api.php?service=olx&key=' + encodeURIComponent(key) + '&endpoint=' + encodeURIComponent(endpoint));
      const data = await res.json();
      if (data.success) {
        resultBox.style.background = '#D1FAE5';
        resultBox.style.color = '#065F46';
        resultBox.innerHTML = '✅ <strong>Connected!</strong> ' + (data.message || 'OLX service is accessible.');
      } else {
        resultBox.style.background = '#FEF3C7';
        resultBox.style.color = '#92400E';
        resultBox.innerHTML = '⚠️ <strong>Notice:</strong> ' + (data.message || 'Endpoint responded with notice.');
      }
    } catch (err) {
      resultBox.style.background = '#FEE2E2';
      resultBox.style.color = '#991B1B';
      resultBox.innerHTML = '❌ <strong>Error:</strong> ' + err.message;
    }
  });
</script>

<?php require_once __DIR__ . '/footer.php'; ?>

