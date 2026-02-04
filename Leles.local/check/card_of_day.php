<?php
session_start();
require_once 'db.php';

$userId = $_SESSION['id'] ?? null;
if (!isset($_COOKIE['login'])) {
    header('Location: /auth.php');
    exit;
}

$today = date('Y-m-d');

$stmt = $pdo->prepare('SELECT card_id FROM daily_card WHERE user_id = ? AND date = ?');
$stmt->execute([$userId, $today]);
$row = $stmt->fetch();

if ($row) {
    header('Location: /user.php?card_id=' . $row['card_id']);
    exit;
}

$stmt = $pdo->query('SELECT id FROM cards_taro ORDER BY RAND() LIMIT 1');
$card = $stmt->fetch();

if ($card) {
    $cardId = $card['id'];
    // Сохраняем выбор
    $stmt = $pdo->prepare('INSERT INTO daily_card (user_id, card_id, date) VALUES (?, ?, ?)');
    $stmt->execute([$userId, $cardId, $today]);

    header('Location: /user.php?card_id=' . $cardId);
    exit;
} else {
    // Нет карт в базе
    header('Location: /user.php?error=Нет доступных карт');
    exit;
}
