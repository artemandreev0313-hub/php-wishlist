<?php
require __DIR__ . '/bootstrap.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if ($username === '') {
        $errors[] = 'Введите имя';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Некорректный email';
    }
    if ($password === '' || $password !== $confirm) {
        $errors[] = 'Пароли не совпадают';
    }

    if (!$errors) {
        $stmt = db()->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email уже зарегистрирован';
        } else {
            $stmt = db()->prepare('INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)');
            $stmt->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT)]);
            redirect('login.php');
        }
    }
}

include __DIR__ . '/templates/header.php';
?>
<h1>Регистрация</h1>
<?php foreach ($errors as $err): ?>
    <p class="error"><?= e($err) ?></p>
<?php endforeach; ?>
<form method="post">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <label>Имя <input name="username" value="<?= e($_POST['username'] ?? '') ?>"></label>
    <label>Email <input name="email" type="email" value="<?= e($_POST['email'] ?? '') ?>"></label>
    <label>Пароль <input name="password" type="password"></label>
    <label>Подтверждение <input name="confirm" type="password"></label>
    <button>Зарегистрироваться</button>
</form>
<?php include __DIR__ . '/templates/footer.php'; ?>