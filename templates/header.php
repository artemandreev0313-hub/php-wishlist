<?php $user = current_user(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Список желаний</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="site-header">
    <div class="logo">🎁 Wishlist</div>
    <nav>
        <a href="index.php">Пользователи</a>
        <?php if ($user): ?>
            <a href="wishlist.php?user_id=<?= (int)$user['id'] ?>">Мои желания</a>
            <span><?= e($user['username']) ?></span>
            <a href="logout.php">Выйти</a>
        <?php else: ?>
            <a href="login.php">Войти</a>
            <a href="register.php">Регистрация</a>
        <?php endif; ?>
    </nav>
</header>
<main>