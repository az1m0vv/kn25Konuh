<?php
session_start();

if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$errors = [];
$title = '';
$description = '';
$priority = 'Low';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $file = $_FILES['avatar'];
    $title = htmlspecialchars(trim($_POST['title']));
    $description = htmlspecialchars(trim($_POST['description']));
    if(empty($title)){
        $errors[] = "Поле Назва завдання - обов'язкове для заповнення!";
    }
    if(empty($description)){
        $errors[] = "Поле Опис завдання - обов'язкове для заповнення!";
    }
    if ($file['error'] === UPLOAD_ERR_OK) {
        $maxSize = 2 * 1024 * 1024;

        if ($file['size'] > $maxSize) {
            $errors[] = "Файл завеликий! Максимум 2 МБ.";
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png'];

        if (!in_array($ext, $allowedExtensions)) {
            $errors[] = "Дозволені лише файли JPG та PNG.";
        }

        if (empty($errors)){
            $newName = uniqid('avatar_', true) . '.' . $ext;
            $tmpPath = $file['tmp_name'];
            $destination = 'uploads/' . $newName;

            if (move_uploaded_file($tmpPath, $destination)) {
                echo "Файл успішно збережений як: " . $destination;
            } else {
                echo "Помилка запису на диск.";
            }
        }
    } else {
        echo "Файл не було завантажено (Помилка " . $file['error'] . ")";
    }
}

?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Створити завдання</title>
</head>
<body>
    <h1>Створити нове завдання</h1>
    <?php if(!empty($errors)): ?>
        <div style="color: #b00020; border: 2px solid #b00020;">
            <ul>
                <?php foreach($errors as $error): ?>
                    <li>
                        <?= htmlspecialchars($error) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <form action="create.php" method="POST" enctype="multipart/form-data">
        <label for="title">Назва завдання:</label>
        <input type="text" id="title" name="title" value="<?= $title ?>">

        <label for="description">Опис завдання:</label>
        <textarea id="description" name="description"><?= $description ?></textarea>

        <label for="priority">Пріоритет:</label>
        <select id="priority" name="priority">
            <option value="Low">Low</option>
            <option value="Medium">Medium</option>
            <option value="High">High</option>
        </select>

        <label for="avatar">Оберіть своє фото (Аватар):</label>
        <input type="file" id="avatar" name="avatar" accept="image/png, image/jpeg">

        <button type="submit">Зберегти</button>
        <a href="index.php">Повернутись до списку</a>
    </form>
    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <pre><?php var_dump($_FILES); ?></pre>
    <?php endif; ?>
</body>
</html>
