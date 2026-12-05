<?php
$pageTitle = 'Home';
require 'includes/header.php';
$count = fn($sql) => (int)$pdo->query($sql)->fetchColumn();
$stats = [
  'Total Lost Items' => $count("SELECT COUNT(*) FROM items WHERE type='lost'"),
  'Total Found Items' => $count("SELECT COUNT(*) FROM items WHERE type='found'"),
  'Items Returned' => $count("SELECT COUNT(*) FROM items WHERE status='returned'"),
  'Registered Users' => $count("SELECT COUNT(*) FROM users WHERE role<>'admin'"),
];
$recent = $pdo->query("SELECT i.*, c.name AS category FROM items i JOIN categories c ON c.id=i.category_id WHERE i.status IN ('active','matched','claim_pending') ORDER BY i.created_at DESC LIMIT 6")->fetchAll();
?>
<section class="hero text-center mb-4">
 <h1 class="fw-bold">Lost Something on Campus? Let's Find It Together.</h1>
 <p class="lead mx-auto" style="max-width:640px">A smarter and simpler way to report, discover and recover lost belongings within your college campus.</p>
 <a href="<?= BASE_URL ?>/user/report-lost.php" class="btn btn-info btn-lg m-1">Report Lost Item</a>
 <a href="<?= BASE_URL ?>/user/report-found.php" class="btn btn-outline-light btn-lg m-1">Report Found Item</a>
</section>
<div class="row g-3 text-center mb-5">
 <?php foreach ($stats as $label => $n): ?>
  <div class="col-6 col-md-3"><div class="card p-3"><div class="stat"><?= $n ?></div><div class="text-muted small"><?= e($label) ?></div></div></div>
 <?php endforeach; ?>
</div>
<section id="how" class="mb-5">
 <h3 class="mb-3">How It Works</h3>
 <div class="row g-3">
  <div class="col-md-4"><div class="card p-3 h-100"><h5><i class="fa-solid fa-pen-to-square text-info me-2"></i>1. Report</h5>Submit lost or found item details.</div></div>
  <div class="col-md-4"><div class="card p-3 h-100"><h5><i class="fa-solid fa-magnifying-glass text-info me-2"></i>2. Discover</h5>Search listings and view possible matches.</div></div>
  <div class="col-md-4"><div class="card p-3 h-100"><h5><i class="fa-solid fa-handshake text-info me-2"></i>3. Recover</h5>Submit a claim and recover your belongings after verification.</div></div>
 </div>
</section>
<section class="mb-5">
 <h3 class="mb-3">Recent Items</h3>
 <?php if (!$recent): ?><p class="text-muted">No items reported yet.</p><?php endif; ?>
 <div class="row g-3">
  <?php foreach ($recent as $it): ?><div class="col-6 col-md-4 col-lg-2"><?php include 'includes/item-card.php'; ?></div><?php endforeach; ?>
 </div>
</section>
<section id="about"><h3>About</h3>
 <p class="text-muted">Smart Campus Lost &amp; Found replaces WhatsApp groups and notice boards with one searchable, database-driven platform for students and staff.</p></section>
<?php require 'includes/footer.php'; ?>
