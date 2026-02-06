<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: attendance.php');
    exit;
}

$status = $_POST['status'] ?? '';
$reason = trim($_POST['reason'] ?? '');
$user_id = $_SESSION['user']['id'];
$date = date('Y-m-d');

// Server-side validation
if (!in_array($status, ['Present', 'Absent'])) {
    flash('attendance_msg', 'Invalid status.');
    header('Location: attendance.php');
    exit;
}
if ($status === 'Absent' && $reason === '') {
    flash('attendance_msg', 'Reason is required when Absent.');
    header('Location: attendance.php');
    exit;
}

// Prevent duplicate for day
$check = $pdo->prepare('SELECT COUNT(*) FROM attendance WHERE user_id = ? AND date = ?');
$check->execute([$user_id, $date]);
if ($check->fetchColumn() > 0) {
    flash('attendance_msg', 'You have already submitted attendance for today.');
    header('Location: attendance.php');
    exit;
}

$ins = $pdo->prepare('INSERT INTO attendance (user_id, date, status, reason) VALUES (?, ?, ?, ?)');
$ins->execute([$user_id, $date, $status, $status === 'Absent' ? $reason : null]);

flash('attendance_msg', 'Attendance recorded successfully.');
header('Location: attendance.php');
exit;
