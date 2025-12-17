<?php require 'db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мои рецепты</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Мои рецепты</h1>

    <!-- Поиск -->
    <form method="GET" style="margin-bottom:20px;">
        <input type="text" name="search" placeholder="Поиск по названию или ингредиентам..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
        <button type="submit">Искать</button>
    </form>

    <!-- Форма добавления -->
    <h2>Добавить новый рецепт</h2>
    <form method="POST" action="edit.php">
        <input type="hidden" name="id" value="">
        <input type="text" name="title" placeholder="Название" required>
        <textarea name="description" placeholder="Описание" required></textarea>
        <textarea name="ingredients" placeholder="Ингредиенты (по одному на строку)" required></textarea>
        <input type="text" name="time" placeholder="Время приготовления (например, 45 мин)" required>
        <button type="submit">Сохранить рецепт</button>
    </form>

    <hr>

    <!-- Список рецептов -->
    <h2>Список рецептов</h2>
    <div class="recipes-grid">
        <?php
        $search = $_GET['search'] ?? '';
        $sql = "SELECT * FROM recipes";
        if ($search !== '') {
            $sql .= " WHERE title LIKE :search OR ingredients LIKE :search";
            $like = "%$search%";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['search' => $like]);
        } else {
            $stmt = $pdo->query($sql);
        }

        while ($recipe = $stmt->fetch()) {
            $ingPreview = implode(', ', array_slice(explode("\n", $recipe['ingredients']), 0, 3));
            if (count(explode("\n", $recipe['ingredients'])) > 3) $ingPreview .= '...';
            ?>
            <div class="recipe-card">
                <h3><?= htmlspecialchars($recipe['title']) ?></h3>
                <p><strong>Описание:</strong> <?= htmlspecialchars(mb_substr($recipe['description'], 0, 100)) ?>...</p>
                <p><strong>Время:</strong> <?= htmlspecialchars($recipe['time']) ?></p>
                <p><strong>Ингредиенты:</strong> <?= htmlspecialchars($ingPreview) ?></p>
                <div class="actions">
                    <a href="view.php?id=<?= $recipe['id'] ?>">Просмотр</a>
                    <a href="edit.php?id=<?= $recipe['id'] ?>">Редактировать</a>
                    <a href="delete.php?id=<?= $recipe['id'] ?>" onclick="return confirm('Удалить?')">Удалить</a>
                </div>
            </div>
            <?php
        }
        if ($stmt->rowCount() === 0) {
            echo '<p>Рецептов не найдено. Добавьте первый!</p>';
        }
        ?>
    </div>
</div>
</body>
</html>