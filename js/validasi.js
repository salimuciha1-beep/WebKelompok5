// Validasi sisi klien (client-side). Validasi sebenarnya tetap dilakukan di PHP.
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('formObat');
    if (!form) return;

    form.addEventListener('submit', function (e) {
        var kode = form.kode_obat.value.trim();
        var nama = form.nama_obat.value.trim();
        var kategori = form.kategori.value;
        var harga = form.harga.value.trim();
        var stok = form.stok.value.trim();
        var error = '';

        if (kode === '' || nama === '' || kategori === '' || harga === '' || stok === '') {
            error = 'Semua isian wajib diisi.';
        } else if (!/^[A-Za-z0-9-]{3,20}$/.test(kode)) {
            error = 'Kode obat 3-20 karakter: huruf, angka, atau tanda hubung.';
        } else if (!/^\d+$/.test(harga)) {
            error = 'Harga harus berupa angka bulat, tidak boleh negatif.';
        } else if (!/^\d+$/.test(stok)) {
            error = 'Stok harus berupa angka bulat, tidak boleh negatif.';
        }

        if (error !== '') {
            e.preventDefault();
            alert(error);
        }
    });
});
