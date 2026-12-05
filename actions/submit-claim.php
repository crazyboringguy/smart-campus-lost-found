<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ' . BASE_URL . '/user/browse-items.php'); exit; }
csrf_check();
$id = (int)($_POST['item_id'] ?? 0); $desc = trim($_POST['description'] ?? '');
$det = trim($_POST['identifying_details'] ?? ''); $contact = trim($_POST['contact_info'] ?? '');
$st = $pdo->prepare("SELECT * FROM items WHERE id=? AND type='found' AND status IN ('active','matched','claim_pending')");
$st->execute([$id]); $item = $st->fetch();
$back = BASE_URL . '/user/item-details.php?id=' . $id;
if (!$item) { flash('This item is not available for claims.', 'danger'); header('Location: ' . BASE_URL . '/user/browse-items.php'); exit; }
$st = $pdo->prepare("SELECT COUNT(*) FROM claims WHERE item_id=? AND user_id=? AND status='pending'"); $st->execute([$id, $_SESSION['user_id']]);
if ($item['user_id'] == $_SESSION['user_id']) flash('You cannot claim an item you reported.', 'danger');
elseif (strlen($desc) < 10) flash('Please explain why the item is yours (at least 10 characters).', 'danger');
elseif ($st->fetchColumn()) flash('You already have a pending claim for this item.', 'danger');
else {
    $pdo->prepare('INSERT INTO claims (item_id,user_id,description,identifying_details,contact_info) VALUES (?,?,?,?,?)')->execute([$id, $_SESSION['user_id'], $desc, $det ?: null, $contact ?: null]);
    $pdo->prepare("UPDATE items SET status='claim_pending' WHERE id=?")->execute([$id]);
    foreach ($pdo->query("SELECT id FROM users WHERE role='admin'")->fetchAll() as $a)
        notify($pdo, $a['id'], "New claim submitted for \"{$item['name']}\".", BASE_URL . '/admin/claims.php');
    flash('Claim submitted. An administrator will review it.');
    header('Location: ' . BASE_URL . '/user/my-claims.php'); exit;
}
header('Location: ' . $back);
