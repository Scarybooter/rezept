<?php
require 'db.php';

$id = $_GET['id'] ?? null;
$recipe = null;

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM recipes WHERE id = ?");
    $stmt->execute([$id]);
    $recipe = $stmt->fetch();
    if (!$recipe) die('Рецепт не найден');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $ingredients = trim($_POST['ingredients']);
    $time = trim($_POST['time']);
    $postId = $_POST['id'] ?? null;

    if ($postId) {
        // Обновление
        $stmt = $pdo->prepare("UPDATE recipes SET title=?, description=?, ingredients=?, time=? WHERE id=?");
        $stmt->execute([$title, $description, $ingredients, $time, $postId]);
    } else {
        // Добавление
        $stmt = $pdo->prepare("INSERT INTO recipes (title, description, ingredients, time) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $description, $ingredients, $time]);
    }
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= $recipe ? 'Редактировать' : 'Добавить' ?> рецепт</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1><?= $recipe ? 'Редактировать рецепт' : 'Добавить новый рецепт' ?></h1>
    <form method="POST">
        <input type="hidden" name="id" value="<?= $recipe['id'] ?? '' ?>">
        <input type="text" name="title" placeholder="Название" value="<?= htmlspecialchars($recipe['title'] ?? '') ?>" required>
        <textarea name="description" placeholder="Описание" required><?= htmlspecialchars($recipe['description'] ?? '') ?></textarea>
        <textarea name="ingredients" placeholder="Ингредиенты (по одному на строку)" required><?= htmlspecialchars($recipe['ingredients'] ?? '') ?></textarea>
        <input type="text" name="time" placeholder="Время приготовления" value="<?= htmlspecialchars($recipe['time'] ?? '') ?>" required>
        <button type="submit">Сохранить</button>
        <a href="index.php"><button type="button">Отмена</button></a>
    </form>
</div>
</body>
</html>