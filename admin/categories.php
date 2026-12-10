<?php
$pageTitle = 'Categories';
$pageHeading = 'Motorcycle Categories Management';
require_once __DIR__ . '/header.php';

$errors = [];
$editCategory = null;

// Handle Edit Mode Query
$editId = (int)($_GET['edit'] ?? 0);
if ($editId > 0) {
    $eStmt = $pdo->prepare("SELECT * FROM categories WHERE id = :id");
    $eStmt->execute([':id' => $editId]);
    $editCategory = $eStmt->fetch();
}

// Handle Form Submissions (Create / Update / Delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token. Please try again.';
    }

    $action = $_POST['action'] ?? '';

    // DELETE CATEGORY
    if ($action === 'delete') {
        $catId = (int)($_POST['id'] ?? 0);
        
        // Check if bikes are assigned
        $checkBikes = $pdo->prepare("SELECT COUNT(*) FROM bikes WHERE category_id = :id");
        $checkBikes->execute([':id' => $catId]);
        $bikeCount = (int)$checkBikes->fetchColumn();

        if ($bikeCount > 0) {
            setFlash('danger', 'Cannot delete this category because it contains ' . $bikeCount . ' motorcycle(s). Reassign or delete those bikes first.');
        } else {
            $del = $pdo->prepare("DELETE FROM categories WHERE id = :id");
            $del->execute([':id' => $catId]);
            setFlash('success', 'Category successfully deleted.');
        }
        redirect('admin/categories.php');
    }

    // CREATE OR UPDATE
    if ($action === 'save') {
        $catId       = (int)($_POST['id'] ?? 0);
        $name        = trim($_POST['category_name'] ?? '');
        $slug        = trim($_POST['slug'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $image       = trim($_POST['image'] ?? 'assets/images/ui/cat_cruiser.svg');

        if (empty($name)) $errors[] = 'Category name is required.';
        if (empty($slug)) {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        }

        // Check unique name / slug
        $uCheck = $pdo->prepare("SELECT id FROM categories WHERE (category_name = :name OR slug = :slug) AND id != :id");
        $uCheck->execute([':name' => $name, ':slug' => $slug, ':id' => $catId]);
        if ($uCheck->fetch()) {
            $errors[] = 'A category with this name or slug already exists.';
        }

        if (empty($errors)) {
            try {
                if ($catId > 0) {
                    $up = $pdo->prepare("UPDATE categories SET category_name = :name, slug = :slug, description = :descr, image = :img WHERE id = :id");
                    $up->execute([':name' => $name, ':slug' => $slug, ':descr' => $description, ':img' => $image, ':id' => $catId]);
                    setFlash('success', 'Category updated successfully.');
                } else {
                    $ins = $pdo->prepare("INSERT INTO categories (category_name, slug, description, image) VALUES (:name, :slug, :descr, :img)");
                    $ins->execute([':name' => $name, ':slug' => $slug, ':descr' => $description, ':img' => $image]);
                    setFlash('success', 'New category created successfully.');
                }
                redirect('admin/categories.php');
            } catch (Exception $e) {
                $errors[] = 'Database Error: ' . $e->getMessage();
            }
        }
    }
}

// Fetch all categories with bike counts
$categories = $pdo->query("
    SELECT c.*, COUNT(b.id) as bikes_count 
    FROM categories c 
    LEFT JOIN bikes b ON c.id = b.category_id 
    GROUP BY c.id 
    ORDER BY c.category_name ASC
")->fetchAll();
?>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger" style="margin-bottom:20px;">
    <ul style="margin-left: 20px;">
      <?php foreach ($errors as $e): ?>
        <li><?= e($e) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div style="display:grid; grid-template-columns: 1fr 1.6fr; gap:24px;">
  <!-- Create / Edit Form Card -->
  <div class="admin-card">
    <div class="admin-card-header">
      <div class="admin-card-title"><?= $editCategory ? 'Edit Category' : 'Add New Category' ?></div>
      <?php if ($editCategory): ?>
        <a href="<?= SITE_URL ?>/admin/categories.php" style="font-size:0.8rem; color:var(--text-muted);">Cancel Edit</a>
      <?php endif; ?>
    </div>

    <div class="admin-card-body">
      <form action="<?= SITE_URL ?>/admin/categories.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= $editCategory['id'] ?? 0 ?>">

        <div class="form-group">
          <label class="form-label" for="category_name">Category Name *</label>
          <input type="text" id="category_name" name="category_name" class="form-control" placeholder="e.g. Electric, Scrambler" value="<?= e($editCategory['category_name'] ?? '') ?>" required>
        </div>

        <div class="form-group">
          <label class="form-label" for="slug">URL Slug</label>
          <input type="text" id="slug" name="slug" class="form-control" placeholder="e.g. scrambler (auto-generated if empty)" value="<?= e($editCategory['slug'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="image">Icon / Image Asset Path</label>
          <input type="text" id="image" name="image" class="form-control" placeholder="assets/images/ui/cat_sports.svg" value="<?= e($editCategory['image'] ?? 'assets/images/ui/cat_sports.svg') ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="description">Short Description</label>
          <textarea id="description" name="description" class="form-control" rows="3" placeholder="Category definition and typical riding style..."><?= e($editCategory['description'] ?? '') ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%; margin-top:10px;">
          <?= $editCategory ? 'Update Category' : 'Create Category' ?>
        </button>
      </form>
    </div>
  </div>

  <!-- Categories List Table Card -->
  <div class="admin-card">
    <div class="admin-card-header">
      <div class="admin-card-title">Existing Categories (<?= count($categories) ?>)</div>
    </div>

    <div class="admin-table-responsive">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Category</th>
            <th>Slug</th>
            <th>Motorcycles</th>
            <th style="text-align:right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($categories as $cat): ?>
            <tr>
              <td>
                <div style="font-weight:700; color:var(--text-main);"><?= e($cat['category_name']) ?></div>
                <div style="font-size:0.75rem; color:var(--text-muted); max-width:280px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                  <?= e($cat['description']) ?>
                </div>
              </td>
              <td>
                <code style="font-size:0.8rem; background:#F1F5F9; padding:2px 6px; border-radius:4px;">
                  <?= e($cat['slug']) ?>
                </code>
              </td>
              <td>
                <span class="status-pill" style="background:#E0E7FF; color:#3730A3;">
                  <?= $cat['bikes_count'] ?> bikes
                </span>
              </td>
              <td style="text-align:right;">
                <div class="admin-btn-group" style="justify-content:flex-end;">
                  <a href="<?= SITE_URL ?>/admin/categories.php?edit=<?= $cat['id'] ?>" class="btn-icon" title="Edit Category">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                  </a>
                  
                  <?php if ((int)$cat['bikes_count'] === 0): ?>
                    <form action="<?= SITE_URL ?>/admin/categories.php" method="POST" style="display:inline;" onsubmit="return confirm('Delete category <?= addslashes(e($cat['category_name'])) ?>?');">
                      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                      <button type="submit" class="btn-icon danger" title="Delete Category">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                      </button>
                    </form>
                  <?php else: ?>
                    <button type="button" class="btn-icon" style="opacity:0.4; cursor:not-allowed;" title="Cannot delete: category has <?= $cat['bikes_count'] ?> bikes">
                      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                    </button>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>

