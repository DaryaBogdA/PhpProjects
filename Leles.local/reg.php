<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
    <link rel="stylesheet" href="/css/main.css">
</head>

<body>
<?php require_once "blocks/header.php" ?>

<main class="auth-page">
    <section class="auth-card fade-in">
        <h2>Регистрация</h2>
        <p>Создайте аккаунт, чтобы сохранять расчёты Матрицы судьбы и возвращаться к ним в любое время.</p>

        <?php
        if(isset($_GET['error'])) {
            echo '<div class="error-message">' . htmlspecialchars($_GET['error']) . '</div>';
        }
        ?>

        <form id="reg-form" method="post" action="check/reg.php#reg-form">
            <div class="inline">
                <div>
                    <label>Логин</label>
                    <input type="text" name="login" value="<?php echo isset($_GET['login']) ? htmlspecialchars($_GET['login']) : ''; ?>">
                </div>
                <div>
                    <label>Имя</label>
                    <input type="text" name="name" value="<?php echo isset($_GET['name']) ? htmlspecialchars($_GET['name']) : ''; ?>">
                </div>
            </div>

            <label>Email</label>
            <input type="email" name="email" value="<?php echo isset($_GET['email']) ? htmlspecialchars($_GET['email']) : ''; ?>">

            <label>Пароль</label>
            <input type="password" name="password">

            <button type="submit">Зарегистрироваться</button>
        </form>
    </section>
</main>

<?php require_once "blocks/footer.php" ?>

</body>

</html>