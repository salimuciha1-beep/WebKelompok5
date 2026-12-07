<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: data.php");
    exit;
}

$_SESSION = [];
session_destroy();

session_start();
$_SESSION['pesan'] = 'Anda telah keluar.';
$_SESSION['tipe_pesan'] = 'success';
header("Location: login.php");
exit;
