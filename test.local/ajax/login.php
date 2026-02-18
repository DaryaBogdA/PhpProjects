<?php
session_start();
$login = trim(filter_var($_POST['login'], FILTER_SANITIZE_SPECIAL_CHARS));
$password = trim(filter_var($_POST['password'], FILTER_SANITIZE_SPECIAL_CHARS));
$error = "";


if (strlen($login) < 3)
    $error = 'Введите логин';
else if (strlen($password) < 8)
    $error = 'Введите пароль';

if ($error != '') {
    echo $error;
    exit();
}

require_once "../lib/db.php";

$sql = 'SELECT id, role, password FROM users WHERE `login` = ?';
$query = $pdo->prepare($sql);
if (!$query) {
    echo "Ошибка с базой данных";
    exit();
}
$query->execute([$login]);

if ($query->rowCount() == 0) {
    echo "Такого пользователя не существует";
    exit();
}
$user = $query->fetch(PDO::FETCH_ASSOC);

if (password_verify($password, $user['password'])) {
    $_SESSION['login'] = $login;
    $_SESSION['id'] = $user['id'];
    $_SESSION['role'] = $user['role'];
    echo "success";
}
else {
    echo "Неверный пароль";
    exit();
}
