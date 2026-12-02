<?php
session_start();


if (!empty($_SESSION['users'])) {
    header("Location: data.php");
    exit;
}

$pesan = $_SESSION['pesan'] ?? '';
$tipe_pesan = $_SESSION['tipe_pesan'] ?? '';
$old = $_SESSION['old'] ?? [];
unset($_SESSION['pesan'], $_SESSION['tipe_pesan'], $_SESSION['old']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 420px;">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h4>Masuk Apotek</h4>
            </div>
            <div class="card-body">
                <?php if (!empty($pesan)): ?>
                    <div class="alert alert-<?= htmlspecialchars($tipe_pesan) ?>" role="alert">
                        <?= htmlspecialchars($pesan) ?>
                    </div>
                <?php endif; ?>

                <form action="proses_login.php" method="POST">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username"
                               value="<?= htmlspecialchars($old['username'] ?? '') ?>" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="password" name="password" required>
                            <button type="button" class="btn btn-outline-secondary" id="toggle">Tampilkan</button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Masuk</button>
                </form>
                <p class="text-center mt-3 mb-0">Belum punya akun? <a href="register.php">Daftar</a></p>
            </div>
        </div>
    </div>

    <script>
    document.getElementById('toggle').addEventListener('click', function () {
        var p = document.getElementById('password');
        var tersembunyi = p.type === 'password';
        p.type = tersembunyi ? 'text' : 'password';
        this.textContent = tersembunyi ? 'Sembunyikan' : 'Tampilkan';
    });
    </script>
</body>
</html>