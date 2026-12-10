<?php
require_once __DIR__ . '/../includes/admin_guard.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin/bikes.php');
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    setFlash('danger', 'Invalid security token.');
    redirect('admin/bikes.php');
}

$bikeId = (int)($_POST['id'] ?? 0);
if ($bikeId <= 0) {
    setFlash('danger', 'Invalid motorcycle selected.');
    redirect('admin/bikes.php');
}

$pdo = getDB();

try {
    // 1. Check if bike has existing orders
    $checkOrders = $pdo->prepare("SELECT COUNT(*) FROM order_items WHERE bike_id = :id");
    $checkOrders->execute([':id' => $bikeId]);
    $orderCount = (int)$checkOrders->fetchColumn();

    if ($orderCount > 0) {
        setFlash('warning', 'Cannot delete this motorcycle because it is linked to ' . $orderCount . ' customer booking records. To remove it from showroom, set its stock to 0.');
        redirect('admin/bikes.php');
    }

    // 2. Remove from cart if any
    $delCart = $pdo->prepare("DELETE FROM cart WHERE bike_id = :id");
    $delCart->execute([':id' => $bikeId]);

    // 3. Delete bike
    $delStmt = $pdo->prepare("DELETE FROM bikes WHERE id = :id");
    $delStmt->execute([':id' => $bikeId]);

    setFlash('success', 'Motorcycle was removed from the showroom catalog.');
} catch (Exception $e) {
    setFlash('danger', 'Error deleting motorcycle: ' . $e->getMessage());
}

redirect('admin/bikes.php');

