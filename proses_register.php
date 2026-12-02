<?php
session_start();
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: register.php");
    exit;
}

$nama       = trim($_POST['nama'] ?? '');
$username   = trim($_POST['username'] ?? '');
$password   = $_POST['password'] ?? '';
$konfirmasi = $_POST['konfirmasi'] ?? '';

function kembali_ke_register($pesan) {
    global $nama, $username;
    $_SESSION['pesan'] = $pesan;
    $_SESSION['tipe_pesan'] = 'danger';
    $_SESSION['old'] = [
        'nama' => $nama,
        'username' => $username
    ];
    header("Location: register.php");
    exit;
}

// Validasi sisi server
if ($nama === '' || $username === '' || $password === '' || $konfirmasi === '') {
    kembali_ke_register('Semua isian wajib diisi.');
}
if (mb_strlen($nama, 'UTF-8') > 100) {
    kembali_ke_register('Nama lengkap maksimal 100 karakter.');
}
if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) {
    kembali_ke_register('Username 3-50 karakter: huruf, angka, atau garis bawah.');
}
if (strlen($password) < 6) {
    kembali_ke_register('Password minimal 6 karakter.');
}
if ($password !== $konfirmasi) {
    kembali_ke_register('Konfirmasi password tidak sama.');
}

// Cek username ganda
$stmt = mysqli_prepare($koneksi, "SELECT id FROM users WHERE username = ?");
if (!$stmt) {
    kembali_ke_register('Terjadi kesalahan sistem saat memeriksa username.');
}
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$ada = ($hasil && mysqli_num_rows($hasil) > 0);
mysqli_stmt_close($stmt);

if ($ada) {
    kembali_ke_register('Username sudah dipakai. Gunakan username lain.');
}

// Simpan dengan password yang di-hash
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = mysqli_prepare($koneksi, "INSERT INTO users (nama, username, password) VALUES (?, ?, ?)");
if (!$stmt) {
    kembali_ke_register('Terjadi kesalahan sistem saat menyimpan akun.');
}
mysqli_stmt_bind_param($stmt, "sss", $nama, $username, $hash);
mysqli_stmt_execute($stmt);

if (mysqli_errno($koneksi) === 1062) {
    mysqli_stmt_close($stmt);
    kembali_ke_register('Username sudah dipakai. Gunakan username lain.');
}

$berhasil = mysqli_stmt_affected_rows($stmt) > 0;
mysqli_stmt_close($stmt);

if ($berhasil) {
    $_SESSION['pesan'] = 'Akun berhasil dibuat. Silakan masuk.';
    $_SESSION['tipe_pesan'] = 'success';
    header("Location: login.php");
} else {
    kembali_ke_register('Akun gagal dibuat. Coba lagi.');
}
exit;