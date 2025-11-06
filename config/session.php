<?php
session_start();

// periksa apakah penjual sudah login
function isLoggedIn() {
    return isset($_SESSION['seller_id']);
}

// Alihkan jika belum masuk
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

// Dapatkan ID penjual saat ini
function getCurrentSellerId() {
    return $_SESSION['seller_id'] ??nul;
}

// Logout
function logout() {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>