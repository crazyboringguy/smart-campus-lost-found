<?php
$pageTitle = 'Manage Categories';
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    try {
        if (($_POST['action'] ?? '') === 'add') {
            $n = trim($_POST['name'] ?? '');
            if ($n === '' || strlen($n) > 50) flash('Enter a category name (max 50 characters).', 'danger');
            else { $pdo->prepare('INSERT INTO categories (name) VALUES (?)')->execute([$n]); admin_log($pdo, "Added category $n"); flash('Category added.'); }
        } else {
            $pdo->prepare('DELETE FROM categories WHERE id=?')->execute([(int)($_POST['id'] ?? 0)]); admin_log($pdo, 'Deleted category #' . (int)$_POST['id']); flash('Category deleted.');
        }
    } catch (PDOException $ex) { flash('Could not save: the name already exists or the category is in use.', 'danger'); }
    header('Location: categories.php'); exit;
}
$cats = $pdo->query('SELECT c.*, (SELECT COUNT(*) FROM items WHERE category_id=c.id) AS used FROM categories c ORDER BY name')->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<h3 class="mb-3">Manage Categories</h3>
<form method="post" class="d-flex gap-2 mb-3" style="max-width:420px"><?= csrf_field() ?><input type="hidden" name="action" value="add"><input name="name" class="form-control" placeholder="New category" required><button class="btn btn-primary">Add</button></form>
<div class="card p-2"><table class="table mb-0 align-middle"><tbody><?php foreach ($cats as $c): ?><tr><td><?= e($c['name']) ?></td><td class="text-muted small"><?= $c['used'] ?> item(s)</td>
 <td class="text-end"><?php if (!$c['used']): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $c['id'] ?>"><input type="hidden" name="action" value="delete"><button class="btn btn-sm btn-outline-danger">Delete</button></form><?php endif; ?></td></tr><?php endforeach; ?></tbody></table></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
