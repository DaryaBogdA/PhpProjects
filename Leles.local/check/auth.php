<?php
    $login = trim(filter_var($_POST['login'], FILTER_SANITIZE_SPECIAL_CHARS));
    $password = trim(filter_var($_POST['password'], FILTER_SANITIZE_SPECIAL_CHARS));

    $error = '';

    if (strlen($login) < 2) {
        $error = "Логин должен содержать минимум 2 символа";
    }
    else if (strlen($password) < 4) {
        $error = "Пароль должен содержать минимум 8 символа";
    }

    if($error) {
        header("Location: /auth.php?error=" . urlencode($error) . "&login=" . urlencode($login) . "#auth-form");
        exit;
    }

    $salt = 'n;fa43p9n8b2-83460243mv098=9;fkdjSDG';
    $password = md5($salt . $password);

    require "db.php";

    $sql = 'SELECT id FROM users WHERE login = ? AND password = ?';
    $query = $pdo->prepare($sql);
    $query->execute([$login, $password]);

    if($query->rowCount() == 0){
        header("Location: /auth.php?error=" . urlencode("Неверный логин или пароль") . "&login=" . urlencode($login) . "#auth-form");
        exit;
    }
    else{
        setcookie('login', $login, time() + 3600 *24 *30, "/");
        header('Location: /');
    }






