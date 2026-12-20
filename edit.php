<?php
require 'auth_check.php'; 
require __DIR__ . '/connect.php';

$errors = [];

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}

// Get resource
$stmt = $pdo->prepare('SELECT * FROM resources WHERE resource_id = :id');
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();

if (!$resource) {
    exit('Resource not found.');
}

// Get categories and levels
$stmt = $pdo->prepare('SELECT * FROM categories');
$stmt->execute();
$categories = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT * FROM levels');
$stmt->execute();
$levels = $stmt->fetchAll();

// Existing values
$title = $resource['title'];
$description = $resource['description'];
$alt_text = $resource['alt_text'];
$length_weeks = $resource['length_weeks'];
$category_id = $resource['category_id'];
$level_id = $resource['level_id'];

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

    // Validate uploaded image
    $maxSize = 2 * 1024 * 1024;
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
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

    // Save uploaded image
    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    // Update resource
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE resources SET
                    title = :title,
                    description = :description,
                    image = COALESCE(:image, image),
                    alt_text = :alt_text,
                    length_weeks = :length_weeks,
                    category_id = :category_id,
                    level_id = :level_id
                WHERE resource_id = :id'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'image' => $imageFile,
                'alt_text' => $alt_text,
                'length_weeks' => $length_weeks,
                'category_id' => $category_id,
                'level_id' => $level_id,
                'id' => $id
            ]);

            // Remove old image if a new one was uploaded
            if ($imageFile !== null && !empty($resource['image'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($resource['image']);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());
            $errors[] = 'The resource could not be updated. Please try again.';
        }
    }
}
?>

<section>
    <h1>Edit Resource</h1>

    <?php foreach ($errors as $error): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Resource Title:</label>
        <input type="text" name="title"
            value="<?= htmlspecialchars($title) ?>" required>
        <br><br>

        <label>Description:</label>
        <textarea name="description" required><?= htmlspecialchars($description) ?></textarea>
        <br><br>

        <label>Current Image:</label><br>
        <?php if (!empty($resource['image'])): ?>
            <img src="uploads/<?= rawurlencode($resource['image']) ?>"
                alt="<?= htmlspecialchars($resource['alt_text']) ?>"
                width="150">
        <?php else: ?>
            <p>No image uploaded.</p>
        <?php endif; ?>
        <br><br>

        <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB):</label>
        <input type="file" id="file" name="file"
            accept="image/jpeg,image/png,image/webp">
        <br><br>

        <label>Image Alt Text:</label>
        <input type="text" name="alt_text"
            value="<?= htmlspecialchars($alt_text) ?>" required>
        <br><br>

        <label>Duration (weeks):</label>
        <input type="number" name="length_weeks"
            value="<?= htmlspecialchars($length_weeks) ?>" min="1" required>
        <br><br>

        <label>Category:</label>
        <select name="category_id" required>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['category_id'] ?>"
                    <?= $category_id == $category['category_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($category['category_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <br><br>

        <label>Level:</label>
        <select name="level_id" required>
            <?php foreach ($levels as $level): ?>
                <option value="<?= $level['level_id'] ?>"
                    <?= $level_id == $level['level_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($level['level_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <br><br>

        <button type="submit">Save Changes</button>
    </form>

    <p><a href="index.php">Back to Home</a></p>
</section>
