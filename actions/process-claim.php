<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ' . BASE_URL . '/admin/claims.php'); exit; }
csrf_check();
$act = $_POST['action'] ?? ''; $remarks = trim($_POST['remarks'] ?? '');
$st = $pdo->prepare('SELECT c.*, i.name AS item_name FROM claims c JOIN items i ON i.id=c.item_id WHERE c.id=?');
$st->execute([(int)($_POST['claim_id'] ?? 0)]); $c = $st->fetch();
$link = BASE_URL . '/user/my-claims.php'; $log = null;
if (!$c || !in_array($act, ['approve', 'reject', 'return'], true)) flash('Invalid request.', 'danger');
elseif ($act === 'return' && $c['status'] === 'approved') {
    $pdo->prepare("UPDATE items SET status='returned' WHERE id=?")->execute([$c['item_id']]);
    notify($pdo, $c['user_id'], "\"{$c['item_name']}\" has been marked as returned to you.", $link);
    $log = "Marked item #{$c['item_id']} returned (claim #{$c['id']})";
} elseif ($act !== 'return' && $c['status'] === 'pending') {
    $new = $act === 'approve' ? 'approved' : 'rejected';
    $pdo->prepare('UPDATE claims SET status=?, admin_remarks=? WHERE id=?')->execute([$new, $remarks ?: null, $c['id']]);
    if ($new === 'approved') $pdo->prepare("UPDATE items SET status='matched' WHERE id=?")->execute([$c['item_id']]);
    else {   // reopen the item if no other claim is waiting
        $n = $pdo->prepare("SELECT COUNT(*) FROM claims WHERE item_id=? AND status='pending'"); $n->execute([$c['item_id']]);
        if (!$n->fetchColumn()) $pdo->prepare("UPDATE items SET status='active' WHERE id=? AND status='claim_pending'")->execute([$c['item_id']]);
    }
    notify($pdo, $c['user_id'], "Your claim for \"{$c['item_name']}\" was $new." . ($remarks ? " Remarks: $remarks" : ''), $link);
    $log = ucfirst($new) . " claim #{$c['id']}";
} else flash('That action is not allowed for the current status.', 'danger');
if ($log) { $pdo->prepare('INSERT INTO admin_logs (admin_id, action) VALUES (?,?)')->execute([$_SESSION['user_id'], $log]); flash('Done: ' . $log); }
header('Location: ' . BASE_URL . '/admin/claims.php');
