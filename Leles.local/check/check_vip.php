<?php
require "db.php";

$email   = trim(filter_var($_POST['email'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS));
$user_id = (int)($_POST['user_id'] ?? 0);

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $message = "Введите корректный email";
    header('Location: /user.php?error=1&message=' . urlencode($message));
    exit;
}

if ($user_id <= 0) {
    $message = "Некорректный пользователь";
    header('Location: /user.php?error=1&message=' . urlencode($message));
    exit;
}

// Проверяем, нет ли уже такой же заявки (тот же пользователь и тот же email)
$sql = 'SELECT id FROM vip_requests WHERE user_id = ? AND email = ? LIMIT 1';
$query = $pdo->prepare($sql);
$query->execute([$user_id, $email]);

if ($query->fetch()) {
    $message = "Вы уже отправили заявку с этим email. Дождитесь ответа администратора.";
    header('Location: /user.php?error=1&message=' . urlencode($message));
    exit;
}

// Если дубликата нет — создаём новую заявку
$sql = 'INSERT INTO vip_requests(user_id, email, status) VALUES(?,?,?)';
$query = $pdo->prepare($sql);
$query->execute([$user_id, $email, "no"]);

$message = "Заявка успешно сохранена в базе. Администратор проверит её и активирует VIP.";
header('Location: /user.php?error=0&message=' . urlencode($message));