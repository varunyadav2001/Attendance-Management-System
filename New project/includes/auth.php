<?php
session_start();

function require_login() {
    if (!isset($_SESSION['user'])) {
        header('Location: index.php');
        exit;
    }
}

function is_admin() {
    return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
}

function require_admin() {
    if (!is_admin()) {
        header('HTTP/1.1 403 Forbidden');
        echo 'Access denied.';
        exit;
    }
}

// Helper to flash messages
function flash($name, $message = null) {
    if ($message === null) {
        if (isset($_SESSION['flash'][$name])) {
            $msg = $_SESSION['flash'][$name];
            unset($_SESSION['flash'][$name]);
            return $msg;
        }
        return null;
    }
    $_SESSION['flash'][$name] = $message;
}
