<?php
$pageTitle = 'Item Details';
require_once __DIR__ . '/../includes/functions.php';
$st = $pdo->prepare('SELECT i.*, c.name AS category, u.full_name AS reporter FROM items i JOIN categories c ON c.id=i.category_id JOIN users u ON u.id=i.user_id WHERE i.id=?');
$st->execute([(int)($_GET['id'] ?? 0)]); $it = $st->fetch();
if (!$it) { http_response_code(404); exit('Item not found.'); }
require __DIR__ . '/../includes/header.php';
$canClaim = $it['type'] === 'found' && isset($_SESSION['user_id']) && $_SESSION['user_id'] != $it['user_id'] && in_array($it['status'], ['active', 'matched', 'claim_pending']);
?>
<div class="row g-4"><div class="col-md-5">
 <?php if ($it['image']): ?><img class="img-fluid rounded" src="<?= BASE_URL ?>/uploads/items/<?= e($it['image']) ?>" alt=""><?php else: ?><div class="img-ph rounded"><i class="fa-solid fa-box-open"></i></div><?php endif; ?>
</div><div class="col-md-7">
 <span class="badge <?= $it['type']==='lost'?'bg-danger':'bg-success' ?>"><?= strtoupper(e($it['type'])) ?></span>
 <span class="badge bg-secondary"><?= e(str_replace('_', ' ', $it['status'])) ?></span>
 <h3 class="mt-2"><?= e($it['name']) ?></h3>
 <p class="text-muted"><?= e($it['category']) ?> · <?= e($it['location']) ?> · <?= e($it['event_date']) ?></p>
 <p><?= nl2br(e($it['description'])) ?></p>
 <?php if ($canClaim): ?><div class="card p-3"><h5>Is this yours? Submit a claim</h5>
  <form method="post" action="<?= BASE_URL ?>/actions/submit-claim.php"><?= csrf_field() ?>
   <input type="hidden" name="item_id" value="<?= $it['id'] ?>">
   <div class="mb-2"><label class="form-label">Why is this yours?</label><textarea name="description" rows="3" class="form-control" required></textarea></div>
   <div class="mb-2"><label class="form-label">Identifying details only the owner would know</label><textarea name="identifying_details" rows="2" class="form-control"></textarea></div>
   <div class="mb-2"><label class="form-label">Contact info (optional)</label><input name="contact_info" class="form-control"></div>
   <button class="btn btn-primary">Submit Claim</button></form>
  <small class="text-muted mt-2">An administrator verifies every claim. Claims are never approved automatically.</small></div>
 <?php elseif (!isset($_SESSION['user_id']) && $it['type'] === 'found'): ?><a href="<?= BASE_URL ?>/login.php" class="btn btn-primary">Login to claim</a><?php endif; ?>
</div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
