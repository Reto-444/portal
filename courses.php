<?php
include 'db.php';
session_start();

$result = $conn->query("SELECT * FROM courses WHERE is_active = 1");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Курсы - Языковой портал</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Языковой портал</h1>
            <nav>
                <a href="index.php">Главная</a>
                <a href="courses.php">Курсы</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['user_role'] == 'manager'): ?>
                        <a href="manager_courses.php">Управление</a>
                    <?php endif; ?>
                    <a href="logout.php">Выход (<?php echo $_SESSION['user_name']; ?>)</a>
                <?php else: ?>
                    <a href="login.php">Вход</a>
                    <a href="register.php">Регистрация</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main>
        <section class="courses-section">
            <div class="container">
                <h2>Наши курсы</h2>
                
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <p style="text-align: center; margin-bottom: 20px;"><a href="login.php">Войдите</a> или <a href="register.php">зарегистрируйтесь</a> чтобы записаться на курс</p>
                <?php endif; ?>
                
                <div class="courses-grid">
                    <?php while($row = $result->fetch_assoc()): ?>
                    <div class="course-card">
                        <img src="images/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>" onerror="this.src='images/default.jpg'">
                        <div class="course-info">
                            <h3><?php echo $row['name']; ?></h3>
                            <p><?php echo $row['description']; ?></p>
                            <div class="price">от <?php echo $row['base_price']; ?> руб./час</div>
                            <?php if (isset($_SESSION['user_id']) && $_SESSION['user_role'] == 'client'): ?>
                                <a href="enroll.php?course_id=<?php echo $row['id']; ?>" class="btn" style="width: 100%; text-align: center;">Записаться</a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>

                <div class="calculator">
                    <h3>Калькулятор стоимости курса</h3>
                    <form id="calcForm">
                        <div class="form-group">
                            <label>Продолжительность занятия:</label>
                            <select id="duration" onchange="calculate()">
                                <option value="1">1 час</option>
                                <option value="2">2 часа</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Количество занятий:</label>
                            <input type="number" id="count" min="1" value="10" onchange="calculate()">
                        </div>
                        
                        <div class="form-group">
                            <label>Тариф:</label>
                            <select id="tariff" onchange="calculate()">
                                <option value="0">Обычный</option>
                                <option value="-20">Выгодный (-20%)</option>
                                <option value="10">Комфортный (+10%)</option>
                                <option value="20">Усиленный (+20%)</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Примерная стоимость:</label>
                            <div id="result" style="font-size: 24px; color: #e74c3c; font-weight: bold;">15000 руб.</div>
                        </div>
                    </form>
                </div>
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

    <script>
        function calculate() {
            const basePrice = 1500;
            const duration = parseInt(document.getElementById('duration').value);
            const count = parseInt(document.getElementById('count').value);
            const tariff = parseInt(document.getElementById('tariff').value);
            
            let total = basePrice * duration * count;
            
            if (tariff !== 0) {
                total = total + (total * tariff / 100);
            }
            
            document.getElementById('result').textContent = Math.round(total) + ' руб.';
        }
    </script>
</body>
</html>