<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>StudyHub | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header">
    <div class="brand">
      <h1>StudyHub</h1>
      <p>CS Student Learning Platform</p>
    </div>
    <nav class="main-nav" aria-label="Primary Navigation">
      <ul class="nav-links">
        <li><a href="index.php#modules">Modules</a></li>
        <li><a href="add.php">Add Course</a></li>
        <li><a href="index.php#resources">Study Guides</a></li>
        <li><a href="index.php#media">Lectures</a></li>
        <li><a href="index.php#announcements">Announcements</a></li>
<<<<<<< HEAD
        <?php if (isset($_SESSION['user_id'])): ?>
          <li><a href="logout.php">Logout (<?= htmlspecialchars($_SESSION['username']) ?>)</a></li>
        <?php else: ?>
          <li><a href="login.php">Login</a></li>
          <li><a href="register.php">Register</a></li>
        <?php endif; ?>
=======
>>>>>>> 72be024bf4e7245cd9f3f6acc4fb15419071ad20
      </ul>
    </nav>
  </header>

  