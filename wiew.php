<?php
require 'db.php';
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM recipes WHERE id = ?");
$stmt->execute([$id]);
$recipe = $stmt->fetch();

if (!$recipe) {
    die('Рецепт не найден');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($recipe['title']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <a href="index.php" class="back">← Назад к списку</a>
    <h1><?= htmlspecialchars($recipe['title']) ?></h1>
    <p><strong>Описание:</strong><br><?= nl2br(htmlspecialchars($recipe['description'])) ?></p>
    <p><strong>Время приготовления:</strong> <?= htmlspecialchars($recipe['time']) ?></p>
    <h2>Ингредиенты:</h2>
    <ul>
        <?php foreach (explode("\n", $recipe['ingredients']) as $ing): ?>
            <li><?= htmlspecialchars(trim($ing)) ?></li>
        <?php endforeach; ?>
    </ul>
    <div class="actions">
        <a href="edit.php?id=<?= $recipe['id'] ?>">Редактировать</a>
        <a href="delete.php?id=<?= $recipe['id'] ?>" onclick="return confirm('Удалить?')">Удалить</a>
    </div>
</div>
</body>
</html>