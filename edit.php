<?php
require __DIR__ . '/bootstrap.php';

$user = require_auth();
$id   = (int)($_GET['id'] ?? 0);

$stmt = db()->prepare('SELECT * FROM wishes WHERE id = ?');
$stmt->execute([$id]);
$wish = $stmt->fetch();

if (!$wish || !can_modify_wish($wish, $user)) {
    http_response_code(403);
    exit('Редактировать можно только своё желание');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $stmt = db()->prepare('UPDATE wishes SET title = ?, description = ?, price = ?, link = ?, updated_at = NOW() WHERE id = ?');
    $stmt->execute([
        trim($_POST['title'] ?? ''),
        trim($_POST['description'] ?? '') ?: null,
        $_POST['price'] !== '' ? (float)$_POST['price'] : null,
        trim($_POST['link'] ?? '') ?: null,
        $id,
    ]);
    redirect('wishlist.php?user_id=' . $user['id']);
}

include __DIR__ . '/templates/header.php';
?>
<h1>Редактирование</h1>
<form method="post">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <label>Название <input name="title" value="<?= e($wish['title']) ?>" required></label>
    <label>Описание <textarea name="description"><?= e($wish['description']) ?></textarea></label>
    <label>Цена <input name="price" type="number" step="0.01" value="<?= e($wish['price']) ?>"></label>
    <label>Ссылка <input name="link" type="url" value="<?= e($wish['link']) ?>"></label>
    <button>Сохранить</button>
</form>
<?php include __DIR__ . '/templates/footer.php'; ?>