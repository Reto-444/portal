<?php
include 'db.php';

session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    
    if (empty($full_name) || !preg_match('/^[а-яА-ЯёЁ\s]+$/u', $full_name)) {
        $errors['full_name'] = 'Введите ФИО кириллицей';
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Введите корректный email';
    } else {
        $check = $conn->query("SELECT id FROM users WHERE email = '$email'");
        if ($check->num_rows > 0) {
            $errors['email'] = 'Такой email уже зарегистрирован';
        }
    }
    
    if (empty($phone) || !preg_match('/^\+7\(\d{3}\)-\d{3}-\d{2}-\d{2}$/', $phone)) {
        $errors['phone'] = 'Формат: +7(XXX)-XXX-XX-XX';
    }
    
    if (strlen($password) < 6) {
        $errors['password'] = 'Пароль минимум 6 символов';
    }
    
    if ($password != $password_confirm) {
        $errors['password_confirm'] = 'Пароли не совпадают';
    }
    
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, phone, password, role) VALUES (?, ?, ?, ?, 'client')");
        $stmt->bind_param("ssss", $full_name, $email, $phone, $password);
        
        if ($stmt->execute()) {
            $success = true;
        } else {
            $errors['general'] = 'Ошибка регистрации';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация - Языковой портал</title>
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
            <h2>Регистрация</h2>
            
            <?php if ($success): ?>
                <div class="success">Регистрация успешна! <a href="login.php">Войти</a></div>
            <?php else: ?>
                <?php if (isset($errors['general'])): ?>
                    <div class="error"><?php echo $errors['general']; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label>ФИО (кириллицей):</label>
                        <input type="text" name="full_name" value="<?php echo isset($_POST['full_name']) ? $_POST['full_name'] : ''; ?>">
                        <?php if (isset($errors['full_name'])): ?>
                            <span class="error"><?php echo $errors['full_name']; ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label>Email:</label>
                        <input type="email" name="email" value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>">
                        <?php if (isset($errors['email'])): ?>
                            <span class="error"><?php echo $errors['email']; ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label>Телефон:</label>
                        <input type="tel" name="phone" placeholder="+7(999)-123-45-67" value="<?php echo isset($_POST['phone']) ? $_POST['phone'] : ''; ?>">
                        <?php if (isset($errors['phone'])): ?>
                            <span class="error"><?php echo $errors['phone']; ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label>Пароль:</label>
                        <input type="password" name="password">
                        <?php if (isset($errors['password'])): ?>
                            <span class="error"><?php echo $errors['password']; ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label>Подтвердите пароль:</label>
                        <input type="password" name="password_confirm">
                        <?php if (isset($errors['password_confirm'])): ?>
                            <span class="error"><?php echo $errors['password_confirm']; ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <button type="submit" class="btn">Зарегистрироваться</button>
                </form>
                
                <p style="text-align: center; margin-top: 20px;">Уже есть аккаунт? <a href="login.php">Войти</a></p>
            <?php endif; ?>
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