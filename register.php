<?php
require_once 'config/db.php';

$error = "";
$success = "";
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login']);
    $pass = $_POST['pass'];
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);

    if (!preg_match('/^[a-zA-Z0-9]{6,}$/', $login)) $error = "Логин: латиница+цифры, ≥6 символов";
    elseif (strlen($pass) < 8) $error = "Пароль ≥8 символов";
    elseif (!preg_match('/^[А-Яа-яЁё\s]+$/u', $name)) $error = "ФИО только русские буквы";
    elseif (!preg_match('/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/', $phone)) $error = "Телефон 8(XXX)XXX-XX-XX";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $error = "Неверный email";
    else {
        $check = $conn->query("SELECT id FROM users WHERE login='$login'");
        if ($check->num_rows > 0) $error = "Логин занят";
        else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (login, password, full_name, phone, email) VALUES ('$login','$hash','$name','$phone','$email')";
            if ($conn->query($sql)) $success = "Регистрация успешна! <a href='login.php'>Войти</a>";
            else $error = "Ошибка БД";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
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
                <h2>Регистрация</h2>
                <?php if ($error) echo "<div class='error'>$error</div>"; ?>
                <?php if ($success) echo "<div class='success'>$success</div>"; ?>
                <form method="post">
                    <input type="text" name="login" placeholder="Логин (латиница+цифры, ≥6)" required>
                    <input type="password" name="pass" placeholder="Пароль (≥8)" required>
                    <input type="text" name="name" placeholder="ФИО (русские буквы)" required>
                    <input type="tel" name="phone" placeholder="8(XXX)XXX-XX-XX" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <button type="submit">Создать пользователя</button>
                </form>
                <p><a href="login.php">Уже есть аккаунт? Войти</a></p>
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