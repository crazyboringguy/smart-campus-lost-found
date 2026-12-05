<?php
$pageTitle = 'Manage Claims';
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
$claims = $pdo->query('SELECT c.*, i.name AS item_name, i.extra_details AS item_private, i.status AS item_status, u.full_name, u.college_id, u.phone FROM claims c JOIN items i ON i.id=c.item_id JOIN users u ON u.id=c.user_id ORDER BY (c.status="pending") DESC, c.created_at DESC')->fetchAll();
$cls = ['pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger'];
require __DIR__ . '/../includes/header.php';
?>
<h3 class="mb-3">Manage Claims</h3>
<?php if (!$claims): ?><p class="text-muted">No claims yet.</p><?php endif; ?>
<?php foreach ($claims as $c): ?><div class="card p-3 mb-3">
 <div class="d-flex justify-content-between"><strong><a href="../user/item-details.php?id=<?= $c['item_id'] ?>"><?= e($c['item_name']) ?></a> <small class="text-muted">(item: <?= e(str_replace('_', ' ', $c['item_status'])) ?>)</small></strong>
  <span class="badge bg-<?= $cls[$c['status']] ?>"><?= e(ucfirst($c['status'])) ?></span></div>
 <div class="small text-muted">By <?= e($c['full_name']) ?> (<?= e($c['college_id']) ?>, <?= e($c['phone']) ?>) · <?= e($c['created_at']) ?></div>
 <p class="mt-2 mb-1"><strong>Claim:</strong> <?= nl2br(e($c['description'])) ?></p>
 <p class="mb-1"><strong>Claimant's details:</strong> <?= e($c['identifying_details'] ?: '-') ?></p>
 <p class="mb-2"><strong>Finder's private details (verify against these):</strong> <?= e($c['item_private'] ?: '-') ?></p>
 <?php if ($c['status'] === 'pending'): ?>
  <form method="post" action="<?= BASE_URL ?>/actions/process-claim.php" class="d-flex gap-2 flex-wrap"><?= csrf_field() ?>
   <input type="hidden" name="claim_id" value="<?= $c['id'] ?>">
   <input name="remarks" class="form-control" style="max-width:380px" placeholder="Verification remarks">
   <button name="action" value="approve" class="btn btn-success">Approve</button><button name="action" value="reject" class="btn btn-danger">Reject</button></form>
 <?php elseif ($c['status'] === 'approved' && $c['item_status'] !== 'returned'): ?>
  <form method="post" action="<?= BASE_URL ?>/actions/process-claim.php"><?= csrf_field() ?><input type="hidden" name="claim_id" value="<?= $c['id'] ?>">
   <button name="action" value="return" class="btn btn-primary">Mark Item as Returned</button></form>
 <?php else: ?><div class="small text-muted">Remarks: <?= e($c['admin_remarks'] ?: '-') ?></div><?php endif; ?>
</div><?php endforeach; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
