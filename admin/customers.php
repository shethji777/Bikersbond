<?php
$pageTitle = 'Registered Customers';
$pageHeading = 'Customer Accounts & Roles';
require_once __DIR__ . '/header.php';

$search = trim($_GET['search'] ?? '');

// Handle Role Toggle (Customer <-> Admin)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid security token.');
        redirect('admin/customers.php');
    }

    $targetUserId = (int)($_POST['user_id'] ?? 0);
    $newRole      = trim($_POST['new_role'] ?? 'customer');

    // Prevent demoting self
    if ($targetUserId === (int)$_SESSION['user_id']) {
        setFlash('danger', 'You cannot change your own administrator privileges.');
        redirect('admin/customers.php');
    }

    if (in_array($newRole, ['customer', 'admin'])) {
        $upRole = $pdo->prepare("UPDATE users SET role = :role WHERE id = :id");
        $upRole->execute([':role' => $newRole, ':id' => $targetUserId]);
        setFlash('success', 'User role updated successfully to "' . ucfirst($newRole) . '".');
    }
    redirect('admin/customers.php');
}

// Fetch users with order stats
$sql = "
    SELECT u.*, 
           COUNT(o.id) as orders_count, 
           COALESCE(SUM(o.total_amount), 0) as total_spent
    FROM users u
    LEFT JOIN orders o ON u.id = o.user_id AND o.order_status != 'Cancelled'
    WHERE 1=1
";
$params = [];

if (!empty($search)) {
    $sql .= " AND (u.name LIKE :s1 OR u.email LIKE :s2 OR u.phone LIKE :s3 OR u.city LIKE :s4)";
    $params[':s1'] = "%$search%";
    $params[':s2'] = "%$search%";
    $params[':s3'] = "%$search%";
    $params[':s4'] = "%$search%";
}

$sql .= " GROUP BY u.id ORDER BY u.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll();
?>

<!-- Search Toolbar -->
<div class="admin-toolbar">
  <form action="<?= SITE_URL ?>/admin/customers.php" method="GET" style="display:flex; gap:12px; align-items:center;">
    <div class="admin-search-box">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
      <input type="text" name="search" placeholder="Search by name, email, phone, city..." value="<?= e($search) ?>">
    </div>
    <button type="submit" class="btn btn-sm btn-secondary">Search</button>
    <?php if (!empty($search)): ?>
      <a href="<?= SITE_URL ?>/admin/customers.php" class="btn btn-sm btn-outline" style="background:#fff;">Clear</a>
    <?php endif; ?>
  </form>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <div class="admin-card-title">Registered Accounts (<?= count($users) ?>)</div>
  </div>

  <div class="admin-table-responsive">
    <table class="admin-table">
      <thead>
        <tr>
          <th>User</th>
          <th>Contact</th>
          <th>Location</th>
          <th>Orders</th>
          <th>Total Spent</th>
          <th>Role</th>
          <th>Registered</th>
          <th style="text-align:right;">Role Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td>
              <div style="display:flex; align-items:center; gap:10px;">
                <div class="admin-avatar" style="width:32px; height:32px; font-size:0.8rem; background:<?= $u['role'] === 'admin' ? '#0057FF' : '#64748B' ?>;">
                  <?= strtoupper(substr($u['name'], 0, 1)) ?>
                </div>
                <div>
                  <div style="font-weight:700; color:var(--text-main);"><?= e($u['name']) ?></div>
                  <div style="font-size:0.75rem; color:var(--text-muted);"><?= e($u['email']) ?></div>
                </div>
              </div>
            </td>
            <td style="font-size:0.85rem;"><?= e($u['phone'] ?: '—') ?></td>
            <td style="font-size:0.85rem;"><?= e($u['city'] ?: '—') ?></td>
            <td>
              <span class="status-pill" style="background:#F1F5F9; color:#475569; font-weight:700;">
                <?= $u['orders_count'] ?> orders
              </span>
            </td>
            <td style="font-weight:700;"><?= formatPrice($u['total_spent']) ?></td>
            <td>
              <?php if ($u['role'] === 'admin'): ?>
                <span class="status-pill pickup" style="font-weight:700;">Admin</span>
              <?php else: ?>
                <span class="status-pill completed">Customer</span>
              <?php endif; ?>
            </td>
            <td style="font-size:0.8rem; color:var(--text-secondary); white-space:nowrap;">
              <?= date('M d, Y', strtotime($u['created_at'])) ?>
            </td>
            <td style="text-align:right;">
              <?php if ((int)$u['id'] !== (int)$_SESSION['user_id']): ?>
                <form action="<?= SITE_URL ?>/admin/customers.php" method="POST" style="display:inline;" onsubmit="return confirm('Change role for <?= addslashes(e($u['name'])) ?> to <?= $u['role'] === 'admin' ? 'Customer' : 'Admin' ?>?');">
                  <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                  <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                  <input type="hidden" name="new_role" value="<?= $u['role'] === 'admin' ? 'customer' : 'admin' ?>">
                  <button type="submit" class="btn btn-sm btn-outline" style="font-size:0.75rem; padding:4px 10px; background:#fff;">
                    <?= $u['role'] === 'admin' ? 'Demote to Customer' : 'Make Admin' ?>
                  </button>
                </form>
              <?php else: ?>
                <span style="font-size:0.75rem; color:var(--text-muted); font-style:italic;">Current User</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>

