<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_login();

$today = date('Y-m-d');
$already = $pdo->prepare('SELECT id, status, reason FROM attendance WHERE user_id = ? AND date = ?');
$already->execute([$_SESSION['user']['id'], $today]);
$existing = $already->fetch();
$msg = flash('attendance_msg');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Mark Attendance - Smart Attendance</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <div class="container">
    <header class="topbar">
      <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user']['name']); ?></h2>
      <nav>
        <a href="user_dashboard.php">Dashboard</a>
        <?php if (is_admin()): ?><a href="admin_dashboard.php">Admin</a><?php endif; ?>
        <a href="logout.php">Logout</a>
      </nav>
    </header>
    <main>
      <h3>Mark Attendance (<?php echo $today; ?>)</h3>
      <?php if ($msg): ?>
        <div class="alert success"><?php echo htmlspecialchars($msg); ?></div>
      <?php endif; ?>

      <?php if ($existing): ?>
        <div class="alert muted">You already marked attendance: <strong><?php echo htmlspecialchars($existing['status']); ?></strong>
        <?php if ($existing['reason']): ?><br>Reason: <?php echo htmlspecialchars($existing['reason']); endif; ?></div>
      <?php else: ?>
        <form id="attendanceForm" action="submit_attendance.php" method="post" novalidate>
          <label><input type="radio" name="status" value="Present" checked> Present</label>
          <label><input type="radio" name="status" value="Absent"> Absent</label>
          <div id="reasonWrap" style="display:none; margin-top:10px;">
            <label>Reason (required for Absent)</label>
            <textarea name="reason" id="reason" rows="3"></textarea>
          </div>
          <button type="submit">Submit</button>
        </form>
      <?php endif; ?>
    </main>
  </div>
  <script src="assets/js/main.js"></script>
</body>
</html>