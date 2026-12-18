<?php
require __DIR__ . '/bootstrap.php';

$user   = current_user();
$userId = (int)($_GET['user_id'] ?? 0);

$stmt = db()->prepare('SELECT id, username FROM users WHERE id = ?');
$stmt->execute([$userId]);
$owner = $stmt->fetch();

if (!$owner) {
    http_response_code(404);
    exit('Пользователь не найден');
}

$stmt = db()->prepare('SELECT * FROM wishes WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$userId]);
$wishes = $stmt->fetchAll();

$isOwner = $user && (int)$user['id'] === $userId;

include __DIR__ . '/templates/header.php';
?>
<h1>Список желаний: <?= e($owner['username']) ?></h1>

<?php if ($isOwner): ?>
    <p><a class="btn" href="create.php">Добавить желание</a></p>
<?php endif; ?>

<?php if (!$wishes): ?>
    <p>Пока пусто.</p>
<?php else: ?>
    <ul class="wishes">
    <?php foreach ($wishes as $w): ?>
        <li>
            <strong><?= e($w['title']) ?></strong>
            <?php if ($w['price'] !== null): ?> — <?= e($w['price']) ?> ₽<?php endif; ?>
            <?php if ($w['description']): ?><p><?= e($w['description']) ?></p><?php endif; ?>
            <?php if ($w['link']): ?><p><a href="<?= e($w['link']) ?>" target="_blank">Ссылка</a></p><?php endif; ?>
            <?php if ($isOwner): ?>
                <p>
                    <a href="edit.php?id=<?= (int)$w['id'] ?>">Редактировать</a>
                    <form method="post" action="delete.php" style="display:inline">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="id" value="<?= (int)$w['id'] ?>">
                        <button onclick="return confirm('Удалить?')">Удалить</button>
                    </form>
                </p>
            <?php endif; ?>
        </li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php include __DIR__ . '/templates/footer.php'; ?>