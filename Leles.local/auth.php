<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авторизация</title>
    <link rel="stylesheet" href="/css/main.css">
</head>

<body>
<?php require_once "blocks/header.php" ?>

<main class="auth-page">
    <section class="auth-card fade-in">
        <h2>Авторизация</h2>
        <p>Войдите в личный кабинет, чтобы рассчитать свою Матрицу судьбы и сохранить результаты.</p>

        <?php
        if(isset($_GET['error'])) {
            echo '<div class="error-message">' . htmlspecialchars($_GET['error']) . '</div>';
        }
        ?>

        <form id="auth-form" method="post" action="check/auth.php#auth-form">
            <div class="inline">
                <div>
                    <label>Логин</label>
                    <input type="text" name="login" value="<?php echo isset($_GET['login']) ? htmlspecialchars($_GET['login']) : ''; ?>">
                </div>
                <div>
                    <label>Пароль</label>
                    <input type="password" name="password">
                </div>
            </div>

            <button type="submit">Войти</button>
        </form>
    </section>
</main>

<?php require_once "blocks/footer.php" ?>

</body>

</html>