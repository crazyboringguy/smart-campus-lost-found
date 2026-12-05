<?php
$pageTitle = 'Browse Items';
require_once __DIR__ . '/../includes/functions.php';
$cats = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
$q = trim($_GET['q'] ?? ''); $cat = (int)($_GET['category'] ?? 0); $loc = trim($_GET['location'] ?? '');
$date = trim($_GET['date'] ?? ''); $type = $_GET['type'] ?? ''; $page = max(1, (int)($_GET['page'] ?? 1)); $per = 12;
$w = ["i.status IN ('active','matched','claim_pending')"]; $p = [];
if ($q !== '')   { $w[] = 'i.name LIKE ?'; $p[] = "%$q%"; }
if ($cat)        { $w[] = 'i.category_id = ?'; $p[] = $cat; }
if ($loc !== '') { $w[] = 'i.location LIKE ?'; $p[] = "%$loc%"; }
if ($date !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) { $w[] = 'i.event_date = ?'; $p[] = $date; }
if (in_array($type, ['lost', 'found'], true)) { $w[] = 'i.type = ?'; $p[] = $type; }
$where = implode(' AND ', $w);
$st = $pdo->prepare("SELECT COUNT(*) FROM items i WHERE $where"); $st->execute($p);
$total = (int)$st->fetchColumn(); $pages = max(1, (int)ceil($total / $per)); $page = min($page, $pages);
$st = $pdo->prepare("SELECT i.*, c.name AS category FROM items i JOIN categories c ON c.id=i.category_id WHERE $where ORDER BY i.created_at DESC LIMIT $per OFFSET " . (($page - 1) * $per));
$st->execute($p); $items = $st->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<h3 class="mb-3">Browse Items</h3>
<form class="row g-2 mb-4" method="get">
 <div class="col-md-3"><input name="q" class="form-control" placeholder="Search item name" value="<?= e($q) ?>"></div>
 <div class="col-md-2"><select name="category" class="form-select"><option value="0">All categories</option>
  <?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>" <?= $cat==$c['id']?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
 <div class="col-md-2"><input name="location" class="form-control" placeholder="Location" value="<?= e($loc) ?>"></div>
 <div class="col-md-2"><input type="date" name="date" class="form-control" value="<?= e($date) ?>"></div>
 <div class="col-md-1"><select name="type" class="form-select"><option value="">All</option><option value="lost" <?= $type==='lost'?'selected':'' ?>>Lost</option><option value="found" <?= $type==='found'?'selected':'' ?>>Found</option></select></div>
 <div class="col-md-2 d-grid"><button class="btn btn-primary">Search</button></div>
</form>
<p class="text-muted small"><?= $total ?> item(s) found, newest first.</p>
<div class="row g-3">
 <?php foreach ($items as $it): ?><div class="col-6 col-md-4 col-lg-3"><?php include __DIR__ . '/../includes/item-card.php'; ?></div><?php endforeach; ?>
</div>
<?php if ($pages > 1): ?><nav class="mt-4"><ul class="pagination justify-content-center">
 <?php for ($i = 1; $i <= $pages; $i++): $qs = http_build_query(array_merge($_GET, ['page' => $i])); ?>
  <li class="page-item <?= $i==$page?'active':'' ?>"><a class="page-link" href="?<?= e($qs) ?>"><?= $i ?></a></li><?php endfor; ?>
</ul></nav><?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
