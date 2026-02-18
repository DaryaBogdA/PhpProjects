<?php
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

$sql = 'SELECT id FROM users WHERE `login` = ?';
$query = $pdo->prepare($sql);
if(!$query->execute([$login])){
    echo "Ошибка с базой данных";
    exit();
}

if ($query->rowCount() != 0){
    echo "Такой пользователь уже существует";
    exit();
}


$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$sql = 'INSERT INTO users(login, password) VALUES(?, ?)';
$query = $pdo->prepare($sql);
if(!$query->execute([$login, $passwordHash])){
    echo "Ошибка с базой данных";
    exit();
}

echo "success";