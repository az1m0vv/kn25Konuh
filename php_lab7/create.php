<?php
$errors = [];
$title = '';
$description = '';
$priority = 'Low';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title= htmlspecialchars(
        trim($_POST['title']));

    $description = htmlspecialchars(
        trim($_POST['description']));

    $priority = $_POST['priority'] ?? 'Low';

    if(empty($title)){
        $errors[] = "Поле Назва завдання - обов'язкове для заповнення!";
    }
    if(empty($description)){
        $errors[] = "Поле Опис завдання - обов'язкове для заповнення!";
    }
    if(empty($errors)){
        $success = true;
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
    <form action="create.php" method="POST">
        <label for="title">Назва завдання:</label>
        <input type="text" id="title" name="title" value="<?= $title ?>">

        <label for="description">Опис завдання:</label>
        <textarea id="description" name="description"><?= $description ?></textarea>

        <label for="title">Пріоритет:</label>
        <select id="priority" name="priority">
            <option value="Low">Low</option>
            <option value="Medium">Medium</option>
            <option value="High">High</option>
        </select>

        <button type="submit">Зберегти</button>
        <a href="index7.php">Повернутись до списку</a>
    </form>
</body>
</html>