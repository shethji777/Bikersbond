<?php
$pageTitle = 'Showroom Inquiries & Test Rides';
$pageHeading = 'Customer Test Ride Inquiries';
require_once __DIR__ . '/header.php';

// Handle Status Update or Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid security token.');
        redirect('admin/inquiries.php');
    }

    $inquiryId = (int)($_POST['id'] ?? 0);
    $action    = $_POST['action'] ?? '';

    if ($action === 'status') {
        $newStatus = trim($_POST['status'] ?? '');
        if (in_array($newStatus, ['New', 'Contacted', 'Resolved'])) {
            $up = $pdo->prepare("UPDATE inquiries SET status = :st WHERE id = :id");
            $up->execute([':st' => $newStatus, ':id' => $inquiryId]);
            setFlash('success', 'Inquiry status updated to ' . $newStatus . '.');
        }
    } elseif ($action === 'delete') {
        $del = $pdo->prepare("DELETE FROM inquiries WHERE id = :id");
        $del->execute([':id' => $inquiryId]);
        setFlash('success', 'Inquiry deleted successfully.');
    }

    redirect('admin/inquiries.php');
}

$statusFilter = trim($_GET['status'] ?? 'all');
$sql = "SELECT * FROM inquiries WHERE 1=1";
$params = [];

if ($statusFilter !== 'all' && in_array($statusFilter, ['New', 'Contacted', 'Resolved'])) {
    $sql .= " AND status = :st";
    $params[':st'] = $statusFilter;
}

$sql .= " ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$inquiries = $stmt->fetchAll();

$counts = [
    'all'       => (int)$pdo->query("SELECT COUNT(*) FROM inquiries")->fetchColumn(),
    'New'       => (int)$pdo->query("SELECT COUNT(*) FROM inquiries WHERE status = 'New'")->fetchColumn(),
    'Contacted' => (int)$pdo->query("SELECT COUNT(*) FROM inquiries WHERE status = 'Contacted'")->fetchColumn(),
    'Resolved'  => (int)$pdo->query("SELECT COUNT(*) FROM inquiries WHERE status = 'Resolved'")->fetchColumn(),
];
?>

<!-- Filter Tabs -->
<div style="display:flex; gap:8px; margin-bottom:20px;">
  <a href="<?= SITE_URL ?>/admin/inquiries.php?status=all" class="btn btn-sm <?= $statusFilter === 'all' ? 'btn-primary' : 'btn-outline' ?>" style="<?= $statusFilter !== 'all' ? 'background:#fff;' : '' ?>">
    All (<?= $counts['all'] ?>)
  </a>
  <a href="<?= SITE_URL ?>/admin/inquiries.php?status=New" class="btn btn-sm <?= $statusFilter === 'New' ? 'btn-primary' : 'btn-outline' ?>" style="<?= $statusFilter !== 'New' ? 'background:#fff;' : '' ?>">
    New / Unread (<?= $counts['New'] ?>)
  </a>
  <a href="<?= SITE_URL ?>/admin/inquiries.php?status=Contacted" class="btn btn-sm <?= $statusFilter === 'Contacted' ? 'btn-primary' : 'btn-outline' ?>" style="<?= $statusFilter !== 'Contacted' ? 'background:#fff;' : '' ?>">
    Contacted (<?= $counts['Contacted'] ?>)
  </a>
  <a href="<?= SITE_URL ?>/admin/inquiries.php?status=Resolved" class="btn btn-sm <?= $statusFilter === 'Resolved' ? 'btn-primary' : 'btn-outline' ?>" style="<?= $statusFilter !== 'Resolved' ? 'background:#fff;' : '' ?>">
    Resolved (<?= $counts['Resolved'] ?>)
  </a>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <div class="admin-card-title">Messages & Test Ride Requests (<?= count($inquiries) ?>)</div>
  </div>

  <div class="admin-table-responsive">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Customer</th>
          <th>Subject</th>
          <th>Message</th>
          <th>Status</th>
          <th>Date</th>
          <th style="text-align:right;">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($inquiries)): ?>
          <tr>
            <td colspan="6" style="text-align:center; padding:40px; color:var(--text-muted);">
              No messages found under this filter.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($inquiries as $inq): 
            $statusClass = match(strtolower($inq['status'])) {
              'new' => 'new',
              'contacted' => 'contacted',
              'resolved' => 'resolved',
              default => 'pending'
            };
          ?>
            <tr>
              <td>
                <div style="font-weight:700; color:var(--text-main);"><?= e($inq['name']) ?></div>
                <div style="font-size:0.75rem; color:var(--text-muted);">
                  <a href="mailto:<?= e($inq['email']) ?>" style="color:var(--color-primary);"><?= e($inq['email']) ?></a>
                  <?php if (!empty($inq['phone'])): ?>
                    &bull; <a href="tel:<?= e($inq['phone']) ?>" style="color:var(--text-secondary);"><?= e($inq['phone']) ?></a>
                  <?php endif; ?>
                </div>
              </td>
              <td style="font-weight:600; font-size:0.85rem; max-width:200px;">
                <?= e($inq['subject']) ?>
              </td>
              <td style="font-size:0.85rem; color:var(--text-secondary); max-width:320px;">
                <?= nl2br(e($inq['message'])) ?>
              </td>
              <td>
                <span class="status-pill <?= $statusClass ?>">
                  <?= e($inq['status']) ?>
                </span>
              </td>
              <td style="font-size:0.8rem; color:var(--text-muted); white-space:nowrap;">
                <?= date('M d, Y H:i', strtotime($inq['created_at'])) ?>
              </td>
              <td style="text-align:right;">
                <div class="admin-btn-group" style="justify-content:flex-end;">
                  <!-- Toggle Status Form -->
                  <form action="<?= SITE_URL ?>/admin/inquiries.php" method="POST" style="display:inline;">
                    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                    <input type="hidden" name="action" value="status">
                    <input type="hidden" name="id" value="<?= $inq['id'] ?>">
                    
                    <?php if ($inq['status'] === 'New'): ?>
                      <input type="hidden" name="status" value="Contacted">
                      <button type="submit" class="btn btn-sm btn-outline" style="font-size:0.75rem; padding:4px 8px; background:#fff;">
                        Mark Contacted
                      </button>
                    <?php elseif ($inq['status'] === 'Contacted'): ?>
                      <input type="hidden" name="status" value="Resolved">
                      <button type="submit" class="btn btn-sm btn-outline" style="font-size:0.75rem; padding:4px 8px; background:#fff;">
                        Mark Resolved
                      </button>
                    <?php else: ?>
                      <input type="hidden" name="status" value="New">
                      <button type="submit" class="btn btn-sm btn-outline" style="font-size:0.75rem; padding:4px 8px; background:#fff;">
                        Reopen
                      </button>
                    <?php endif; ?>
                  </form>

                  <!-- Delete -->
                  <form action="<?= SITE_URL ?>/admin/inquiries.php" method="POST" style="display:inline;" onsubmit="return confirm('Delete this message?');">
                    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $inq['id'] ?>">
                    <button type="submit" class="btn-icon danger" title="Delete Inquiry">
                      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>

