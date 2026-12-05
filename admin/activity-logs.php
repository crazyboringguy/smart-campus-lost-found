<?php
$pageTitle = 'Activity Logs';
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
$logs = $pdo->query('SELECT l.*, u.full_name FROM admin_logs l JOIN users u ON u.id=l.admin_id ORDER BY l.created_at DESC, l.id DESC LIMIT 200')->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<h3 class="mb-3">Activity Logs</h3>
<div class="card p-2"><table class="table mb-0"><thead><tr><th>When</th><th>Admin</th><th>Action</th></tr></thead><tbody>
<?php foreach ($logs as $g): ?><tr><td><?= e($g['created_at']) ?></td><td><?= e($g['full_name']) ?></td><td><?= e($g['action']) ?></td></tr><?php endforeach; ?>
<?php if (!$logs): ?><tr><td colspan="3" class="text-muted">No activity yet.</td></tr><?php endif; ?></tbody></table></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
