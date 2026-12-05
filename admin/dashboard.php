<?php
$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
$c = fn($sql) => (int)$pdo->query($sql)->fetchColumn();
$stats = [
 'Total Users' => $c("SELECT COUNT(*) FROM users WHERE role<>'admin'"),
 'Lost Reports' => $c("SELECT COUNT(*) FROM items WHERE type='lost'"),
 'Found Reports' => $c("SELECT COUNT(*) FROM items WHERE type='found'"),
 'Pending Claims' => $c("SELECT COUNT(*) FROM claims WHERE status='pending'"),
 'Approved Claims' => $c("SELECT COUNT(*) FROM claims WHERE status='approved'"),
 'Returned Items' => $c("SELECT COUNT(*) FROM items WHERE status='returned'"),
];
$logs = $pdo->query('SELECT l.*, u.full_name FROM admin_logs l JOIN users u ON u.id=l.admin_id ORDER BY l.created_at DESC LIMIT 10')->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<h3 class="mb-3">Admin Dashboard</h3>
<div class="row g-3 text-center mb-4"><?php foreach ($stats as $l => $n): ?>
 <div class="col-6 col-md-4 col-lg-2"><div class="card p-3"><div class="stat"><?= $n ?></div><div class="text-muted small"><?= e($l) ?></div></div></div><?php endforeach; ?></div>
<a class="btn btn-primary mb-4" href="claims.php">Review Claims</a>
<h5>Recent Admin Activity</h5>
<?php if (!$logs): ?><p class="text-muted">No activity yet.</p><?php endif; ?>
<?php foreach ($logs as $g): ?><div class="card p-2 mb-2 small"><?= e($g['full_name']) ?>: <?= e($g['action']) ?> <span class="text-muted">· <?= e($g['created_at']) ?></span></div><?php endforeach; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
