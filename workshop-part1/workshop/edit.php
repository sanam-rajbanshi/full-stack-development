<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT id, title, description, subject, level, length_weeks, image
     FROM courses WHERE id = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$levels      = ['Beginner', 'Intermediate', 'Advanced'];
$errors      = [];
$title       = $record['title'];
$description = $record['description'];
$subject     = $record['subject'];
$level       = $record['level'];
$length      = (string) $record['length_weeks'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $subject     = trim($_POST['subject'] ?? '');
    $level       = $_POST['level'] ?? '';
    $length      = trim($_POST['length_weeks'] ?? '');

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required (max 150 characters).';
    }
    if ($description === '') {
        $errors[] = 'Description is required.';
    }
    if ($subject === '' || mb_strlen($subject) > 50) {
        $errors[] = 'Subject is required (max 50 characters).';
    }
    if (!in_array($level, $levels, true)) {
        $errors[] = 'Choose a valid level.';
    }
    if (filter_var($length, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 52]]) === false) {
        $errors[] = 'Length must be a whole number from 1 to 52.';
    }

    $maxSize = 2 * 1024 * 1024; // 2 MB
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
                'UPDATE courses SET title = :title, description = :description, subject = :subject,
                 level = :level, length_weeks = :length_weeks,
                 image = COALESCE(:image, image) WHERE id = :id'
            );
            $stmt->execute([
                'title'        => $title,
                'description'  => $description,
                'subject'      => $subject,
                'level'        => $level,
                'length_weeks' => $length,
                'image'        => $imageFile, // NULL keeps the current image
                'id'           => $id,
            ]);
            if ($imageFile !== null && !empty($record['image'])) {
                $oldPath = __DIR__ . '/uploads/'
                    . basename($record['image']);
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
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Course</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <strong>Courses</strong>
    <nav><a href="index.php">Home</a> <a href="add.php">Add Course</a></nav>
  </header>
  <main>
    <h1>Edit Course</h1>

    <?php if ($errors): ?>
      <ul class="errors">
      <?php foreach ($errors as $error): ?>
        <li><?= htmlspecialchars($error) ?></li>
      <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
      <p><label for="title">Title</label><br>
        <input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>"></p>

      <p><label for="description">Description</label><br>
        <textarea id="description" name="description" rows="4" cols="40"><?= htmlspecialchars($description) ?></textarea></p>

      <p><label for="subject">Subject</label><br>
        <input type="text" id="subject" name="subject" value="<?= htmlspecialchars($subject) ?>"></p>

      <p><label for="level">Level</label><br>
        <select id="level" name="level">
          <?php foreach ($levels as $option): ?>
            <option <?= $option === $level ? 'selected' : '' ?>><?= $option ?></option>
          <?php endforeach; ?>
        </select></p>

      <p><label for="length_weeks">Length (weeks)</label><br>
        <input type="text" id="length_weeks" name="length_weeks" value="<?= htmlspecialchars($length) ?>"></p>

      <p><label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label><br>
        <input type="file" id="file" name="file"
               accept="image/jpeg,image/png,image/webp"></p>

      <button type="submit">Save changes</button>
    </form>
  </main>
</body>
</html>
