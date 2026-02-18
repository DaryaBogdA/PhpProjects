<!DOCTYPE html>
<html lang="ru">

<head>
    <?php
    $website_title = "Главная";
    require "blocks/head.php";
    ?>
</head>

<body>
<?php require "blocks/header.php" ?>

<main class="container">
    <?php
    require_once 'Database.php';

    $database = Database::getInstance();
    $pdo = $database->getConnection();


    try {
        $database = Database::getInstance();
        $pdo = $database->getConnection();

        $sql = 'SELECT * FROM products';
        $query = $pdo->query($sql);

        if ($query->rowCount() > 0) {
            echo '<div class="row">';

            while ($row = $query->fetch(PDO::FETCH_OBJ)) {
                echo '<div class="col-lg-3 col-md-4 col-sm-6 mb-4">';
                echo '<div class="card">';
                echo '<img src="' . htmlspecialchars($row->image_path) . '" class="card-img-top" alt="Продукт ' . htmlspecialchars($row->id) . '">';
                echo '<div class="card-body">';
                echo '<h5 class="card-title">' . htmlspecialchars($row->title) . '</h5>';
                echo '<p class="card-text fw-bold">' . formatPrice($row->price, $row->currency) . '</p>';
                echo '<button type="button" class="btn btn-primary w-100" onclick="addToCart(' . (int)$row->id . ')">Добавить в корзину</button>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
            }

            echo '</div>';
        } else {
            echo '<div class="alert alert-info">Товаров пока нет</div>';
        }

    } catch (PDOException $e) {
        echo '<div class="alert alert-danger">Ошибка при получении товаров: ' . $e->getMessage() . '</div>';
    }


    function formatPrice($price, $currency = 'RUB')
    {
        $rubles = $price / 100;

        $formattedPrice = number_format($rubles, 2, ',', ' ');

        switch ($currency) {
            case 'RUB':
                return $formattedPrice . ' ₽';
            case 'USD':
                return $formattedPrice . ' $';
            case 'EUR':
                return $formattedPrice . ' €';
            default:
                return $formattedPrice . ' ' . $currency;
        }
    }

    ?>


</main>
<script>
    function addToCart(productId, quantity = 1) {
        $.ajax({
            url: 'api.php',
            type: 'POST',
            data: {
                action: 'add',
                product_id: productId,
                quantity: quantity
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert('Товар добавлен в корзину!');
                    if (window.updateCartCounter) updateCartCounter();
                } else {
                    alert('Ошибка: ' + response.message);
                }
            }
        });
    }
</script>
</body>
</html>