<?php
// Expects $pdo, and $record (null when adding)
$errors = [];
$title = $record['CourseTitle'] ?? '';
$description = $record['CourseDescription'] ?? '';
$level = $record['CourseLevel'] ?? '';
$weeks = $record['CourseWeeks'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');
  $description = trim($_POST['description'] ?? '');
  $level = $_POST['level'] ?? '';
  $weeks = trim($_POST['weeks'] ?? '');

  if ($title === '' || mb_strlen($title) > 150) $errors[] = 'Title is required (maximum 150 characters).';
  if ($description === '' || mb_strlen($description) > 500) $errors[] = 'Description is required (maximum 500 characters).';
  if (!in_array($level, LEVELS, true)) $errors[] = 'Choose a level.';
  if (filter_var($weeks, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 52]]) === false) {
    $errors[] = 'Weeks must be a whole number from 1 to 52.';
  }

  $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
  $imageFile = $imagePath = $mime = null;
  $file = $_FILES['file'] ?? null;
  if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
    if (in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
        || $file['size'] > 2 * 1024 * 1024) {
      $errors[] = 'File is too large (maximum 2 MB).';
    } elseif ($file['error'] !== UPLOAD_ERR_OK) {
      $errors[] = 'The upload failed. Please try again.';
    } else {
      $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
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
      $imageFile = $imagePath = null;
    }
  }

  if (!$errors) {
    try {
      $values = ['title' => $title, 'description' => $description,
                 'level' => $level, 'weeks' => (int) $weeks, 'image' => $imageFile];
      if ($record === null) {
        $stmt = $pdo->prepare('INSERT INTO courses
          (CourseTitle, CourseDescription, CourseLevel, CourseWeeks, CourseImage)
          VALUES (:title, :description, :level, :weeks, :image)');
      } else {
        $stmt = $pdo->prepare('UPDATE courses SET CourseTitle = :title,
          CourseDescription = :description, CourseLevel = :level, CourseWeeks = :weeks,
          CourseImage = COALESCE(:image, CourseImage) WHERE CourseID = :id');
        $values['id'] = $record['CourseID'];
      }
      $stmt->execute($values);

      if ($imageFile !== null && !empty($record['CourseImage'])) {
        $oldPath = __DIR__ . '/uploads/' . basename($record['CourseImage']);
        if (is_file($oldPath)) unlink($oldPath);
      }
      header('Location: index.php');
      exit;
    } catch (PDOException $e) {
      if ($imagePath !== null && is_file($imagePath)) unlink($imagePath);
      error_log($e->getMessage());
      $errors[] = 'The record could not be saved. Please try again.';
    }
  }
}

require __DIR__ . '/header.php';
?>
<main class="form-page">
  <h1><?= $record === null ? 'Add course' : 'Edit course' ?></h1>
  <?php if ($errors): ?>
    <ul class="errors">
      <?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?>
    </ul>
  <?php endif; ?>
  <form class="course-form" method="post" enctype="multipart/form-data">
    <label for="title">Title</label>
    <input type="text" id="title" name="title" maxlength="150" value="<?= h($title) ?>">
    <label for="description">Description</label>
    <textarea id="description" name="description" maxlength="500" rows="4"><?= h($description) ?></textarea>
    <label for="level">Level</label>
    <select id="level" name="level">
      <option value="">Choose...</option>
      <?php foreach (LEVELS as $option): ?>
        <option <?= $level === $option ? 'selected' : '' ?>><?= $option ?></option>
      <?php endforeach; ?>
    </select>
    <label for="weeks">Weeks</label>
    <input type="number" id="weeks" name="weeks" min="1" max="52" value="<?= h($weeks) ?>">
    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
    <button type="submit"><?= $record === null ? 'Add' : 'Save changes' ?></button>
    <a href="index.php">Cancel</a>
  </form>
</main>
</body>
</html>
