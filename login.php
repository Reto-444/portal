<?php
include 'db.php';

session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_role'] = $user['role'];
        
        if ($user['role'] == 'manager') {
            header("Location: manager_courses.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        $error = 'Неверный email или пароль';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход - Языковой портал</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Языковой портал</h1>
            <nav>
                <a href="index.php">Главная</a>
                <a href="courses.php">Курсы</a>
                <a href="login.php">Вход</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="form-section">
            <h2>Вход в систему</h2>
            
            <?php if ($error): ?>
                <div class="error" style="margin-bottom: 20px;"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label>Пароль:</label>
                    <input type="password" name="password" required>
                </div>
                
                <button type="submit" class="btn">Войти</button>
            </form>
            
            <p style="text-align: center; margin-top: 20px;">Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>Адрес: г. Москва, ул. Примерная, д. 1</p>
            <p>Телефон: +7 (999) 123-45-67</p>
            <p>Email: info@language-portal.ru</p>
        </div>
    </footer>
</body>
</html>