<?php
// Run this once to insert sample users. Delete or restrict after use.
require_once __DIR__ . '/includes/db.php';

try {
    $pdo->beginTransaction();
    // Sample users - passwords hashed
    $stmt = $pdo->prepare("INSERT IGNORE INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");

    $stmt->execute(['Admin User', 'admin@example.com', password_hash('admin123', PASSWORD_DEFAULT), 'admin']);
    $stmt->execute(['John Doe', 'john@example.com', password_hash('user123', PASSWORD_DEFAULT), 'user']);
    $stmt->execute(['Jane Smith', 'jane@example.com', password_hash('user123', PASSWORD_DEFAULT), 'user']);

    $pdo->commit();
    echo "Sample users inserted. You can now login with admin@example.com/admin123 and user@example.com/user123";
} catch (Exception $e) {
    $pdo->rollBack();
    echo "Error: " . $e->getMessage();
}
