<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'client') {
    header("Location: login.php");
    exit;
}

$course_id = $_GET['course_id'];
$course = $conn->query("SELECT * FROM courses WHERE id = $course_id")->fetch_assoc();

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $duration = $_POST['lesson_duration'];
    $count = $_POST['lesson_count'];
    $tariff = $_POST['tariff'];
    
    $basePrice = $course['base_price'];
    $total = $basePrice * $duration * $count;
    
    if ($tariff == 'Выгодный') {
        $total = $total * 0.8;
    } elseif ($tariff == 'Комфортный') {
        $total = $total * 1.1;
    } elseif ($tariff == 'Усиленный') {
        $total = $total * 1.2;
    }
    
    $user_id = $_SESSION['user_id'];
    
    $stmt = $conn->prepare("INSERT INTO enrollments (user_id, course_id, lesson_duration, lesson_count, tariff, total_price) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiissd", $user_id, $course_id, $duration, $count, $tariff, $total);
    
    if ($stmt->execute()) {
        $success = true;
    } else {
        $errors['general'] = 'Ошибка записи';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Запись на курс - Языковой портал</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Языковой портал</h1>
            <nav>
                <a href="index.php">Главная</a>
                <a href="courses.php">Курсы</a>
                <a href="logout.php">Выход (<?php echo $_SESSION['user_name']; ?>)</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="form-section">
            <h2>Запись на курс: <?php echo $course['name']; ?></h2>
            
            <?php if ($success): ?>
                <div class="success">Вы успешно записаны на курс! <a href="courses.php">Вернуться к курсам</a></div>
            <?php else: ?>
                <?php if (isset($errors['general'])): ?>
                    <div class="error"><?php echo $errors['general']; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Продолжительность занятия:</label>
                        <select name="lesson_duration" required>
                            <option value="1">1 час</option>
                            <option value="2">2 часа</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Количество занятий:</label>
                        <input type="number" name="lesson_count" min="1" value="10" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Тариф:</label>
                        <select name="tariff" required>
                            <option value="Обычный">Обычный</option>
                            <option value="Выгодный">Выгодный (-20%, без отмен)</option>
                            <option value="Комфортный">Комфортный (+10%, можно отменять)</option>
                            <option value="Усиленный">Усиленный (+20%, избранные преподаватели)</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn">Записаться</button>
                    <a href="courses.php" style="margin-left: 10px;">Отмена</a>
                </form>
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