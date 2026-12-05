<?php
$pageTitle = 'My Reports';
require_once __DIR__ . '/../includes/functions.php';
require_login();
$st = $pdo->prepare('SELECT i.*, c.name AS category FROM items i JOIN categories c ON c.id=i.category_id WHERE i.user_id=? ORDER BY i.created_at DESC');
$st->execute([$_SESSION['user_id']]); $items = $st->fetchAll();
$ms = $pdo->prepare('SELECT m.score, f.*, c.name AS category FROM matches m JOIN items f ON f.id=m.found_id JOIN categories c ON c.id=f.category_id WHERE m.lost_id=? ORDER BY m.score DESC');
require __DIR__ . '/../includes/header.php';
?>
<h3 class="mb-3">My Reports</h3>
<?php if (!$items): ?><p class="text-muted">You have not reported anything yet.</p><?php endif; ?>
<?php foreach ($items as $report): ?>
 <div class="card p-3 mb-3">
  <div class="d-flex justify-content-between flex-wrap">
   <div><span class="badge <?= $report['type']==='lost'?'bg-danger':'bg-success' ?>"><?= strtoupper(e($report['type'])) ?></span>
    <strong class="ms-2"><?= e($report['name']) ?></strong> <span class="text-muted small">· <?= e($report['category']) ?> · <?= e($report['location']) ?> · <?= e($report['event_date']) ?></span></div>
   <span class="badge bg-secondary"><?= e(str_replace('_', ' ', $report['status'])) ?></span>
  </div>
  <?php if ($report['type'] === 'lost'): $ms->execute([$report['id']]); $found = $ms->fetchAll(); if ($found): ?>
   <div class="alert alert-info mt-3 mb-2 py-2"><i class="fa-solid fa-bell me-1"></i>Possible Match Found! (a match does not guarantee ownership)</div>
   <div class="row g-3"><?php foreach ($found as $it): ?>
    <div class="col-6 col-md-3"><?php include __DIR__ . '/../includes/item-card.php'; ?><div class="text-center small fw-semibold mt-1">Match: <?= (int)$it['score'] ?>%</div></div>
   <?php endforeach; ?></div>
  <?php endif; endif; ?>
 </div>
<?php endforeach; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
