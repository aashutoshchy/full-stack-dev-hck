<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // find the user
  $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
  $stmt->execute([trim($_POST['username'] ?? '')]);
  $user = $stmt->fetch();
  // correct password? then log in
  if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    header('Location: index.php');
    exit;
  }
  $error = 'Incorrect username or password.';
}
require __DIR__ . '/header.php';
?>
<main class="form-page">
  <h1>Login</h1>
  <?php if ($error): ?><p class="errors"><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <form class="course-form" method="post">
    <input type="text" name="username" placeholder="Username">
    <input type="password" name="password" placeholder="Password">
    <button type="submit">Login</button>
  </form>
</main>
<footer><p>&copy; 2026 MyThirdTeacher</p></footer>
</body>
</html>
