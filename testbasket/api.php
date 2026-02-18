<?php
require_once 'Database.php';
require_once 'Cart.php';

$cart = new Cart();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'add':
            $productId = (int)($_POST['product_id'] ?? 0);
            $quantity = (int)($_POST['quantity'] ?? 1);

            if ($productId <= 0) {
                throw new Exception('Неверный ID товара');
            }

            $result = $cart->add($productId, $quantity);
            echo json_encode(['success' => true, 'data' => $result]);
            break;

        case 'update':
            $productId = (int)($_POST['product_id'] ?? 0);
            $quantity = (int)($_POST['quantity'] ?? 1);

            if ($productId <= 0) {
                throw new Exception('Неверный ID товара');
            }

            $result = $cart->update($productId, $quantity);
            echo json_encode(['success' => true, 'data' => $result]);
            break;

        case 'remove':
            $productId = (int)($_POST['product_id'] ?? 0);

            if ($productId <= 0) {
                throw new Exception('Неверный ID товара');
            }

            $result = $cart->remove($productId);
            echo json_encode(['success' => true, 'data' => $result]);
            break;

        case 'get':
            $result = $cart->getCartData();
            echo json_encode(['success' => true, 'data' => $result]);
            break;

        case 'checkout':
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');

            $errors = [];

            if (!preg_match('/^[a-zA-Zа-яА-Я\s]+$/u', $name)) {
                $errors['name'] = 'Имя должно содержать только буквы';
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Неверный формат email';
            }

            if (!empty($errors)) {
                echo json_encode(['success' => false, 'errors' => $errors]);
                break;
            }

            $cartData = $cart->getCartData();
            $orderSent = sendEmail($name, $email, $cartData);

            if ($orderSent) {
                $cart->clear();
                echo json_encode(['success' => true, 'message' => 'Заказ оформлен! Проверьте почту.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Ошибка при отправке письма']);
            }
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Неизвестное действие']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

function sendEmail($name, $email, $cartData): bool
{
    $subject = "Новый заказ от {$name}";

    $message = "<h2>Новый заказ</h2>";
    $message .= "<p><strong>Имя:</strong> {$name}</p>";
    $message .= "<p><strong>Email:</strong> {$email}</p>";
    $message .= "<h3>Состав заказа:</h3>";
    $message .= "<table class='table'>";
    $message .= "<tr><th>Товар</th><th>Цена</th><th>Количество</th><th>Сумма</th></tr>";

    foreach ($cartData['items'] as $item) {
        $message .= "<tr>";
        $message .= "<td>{$item['title']}</td>";
        $message .= "<td>{$item['formatted_price']}</td>";
        $message .= "<td>{$item['quantity']}</td>";
        $message .= "<td>{$item['formatted_sum']}</td>";
        $message .= "</tr>";
    }

    $message .= "<tr><td colspan='3' align='right'><strong>Итого:</strong></td><td><strong>{$cartData['formatted_total']}</strong></td></tr>";
    $message .= "</table>";

    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=utf-8\r\n";
    $headers .= "From: shop@mail.com\r\n";



    return mail($email, $subject, $message, $headers);
}