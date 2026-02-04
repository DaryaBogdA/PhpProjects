<?php require_once 'check/user.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет — <?= e($user['login']) ?></title>
    <link rel="stylesheet" href="/css/main.css">
</head>
<body>
<?php require_once 'blocks/header.php'; ?>

<?php
if (isset($_GET['error'])) {
    $isError = (int)$_GET['error'] === 1;
    $class = $isError ? 'vip-message vip-message--error' : 'vip-message vip-message--success';
    echo '<div class="' . $class . '">'
        . '<span class="vip-message__text">' . htmlspecialchars($_GET['message']) . '</span>'
        . '<button class="vip-message__close" aria-label="Закрыть уведомление">Закрыть</button>'
        . '</div>';
}
?>
<main class="container profile-page">

    <form id="vip-form" method="post" action="check/check_vip.php#vip-form">
        <div id="vipModal" class="modal-overlay" aria-hidden="true" style="display:none;">
            <div class="modal" role="dialog" aria-modal="true" aria-labelledby="vipTitle">
                <button class="modal-close" id="vipClose" aria-label="Закрыть" type="button">&times;</button>

                <h2 id="vipTitle">Приобрести VIP</h2>

                <div class="modal-body">
                    <p>Цена: <strong id="vipPrice"><?= number_format(9.99, 2, '.', '') ?> USD</strong></p>

                    <p>Вы отправите заявку на получение VIP. Если вам откажут — вы сможете подать её повторно.</p>

                    <input type="hidden" name="email" value="<?= e($user['email']) ?>">
                    <input type="hidden" name="user_id" value="<?= e($user['id']) ?>">

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Отправить заявку</button>
                        <button type="button" class="btn btn-secondary" id="vipCancel">Отмена</button>
                    </div>


                    <div id="vipMessage" class="vip-message" aria-live="polite"></div>
                </div>
            </div>
        </div>
    </form>


    <section class="profile-hero card fade-in">
        <h1>Привет, <?= e($user['name'] ?: $user['login']) ?></h1>
        <p class="profile-email"><?= e($user['email']) ?></p>
        <p class="profile-vip">
            Статус:
            <?php if ($isVip): ?>
                <span class="badge badge-vip">VIP</span>
            <?php else: ?>
                <span class="badge badge-standard">Стандарт</span>
            <?php endif; ?>
        </p>
        <?php if (!$isVip): ?>
            <div class="want-vip">
                <p>Хотите приобрести VIP и снять ограничения?</p>
                <button class="openVipModal btn">Приобрести VIP</button>
            </div>
        <?php endif; ?>

    </section>

    <section class="card profile-requests fade-in">
        <h2>Ваши расклады по Матрице судьбы</h2>

        <?php if ($isVip): ?>
            <p>У вас <strong>VIP</strong> — ограничений на количество раскладов нет.</p>
            <p>Сделано раскладов: <strong><?= $madeCount ?></strong></p>
        <?php else: ?>
            <p>Сделано раскладов: <strong><?= $madeCount ?></strong> из <?= $maxFree ?></p>
            <p>Осталось бесплатных раскладов: <strong><?= $remaining ?></strong></p>

            <?php if ($remaining <= 0): ?>
                <div class="buy-vip-box">
                    <h3>Лимит бесплатных раскладов исчерпан</h3>
                    <p>Приобретите VIP и получайте неограниченное количество раскладов без ограничений.</p>
                    <button class="openVipModal btn">Приобрести VIP</button>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </section>





    <section class="card tarot-section fade-in">
        <h2>Ваша карта Таро на сегодня</h2>

        <?php if (isset($_GET['card_id'])):
            require_once 'check/db.php';
            $cardId = (int)$_GET['card_id'];
            $stmt = $pdo->prepare('SELECT * FROM cards_taro WHERE id = ?');
            $stmt->execute([$cardId]);
            $card = $stmt->fetch();
            if ($card): ?>
                <div class="tarot-list">
                    <article class="tarot-item">
                        <div class="tarot-thumb">
                            <img src="img/taro/<?= htmlspecialchars($card['image']) ?>"
                                 alt="<?= htmlspecialchars($card['name']) ?>">
                        </div>
                        <div class="tarot-info">
                            <h3><?= htmlspecialchars($card['name']) ?></h3>
                            <p><?= nl2br(htmlspecialchars($card['text'])) ?></p>
                        </div>
                    </article>
                </div>
            <?php else: ?>
                <p class="muted">Карта не найдена.</p>
            <?php endif; ?>
        <?php else: ?>
            <p class="muted">Нажмите кнопку ниже, чтобы получить вашу карту дня.</p>
        <?php endif; ?>

        <form method="post" action="check/card_of_day.php">
            <button type="submit" class="btn">Показать карту дня</button>
        </form>
    </section>



</main>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(function () {
        var $openBtn = $('.openVipModal');
        var $modal = $('#vipModal');
        var $closeBtn = $('#vipClose');
        var $cancelBtn = $('#vipCancel');
        var $vipForm = $('#vipForm');
        var $vipMessage = $('#vipMessage');

        function openModal() {
            $modal.css('display', 'flex').attr('aria-hidden', 'false');
            $('body').css('overflow', 'hidden');
            $('#vipEmail').focus();
        }

        function closeModal() {
            $modal.css('display', 'none').attr('aria-hidden', 'true');
            $('body').css('overflow', '');
            $vipMessage.text('').css('color', '');
        }

        $openBtn.on('click', function (e) {
            e.preventDefault();
            openModal();
        });

        $closeBtn.on('click', function (e) {
            e.preventDefault();
            closeModal();
        });

        $cancelBtn.on('click', function (e) {
            e.preventDefault();
            closeModal();
        });

        $modal.on('click', function (e) {
            if (e.target === this) closeModal();
        });

        $(document).on('click', '.vip-message__close', function () {
            $(this).closest('.vip-message').fadeOut(200);
        });

        $(document).on('keydown', function (e) {
            if (e.key === 'Escape' && $modal.is(':visible')) {
                closeModal();
            }
        });
    });
</script>


<?php require_once 'blocks/footer.php'; ?>
</body>
</html>
