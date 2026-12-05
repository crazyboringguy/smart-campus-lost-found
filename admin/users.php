<?php
$pageTitle = 'Manage Users';
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $s = $pdo->prepare("SELECT * FROM users WHERE id=? AND role<>'admin'"); $s->execute([(int)($_POST['id'] ?? 0)]); $u = $s->fetch();
    if ($u) {
        $new = $u['is_active'] ? 0 : 1;
        $pdo->prepare('UPDATE users SET is_active=? WHERE id=?')->execute([$new, $u['id']]);
        admin_log($pdo, ($new ? 'Activated' : 'Deactivated') . " user #{$u['id']} ({$u['email']})");
        flash('User ' . ($new ? 'activated.' : 'deactivated.'));
    }
    header('Location: users.php'); exit;
}
$q = '%' . trim($_GET['q'] ?? '') . '%';
$st = $pdo->prepare("SELECT * FROM users WHERE role<>'admin' AND (full_name LIKE ? OR email LIKE ? OR college_id LIKE ?) ORDER BY created_at DESC");
$st->execute([$q, $q, $q]); $users = $st->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<h3 class="mb-3">Manage Users</h3>
<form class="d-flex gap-2 mb-3" style="max-width:420px"><input name="q" class="form-control" placeholder="Search name, email or ID" value="<?= e($_GET['q'] ?? '') ?>"><button class="btn btn-primary">Search</button></form>
<div class="table-responsive card p-2"><table class="table align-middle mb-0"><thead><tr><th>Name</th><th>ID</th><th>Email</th><th>Role</th><th>Dept</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($users as $u): ?><tr><td><?= e($u['full_name']) ?></td><td><?= e($u['college_id']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['role']) ?></td><td><?= e($u['department']) ?></td>
 <td><span class="badge bg-<?= $u['is_active'] ? 'success' : 'secondary' ?>"><?= $u['is_active'] ? 'Active' : 'Inactive' ?></span></td>
 <td><form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $u['id'] ?>"><button class="btn btn-sm btn-outline-primary"><?= $u['is_active'] ? 'Deactivate' : 'Activate' ?></button></form></td></tr><?php endforeach; ?>
</tbody></table></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
