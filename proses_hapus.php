<?php
session_start();
require_once 'cek_login.php';
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: data.php");
    exit;
}

$id = $_POST['id'] ?? '';

if (!ctype_digit((string)$id)) {
    $_SESSION['pesan'] = 'ID obat tidak valid.';
    $_SESSION['tipe_pesan'] = 'danger';
    header("Location: data.php");
    exit;
}
$id = (int)$id;

$stmt = mysqli_prepare($koneksi, "DELETE FROM obat WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$terhapus = mysqli_stmt_affected_rows($stmt) > 0;
mysqli_stmt_close($stmt);

if ($terhapus) {
    $_SESSION['pesan'] = 'Data obat berhasil dihapus.';
    $_SESSION['tipe_pesan'] = 'success';
} else {
    $_SESSION['pesan'] = 'Data tidak ditemukan atau sudah dihapus.';
    $_SESSION['tipe_pesan'] = 'warning';
}
header("Location: data.php");
exit;
