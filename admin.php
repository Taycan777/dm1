<?php
session_start();

require_once 'config/db.php';

if (!isset($_SESSION['admin']) && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_login'])) {
    if ($_POST['admin_login'] === 'Admin' && $_POST['admin_pass'] === 'Wizard')
        $_SESSION['admin'] = true;
}

if (!isset($_SESSION['admin'])) {
    ?>
    <!DOCTYPE html>
    <html lang="ru">
    <head><title>Админ-вход</title><link rel="stylesheet" href="css/style.css"></head>
    <body>
        <header>
            <div class="container header-box">
                <div class="logo-box">
                    <img src="images/logo.jpg" alt="Логотип" class="logo">
                    <h1>Портал Вжух (админ)</h1>
                </div>
                <nav>
                    <a href="dashboard.php">На сайт</a>
                    <a href="login.php">Вход пользователя</a>
                </nav>
            </div>
        </header>
        <main>
            <div class="container">
                <div class="form-box">
                    <h2>Панель администратора</h2>
                    <form method="post">
                        <input type="text" name="admin_login" placeholder="Логин" required>
                        <input type="password" name="admin_pass" placeholder="Пароль" required>
                        <button type="submit">Войти</button>
                    </form>
                </div>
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
    <?php
    exit;
}

if (isset($_POST['change_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];
    $conn->query("UPDATE orders SET status='$new_status' WHERE id=$order_id");
}

$orders = $conn->query("SELECT orders.*, users.full_name FROM orders JOIN users ON orders.user_id = users.id ORDER BY orders.id DESC");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админка - все заказы</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <div class="container header-box">
        <div class="logo-box">
            <img src="images/logo.jpg" alt="Логотип" class="logo">
            <h1>Портал Вжух (админ)</h1>
        </div>
        <nav>
            <a href="dashboard.php">На сайт</a>
            <a href="logout.php">Выход</a>
        </nav>
    </div>
</header>
<main>
    <div class="container">
        <h2>Все заказы</h2>
        <?php if ($orders->num_rows == 0): ?>
            <p>Заказов нет.</p>
        <?php else: ?>
            <div class="cards">
                <?php while ($row = $orders->fetch_assoc()): ?>
                    <div class="card">
                        <p><strong>Заказ №<?= $row['id'] ?></strong></p>
                        <p><strong>Пользователь:</strong> <?= htmlspecialchars($row['full_name']) ?></p>
                        <p><strong>Предсказание:</strong> <?= htmlspecialchars($row['prediction_type']) ?></p>
                        <p><strong>Дата:</strong> <?= $row['prediction_date'] ?></p>
                        <p><strong>Оплата:</strong> <?= ($row['payment_method'] == 'cash') ? 'Наличные' : 'Перевод' ?></p>
                        <p><strong>Статус:</strong> <?= $row['status'] ?></p>
                        <form method="post">
                            <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
                            <select name="status">
                                <option value="new" <?= $row['status'] == 'new' ? 'selected' : '' ?>>Новый</option>
                                <option value="working" <?= $row['status'] == 'working' ? 'selected' : '' ?>>В работе</option>
                                <option value="ready" <?= $row['status'] == 'ready' ? 'selected' : '' ?>>Готово</option>
                            </select>
                            <button type="submit" name="change_status">Обновить</button>
                        </form>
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