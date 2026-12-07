<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    
    if (!empty($title) && !empty($author)) {
        $stmt = $pdo->prepare("INSERT INTO books (title, author) VALUES (?, ?)");
        $stmt->execute([$title, $author]);
    }
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'issue') {
    $id = (int)$_POST['id'];
    $taken_by = trim($_POST['taken_by']);
    
    if (!empty($taken_by)) {
        $stmt = $pdo->prepare("UPDATE books SET taken_by = ? WHERE id = ?");
        $stmt->execute([$taken_by, $id]);
    }
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'return') {
    $id = (int)$_POST['id'];
    
    $stmt = $pdo->prepare("UPDATE books SET taken_by = NULL WHERE id = ?");
    $stmt->execute([$id]);
    
    header('Location: index.php');
    exit;
}

$stmt = $pdo->query("SELECT * FROM books ORDER BY id DESC");
$books = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Библиотека</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 30px; background-color: #f8f9fa; }
        .table th { background-color: #212529; color: white; }
    </style>
</head>
<body>

<div class="container">
    <h1 class="mb-4">Библиотека</h1>

    <div class="card mb-4">
        <div class="card-body">
            <form method="POST" class="row g-3 align-items-end">
                <input type="hidden" name="action" value="add">
                <div class="col-md-5">
                    <label class="form-label">Название</label>
                    <input type="text" name="title" class="form-control" placeholder="Введите название" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Автор</label>
                    <input type="text" name="author" class="form-control" placeholder="Введите автора" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Добавить</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead>
                    <tr>
                        <th>Название</th>
                        <th>Автор</th>
                        <th>Статус</th>
                        <th style="width: 300px;">Действие</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($books)): ?>
                        <tr>
                            <td colspan="4" class="text-center py-4">В библиотеке пока нет книг.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($books as $book): ?>
                            <tr>
                                <td><?= htmlspecialchars($book['title']) ?></td>
                                <td><?= htmlspecialchars($book['author']) ?></td>
                                <td>
                                    <?php if ($book['taken_by'] === null): ?>
                                        <span class="badge bg-success">Свободна</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">У меня</span>
                                        <small class="text-muted d-block">Взял: <?= htmlspecialchars($book['taken_by']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($book['taken_by'] === null): ?>
                                        <form method="POST" class="d-flex gap-2">
                                            <input type="hidden" name="action" value="issue">
                                            <input type="hidden" name="id" value="<?= $book['id'] ?>">
                                            <input type="text" name="taken_by" class="form-control form-control-sm" placeholder="Кто взял?" required>
                                            <button type="submit" class="btn btn-sm btn-outline-primary text-nowrap">Выдать</button>
                                        </form>
                                    <?php else: ?>
                                        <form method="POST">
                                            <input type="hidden" name="action" value="return">
                                            <input type="hidden" name="id" value="<?= $book['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-success">Вернуть</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>