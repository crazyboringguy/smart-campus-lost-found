<?php
// Shared admin page for lost and found reports. $type is set by the calling file.
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
$pageTitle = 'Manage ' . ucfirst($type) . ' Items';
$allowed = ['active', 'matched', 'claim_pending', 'returned', 'closed'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $s = $pdo->prepare('SELECT * FROM items WHERE id=? AND type=?'); $s->execute([(int)($_POST['id'] ?? 0), $type]); $it = $s->fetch();
    if ($it && ($_POST['action'] ?? '') === 'status' && in_array($_POST['status'] ?? '', $allowed, true)) {
        $pdo->prepare('UPDATE items SET status=? WHERE id=?')->execute([$_POST['status'], $it['id']]);
        notify($pdo, $it['user_id'], "Status of your $type report \"{$it['name']}\" is now " . str_replace('_', ' ', $_POST['status']) . '.', BASE_URL . '/user/my-reports.php');
        admin_log($pdo, "Set item #{$it['id']} status to {$_POST['status']}"); flash('Status updated.');
    } elseif ($it && ($_POST['action'] ?? '') === 'delete') {
        $pdo->prepare('DELETE FROM items WHERE id=?')->execute([$it['id']]);
        if ($it['image']) @unlink(__DIR__ . '/../uploads/items/' . basename($it['image']));
        admin_log($pdo, "Removed $type item #{$it['id']} ({$it['name']})"); flash('Report removed.');
    }
    header('Location: ' . $type . '-items.php'); exit;
}
$st = $pdo->prepare('SELECT i.*, c.name AS category, u.full_name FROM items i JOIN categories c ON c.id=i.category_id JOIN users u ON u.id=i.user_id WHERE i.type=? ORDER BY i.created_at DESC');
$st->execute([$type]); $items = $st->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<h3 class="mb-3"><?= e($pageTitle) ?></h3>
<div class="table-responsive card p-2"><table class="table align-middle mb-0"><thead><tr><th>Item</th><th>Category</th><th>Location</th><th>Date</th><th>By</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($items as $i): ?><tr>
 <td><a href="../user/item-details.php?id=<?= $i['id'] ?>"><?= e($i['name']) ?></a></td><td><?= e($i['category']) ?></td><td><?= e($i['location']) ?></td><td><?= e($i['event_date']) ?></td><td><?= e($i['full_name']) ?></td>
 <td><form method="post" class="d-flex gap-1"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $i['id'] ?>"><input type="hidden" name="action" value="status">
  <select name="status" class="form-select form-select-sm"><?php foreach ($allowed as $a): ?><option value="<?= $a ?>" <?= $i['status']===$a?'selected':'' ?>><?= e(str_replace('_', ' ', $a)) ?></option><?php endforeach; ?></select><button class="btn btn-sm btn-primary">Save</button></form></td>
 <td><form method="post" onsubmit="return confirm('Remove this report?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $i['id'] ?>"><input type="hidden" name="action" value="delete"><button class="btn btn-sm btn-outline-danger">Remove</button></form></td></tr><?php endforeach; ?>
</tbody></table></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
