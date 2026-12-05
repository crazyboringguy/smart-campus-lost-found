<?php require_once __DIR__ . '/functions.php'; $flash = flash(); $unread = 0;
if (isset($_SESSION['user_id'])) { $u = $pdo->prepare('SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0'); $u->execute([$_SESSION['user_id']]); $unread = (int)$u->fetchColumn(); } ?>
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'Smart Campus Lost & Found') ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head><body>
<nav class="navbar navbar-expand-lg navbar-dark bg-navy sticky-top">
 <div class="container">
  <a class="navbar-brand fw-semibold" href="<?= BASE_URL ?>/index.php"><i class="fa-solid fa-magnifying-glass-location me-2"></i>Smart Campus L&amp;F</a>
  <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="nav">
   <ul class="navbar-nav ms-auto align-items-lg-center">
    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/index.php">Home</a></li>
    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/user/browse-items.php">Browse Items</a></li>
    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/index.php#how">How It Works</a></li>
    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/index.php#about">About</a></li>
    <?php if (isset($_SESSION['user_id'])): ?>
     <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/user/report-lost.php">Report Lost</a></li>
     <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/user/report-found.php">Report Found</a></li>
     <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/user/my-reports.php">My Reports</a></li>
     <?php if ($_SESSION['role'] === 'admin'): ?>
     <li class="nav-item dropdown"><a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Admin</a><ul class="dropdown-menu">
      <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/dashboard.php">Dashboard</a></li>
      <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/users.php">Manage Users</a></li>
      <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/lost-items.php">Manage Lost Items</a></li>
      <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/found-items.php">Manage Found Items</a></li>
      <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/claims.php">Manage Claims</a></li>
      <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/categories.php">Manage Categories</a></li>
      <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/activity-logs.php">Activity Logs</a></li></ul></li>
     <?php else: ?>
     <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/user/dashboard.php">Dashboard</a></li>
     <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/user/my-claims.php">My Claims</a></li>
     <?php endif; ?>
     <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/user/notifications.php"><i class="fa-solid fa-bell"></i><?php if ($unread): ?> <span class="badge bg-danger"><?= $unread ?></span><?php endif; ?></a></li>
     <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/user/profile.php">Profile</a></li>
     <li class="nav-item"><a class="btn btn-sm btn-light ms-lg-2" href="<?= BASE_URL ?>/logout.php">Logout (<?= e($_SESSION['name']) ?>)</a></li>
    <?php else: ?>
     <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/login.php">Login</a></li>
     <li class="nav-item"><a class="btn btn-sm btn-info ms-lg-2" href="<?= BASE_URL ?>/register.php">Register</a></li>
    <?php endif; ?>
   </ul>
  </div>
 </div>
</nav>
<main class="container py-4">
<?php if ($flash): ?><div class="alert alert-<?= e($flash[1]) ?>"><?= e($flash[0]) ?></div><?php endif; ?>
