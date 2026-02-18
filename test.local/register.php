<!DOCTYPE html>
<html lang="ru">

<head>
    <?php $website_title = "Регистрация"; require "blocks/head.php"; ?>
</head>
<body>
<?php require_once "blocks/header.php" ?>
<main class="container py-5">
    <h1 class="card-title text-center">Регистрация</h1>
    <form>
        <label class="form-label" for="login">Логин</label>
        <input class="form-control"  type="text" name="login" id="login">

        <label class="form-label" for="password">Пароль</label>
        <input class="form-control"  type="password" name="password" id="password">

        <div class="text-danger" id="error"></div>
        <br>
        <button class="btn btn-primary" type="button" id="btn_register">Зарегистрироваться</button>
    </form>
</main>
<script>
    $('#btn_register').click(function (){
        let login = $('#login').val()
        let password = $('#password').val()

        $.ajax({
            url: 'ajax/register.php',
            type: 'POST',
            cache: false,
            data: {
                'login': login,
                'password': password
            },
            dataType: 'html',
            success: function(data) {
                if (data === "success") {
                    $("#error").hide();
                    window.location.href = "/";
                } else {
                    $("#error").show();
                    $("#error").text(data);
                }
            }
        });
    })
</script>
</body>
</html>