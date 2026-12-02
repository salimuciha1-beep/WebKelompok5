<?php
session_start();
require_once 'cek_login.php';
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: data.php");
    exit;
}

$id       = $_POST['id'] ?? '';
$kode     = trim($_POST['kode_obat'] ?? '');
$nama     = trim($_POST['nama_obat'] ?? '');
$kategori = trim($_POST['kategori'] ?? '');
$harga    = trim($_POST['harga'] ?? '');
$stok     = trim($_POST['stok'] ?? '');
$kategori_valid = ['Obat bebas', 'Vitamin', 'Perawatan luka', 'Alat kesehatan'];

if (!ctype_digit((string)$id)) {
    $_SESSION['pesan'] = 'ID obat tidak valid.';
    $_SESSION['tipe_pesan'] = 'danger';
    header("Location: data.php");
    exit;
}
$id = (int)$id;

// Fungsi bantu: simpan pesan + isian lama, lalu kembali ke form edit
function kembali_ke_edit($pesan, $id) {
    $_SESSION['pesan'] = $pesan;
    $_SESSION['tipe_pesan'] = 'danger';
    $_SESSION['old'] = $_POST;
    header("Location: proses_edit.php?id=" . $id);
    exit;
}

// Validasi sisi server
if ($kode === '' || $nama === '' || $kategori === '' || $harga === '' || $stok === '') {
    kembali_ke_edit('Semua isian wajib diisi.', $id);
}
if (!preg_match('/^[A-Za-z0-9-]{3,20}$/', $kode)) {
    kembali_ke_edit('Kode obat 3-20 karakter: huruf, angka, atau tanda hubung.', $id);
}
if (!in_array($kategori, $kategori_valid, true)) {
    kembali_ke_edit('Kategori tidak valid.', $id);
}
if (!ctype_digit($harga) || !ctype_digit($stok)) {
    kembali_ke_edit('Harga dan stok harus berupa angka bulat, tidak boleh negatif.', $id);
}
$harga = (int)$harga;
$stok  = (int)$stok;

// Cek kode ganda pada obat lain (selain dirinya sendiri)
$stmt = mysqli_prepare($koneksi, "SELECT id FROM obat WHERE kode_obat = ? AND id <> ?");
mysqli_stmt_bind_param($stmt, "si", $kode, $id);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$ada = mysqli_num_rows($hasil) > 0;
mysqli_stmt_close($stmt);
if ($ada) {
    kembali_ke_edit('Kode obat sudah dipakai obat lain. Gunakan kode lain.', $id);
}

// Simpan perubahan
$stmt = mysqli_prepare(
    $koneksi,
    "UPDATE obat SET kode_obat = ?, nama_obat = ?, kategori = ?, harga = ?, stok = ? WHERE id = ?"
);
mysqli_stmt_bind_param($stmt, "sssiii", $kode, $nama, $kategori, $harga, $stok, $id);
mysqli_stmt_execute($stmt);
$berubah = mysqli_stmt_affected_rows($stmt) > 0;
mysqli_stmt_close($stmt);

if ($berubah) {
    $_SESSION['pesan'] = 'Data obat berhasil diperbarui.';
    $_SESSION['tipe_pesan'] = 'success';
} else {
    $_SESSION['pesan'] = 'Tidak ada perubahan pada data.';
    $_SESSION['tipe_pesan'] = 'warning';
}
header("Location: data.php");
exit;
