<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
require_once __DIR__ . '/../config/database.php';

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function csrf_field() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function csrf_check() {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(403); exit('Invalid CSRF token.'); }
}
function flash($msg = null, $type = 'success') {
    if ($msg !== null) { $_SESSION['flash'] = [$msg, $type]; return null; }
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}
function require_login() {
    if (!isset($_SESSION['user_id'])) { header('Location: ' . BASE_URL . '/login.php'); exit; }
}
function require_role($role) {
    require_login();
    if ($_SESSION['role'] !== $role) { http_response_code(403); exit('Access denied.'); }
}
function notify($pdo, $userId, $msg, $link = null) {
    $pdo->prepare('INSERT INTO notifications (user_id, message, link) VALUES (?,?,?)')->execute([$userId, $msg, $link]);
}

/* Returns saved file name, null (no file chosen) or false (invalid; $err is set). */
function save_image($file, &$err) {
    if (empty($file['name'])) return null;
    if ($file['error'] !== UPLOAD_ERR_OK) { $err = 'Image upload failed.'; return false; }
    if ($file['size'] > 2 * 1024 * 1024) { $err = 'Image must be smaller than 2 MB.'; return false; }
    $mime = finfo_file(finfo_open(FILEINFO_MIME_TYPE), $file['tmp_name']);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
    if (!$ext) { $err = 'Only JPG, PNG or WEBP images are allowed.'; return false; }
    $name = bin2hex(random_bytes(10)) . '.' . $ext;   // safe random name
    move_uploaded_file($file['tmp_name'], __DIR__ . '/../uploads/items/' . $name);
    return $name;
}

/* ---------- SMART MATCHING (weights: category 30, name 35, location 20, date 15) ---------- */
function keywords($text) {
    return array_unique(array_filter(preg_split('/\W+/', strtolower($text)), fn($w) => strlen($w) > 2));
}
function match_score($lost, $found) {
    $score = 0;
    if ($lost['category_id'] == $found['category_id']) $score += 30;
    $a = keywords($lost['name'] . ' ' . $lost['description']); $b = keywords($found['name'] . ' ' . $found['description']);
    $union = count(array_unique(array_merge($a, $b)));
    if ($union) $score += 35 * count(array_intersect($a, $b)) / $union;   // Jaccard similarity
    similar_text(strtolower($lost['location']), strtolower($found['location']), $pct);
    $score += 20 * $pct / 100;
    $days = abs((strtotime($lost['event_date']) - strtotime($found['event_date'])) / 86400);
    $score += 15 * max(0, 1 - $days / 14);                                 // 0 after 14 days apart
    return (int)round($score);
}
/* Compare a newly saved item with active items of the opposite type. */
function run_matching($pdo, $itemId) {
    $st = $pdo->prepare('SELECT * FROM items WHERE id = ?'); $st->execute([$itemId]); $item = $st->fetch();
    $other = $item['type'] === 'lost' ? 'found' : 'lost';
    $st = $pdo->prepare("SELECT * FROM items WHERE type = ? AND status = 'active' AND user_id <> ?");
    $st->execute([$other, $item['user_id']]);
    foreach ($st->fetchAll() as $o) {
        $lost = $item['type'] === 'lost' ? $item : $o; $found = $item['type'] === 'found' ? $item : $o;
        $score = match_score($lost, $found);
        if ($score < 40) continue;
        $ins = $pdo->prepare('INSERT IGNORE INTO matches (lost_id, found_id, score) VALUES (?,?,?)');
        $ins->execute([$lost['id'], $found['id'], $score]);
        if ($ins->rowCount() === 1)   // only notify when the pair is new (no duplicates)
            notify($pdo, $lost['user_id'], "Possible Match Found! \"{$lost['name']}\" may match a found item ($score%).", BASE_URL . '/user/my-reports.php');
    }
}

function admin_log($pdo, $action) {
    $pdo->prepare('INSERT INTO admin_logs (admin_id, action) VALUES (?,?)')->execute([$_SESSION['user_id'], $action]);
}
