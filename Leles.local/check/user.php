<?php
    require_once 'db.php';

    if (!isset($_COOKIE['login'])) {
        header('Location: /auth.php');
        exit;
    }

    $login = $_COOKIE['login'];

    $stmt = $pdo->prepare('SELECT id, login, name, email, is_vip, request_count FROM users WHERE login = ? LIMIT 1');
    $stmt->execute([$login]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        header('Location: /auth.php');
        exit;
    }

    $isVip = (bool)$user['is_vip'];
    $madeCount = (int)$user['request_count'];
    $maxFree = 3;
    $remaining = $isVip ? null : max(0, $maxFree - $madeCount);

    if (!function_exists('e')) {
        function e($s)
        {
            return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
        }
    }




