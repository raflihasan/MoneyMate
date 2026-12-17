// Konfirmasi sebelum menghapus data di halaman riwayat.
// Penghapusan tetap diproses di server melalui metode POST (hapus.php).
document.addEventListener('DOMContentLoaded', function () {
    var formHapus = document.querySelectorAll('form.form-hapus');

    formHapus.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            var nama = form.getAttribute('data-nama') || 'pengeluaran ini';
            var pesan = 'Yakin ingin menghapus pengeluaran "' + nama + '"?\nData yang dihapus tidak dapat dikembalikan.';
            if (!window.confirm(pesan)) {
                event.preventDefault();
            }
        });
    });
});
