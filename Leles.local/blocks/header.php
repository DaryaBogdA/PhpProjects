<header class="container site-header">
    <span class="logo">MATRIX</span>
    <nav>
        <ul>
            <li class="active"><a href="/">Home</a></li>

            <?php
            if (isset($_COOKIE['login'])) {
                echo '<li><a href="/user.php">Кабинет пользователя</a></li>
                      <li><a href="/check/logout.php" class="logout-btn">Выйти</a></li>';
            } else {
                echo '<li><a href="/reg.php">Регистрация</a></li>
                      <li><a href="/auth.php">Авторизация</a></li>';
            }
            ?>

            <li class="btn"><a href="/contacts.php">Рассчитать матрицу</a></li>
        </ul>
    </nav>
</header>
