<?php
$pageTitle = 'Register';
require 'includes/functions.php';
$errors = []; $v = ['full_name'=>'','college_id'=>'','email'=>'','phone'=>'','department'=>'','role'=>'student'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($v as $k => $_) $v[$k] = trim($_POST[$k] ?? '');
    $pw = $_POST['password'] ?? ''; $pw2 = $_POST['confirm'] ?? '';
    if (strlen($v['full_name']) < 3) $errors[] = 'Enter your full name.';
    if (!preg_match('/^[A-Za-z0-9\-]{3,30}$/', $v['college_id'])) $errors[] = 'Enter a valid USN / Staff ID.';
    if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email.';
    if (!preg_match('/^[0-9]{10}$/', $v['phone'])) $errors[] = 'Phone must be 10 digits.';
    if ($v['department'] === '') $errors[] = 'Enter your department.';
    if (!in_array($v['role'], ['student', 'staff'], true)) $errors[] = 'Invalid role.';   // admin can never be chosen
    if (strlen($pw) < 8) $errors[] = 'Password must be at least 8 characters.';
    if ($pw !== $pw2) $errors[] = 'Passwords do not match.';
    if (!$errors) {
        $st = $pdo->prepare('SELECT COUNT(*) FROM users WHERE email=? OR college_id=?'); $st->execute([$v['email'], $v['college_id']]);
        if ($st->fetchColumn()) $errors[] = 'Email or USN / Staff ID is already registered.';
    }
    if (!$errors) {
        $pdo->prepare('INSERT INTO users (full_name,college_id,email,phone,department,password_hash,role) VALUES (?,?,?,?,?,?,?)')
            ->execute([$v['full_name'], $v['college_id'], $v['email'], $v['phone'], $v['department'], password_hash($pw, PASSWORD_DEFAULT), $v['role']]);
        flash('Registration successful. Please log in.');
        header('Location: login.php'); exit;
    }
}
require 'includes/header.php';
?>
<div class="row justify-content-center"><div class="col-md-7 col-lg-6"><div class="card p-4">
 <h4 class="mb-3">Create your account</h4>
 <?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>
 <form method="post" class="row g-3"><?= csrf_field() ?>
  <div class="col-12"><label class="form-label">Full Name</label><input name="full_name" class="form-control" value="<?= e($v['full_name']) ?>" required></div>
  <div class="col-md-6"><label class="form-label">USN / Staff ID</label><input name="college_id" class="form-control" value="<?= e($v['college_id']) ?>" required></div>
  <div class="col-md-6"><label class="form-label">Role</label><select name="role" class="form-select"><option value="student" <?= $v['role']==='student'?'selected':'' ?>>Student</option><option value="staff" <?= $v['role']==='staff'?'selected':'' ?>>Staff</option></select></div>
  <div class="col-12"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= e($v['email']) ?>" required></div>
  <div class="col-md-6"><label class="form-label">Phone</label><input name="phone" class="form-control" value="<?= e($v['phone']) ?>" required></div>
  <div class="col-md-6"><label class="form-label">Department</label><input name="department" class="form-control" value="<?= e($v['department']) ?>" required></div>
  <div class="col-md-6"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
  <div class="col-md-6"><label class="form-label">Confirm Password</label><input type="password" name="confirm" class="form-control" required></div>
  <div class="col-12"><button class="btn btn-primary w-100">Register</button></div>
 </form>
</div></div></div>
<?php require 'includes/footer.php'; ?>
