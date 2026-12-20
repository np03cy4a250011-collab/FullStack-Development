<?php
require 'auth_check.php'; 
require __DIR__ . '/connect.php';

$errors = [];
$title = $description = $alt_text = $length_weeks = $category_id = $level_id = '';

$stmt = $pdo->prepare('SELECT * FROM categories');
$stmt->execute();
$categories = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT * FROM levels');
$stmt->execute();
$levels = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $alt_text = trim($_POST['alt_text'] ?? '');
    $length_weeks = trim($_POST['length_weeks'] ?? '');
    $category_id = trim($_POST['category_id'] ?? '');
    $level_id = trim($_POST['level_id'] ?? '');

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required and must be less than 100 characters.';
    }

    if ($description === '') {
        $errors[] = 'Description is required.';
    }

    if ($length_weeks === '' || filter_var($length_weeks, FILTER_VALIDATE_INT) === false || $length_weeks < 1) {
        $errors[] = 'Duration must be a positive whole number.';
    }

    $maxSize = 2 * 1024 * 1024;
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO resources
                (title, description, image, alt_text, length_weeks, category_id, level_id)
                VALUES
                (:title, :description, :image, :alt_text, :length_weeks, :category_id, :level_id)'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'image' => $imageFile,
                'alt_text' => $alt_text,
                'length_weeks' => $length_weeks,
                'category_id' => $category_id,
                'level_id' => $level_id
            ]);

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>

<section>
    <h1>Add New Resource</h1>

    <?php foreach ($errors as $error): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <form method="POST" action="add.php" enctype="multipart/form-data">
        <label>Resource Title:</label>
        <input type="text" name="title" value="<?= htmlspecialchars($title) ?>" required><br><br>

        <label>Description:</label>
        <textarea name="description" required><?= htmlspecialchars($description) ?></textarea><br><br>

        <label>Image (JPG, PNG or WEBP, maximum 2 MB):</label>
        <input type="file" name="file" accept="image/jpeg,image/png,image/webp"><br><br>

        <label>Image Alt Text:</label>
        <input type="text" name="alt_text" value="<?= htmlspecialchars($alt_text) ?>" required><br><br>

        <label>Duration (weeks):</label>
        <input type="number" name="length_weeks" value="<?= htmlspecialchars($length_weeks) ?>" min="1" required><br><br>

        <label>Category:</label>
        <select name="category_id" required>
            <option value="">Select Category</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['category_id'] ?>" <?= $category_id == $category['category_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($category['category_name']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Level:</label>
        <select name="level_id" required>
            <option value="">Select Level</option>
            <?php foreach ($levels as $level): ?>
                <option value="<?= $level['level_id'] ?>" <?= $level_id == $level['level_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($level['level_name']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <button type="submit">Add Resource</button>
    </form>
</section>
