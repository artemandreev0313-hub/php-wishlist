<?php
require __DIR__ . '/bootstrap.php';

$user = current_user();

$users = db()->query(
    'SELECT u.id, u.username,
            (SELECT COUNT(*) FROM wishes w WHERE w.user_id = u.id) AS wishes_count
     FROM users u
     ORDER BY u.username'
)->fetchAll();

include __DIR__ . '/templates/header.php';
?>
<h1>Пользователи и их списки желаний</h1>
<ul class="users">
<?php foreach ($users as $u): ?>
    <li>
        <a href="wishlist.php?user_id=<?= (int)$u['id'] ?>"><?= e($u['username']) ?></a>
        — желаний: <?= (int)$u['wishes_count'] ?>
    </li>
<?php endforeach; ?>
</ul>
<?php include __DIR__ . '/templates/footer.php'; ?>