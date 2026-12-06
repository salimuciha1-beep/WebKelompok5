<?php
session_start();
require_once 'cek_login.php';
require_once 'koneksi.php';

$pesan = $_SESSION['pesan'] ?? '';
$tipe_pesan = $_SESSION['tipe_pesan'] ?? '';

unset($_SESSION['pesan']);
unset($_SESSION['tipe_pesan']);

$allowed_alerts = ['success', 'danger', 'warning', 'info'];
$alert_class = in_array($tipe_pesan, $allowed_alerts, true) ? $tipe_pesan : 'info';

$nama_user = $_SESSION['user']['nama'] ?? $_SESSION['users']['nama'] ?? 'Pengguna';

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM obat ORDER BY id DESC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Obat Apotek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5">
        <div class="card shadow">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Data Apotek</h4>
                <div>
                    <span class="me-2">Halo, <?= htmlspecialchars($nama_user) ?></span>
                    <form action="logout.php" method="POST" class="d-inline">
                        <button type="submit" class="btn btn-light btn-sm">Keluar</button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <?php if (!empty($pesan)): ?>
                    <div class="alert alert-<?= htmlspecialchars($alert_class) ?> alert-dismissible fade show" role="alert">
                        <?= htmlspecialchars($pesan) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <a href="index.php" class="btn btn-primary mb-3">+ Tambah Obat</a>

                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <input type="text" id="cari" class="form-control" placeholder="Cari kode atau nama obat...">
                    </div>
                    <div class="col-md-4">
                        <select id="filterKategori" class="form-select">
                            <option value="">Semua kategori</option>
                            <option>Obat bebas</option>
                            <option>Vitamin</option>
                            <option>Perawatan luka</option>
                            <option>Alat kesehatan</option>
                        </select>
                    </div>
                </div>

                <div class="card mb-3 border-success-subtle">
                    <div class="card-body py-2">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <small class="fw-semibold text-success">Ringkasan Stok per Kategori</small>
                            <small class="text-muted">Otomatis mengikuti data tabel</small>
                        </div>
                        <div style="height: 200px;">
                            <canvas id="grafikStok"></canvas>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-success">
                            <tr>
                                <th style="width: 60px;">No</th>
                                <th class="kolom-sort" data-sort="kode" style="cursor:pointer" title="Klik untuk mengurutkan">Kode &#8597;</th>
                                <th class="kolom-sort" data-sort="nama" style="cursor:pointer" title="Klik untuk mengurutkan">Nama &#8597;</th>
                                <th class="kolom-sort" data-sort="kategori" style="cursor:pointer" title="Klik untuk mengurutkan">Kategori &#8597;</th>
                                <th class="kolom-sort" data-sort="harga" style="cursor:pointer" title="Klik untuk mengurutkan">Harga &#8597;</th>
                                <th class="kolom-sort" data-sort="stok" style="cursor:pointer" title="Klik untuk mengurutkan">Stok &#8597;</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            if ($query && mysqli_num_rows($query) > 0):
                                while ($obat = mysqli_fetch_assoc($query)):
                            ?>
                                <tr data-obat
                                    data-teks="<?= htmlspecialchars(strtolower($obat['kode_obat'] . ' ' . $obat['nama_obat'])) ?>"
                                    data-kode="<?= htmlspecialchars(strtolower($obat['kode_obat'])) ?>"
                                    data-nama="<?= htmlspecialchars(strtolower($obat['nama_obat'])) ?>"
                                    data-kategori="<?= htmlspecialchars(strtolower($obat['kategori'])) ?>"
                                    data-harga="<?= (float)$obat['harga'] ?>"
                                    data-stok="<?= (int)$obat['stok'] ?>">

                                    <td><?= $no++ ?></td>                                                  <!-- 1. No -->
                                    <td><?= htmlspecialchars($obat['kode_obat']) ?></td>                   <!-- 2. Kode -->
                                    <td><?= htmlspecialchars($obat['nama_obat']) ?></td>                   <!-- 3. Nama -->
                                    <td><?= htmlspecialchars($obat['kategori']) ?></td>                    <!-- 4. Kategori -->
                                    <td>Rp <?= number_format((float)$obat['harga'], 0, ',', '.') ?></td>   <!-- 5. Harga -->

                                    <td>                                                                   <!-- 6. Stok -->
                                        <?= (int)$obat['stok'] ?>
                                        <?php if ((int)$obat['stok'] <= 0): ?>
                                            <span class="badge text-bg-danger">Habis</span>
                                        <?php elseif ((int)$obat['stok'] <= 10): ?>
                                            <span class="badge text-bg-warning">Menipis</span>
                                        <?php endif; ?>
                                        <form action="proses_stok.php" method="POST" class="d-flex gap-1 mt-1">
                                            <input type="hidden" name="id" value="<?= (int)$obat['id'] ?>">
                                            <input type="number" name="jumlah" value="1" min="1"
                                                   class="form-control form-control-sm" style="width:70px" aria-label="Jumlah">
                                            <button type="submit" name="aksi" value="keluar" class="btn btn-outline-danger btn-sm">Keluar</button>
                                        </form>
                                    </td>

                                    <td>                                                                   <!-- 7. Aksi -->
                                        <a href="proses_edit.php?id=<?= (int)$obat['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <button type="button"
                                                class="btn btn-danger btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalHapus"
                                                data-id="<?= (int)$obat['id'] ?>"
                                                data-nama="<?= htmlspecialchars($obat['nama_obat'], ENT_QUOTES) ?>">
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            <?php
                                endwhile;
                            else:
                            ?>
                                <tr>
                                    <td colspan="7" class="text-center">Belum ada data obat.</td>
                                </tr>
                            <?php endif; ?>
                            <tr id="kosong" style="display:none">
                                <td colspan="7" class="text-center">Obat tidak ditemukan.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="labelModalHapus" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="labelModalHapus">Konfirmasi Hapus Obat</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    Yakin ingin menghapus data obat <strong id="namaObatHapus">ini</strong>? Tindakan ini tidak dapat dibatalkan.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form action="proses_hapus.php" method="POST" class="d-inline">
                        <input type="hidden" name="id" id="idObatHapus" value="">
                        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
    (function () {
        var modalHapus = document.getElementById('modalHapus');
        if (modalHapus) {
            modalHapus.addEventListener('show.bs.modal', function (event) {
                var tombol = event.relatedTarget;
                document.getElementById('idObatHapus').value = tombol.getAttribute('data-id');
                document.getElementById('namaObatHapus').textContent = tombol.getAttribute('data-nama');
            });
        }

        var cari = document.getElementById('cari');
        var kat  = document.getElementById('filterKategori');
        var tbody = document.querySelector('table tbody');
        var chartInstance = null;
        var sortKey = null;
        var sortAsc = true;

        function ambilBarisObat() {
            return Array.from(document.querySelectorAll('tr[data-obat]'));
        }

        function perbaruiGrafik(barisTampil) {
            var canvas = document.getElementById('grafikStok');
            if (!canvas || typeof Chart === 'undefined') return;

            var rekap = {};
            barisTampil.forEach(function (tr) {
                var namaKat = tr.getAttribute('data-kategori') || 'lainnya';
                var labelKat = namaKat.charAt(0).toUpperCase() + namaKat.slice(1);
                var stokVal = parseInt(tr.getAttribute('data-stok') || '0', 10);
                rekap[labelKat] = (rekap[labelKat] || 0) + stokVal;
            });

            var labels = Object.keys(rekap);
            var values = Object.values(rekap);

            if (chartInstance) {
                chartInstance.destroy();
            }

            chartInstance = new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: labels.length ? labels : ['Belum ada data'],
                    datasets: [{
                        label: 'Total Stok',
                        data: values.length ? values : [0],
                        backgroundColor: '#198754',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0 } }
                    }
                }
            });
        }

        function saringDanUrutkan() {
            var kata = cari.value.toLowerCase().trim();
            var k = kat.value.toLowerCase();
            var baris = ambilBarisObat();

            if (sortKey) {
                baris.sort(function (a, b) {
                    var valA = a.getAttribute('data-' + sortKey) || '';
                    var valB = b.getAttribute('data-' + sortKey) || '';

                    if (sortKey === 'harga' || sortKey === 'stok') {
                        return sortAsc ? (parseFloat(valA) - parseFloat(valB)) : (parseFloat(valB) - parseFloat(valA));
                    }
                    if (valA < valB) return sortAsc ? -1 : 1;
                    if (valA > valB) return sortAsc ? 1 : -1;
                    return 0;
                });

                var kosongRow = document.getElementById('kosong');
                baris.forEach(function (tr) {
                    tbody.insertBefore(tr, kosongRow);
                });
            }

            var tampil = 0;
            var barisTampil = [];
            var nomor = 1;

            baris.forEach(function (tr) {
                var cocok = tr.dataset.teks.indexOf(kata) > -1 &&
                            (k === '' || tr.dataset.kategori === k);
                tr.style.display = cocok ? '' : 'none';
                if (cocok) {
                    tampil++;
                    barisTampil.push(tr);
                    var selNo = tr.querySelector('td:first-child');
                    if (selNo) selNo.textContent = nomor++;
                }
            });

            document.getElementById('kosong').style.display =
                (baris.length > 0 && tampil === 0) ? '' : 'none';

            perbaruiGrafik(barisTampil);
        }

        document.querySelectorAll('th.kolom-sort').forEach(function (th) {
            th.addEventListener('click', function () {
                var key = this.getAttribute('data-sort');
                if (sortKey === key) {
                    sortAsc = !sortAsc;
                } else {
                    sortKey = key;
                    sortAsc = true;
                }
                saringDanUrutkan();
            });
        });

        cari.addEventListener('input', saringDanUrutkan);
        kat.addEventListener('change', saringDanUrutkan);
        saringDanUrutkan();
    })();
    </script>
</body>
</html>
