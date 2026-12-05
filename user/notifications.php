<?php
$pageTitle = 'Notifications';
require_once __DIR__ . '/../includes/functions.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (isset($_POST['id'])) $pdo->prepare('UPDATE notifications SET is_read=1 WHERE id=? AND user_id=?')->execute([(int)$_POST['id'], $_SESSION['user_id']]);
    else $pdo->prepare('UPDATE notifications SET is_read=1 WHERE user_id=?')->execute([$_SESSION['user_id']]);
    header('Location: notifications.php'); exit;
}
$st = $pdo->prepare('SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC LIMIT 50'); $st->execute([$_SESSION['user_id']]); $ns = $st->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between mb-3"><h3>Notifications</h3>
 <form method="post"><?= csrf_field() ?><button class="btn btn-sm btn-outline-primary">Mark all as read</button></form></div>
<?php if (!$ns): ?><p class="text-muted">No notifications yet.</p><?php endif; ?>
<?php foreach ($ns as $n): ?><div class="card p-3 mb-2 <?= $n['is_read'] ? '' : 'border-start border-4 border-info' ?>">
 <div class="d-flex justify-content-between align-items-center gap-2"><div>
  <?= $n['link'] ? '<a href="' . e($n['link']) . '">' . e($n['message']) . '</a>' : e($n['message']) ?>
  <div class="small text-muted"><?= e($n['created_at']) ?></div></div>
  <?php if (!$n['is_read']): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $n['id'] ?>"><button class="btn btn-sm btn-light">Mark read</button></form><?php endif; ?>
 </div></div><?php endforeach; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
