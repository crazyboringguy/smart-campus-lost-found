<?php
$pageTitle = 'My Profile';
require_once __DIR__ . '/../includes/functions.php';
require_login();
$uid = $_SESSION['user_id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (($_POST['form'] ?? '') === 'profile') {   // role is never read from the form
        $n = trim($_POST['full_name'] ?? ''); $ph = trim($_POST['phone'] ?? ''); $d = trim($_POST['department'] ?? '');
        if (strlen($n) < 3 || !preg_match('/^[0-9]{10}$/', $ph) || $d === '') flash('Enter a valid name, 10-digit phone and department.', 'danger');
        else { $pdo->prepare('UPDATE users SET full_name=?, phone=?, department=? WHERE id=?')->execute([$n, $ph, $d, $uid]); $_SESSION['name'] = $n; flash('Profile updated.'); }
    } else {
        $u = $pdo->prepare('SELECT password_hash FROM users WHERE id=?'); $u->execute([$uid]);
        $new = $_POST['new'] ?? '';
        if (!password_verify($_POST['current'] ?? '', $u->fetchColumn())) flash('Current password is wrong.', 'danger');
        elseif (strlen($new) < 8 || $new !== ($_POST['confirm'] ?? '')) flash('New password must be 8+ characters and match the confirmation.', 'danger');
        else { $pdo->prepare('UPDATE users SET password_hash=? WHERE id=?')->execute([password_hash($new, PASSWORD_DEFAULT), $uid]); flash('Password changed.'); }
    }
    header('Location: profile.php'); exit;
}
$me = $pdo->prepare('SELECT * FROM users WHERE id=?'); $me->execute([$uid]); $me = $me->fetch();
require __DIR__ . '/../includes/header.php';
?>
<div class="row g-4"><div class="col-md-6"><div class="card p-4"><h5>My Profile</h5>
 <p class="small text-muted"><?= e($me['college_id']) ?> · <?= e($me['email']) ?> · Role: <?= e(ucfirst($me['role'])) ?></p>
 <form method="post"><?= csrf_field() ?><input type="hidden" name="form" value="profile">
  <div class="mb-2"><label class="form-label">Full Name</label><input name="full_name" class="form-control" value="<?= e($me['full_name']) ?>" required></div>
  <div class="mb-2"><label class="form-label">Phone</label><input name="phone" class="form-control" value="<?= e($me['phone']) ?>" required></div>
  <div class="mb-3"><label class="form-label">Department</label><input name="department" class="form-control" value="<?= e($me['department']) ?>" required></div>
  <button class="btn btn-primary">Save</button></form></div></div>
<div class="col-md-6"><div class="card p-4"><h5>Change Password</h5>
 <form method="post"><?= csrf_field() ?><input type="hidden" name="form" value="password">
  <div class="mb-2"><label class="form-label">Current Password</label><input type="password" name="current" class="form-control" required></div>
  <div class="mb-2"><label class="form-label">New Password</label><input type="password" name="new" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Confirm New Password</label><input type="password" name="confirm" class="form-control" required></div>
  <button class="btn btn-primary">Change Password</button></form></div></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
