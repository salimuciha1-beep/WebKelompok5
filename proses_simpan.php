<?php
session_start();
require_once 'cek_login.php';
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: data.php");
    exit;
}

$kode     = trim($_POST['kode_obat'] ?? '');
$nama     = trim($_POST['nama_obat'] ?? '');
$kategori = trim($_POST['kategori'] ?? '');
$harga    = trim($_POST['harga'] ?? '');
$stok     = trim($_POST['stok'] ?? '');
$kategori_valid = ['Obat bebas', 'Vitamin', 'Perawatan luka', 'Alat kesehatan'];

// Fungsi bantu: simpan pesan + isian lama, lalu kembali ke form
function kembali_ke_form($pesan) {
    $_SESSION['pesan'] = $pesan;
    $_SESSION['tipe_pesan'] = 'danger';
    $_SESSION['old'] = $_POST;
    header("Location: index.php");
    exit;
}

// Validasi sisi server
if ($kode === '' || $nama === '' || $kategori === '' || $harga === '' || $stok === '') {
    kembali_ke_form('Semua isian wajib diisi.');
}
if (!preg_match('/^[A-Za-z0-9-]{3,20}$/', $kode)) {
    kembali_ke_form('Kode obat 3-20 karakter: huruf, angka, atau tanda hubung.');
}
if (!in_array($kategori, $kategori_valid, true)) {
    kembali_ke_form('Kategori tidak valid.');
}
if (!ctype_digit($harga) || !ctype_digit($stok)) {
    kembali_ke_form('Harga dan stok harus berupa angka bulat, tidak boleh negatif.');
}
$harga = (int)$harga;
$stok  = (int)$stok;

// Cek kode obat ganda
$stmt = mysqli_prepare($koneksi, "SELECT id FROM obat WHERE kode_obat = ?");
mysqli_stmt_bind_param($stmt, "s", $kode);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$ada = mysqli_num_rows($hasil) > 0;
mysqli_stmt_close($stmt);
if ($ada) {
    kembali_ke_form('Kode obat sudah terdaftar. Gunakan kode lain.');
}

// Simpan data
$stmt = mysqli_prepare(
    $koneksi,
    "INSERT INTO obat (kode_obat, nama_obat, kategori, harga, stok) VALUES (?, ?, ?, ?, ?)"
);
mysqli_stmt_bind_param($stmt, "sssii", $kode, $nama, $kategori, $harga, $stok);
mysqli_stmt_execute($stmt);
$berhasil = mysqli_stmt_affected_rows($stmt) > 0;
mysqli_stmt_close($stmt);

if ($berhasil) {
    $_SESSION['pesan'] = 'Data obat berhasil ditambahkan.';
    $_SESSION['tipe_pesan'] = 'success';
    header("Location: data.php");
} else {
    kembali_ke_form('Data gagal disimpan. Coba lagi.');
}
exit;
