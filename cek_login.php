<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['users'])) {
    $_SESSION['pesan'] = 'Silakan masuk terlebih dahulu.';
    $_SESSION['tipe_pesan'] = 'warning';
    header("Location: login.php");
    exit;
}