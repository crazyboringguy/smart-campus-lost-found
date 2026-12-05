<?php
// Shared form for lost and found reports. $type is set by the calling file.
require_once __DIR__ . '/../includes/functions.php';
require_login();
$pageTitle = 'Report ' . ucfirst($type) . ' Item';
$cats = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
$errors = []; $v = ['name'=>'','category_id'=>'','description'=>'','location'=>'','event_date'=>'','event_time'=>'','extra_details'=>''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($v as $k => $_) $v[$k] = trim($_POST[$k] ?? '');
    if (strlen($v['name']) < 2) $errors[] = 'Item name is required.';
    $st = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE id=?'); $st->execute([(int)$v['category_id']]);
    if (!$st->fetchColumn()) $errors[] = 'Choose a valid category.';
    if (strlen($v['description']) < 10) $errors[] = 'Description must be at least 10 characters.';
    if ($v['location'] === '') $errors[] = 'Location is required.';
    $d = DateTime::createFromFormat('Y-m-d', $v['event_date']);
    if (!$d || $d->format('Y-m-d') !== $v['event_date'] || $v['event_date'] > date('Y-m-d')) $errors[] = 'Enter a valid date (not in the future).';
    if ($v['event_time'] !== '' && !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $v['event_time'])) $errors[] = 'Invalid time.';
    $imgErr = ''; $img = save_image($_FILES['image'] ?? [], $imgErr);
    if ($img === false) $errors[] = $imgErr;
    if (!$errors) {
        $pdo->prepare('INSERT INTO items (user_id,category_id,type,name,description,location,event_date,event_time,image,extra_details) VALUES (?,?,?,?,?,?,?,?,?,?)')
            ->execute([$_SESSION['user_id'], $v['category_id'], $type, $v['name'], $v['description'], $v['location'], $v['event_date'], $v['event_time'] ?: null, $img, $v['extra_details'] ?: null]);
        run_matching($pdo, (int)$pdo->lastInsertId());
        flash(ucfirst($type) . ' item reported successfully.');
        header('Location: my-reports.php'); exit;
    }
}
$dl = $type === 'lost' ? 'Lost' : 'Found';
require __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center"><div class="col-lg-8"><div class="card p-4">
 <h4 class="mb-3">Report <?= $dl ?> Item</h4>
 <?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>
 <form method="post" enctype="multipart/form-data" class="row g-3"><?= csrf_field() ?>
  <div class="col-md-8"><label class="form-label">Item Name</label><input name="name" class="form-control" value="<?= e($v['name']) ?>" required></div>
  <div class="col-md-4"><label class="form-label">Category</label><select name="category_id" class="form-select" required><option value="">Select</option>
   <?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>" <?= $v['category_id']==$c['id']?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
  <div class="col-12"><label class="form-label">Description</label><textarea name="description" rows="3" class="form-control" required><?= e($v['description']) ?></textarea></div>
  <div class="col-md-6"><label class="form-label"><?= $dl ?> Location</label><input name="location" class="form-control" value="<?= e($v['location']) ?>" required></div>
  <div class="col-md-3"><label class="form-label"><?= $dl ?> Date</label><input type="date" name="event_date" max="<?= date('Y-m-d') ?>" class="form-control" value="<?= e($v['event_date']) ?>" required></div>
  <div class="col-md-3"><label class="form-label">Approx. Time <small class="text-muted">(optional)</small></label><input type="time" name="event_time" class="form-control" value="<?= e($v['event_time']) ?>"></div>
  <div class="col-12"><label class="form-label">Item Image <small class="text-muted">(JPG/PNG/WEBP, max 2 MB)</small></label><input type="file" name="image" accept="image/*" class="form-control"></div>
  <div class="col-12"><label class="form-label">Additional Identifying Details <small class="text-muted">(kept private, never shown publicly)</small></label><textarea name="extra_details" rows="2" class="form-control"><?= e($v['extra_details']) ?></textarea></div>
  <div class="col-12"><button class="btn btn-primary">Submit <?= $dl ?> Report</button></div>
 </form>
</div></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
