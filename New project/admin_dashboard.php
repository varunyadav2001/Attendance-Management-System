<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_admin();

// Filters
$month = $_GET['month'] ?? date('Y-m');
$user_id = $_GET['user_id'] ?? '';
$start = $month . '-01';
$end = date('Y-m-t', strtotime($start));

$users = $pdo->query('SELECT id, name, email FROM users ORDER BY name')->fetchAll();

$query = 'SELECT a.id, a.date, a.status, a.reason, u.name, u.email FROM attendance a JOIN users u ON a.user_id = u.id WHERE a.date BETWEEN ? AND ?';
$params = [$start, $end];
if ($user_id) {
    $query .= ' AND u.id = ?';
    $params[] = $user_id;
}
$query .= ' ORDER BY a.date DESC, u.name';
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$rows = $stmt->fetchAll();

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin - Smart Attendance</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <div class="container">
    <header class="topbar">
      <h2>Admin Dashboard</h2>
      <nav>
        <a href="attendance.php">Mark Attendance</a>
        <a href="user_dashboard.php">User Dashboard</a>
        <a href="logout.php">Logout</a>
      </nav>
    </header>
    <main>
      <form method="get" class="inline">
        <label>Month</label>
        <input type="month" name="month" value="<?php echo htmlspecialchars($month); ?>">
        <label>User</label>
        <select name="user_id">
          <option value="">All</option>
          <?php foreach ($users as $u): ?>
            <option value="<?php echo $u['id']; ?>" <?php if ($u['id']==$user_id) echo 'selected'; ?>><?php echo htmlspecialchars($u['name']); ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit">Filter</button>
      </form>

      <table class="table">
        <thead><tr><th>Date</th><th>User</th><th>Email</th><th>Status</th><th>Reason</th></tr></thead>
        <tbody>
          <?php if (!$rows): ?><tr><td colspan="5" class="muted">No records found.</td></tr><?php endif; ?>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td><?php echo htmlspecialchars($r['date']); ?></td>
              <td><?php echo htmlspecialchars($r['name']); ?></td>
              <td><?php echo htmlspecialchars($r['email']); ?></td>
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