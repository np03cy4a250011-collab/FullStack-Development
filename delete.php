<?php
require 'auth_check.php'; 
require __DIR__ . '/connect.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}

// Get resource details
$stmt = $pdo->prepare(
    'SELECT resource_id, title, image
     FROM resources
     WHERE resource_id = :id'
);
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();

if (!$resource) {
    exit('Resource not found.');
}

// Delete resource after confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare(
        'DELETE FROM resources WHERE resource_id = :id'
    );
    $stmt->execute(['id' => $id]);

    // Delete uploaded image
    if (!empty($resource['image'])) {
        $path = __DIR__ . '/uploads/' . basename($resource['image']);

        if (is_file($path)) {
            unlink($path);
        }
    }

    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Resource</title>
</head>
<body>

    <h1>Delete Resource</h1>

    <p>Are you sure you want to delete this resource?</p>

    <p>
        <strong><?= htmlspecialchars($resource['title']) ?></strong>
    </p>

    <form method="POST" action="delete.php?id=<?= $id ?>">
        <button type="submit">Yes, Delete</button>
    </form>

    <p><a href="index.php">Cancel</a></p>

</body>
</html>
