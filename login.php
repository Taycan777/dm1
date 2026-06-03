<?php
session_start();

require_once 'config/db.php';

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'];
    $pass = $_POST['pass'];
    $res = $conn->query("SELECT id, password FROM users WHERE login='$login'");
    if ($res->num_rows == 1) {
        $user = $res->fetch_assoc();
        if (password_verify($pass, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            header('Location: dashboard.php');
            exit;
        } else $error = "Неверный пароль";
    } else $error = "Пользователь не найден";
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход</title>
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
            <a href="login.php">Вход</a>
            <a href="register.php">Регистрация</a>
            <a href="admin.php">Админка</a>
        </nav>
    </div>
</header>
<main>
    <div class="container">
        <div class="form-box">
            <h2>Авторизация</h2>
            <?php if ($error) echo "<div class='error'>$error</div>"; ?>
            <form method="post">
                <input type="text" name="login" placeholder="Логин" required>
                <input type="password" name="pass" placeholder="Пароль" required>
                <button type="submit">Войти</button>
            </form>
            <p><a href="register.php">Ещё не зарегистрированы?</a></p>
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