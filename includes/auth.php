<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function isStaff() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'staff';
}

function isAuthor() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'author';
}

function isCustomer() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'customer';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header("Location: ../index.php");
        exit();
    }
}

function requireStaff() {
    requireLogin();
    if (!isStaff() && !isAdmin()) {
        header("Location: ../index.php");
        exit();
    }
}

function requireAuthor() {
    requireLogin();
    if (!isAuthor() && !isAdmin()) {
        header("Location: ../index.php");
        exit();
    }
}
?>