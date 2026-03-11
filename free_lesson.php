<?php
include 'db.php';

$courses = $conn->query("SELECT * FROM courses WHERE is_active = 1");

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $course_id = $_POST['course_id'];
    
    if (empty($full_name) || !preg_match('/^[а-яА-ЯёЁ\s]+$/u', $full_name)) {
        $errors['full_name'] = 'Введите ФИО кириллицей';
    }
    
    if (empty($phone) || !preg_match('/^\+7\(\d{3}\)-\d{3}-\d{2}-\d{2}$/', $phone)) {
        $errors['phone'] = 'Формат: +7(XXX)-XXX-XX-XX';
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Введите корректный email';
    }
    
    if (empty($course_id)) {
        $errors['course_id'] = 'Выберите курс';
    }
    
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO free_lesson_requests (full_name, phone, email, course_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $full_name, $phone, $email, $course_id);
        
        if ($stmt->execute()) {
            $success = true;
        } else {
            $errors['general'] = 'Ошибка записи';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Запись на бесплатный урок - Языковой портал</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Языковой портал</h1>
            <nav>
                <a href="index.php">Главная</a>
                <a href="courses.php">Курсы</a>
                <a href="manager_courses.php">Для менеджера</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="form-section">
            <h2>Запись на бесплатный урок</h2>
            
            <?php if ($success): ?>
                <div class="success">Вы успешно записаны! Мы свяжемся с вами.</div>
            <?php endif; ?>
            
            <?php if (isset($errors['general'])): ?>
                <div class="error"><?php echo $errors['general']; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>ФИО (кириллицей):</label>
                    <input type="text" name="full_name" value="<?php echo isset($_POST['full_name']) ? $_POST['full_name'] : ''; ?>" placeholder="Иванов Иван Иванович">
                    <?php if (isset($errors['full_name'])): ?>
                        <span class="error"><?php echo $errors['full_name']; ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label>Телефон:</label>
                    <input type="tel" name="phone" value="<?php echo isset($_POST['phone']) ? $_POST['phone'] : ''; ?>" placeholder="+7(999)-123-45-67">
                    <?php if (isset($errors['phone'])): ?>
                        <span class="error"><?php echo $errors['phone']; ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>" placeholder="example@mail.ru">
                    <?php if (isset($errors['email'])): ?>
                        <span class="error"><?php echo $errors['email']; ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label>Курс:</label>
                    <select name="course_id">
                        <option value="">Выберите курс</option>
                        <?php while($row = $courses->fetch_assoc()): ?>
                            <option value="<?php echo $row['id']; ?>" <?php echo (isset($_POST['course_id']) && $_POST['course_id'] == $row['id']) ? 'selected' : ''; ?>>
                                <?php echo $row['name']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <?php if (isset($errors['course_id'])): ?>
                        <span class="error"><?php echo $errors['course_id']; ?></span>
                    <?php endif; ?>
                </div>
                
                <button type="submit" class="btn">Записаться</button>
            </form>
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