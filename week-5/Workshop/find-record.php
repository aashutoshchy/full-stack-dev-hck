<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
  header('Location: index.php');
  exit;
}
$stmt = $pdo->prepare('SELECT * FROM courses WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
  exit('Record not found.');
}
