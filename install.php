<?php
// One-time setup: creates the administrator account. Delete this file afterwards.
$pageTitle = 'Install';
require 'includes/functions.php';
$exists = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn() > 0;
$errors = [];
if (!$exists && $_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $n = trim($_POST['name'] ?? ''); $em = trim($_POST['email'] ?? ''); $pw = $_POST['password'] ?? '';
    if (strlen($n) < 3) $errors[] = 'Enter a name.';
    if (!filter_var($em, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email.';
    if (strlen($pw) < 8) $errors[] = 'Password must be at least 8 characters.';
    if (!$errors) {
        $pdo->prepare("INSERT INTO users (full_name,college_id,email,phone,department,password_hash,role) VALUES (?,?,?,?,?,?,'admin')")
            ->execute([$n, 'ADMIN', $em, '0000000000', 'Administration', password_hash($pw, PASSWORD_DEFAULT)]);
        flash('Admin created. Log in, then delete install.php.'); header('Location: login.php'); exit;
    }
}
require 'includes/header.php';
?>
<div class="row justify-content-center"><div class="col-md-5"><div class="card p-4">
<h4>Create Administrator</h4>
<?php if ($exists): ?><div class="alert alert-warning">An admin already exists. Delete install.php.</div>
<?php else: foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>
<form method="post"><?= csrf_field() ?>
 <div class="mb-3"><label class="form-label">Name</label><input name="name" class="form-control" required></div>
 <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
 <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
 <button class="btn btn-primary w-100">Create Admin</button></form><?php endif; ?>
</div></div></div>
<?php require 'includes/footer.php'; ?>
