<?php
require "connect.php";
$id = $_GET['id'] ?? null;

if (!$id || !filter_var($id, FILTER_VALIDATE_INT)) {
    die("Invalid Book ID");
}
$sql = "DELETE FROM Exam_books WHERE bookID = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

header("Location: index.php");
exit;

?>