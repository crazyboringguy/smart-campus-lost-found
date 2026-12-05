<?php
$pageTitle = 'My Claims';
require_once __DIR__ . '/../includes/functions.php';
require_login();
$st = $pdo->prepare('SELECT c.*, i.name AS item_name, i.status AS item_status FROM claims c JOIN items i ON i.id=c.item_id WHERE c.user_id=? ORDER BY c.created_at DESC');
$st->execute([$_SESSION['user_id']]); $claims = $st->fetchAll();
$cls = ['pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger'];
require __DIR__ . '/../includes/header.php';
?>
<h3 class="mb-3">My Claims</h3>
<?php if (!$claims): ?><p class="text-muted">You have not submitted any claims.</p><?php endif; ?>
<?php foreach ($claims as $c): ?><div class="card p-3 mb-3">
 <div class="d-flex justify-content-between"><strong><a href="item-details.php?id=<?= $c['item_id'] ?>"><?= e($c['item_name']) ?></a></strong>
  <span class="badge bg-<?= $cls[$c['status']] ?>"><?= e(ucfirst($c['status'])) ?></span></div>
 <div class="small text-muted"><?= e($c['created_at']) ?> · item status: <?= e(str_replace('_', ' ', $c['item_status'])) ?></div>
 <p class="mb-1 mt-2"><?= nl2br(e($c['description'])) ?></p>
 <?php if ($c['admin_remarks']): ?><div class="alert alert-secondary py-2 mb-0"><strong>Admin feedback:</strong> <?= e($c['admin_remarks']) ?></div><?php endif; ?>
</div><?php endforeach; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
