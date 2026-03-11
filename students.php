<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'manager') {
    header("Location: login.php");
    exit;
}

$course_id = $_GET['course_id'];
$course = $conn->query("SELECT name FROM courses WHERE id = $course_id")->fetch_assoc();

$students = $conn->query("SELECT e.*, u.full_name, u.phone, u.email 
                         FROM enrollments e 
                         JOIN users u ON e.user_id = u.id 
                         WHERE e.course_id = $course_id 
                         ORDER BY e.created_at DESC");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Слушатели - Языковой портал</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Языковой портал</h1>
            <nav>
                <a href="index.php">Главная</a>
                <a href="courses.php">Курсы</a>
                <a href="manager_courses.php">Управление</a>
                <a href="logout.php">Выход (<?php echo $_SESSION['user_name']; ?>)</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="courses-section">
            <div class="container">
                <h2>Слушатели курса: <?php echo $course['name']; ?></h2>
                <a href="manager_courses.php" class="btn" style="margin-bottom: 20px;">← Назад</a>
                
                <table>
                    <thead>
                        <tr>
                            <th>ФИО</th>
                            <th>Телефон</th>
                            <th>Email</th>
                            <th>Продолжительность</th>
                            <th>Количество занятий</th>
                            <th>Тариф</th>
                            <th>Стоимость</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $students->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['full_name']; ?></td>
                            <td><?php echo $row['phone']; ?></td>
                            <td><?php echo $row['email']; ?></td>
                            <td><?php echo $row['lesson_duration']; ?> час</td>
                            <td><?php echo $row['lesson_count']; ?></td>
                            <td><?php echo $row['tariff']; ?></td>
                            <td><?php echo $row['total_price']; ?> руб.</td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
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