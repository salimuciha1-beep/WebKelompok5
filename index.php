<?php
session_start();
require_once 'cek_login.php';

$pesan = $_SESSION['pesan'] ?? '';
$tipe_pesan = $_SESSION['tipe_pesan'] ?? '';
$old = $_SESSION['old'] ?? [];
unset($_SESSION['pesan'], $_SESSION['tipe_pesan'], $_SESSION['old']);

$allowed_alerts = ['success', 'danger', 'warning', 'info'];
$alert_class = in_array($tipe_pesan, $allowed_alerts, true) ? $tipe_pesan : 'info';

function lama($old, $kunci) {
    return htmlspecialchars($old[$kunci] ?? '');
}
$kategori_list = ['Obat bebas', 'Vitamin', 'Perawatan luka', 'Alat kesehatan'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Obat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">Tambah Obat</h4>
            </div>
            <div class="card-body">
                <?php if (!empty($pesan)): ?>
                    <div class="alert alert-<?= htmlspecialchars($alert_class) ?>" role="alert">
                        <?= htmlspecialchars($pesan) ?>
                    </div>
                <?php endif; ?>

                <form id="formObat" action="proses_simpan.php" method="POST" novalidate>
                    <div class="mb-3">
                        <label for="kode_obat" class="form-label">Kode obat</label>
                        <input type="text" class="form-control" id="kode_obat" name="kode_obat"
                               maxlength="20" placeholder="OB-001" value="<?= lama($old, 'kode_obat') ?>" required>
                        <div class="invalid-feedback">Kode obat wajib diisi (maksimal 20 karakter).</div>
                    </div>

                    <div class="mb-3">
                        <label for="nama_obat" class="form-label">Nama obat</label>
                        <input type="text" class="form-control" id="nama_obat" name="nama_obat"
                               maxlength="100" placeholder="Paracetamol 500 mg" value="<?= lama($old, 'nama_obat') ?>" required>
                        <div class="invalid-feedback">Nama obat wajib diisi (maksimal 100 karakter).</div>
                    </div>

                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <select class="form-select" id="kategori" name="kategori" required>
                            <option value="">Pilih kategori</option>
                            <?php foreach ($kategori_list as $k): ?>
                                <option value="<?= htmlspecialchars($k) ?>" <?= (($old['kategori'] ?? '') === $k) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($k) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">Silakan pilih kategori obat.</div>
                    </div>

                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga (Rp)</label>
                        <input type="number" class="form-control" id="harga" name="harga"
                               min="1" step="any" placeholder="5000" value="<?= lama($old, 'harga') ?>" required>
                        <div class="invalid-feedback">Harga wajib diisi dan minimal Rp 1.</div>
                    </div>

                    <div class="mb-3">
                        <label for="stok" class="form-label">Stok</label>
                        <input type="number" class="form-control" id="stok" name="stok"
                               min="0" step="1" placeholder="50" value="<?= lama($old, 'stok') ?>" required>
                        <div class="invalid-feedback">Stok wajib diisi dan tidak boleh kurang dari 0.</div>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="data.php" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>

    <script>
    (function () {
        var form = document.getElementById('formObat');
        if (!form) return;

        var fields = Array.from(form.querySelectorAll('input, select, textarea'));

        function cekField(field) {
            var val = field.value.trim();
            var salah = false;

            if (field.hasAttribute('required') && val === '') {
                salah = true;
            } else if (field.type === 'number' && val !== '') {
                var num = Number(val);
                var minAttr = field.getAttribute('min');
                if (Number.isNaN(num) || (minAttr !== null && num < Number(minAttr))) {
                    salah = true;
                }
            }

            field.classList.toggle('is-invalid', salah);
            return !salah;
        }

        form.addEventListener('submit', function (e) {
            var semuaValid = true;
            var pertamaSalah = null;

            fields.forEach(function (field) {
                var ok = cekField(field);
                if (!ok) {
                    semuaValid = false;
                    if (!pertamaSalah) pertamaSalah = field;
                }
            });

            if (!semuaValid) {
                e.preventDefault();
                if (pertamaSalah) pertamaSalah.focus();
            }
        });

        fields.forEach(function (field) {
            var eventName = field.tagName === 'SELECT' ? 'change' : 'input';
            field.addEventListener(eventName, function () {
                if (field.classList.contains('is-invalid')) {
                    cekField(field);
                }
            });
        });
    })();
    </script>
</body>
</html>