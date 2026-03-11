<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'manager') {
    header("Location: login.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("UPDATE courses SET is_active = 0 WHERE id = $id");
    header("Location: manager_courses.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_course'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['base_price'];
    $image = $_POST['image'];
    
    $stmt = $conn->prepare("INSERT INTO courses (name, description, base_price, image) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssds", $name, $description, $price, $image);
    $stmt->execute();
    header("Location: manager_courses.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_course'])) {
    $id = $_POST['id'];
    $description = $_POST['description'];
    $price = $_POST['base_price'];
    
    $stmt = $conn->prepare("UPDATE courses SET description = ?, base_price = ? WHERE id = ?");
    $stmt->bind_param("sdi", $description, $price, $id);
    $stmt->execute();
    header("Location: manager_courses.php");
    exit;
}

$result = $conn->query("SELECT * FROM courses WHERE is_active = 1");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление курсами - Языковой портал</title>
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
                <h2>Управление курсами</h2>
                
                <a href="#" class="add-btn" onclick="document.getElementById('addModal').style.display='block'">+ Добавить курс</a>
                
                <table>
                    <thead>
                        <tr>
                            <th>Название</th>
                            <th>Стоимость</th>
                            <th>Описание</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['base_price']; ?> руб.</td>
                            <td><?php echo substr($row['description'], 0, 100); ?>...</td>
                            <td class="actions">
                                <a href="students.php?course_id=<?php echo $row['id']; ?>" class="view-btn">Слушатели</a>
                                <button class="edit-btn" onclick="editCourse(<?php echo $row['id']; ?>, '<?php echo addslashes($row['description']); ?>', <?php echo $row['base_price']; ?>)">Изменить</button>
                                <a href="?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Удалить курс?')">Удалить</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <div id="addModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="document.getElementById('addModal').style.display='none'">&times;</span>
            <h3>Добавить курс</h3>
            <form method="POST">
                <input type="hidden" name="add_course" value="1">
                <div class="form-group">
                    <label>Название:</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Описание:</label>
                    <textarea name="description" rows="4" required></textarea>
                </div>
                <div class="form-group">
                    <label>Базовая цена:</label>
                    <input type="number" name="base_price" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Изображение:</label>
                    <input type="text" name="image" placeholder="english.jpg">
                </div>
                <button type="submit" class="btn">Добавить</button>
            </form>
        </div>
    </div>

    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="document.getElementById('editModal').style.display='none'">&times;</span>
            <h3>Изменить курс</h3>
            <form method="POST">
                <input type="hidden" name="edit_course" value="1">
                <input type="hidden" name="id" id="edit_id">
                <div class="form-group">
                    <label>Описание:</label>
                    <textarea name="description" id="edit_desc" rows="4" required></textarea>
                </div>
                <div class="form-group">
                    <label>Базовая цена:</label>
                    <input type="number" name="base_price" id="edit_price" step="0.01" required>
                </div>
                <button type="submit" class="btn">Сохранить</button>
            </form>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>Адрес: г. Москва, ул. Примерная, д. 1</p>
            <p>Телефон: +7 (999) 123-45-67</p>
            <p>Email: info@language-portal.ru</p>
        </div>
    </footer>

    <script>
        function editCourse(id, desc, price) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_desc').value = desc;
            document.getElementById('edit_price').value = price;
            document.getElementById('editModal').style.display = 'block';
        }
        
        window.onclick = function(event) {
            if (event.target.className == 'modal') {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>