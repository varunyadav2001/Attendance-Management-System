<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_login();
$user_id = $_SESSION['user']['id'];

// Month filter YYYY-MM
$month = $_GET['month'] ?? date('Y-m');
$start = $month . '-01';
$end = date('Y-m-t', strtotime($start));

$stmt = $pdo->prepare('SELECT date, status, reason FROM attendance WHERE user_id = ? AND date BETWEEN ? AND ? ORDER BY date DESC');
$stmt->execute([$user_id, $start, $end]);
$rows = $stmt->fetchAll();

// Summary
$summary = ['Present' => 0, 'Absent' => 0];
foreach ($rows as $r) $summary[$r['status']]++;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard - Smart Attendance</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <div class="container">
    <header class="topbar">
      <h2>Hello, <?php echo htmlspecialchars($_SESSION['user']['name']); ?></h2>
      <nav>
        <a href="attendance.php">Mark Attendance</a>
        <?php if (is_admin()): ?><a href="admin_dashboard.php">Admin</a><?php endif; ?>
        <a href="logout.php">Logout</a>
      </nav>
    </header>
    <main>
      <h3>Your Attendance - <?php echo htmlspecialchars($month); ?></h3>
      <form method="get" class="inline">
        <label>Month</label>
        <input type="month" name="month" value="<?php echo htmlspecialchars($month); ?>">
        <button type="submit">Filter</button>
      </form>
      <div class="summary">
        <div>Present: <strong><?php echo $summary['Present']; ?></strong></div>
        <div>Absent: <strong><?php echo $summary['Absent']; ?></strong></div>
      </div>
      <table class="table">
        <thead><tr><th>Date</th><th>Status</th><th>Reason</th></tr></thead>
        <tbody>
        <?php if (!$rows): ?>
          <tr><td colspan="3" class="muted">No records this month.</td></tr>
        <?php endif; ?>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?php echo htmlspecialchars($r['date']); ?></td>
            <td><?php echo htmlspecialchars($r['status']); ?></td>
            <td><?php echo htmlspecialchars($r['reason']); ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </main>
  </div>
</body>
</html>