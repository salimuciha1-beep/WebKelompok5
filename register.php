<?php
session_start();

$pesan = $_SESSION['pesan'] ?? '';
$tipe_pesan = $_SESSION['tipe_pesan'] ?? 'info';
$old = $_SESSION['old'] ?? [];
unset($_SESSION['pesan'], $_SESSION['tipe_pesan'], $_SESSION['old']);

$allowed_alerts = ['success', 'danger', 'warning', 'info'];
$alert_class = in_array($tipe_pesan, $allowed_alerts, true) ? $tipe_pesan : 'info';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 420px;">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">Daftar Akun</h4>
            </div>
            <div class="card-body">
                <?php if (!empty($pesan)): ?>
                    <div class="alert alert-<?= htmlspecialchars($alert_class) ?>" role="alert">
                        <?= htmlspecialchars($pesan) ?>
                    </div>
                <?php endif; ?>

                <form id="formRegister" action="proses_register.php" method="POST">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama lengkap</label>
                        <input type="text" class="form-control" id="nama" name="nama" maxlength="100"
                               value="<?= htmlspecialchars($old['nama'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username"
                               minlength="3" maxlength="50" pattern="[A-Za-z0-9_]+"
                               title="3-50 karakter: huruf, angka, atau garis bawah."
                               value="<?= htmlspecialchars($old['username'] ?? '') ?>" required>
                        <div class="form-text">3-50 karakter: huruf, angka, atau garis bawah.</div>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password (minimal 6 karakter)</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="password" name="password" minlength="6" required>
                            <button type="button" class="btn btn-outline-secondary" id="toggle">Tampilkan</button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="konfirmasi" class="form-label">Ulangi password</label>
                        <input type="password" class="form-control" id="konfirmasi" name="konfirmasi" minlength="6" required>
                        <div id="info" class="form-text"></div>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Daftar</button>
                </form>
                <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="login.php">Masuk</a></p>
            </div>
        </div>
    </div>

    <script>
    var pw   = document.getElementById('password');
    var kf   = document.getElementById('konfirmasi');
    var info = document.getElementById('info');

    document.getElementById('toggle').addEventListener('click', function () {
        var tersembunyi = pw.type === 'password';
        pw.type = tersembunyi ? 'text' : 'password';
        kf.type = pw.type;
        this.textContent = tersembunyi ? 'Sembunyikan' : 'Tampilkan';
    });

    function cek() {
        if (kf.value === '') {
            info.textContent = '';
            info.className = 'form-text';
            return;
        }
        if (pw.value === kf.value) {
            info.textContent = 'Password cocok.';
            info.className = 'form-text text-success';
        } else {
            info.textContent = 'Password belum sama.';
            info.className = 'form-text text-danger';
        }
    }

    pw.addEventListener('input', cek);
    kf.addEventListener('input', cek);

    document.getElementById('formRegister').addEventListener('submit', function (e) {
        if (pw.value !== kf.value) {
            e.preventDefault();
            cek();
            kf.focus();
        }
    });
    </script>
</body>
</html>