<?php

require "connect.php";

$id = $_GET['id'];

$sql = "SELECT * FROM Exam_books WHERE bookID = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$book = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$book) {
    die("Book not found");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $Title = $_POST['Title'];
    $Pages = $_POST['Pages'];

    $sql = "UPDATE Exam_books
            SET Title = ?, Pages = ?,
            WHERE bookID = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$Title, $Pages, $id]);

    header("Location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<body>

<h1>Edit Book</h1>

<form method="post">

    Book Title:
    <input type="text" name="Title"
    value="<?= htmlspecialchars($book['Title']) ?>">
    <br><br>

    Pages:
    <input type="text" name="Pages"
    value="<?= htmlspecialchars($book['Pages']) ?>">
    <br><br>

    <input type="submit" value="Edit Book">

</form>

</body>
</html>
