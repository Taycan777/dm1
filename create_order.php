<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'config/db.php';

$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $type = $_POST['prediction_type'];
    $date = $_POST['prediction_date'];
    $pay = $_POST['payment_method'];
    $sql = "INSERT INTO orders (user_id, prediction_type, prediction_date, payment_method, status) VALUES ($user_id, '$type', '$date', '$pay', 'new')";
    if ($conn->query($sql)) $msg = "Заказ отправлен администратору!";
    else $msg = "Ошибка БД";
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Новый заказ</title>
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
            <div class="form-box">
                <h2>Формирование заказа</h2>
                <?php if ($msg) echo "<div class='success'>$msg</div>"; ?>
                <form method="post">
                    <select name="prediction_type" required>
                        <option value="Любовь">Любовь</option>
                        <option value="Финансы">Финансы</option>
                        <option value="Творчество">Творчество</option>
                    </select>
                    <input type="date" name="prediction_date" required>
                    <label><input type="radio" name="payment_method" value="cash" required> Наличные</label>
                    <label><input type="radio" name="payment_method" value="transfer"> Перевод по номеру телефона</label>
                    <button type="submit">Отправить</button>
                </form>
                <p><a href="dashboard.php">Назад к моим заказам</a></p>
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