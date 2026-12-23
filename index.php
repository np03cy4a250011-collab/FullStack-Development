<?php

require "connect.php";

$sql = "SELECT * FROM Exam_books";

$stmt = $pdo->query($sql);

$books = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>

<head>
    <title>Book Management Sysem</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Book Management System</h1>

<a href="add.php">Add New Books</a>

<div class="container">
    <?php foreach ($books as $book): ?>
        <div class="book-card">
            <h3><?= htmlspecialchars($book['Title']) ?></h3>
            <p>book ID: <?= htmlspecialchars($book['bookID']) ?></p>
            <p>Pages: <?= htmlspecialchars($book['Pages']) ?></p>
            <a href="edit.php?id=<?= (int) $book['bookID'] ?>">Edit</a>
            <a href="delete.php?id=<?= (int) $book['bookID'] ?>">Delete</a>
        </div>
    <?php endforeach; ?>
</div>
</body>
</html>