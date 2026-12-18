<?php
require __DIR__ . '/bootstrap.php';

$user = require_auth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title = trim($_POST['title'] ?? '');
    $desc  = trim($_POST['description'] ?? '');
    $price = $_POST['price'] !== '' ? (float)$_POST['price'] : null;
    $link  = trim($_POST['link'] ?? '');

    if ($title !== '') {
        $stmt = db()->prepare('INSERT INTO wishes (user_id, title, description, price, link) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$user['id'], $title, $desc ?: null, $price, $link ?: null]);
        redirect('wishlist.php?user_id=' . $user['id']);
    }
}

include __DIR__ . '/templates/header.php';
?>
<h1>Новое желание</h1>
<form method="post">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <label>Название <input name="title" required></label>
    <label>Описание <textarea name="description"></textarea></label>
    <label>Цена <input name="price" type="number" step="0.01"></label>
    <label>Ссылка <input name="link" type="url"></label>
    <button>Сохранить</button>
</form>
<?php include __DIR__ . '/templates/footer.php'; ?>