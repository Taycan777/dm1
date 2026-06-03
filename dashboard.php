<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_review'])) {
    $order_id = (int)$_POST['order_id'];
    $comment = trim($_POST['comment']);
    if (!empty($comment)) {
        $conn->query("UPDATE orders SET review = '$comment' WHERE id = $order_id AND user_id = {$_SESSION['user_id']} AND status = 'ready'");
    }
    header('Location: dashboard.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$orders = $conn->query("SELECT * FROM orders WHERE user_id = $user_id ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мои заказы</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container header-box">
            <div class="logo-box">
                <img src="images/logo.jpg" alt="Логотип" class="logo">
                <h1>Портал Вжух</h1>
            </div>
            <nav>
                <a href="dashboard.php">Мои заказы</a>
                <a href="create_order.php">Новый заказ</a>
                <a href="logout.php">Выход</a>
                <a href="admin.php">Админка</a>
            </nav>
        </div>
    </header>
    <main>
        <div class="container">
            <h2>Мои предсказания</h2>
            <div class="slider-container">
                <div class="slider">
                    <img src="images/slide1.jpg" class="slide active">
                    <img src="images/slide2.jpg" class="slide">
                    <img src="images/slide3.jpg" class="slide">
                    <img src="images/slide4.jpg" class="slide">
                </div>
                <button class="prev" onclick="changeSlide(-1)">❮</button>
                <button class="next" onclick="changeSlide(1)">❯</button>
            </div>
            <script src="script.js"></script>
            <?php if ($orders->num_rows == 0): ?>
                <p>У вас пока нет заказов.</p>
            <?php else: ?>
                <div class="cards">
                    <?php while ($row = $orders->fetch_assoc()): ?>
                        <div class="card">
                            <p><strong>Вид:</strong> <?= htmlspecialchars($row['prediction_type']) ?></p>
                            <p><strong>Дата:</strong> <?= $row['prediction_date'] ?></p>
                            <p><strong>Оплата:</strong> <?= ($row['payment_method'] == 'cash') ? 'Наличные' : 'Перевод' ?></p>
                            <p><strong>Статус:</strong> <?= $row['status'] ?></p>
                            <?php if (!empty($row['review'])): ?>
                                <p><strong>Ваш отзыв:</strong> <?= htmlspecialchars($row['review']) ?></p>
                            <?php elseif ($row['status'] == 'ready'): ?>
                                <form method="post">
                                    <input type="hidden" name="add_review" value="1">
                                    <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
                                    <input type="text" name="comment" placeholder="Ваш отзыв" required>
                                    <button type="submit">Оставить отзыв</button>
                                </form>
                            <?php else: ?>
                                <p><em>Отзыв можно оставить после выполнения заказа</em></p>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
    <footer>
        <div class="container">
            <div class="logo-box">
                <img src="images/logo.jpg" alt="Логотип" class="logo">
                <p class="footer-title">Портал Вжух</p>
            </div>
        </div>
    </footer>
</body>
</html>