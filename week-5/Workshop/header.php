<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>MyThirdTeacher - Student Learning Resource Platform</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="buttons.css" />
  </head>
  <body>
    <header>
      <nav class="header-nav">
        <a href="index.php"><img class="header-logo" src="Assets/Logo.png" alt="MyThirdTeacher logo" /></a>
        <ul class="nav-links">
          <li><a href="index.php#home">Home</a></li>
          <li><a href="index.php#subjects">Subjects</a></li>
          <li><a href="index.php#media">Media</a></li>
          <li><a href="index.php#resources">Resources</a></li>
          <li><a class="btn-nav" href="add.php">Add course</a></li>
          <?php if (isset($_SESSION['user_id'])): ?>
          <li><a href="logout.php">Logout</a></li>
          <?php else: ?>
          <li><a href="login.php">Login</a></li>
          <li><a href="register.php">Register</a></li>
          <?php endif; ?>
        </ul>
      </nav>
    </header>
