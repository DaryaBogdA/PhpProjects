<?php
session_start();
$title = trim(filter_var($_POST['title'], FILTER_SANITIZE_SPECIAL_CHARS));
$description = trim(filter_var($_POST['description'], FILTER_SANITIZE_SPECIAL_CHARS));
$error = "";
if (!isset($_SESSION['id'])) {
    echo "Ошибка авторизации";
    exit();
}
if (strlen($title) < 3)
    $error = 'Напишите назавние';
else if (strlen($description) < 8)
    $error = 'Напишите описание';

if ($error != '') {
    echo $error;
    exit();
}

require_once "../lib/db.php";

$sql = 'INSERT INTO tasks(title, description, user_id) VALUES(?, ?, ?)';
$query = $pdo->prepare($sql);
if (!$query->execute([$title, $description, $_SESSION['id']])) {
    echo "Ошибка с базой данных";
    exit();
} else {
    echo "success";
}