<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
if (isset($_SESSION['user'])) {
    // Redirect logged in users
    header('Location: user_dashboard.php');
    exit;
}
$login_error = flash('login_error');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login - Smart Attendance</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <div class="container center">
    <h1>Smart Attendance</h1>
    <?php if ($login_error): ?>
      <div class="alert error"><?php echo htmlspecialchars($login_error); ?></div>
    <?php endif; ?>
    <form id="loginForm" action="login.php" method="post" novalidate>
      <label>Email</label>
      <input type="email" name="email" required>
      <label>Password</label>
      <input type="password" name="password" required minlength="6">
      <button type="submit">Login</button>
    </form>
    <p class="muted">Use admin@example.com / admin123 or user@example.com / user123 (after running <code>install.php</code>)</p>
  </div>
  <script src="assets/js/main.js"></script>
</body>
</html>