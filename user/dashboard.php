<?php
$pageTitle = 'Dashboard';
require_once __DIR__ . '/../includes/functions.php';
require_login();
if ($_SESSION['role'] === 'admin') { header('Location: ../admin/dashboard.php'); exit; }
$uid = $_SESSION['user_id'];
$one = function ($sql) use ($pdo, $uid) { $s = $pdo->prepare($sql); $s->execute([$uid]); return (int)$s->fetchColumn(); };
$stats = [
 'Lost Reports' => $one("SELECT COUNT(*) FROM items WHERE user_id=? AND type='lost'"),
 'Found Reports' => $one("SELECT COUNT(*) FROM items WHERE user_id=? AND type='found'"),
 'Active Claims' => $one("SELECT COUNT(*) FROM claims WHERE user_id=? AND status='pending'"),
 'Possible Matches' => $one("SELECT COUNT(*) FROM matches m JOIN items l ON l.id=m.lost_id WHERE l.user_id=?"),
];
$me = $pdo->prepare('SELECT * FROM users WHERE id=?'); $me->execute([$uid]); $me = $me->fetch();
$ns = $pdo->prepare('SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC LIMIT 5'); $ns->execute([$uid]); $ns = $ns->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<h3>Welcome, <?= e($me['full_name']) ?></h3>
<p class="text-muted"><?= e(ucfirst($me['role'])) ?> · <?= e($me['college_id']) ?> · <?= e($me['department']) ?> · <?= e($me['email']) ?></p>
<div class="row g-3 text-center mb-4"><?php foreach ($stats as $l => $n): ?>
 <div class="col-6 col-md-3"><div class="card p-3"><div class="stat"><?= $n ?></div><div class="text-muted small"><?= e($l) ?></div></div></div><?php endforeach; ?></div>
<div class="mb-4">
 <a class="btn btn-primary me-1" href="report-lost.php">Report Lost</a><a class="btn btn-primary me-1" href="report-found.php">Report Found</a>
 <a class="btn btn-outline-primary me-1" href="my-reports.php">My Reports</a><a class="btn btn-outline-primary" href="browse-items.php">Browse Items</a></div>
<h5>Recent Activity</h5>
<?php if (!$ns): ?><p class="text-muted">Nothing yet.</p><?php endif; ?>
<?php foreach ($ns as $n): ?><div class="card p-2 mb-2 small"><?= e($n['message']) ?> <span class="text-muted">· <?= e($n['created_at']) ?></span></div><?php endforeach; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
