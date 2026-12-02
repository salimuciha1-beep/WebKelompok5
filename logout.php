<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: data.php");
    exit;
}

$_SESSION = [];
session_destroy();

// Mulai session baru hanya untuk pesan flash
session_start();
$_SESSION['pesan'] = 'Anda telah keluar.';
$_SESSION['tipe_pesan'] = 'success';
header("Location: login.php");
exit;