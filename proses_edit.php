<?php
session_start();
require_once 'cek_login.php';
require_once 'koneksi.php';

$id = $_GET['id'] ?? '';
if (!ctype_digit((string)$id)) {
    $_SESSION['pesan'] = 'ID obat tidak valid.';
    $_SESSION['tipe_pesan'] = 'danger';
    header("Location: data.php");
    exit;
}
$id = (int)$id;

// Ambil data lama
$stmt = mysqli_prepare($koneksi, "SELECT * FROM obat WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$obat = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$obat) {
    $_SESSION['pesan'] = 'Data obat tidak ditemukan.';
    $_SESSION['tipe_pesan'] = 'danger';
    header("Location: data.php");
    exit;
}

// Jika update gagal, pakai isian terakhir pengguna
$pesan = $_SESSION['pesan'] ?? '';
$tipe_pesan = $_SESSION['tipe_pesan'] ?? '';
if (isset($_SESSION['old'])) {
    $obat = array_merge($obat, $_SESSION['old']);
}
unset($_SESSION['pesan'], $_SESSION['tipe_pesan'], $_SESSION['old']);

$kategori_list = ['Obat bebas', 'Vitamin', 'Perawatan luka', 'Alat kesehatan'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Data Obat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow">
            <div class="card-header bg-warning">
                <h4>Ubah Data Obat</h4>
            </div>
            <div class="card-body">
                <?php if (!empty($pesan)): ?>
                    <div class="alert alert-<?= htmlspecialchars($tipe_pesan) ?>" role="alert">
                        <?= htmlspecialchars($pesan) ?>
                    </div>
                <?php endif; ?>

                <form id="formObat" action="proses_update.php" method="POST" novalidate>
                    <input type="hidden" name="id" value="<?= (int)$id ?>">
                    <div class="mb-3">
                        <label for="kode_obat" class="form-label">Kode obat</label>
                        <input type="text" class="form-control" id="kode_obat" name="kode_obat"
                               maxlength="20" value="<?= htmlspecialchars($obat['kode_obat']) ?>">
                    </div>
                    <div class="mb-3">
                        <label for="nama_obat" class="form-label">Nama obat</label>
                        <input type="text" class="form-control" id="nama_obat" name="nama_obat"
                               maxlength="100" value="<?= htmlspecialchars($obat['nama_obat']) ?>">
                    </div>
                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <select class="form-select" id="kategori" name="kategori">
                            <option value="">Pilih kategori</option>
                            <?php foreach ($kategori_list as $k): ?>
                                <option value="<?= $k ?>" <?= ($obat['kategori'] === $k) ? 'selected' : '' ?>><?= $k ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga (Rp)</label>
                        <input type="number" class="form-control" id="harga" name="harga" min="0"
                               value="<?= htmlspecialchars($obat['harga']) ?>">
                    </div>
                    <div class="mb-3">
                        <label for="stok" class="form-label">Stok</label>
                        <input type="number" class="form-control" id="stok" name="stok" min="0"
                               value="<?= htmlspecialchars($obat['stok']) ?>">
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan perubahan</button>
                    <a href="data.php" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
    <script src="js/validasi.js"></script>
</body>
</html>
