<?php
session_start();
?>
<header class="py-3">
    <div class="container text-center">
        <?php if (isset($_SESSION['login'])) : ?>
            <a href="/list.php" class="btn btn-primary btn-sm">Список задач</a>
            <a href="#" id="btn_logout" class="btn btn-primary btn-sm">Выйти</a>
        <?php else : ?>
            <a href="/login.php" class="btn btn-primary btn-sm">Войти</a>
            <a href="/register.php" class="btn btn-primary btn-sm">Регистрация</a>
        <?php endif; ?>
    </div>
</header>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
    $('#btn_logout').click(function () {

        $.ajax({
            url: '../ajax/logout.php',
            type: 'POST',
            cache: false,
            data: {},
            dataType: 'html',
            success: function (data) {
                window.location.href = "/";
            }
        });
    })
</script>
