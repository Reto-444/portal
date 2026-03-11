<?php
include 'db.php';
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Языковой портал</title>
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
        <section class="hero">
            <div class="container">
                <h2>Открой мир языков с нами!</h2>
                <p>Качественное обучение иностранным языкам с квалифицированными преподавателями</p>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="courses.php" class="btn">Посмотреть курсы</a>
                <?php else: ?>
                    <a href="register.php" class="btn">Записаться на бесплатный урок</a>
                <?php endif; ?>
            </div>
        </section>

        <section class="advantages">
            <div class="container">
                <h2>Почему выбирают нас</h2>
                <div class="advantages-grid">
                    <div class="advantage-card">
                        <h3>Опытные преподаватели</h3>
                        <p>Квалифицированные педагоги с опытом работы за рубежом и носители языка</p>
                    </div>
                    <div class="advantage-card">
                        <h3>Удобный график</h3>
                        <p>Группы 6-8 человек или индивидуальные занятия на выбор</p>
                    </div>
                    <div class="advantage-card">
                        <h3>Честные цены</h3>
                        <p>Никаких скрытых платежей, гибкая система скидок</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="reviews">
            <div class="container">
                <h2>Отзывы наших студентов</h2>
                <div class="slider">
                    <div class="review active">
                        <p>"Отличная школа! За 3 месяца выучил английский с нуля до уровня Pre-Intermediate"</p>
                        <span>- Иван Петров</span>
                    </div>
                    <div class="review">
                        <p>"Преподаватели настоящие профессионалы, занятия проходят интересно"</p>
                        <span>- Мария Сидорова</span>
                    </div>
                    <div class="review">
                        <p>"Хожу на немецкий уже полгода, очень нравится подход к обучению"</p>
                        <span>- Алексей Иванов</span>
                    </div>
                </div>
                <div class="slider-nav">
                    <button onclick="prevSlide()">←</button>
                    <button onclick="nextSlide()">→</button>
                </div>
            </div>
        </section>

        <section class="cta">
            <div class="container">
                <h2>Начни обучение прямо сейчас</h2>
                <a href="courses.php" class="btn">Посмотреть курсы</a>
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
        let currentSlide = 0;
        const slides = document.querySelectorAll('.review');
        
        function showSlide(n) {
            slides.forEach(slide => slide.classList.remove('active'));
            currentSlide = (n + slides.length) % slides.length;
            slides[currentSlide].classList.add('active');
        }
        
        function nextSlide() {
            showSlide(currentSlide + 1);
        }
        
        function prevSlide() {
            showSlide(currentSlide - 1);
        }
        
        setInterval(nextSlide, 5000);
    </script>
</body>
</html>