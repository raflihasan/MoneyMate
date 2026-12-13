// Bantu pengguna: nominal tidak boleh negatif di sisi tampilan.
// Validasi utama tetap dilakukan di server (simpan.php).
document.addEventListener('DOMContentLoaded', function () {
    var jumlah = document.getElementById('jumlah');
    if (jumlah) {
        jumlah.addEventListener('input', function () {
            if (jumlah.value !== '' && parseFloat(jumlah.value) < 0) {
                jumlah.value = Math.abs(parseFloat(jumlah.value));
            }
        });
    }
});
