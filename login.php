<?php
$pageTitle = 'Login';
require 'includes/functions.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $st = $pdo->prepare('SELECT * FROM users WHERE email = ?'); $st->execute([trim($_POST['email'] ?? '')]);
    $u = $st->fetch();
    if (!$u || !password_verify($_POST['password'] ?? '', $u['password_hash'])) $error = 'Invalid email or password.';
    elseif (!$u['is_active']) $error = 'Your account has been deactivated. Contact the administrator.';
    else {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $u['id']; $_SESSION['name'] = $u['full_name']; $_SESSION['role'] = $u['role'];
        header('Location: ' . ($u['role'] === 'admin' ? 'admin/dashboard.php' : 'user/dashboard.php')); exit;
    }
}
require 'includes/header.php';
?>
<div class="row justify-content-center"><div class="col-md-5"><div class="card p-4">
 <h4 class="mb-3">Login</h4>
 <?php if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>
 <form method="post"><?= csrf_field() ?>
  <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
  <button class="btn btn-primary w-100">Login</button>
 </form>
 <p class="small mt-3 mb-0">New here? <a href="register.php">Create an account</a></p>
</div></div></div>
<?php require 'includes/footer.php'; ?>
