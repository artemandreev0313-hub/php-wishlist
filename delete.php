<?php
require __DIR__ . '/bootstrap.php';

$user = require_auth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Только POST');
}

verify_csrf();
$id = (int)($_POST['id'] ?? 0);

$stmt = db()->prepare('SELECT * FROM wishes WHERE id = ?');
$stmt->execute([$id]);
$wish = $stmt->fetch();

if (!$wish || !can_modify_wish($wish, $user)) {
    http_response_code(403);
    exit('Удалить можно только своё желание');
}

$stmt = db()->prepare('DELETE FROM wishes WHERE id = ?');
$stmt->execute([$id]);

redirect('wishlist.php?user_id=' . $user['id']);