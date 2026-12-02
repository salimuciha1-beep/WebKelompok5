<?php
session_start();
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

function kembali_ke_login($pesan, $username) {
    $_SESSION['pesan'] = $pesan;
    $_SESSION['tipe_pesan'] = 'danger';
    $_SESSION['old'] = ['username' => $username];
    header("Location: login.php");
    exit;
}

if ($username === '' || $password === '') {
    kembali_ke_login('Username dan password wajib diisi.', $username);
}

// Ambil user berdasarkan username (prepared statement)
$stmt = mysqli_prepare($koneksi, "SELECT id, nama, password FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if ($user && password_verify($password, $user['password'])) {
    session_regenerate_id(true);
    $_SESSION['users'] = ['id' => $user['id'], 'nama' => $user['nama']];
    $_SESSION['pesan'] = 'Selamat datang, ' . $user['nama'] . '.';
    $_SESSION['tipe_pesan'] = 'success';
    header("Location: data.php");
    exit;
}

kembali_ke_login('Username atau password salah.', $username);