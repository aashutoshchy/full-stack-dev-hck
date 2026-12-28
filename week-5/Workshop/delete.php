<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/find-record.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $del = $pdo->prepare('DELETE FROM courses WHERE CourseID = :id');
    $del->execute(['id' => $id]);
    if (!empty($record['CourseImage'])) {
      $path = __DIR__ . '/uploads/' . basename($record['CourseImage']);
      if (is_file($path)) unlink($path);
    }
    header('Location: index.php');
    exit;
  } catch (PDOException $e) {
    error_log($e->getMessage());
    $error = 'This record could not be deleted.';
  }
}
require __DIR__ . '/header.php';
?>
<main class="form-page">
  <?php if ($error): ?><p class="errors"><?= h($error) ?></p><?php endif; ?>
  <p>Are you sure you want to delete <strong><?= h($record['CourseTitle']) ?></strong>?</p>
  <form class="course-form" method="post">
    <button type="submit">Yes, delete</button>
    <a href="index.php">Cancel</a>
  </form>
</main>
</body>
</html>
