<?php
session_start();
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: data.php");
    exit;
}

$id     = $_POST['id'] ?? '';
$jumlah = trim($_POST['jumlah'] ?? '');
$aksi   = $_POST['aksi'] ?? '';

function kembali($pesan, $tipe) {
    $_SESSION['pesan'] = $pesan;
    $_SESSION['tipe_pesan'] = $tipe;
    header("Location: data.php");
    exit;
}

if (!ctype_digit((string)$id) || !ctype_digit($jumlah) || (int)$jumlah < 1) {
    kembali('Data tidak valid. Jumlah minimal 1.', 'danger');
}
if ($aksi !== 'keluar' && $aksi !== 'masuk') {
    kembali('Aksi tidak dikenal.', 'danger');
}
$id     = (int)$id;
$jumlah = (int)$jumlah;

if ($aksi === 'keluar') {
    // Syarat "stok >= ?" mencegah stok menjadi minus
    $stmt = mysqli_prepare($koneksi, "UPDATE obat SET stok = stok - ? WHERE id = ? AND stok >= ?");
    mysqli_stmt_bind_param($stmt, "iii", $jumlah, $id, $jumlah);
} else {
    $stmt = mysqli_prepare($koneksi, "UPDATE obat SET stok = stok + ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $jumlah, $id);
}
mysqli_stmt_execute($stmt);
$berhasil = mysqli_stmt_affected_rows($stmt) > 0;
mysqli_stmt_close($stmt);

if ($berhasil) {
    kembali(
        $aksi === 'keluar' ? "Stok berkurang $jumlah." : "Stok bertambah $jumlah.",
        'success'
    );
}

kembali(
    $aksi === 'keluar' ? 'Stok tidak cukup atau obat tidak ditemukan.' : 'Obat tidak ditemukan.',
    'warning'
);
