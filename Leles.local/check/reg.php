<?php
    $login = trim(filter_var($_POST['login']), FILTER_SANITIZE_SPECIAL_CHARS);
    $name = trim(filter_var($_POST['name']), FILTER_SANITIZE_SPECIAL_CHARS);
    $email = trim(filter_var($_POST['email'], FILTER_SANITIZE_SPECIAL_CHARS));
    $password = trim(filter_var($_POST['password'], FILTER_SANITIZE_SPECIAL_CHARS));

    $error = '';

    $pattern = '/^\p{L}+$/u';

    if(strlen($login) < 2){
        $error = "Логин должен содержать минимум 2 символа";
    }

    if (!preg_match($pattern, $name)) {
        $error = 'Имя должно содержать только буквы';
    }

    if(strlen($name) < 2){
        $error = "Имя должно содержать минимум 2 символа";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Неверный формат email';
    }

    if(strlen($password) < 8){
        $error = "Пароль должен содержать минимум 8 символа";
    }

    if($error){
        header("Location: /reg.php?error=" . urlencode($error) .
            "&login=" . urlencode($login) .
            "&name=" . urlencode($name) .
            "&email=" . urlencode($email) .
            "#reg-form");
        exit;
    }

$salt = 'n;fa43p9n8b2-83460243mv098=9;fkdjSDG';
$password = md5($salt.$password);

require "db.php";
$sql = 'INSERT INTO users(login,password, email, name, is_vip, request_count) VALUES(?,?,?,?,?,?)';
$query = $pdo->prepare($sql);
$query->execute([$login,$password, $email, $name, 0, 0]);

header('Location: /auth.php');


