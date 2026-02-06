<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$password = $_POST['password'] ?? '';

if (!$email || !$password) {
    flash('login_error', 'Invalid credentials.');
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, name, email, password, role FROM users WHERE email = ?');
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    // login success
    session_regenerate_id(true);
    unset($user['password']);
    $_SESSION['user'] = $user;
    header('Location: user_dashboard.php');
    exit;
} else {
    flash('login_error', 'Incorrect email or password.');
    header('Location: index.php');
    exit;
}
