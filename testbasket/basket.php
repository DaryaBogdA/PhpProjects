<!DOCTYPE html>
<html lang="ru">
<head>
    <?php require "blocks/head.php"; ?>
</head>
<body>
<?php require "blocks/header.php" ?>

<main class="container mt-4">
    <h1 class="mb-4">Корзина</h1>

    <div id="cart-content"></div>

    <h3>Ваши контакты</h3>
    <form id="checkout-form">
        <div id="checkout-error" class="alert alert-danger" style="display: none;"></div>

            <label for="name" class="form-label">Имя</label>
            <input type="text" class="form-control" id="name" name="name" required>
            <div class="invalid-feedback" id="name-error"></div>

            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
            <div class="invalid-feedback" id="email-error"></div>

        <button type="button" class="btn btn-success" id="send-order">Оформить заказ</button>
    </form>

    <h4 class="mt-3">Итого: <span id="cart-total">0</span></h4>
</main>

<script>
    $(document).ready(function () {
        loadCart();
    });

    function loadCart() {
        $.ajax({
            url: 'api.php',
            type: 'GET',
            data: {action: 'get'},
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    renderCart(response.data);
                } else {
                    $('#cart-content').html('<div class="alert alert-danger">Ошибка при загрузке корзины</div>');
                }
            },
            error: function () {
                $('#cart-content').html('<div class="alert alert-danger">Ошибка соединения</div>');
            }
        });
    }

    function renderCart(cartData) {
        let $cartContent = $('#cart-content');

        if (cartData.items.length === 0) {
            $cartContent.html('<div class="alert alert-info">В корзине нет товаров</div>');
            $('#cart-total').text('0');
            return;
        }

        let html = '';
        $.each(cartData.items, function (index, item) {
            html += '<div data-id="' + item.id + '">' +
                '<div class="col-md-2">' +
                '<img src="' + item.image_path + '" class="img-fluid" alt="' + item.title + '">' +
                '</div>' +
                '<div class="col-md-3">' +
                '<h5>' + item.title + '</h5>' +
                '</div>' +
                '<div class="col-md-2">' +
                '<span class="text-muted">Цена:</span> <strong>' + item.formatted_price + '</strong>' +
                '</div>' +
                '<div class="col-md-2">' +
                '<span class="text-muted">Кол-во:</span> ' +
                '<input type="number" class="form-control" value="' + item.quantity + '" min="0" onchange="updateQuantity(' + item.id + ', this.value)">' +
                '</div>' +
                '<div class="col-md-2">' +
                '<span class="text-muted">Сумма:</span> <strong class="item-sum">' + item.formatted_sum + '</strong>' +
                '</div>' +
                '<div class="col-md-1">' +
                '</div>' +
                '</div>';
        });

        $cartContent.html(html);
        $('#cart-total').text(cartData.formatted_total);
    }

    window.updateQuantity = function (productId, quantity) {
        quantity = parseInt(quantity) || 0;
        if (quantity < 0) quantity = 0;

        $.ajax({
            url: 'api.php',
            type: 'POST',
            data: {
                action: 'update',
                product_id: productId,
                quantity: quantity
            },
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    renderCart(response.data);
                } else {
                    alert('Ошибка: ' + response.message);
                }
            }
        });
    };

    $('#send-order').click(function () {
        let name = $('#name').val().trim();
        let email = $('#email').val().trim();

        $('#checkout-error').hide().empty();
        $('#name').removeClass('is-invalid');
        $('#email').removeClass('is-invalid');
        $('#name-error').empty();
        $('#email-error').empty();

        $.ajax({
            url: 'api.php',
            type: 'POST',
            data: {
                action: 'checkout',
                name: name,
                email: email
            },
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    alert(response.message);
                    loadCart();
                    $('#name').val('');
                    $('#email').val('');
                } else {
                    if (response.errors) {
                        if (response.errors.name) {
                            $('#name').addClass('is-invalid');
                            $('#name-error').text(response.errors.name);
                        }
                        if (response.errors.email) {
                            $('#email').addClass('is-invalid');
                            $('#email-error').text(response.errors.email);
                        }
                    } else {
                        alert(response.message || 'Ошибка при оформлении заказа');
                    }
                }
            }
        });
    });
</script>
</body>
</html>