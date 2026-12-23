<?php

require "connect.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $Title = $_POST['Title'];
    $Pages= $_POST['Pages'];

    $sql = "INSERT INTO Exam_books (Title, Pages)
            VALUES (?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$Title, $Pages]);

    header("Location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<body>

<h1>Add Books</h1>

<form method="post">

    Title:
    <input type="text" name="Book Title">
    <br><br>

    Pages:
    <input type="text" name="Pages">
    <br><br>
    
    <input type="submit" value="Add Books">

</form>

</body>
</html>
