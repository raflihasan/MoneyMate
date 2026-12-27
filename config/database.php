<?php
/**
 * Konfigurasi database MoneyMate.
 *
 * File ini membuat koneksi PDO ke SQLite dan menyiapkan tabel
 * secara otomatis jika tabel belum tersedia.
 */

// Samakan zona waktu agar created_at sesuai waktu lokal.
date_default_timezone_set('Asia/Jakarta');

// Lokasi file database memakai path relatif terhadap folder proyek,
// sehingga proyek tetap berjalan walaupun folder dipindahkan.
define('DB_DIR', __DIR__ . '/../database');
define('DB_PATH', DB_DIR . '/moneymate.sqlite');

// Pastikan folder database tersedia dan dapat ditulisi PHP.
if (!is_dir(DB_DIR)) {
    mkdir(DB_DIR, 0775, true);
}

/**
 * Mengembalikan objek PDO. Koneksi dibuat sekali (singleton).
 *
 * @return PDO
 */
function getDatabase(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    try {
        $pdo = new PDO('sqlite:' . DB_PATH);
    } catch (PDOException $e) {
        // Pesan teknis tidak ditampilkan ke pengguna.
        http_response_code(500);
        exit('Koneksi database gagal. Pastikan ekstensi pdo_sqlite aktif dan folder database/ dapat ditulisi.');
    }

    // Lempar error sebagai exception agar mudah ditangani.
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    // Matikan emulasi prepared statement agar binding lebih aman.
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

    // Aktifkan foreign key dan sinkronisasi penulisan yang aman.
    $pdo->exec('PRAGMA foreign_keys = ON');
    $pdo->exec('PRAGMA synchronous = FULL');

    // Buat tabel otomatis jika belum ada.
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS table_pengeluaran (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nama_pengeluaran TEXT NOT NULL,
            kategori TEXT NOT NULL,
            jumlah NUMERIC NOT NULL,
            tanggal_pengeluaran TEXT NOT NULL,
            catatan TEXT NULL,
            created_at TEXT NOT NULL
        )'
    );

    return $pdo;
}

// Batas minimum jumlah pengeluaran yang berlaku untuk Tambah dan Edit.
const JUMLAH_MINIMAL = 1000;

/**
 * Format angka menjadi Rupiah, misalnya 25000 -> Rp25.000.
 * Dua angka desimal ditampilkan hanya jika ada pecahan.
 */
function formatRupiah(float $angka): string
{
    $desimal = (floor($angka) == $angka) ? 0 : 2;
    return 'Rp' . number_format($angka, $desimal, ',', '.');
}

/**
 * Format tanggal YYYY-MM-DD menjadi DD-MM-YYYY.
 */
function formatTanggal(string $tanggal): string
{
    $waktu = strtotime($tanggal);
    return $waktu ? date('d-m-Y', $waktu) : $tanggal;
}

/**
 * Format bulan YYYY-MM menjadi nama bulan Indonesia, misalnya 2026-12 -> Desember 2026.
 */
function formatBulan(string $bulan): string
{
    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    $bagian = explode('-', $bulan);
    if (count($bagian) !== 2 || !isset($namaBulan[(int) $bagian[1]])) {
        return $bulan;
    }

    return $namaBulan[(int) $bagian[1]] . ' ' . $bagian[0];
}

/**
 * Daftar kategori yang diperbolehkan.
 *
 * @return array<string, string>
 */
function kategoriPengeluaran(): array
{
    return [
        'Makanan dan Minuman' => 'Makanan dan Minuman',
        'Transportasi'        => 'Transportasi',
        'Pendidikan'          => 'Pendidikan',
        'Kebutuhan Pribadi'   => 'Kebutuhan Pribadi',
        'Hiburan'             => 'Hiburan',
        'Lainnya'             => 'Lainnya',
    ];
}

/**
 * Mengambil satu isian form sebagai teks yang sudah dipangkas (trim).
 *
 * Isian yang bukan nilai skalar (misalnya array dari nama_pengeluaran[]=x)
 * dianggap kosong. Tanpa ini, PHP mengubah array menjadi teks "Array"
 * dan data tersebut lolos validasi.
 */
function teksIsian(array $input, string $kunci): string
{
    $nilai = $input[$kunci] ?? '';
    return is_scalar($nilai) ? trim((string) $nilai) : '';
}

/**
 * Validasi input pengeluaran. Dipakai bersama oleh simpan.php (Tambah)
 * dan update.php (Edit) agar aturan validasinya sama persis.
 *
 * @param array<string, mixed> $input Data mentah dari $_POST
 * @return array{data: array<string, string>, errors: array<int, string>}
 */
function validasiPengeluaran(array $input): array
{
    $kategoriList = kategoriPengeluaran();

    $data = [
        'nama_pengeluaran'    => teksIsian($input, 'nama_pengeluaran'),
        'kategori'            => teksIsian($input, 'kategori'),
        'jumlah'              => teksIsian($input, 'jumlah'),
        'tanggal_pengeluaran' => teksIsian($input, 'tanggal_pengeluaran'),
        'catatan'             => teksIsian($input, 'catatan'),
    ];

    $errors = [];

    // 1. Nama pengeluaran wajib diisi.
    if ($data['nama_pengeluaran'] === '') {
        $errors[] = 'Nama pengeluaran wajib diisi.';
    } elseif (mb_strlen($data['nama_pengeluaran']) > 150) {
        $errors[] = 'Nama pengeluaran maksimal 150 karakter.';
    }

    // 2. Kategori harus salah satu pilihan yang tersedia.
    if ($data['kategori'] === '') {
        $errors[] = 'Kategori pengeluaran wajib dipilih.';
    } elseif (!array_key_exists($data['kategori'], $kategoriList)) {
        $errors[] = 'Kategori pengeluaran tidak valid.';
    }

    // 3. Jumlah harus angka dan minimal Rp1.000.
    if ($data['jumlah'] === '') {
        $errors[] = 'Jumlah pengeluaran wajib diisi.';
    } elseif (!is_numeric($data['jumlah']) || !is_finite((float) $data['jumlah'])) {
        $errors[] = 'Jumlah pengeluaran harus berupa angka.';
    } elseif ((float) $data['jumlah'] < JUMLAH_MINIMAL) {
        $errors[] = 'Jumlah pengeluaran minimal Rp1.000.';
    }

    // 4. Tanggal harus ada dan valid dengan format YYYY-MM-DD.
    if ($data['tanggal_pengeluaran'] === '') {
        $errors[] = 'Tanggal pengeluaran wajib diisi.';
    } else {
        $date = DateTime::createFromFormat('Y-m-d', $data['tanggal_pengeluaran']);
        $validDate = $date && $date->format('Y-m-d') === $data['tanggal_pengeluaran'];
        if (!$validDate) {
            $errors[] = 'Tanggal pengeluaran tidak valid. Gunakan format YYYY-MM-DD.';
        }
    }

    // 5. Catatan opsional, batasi panjang agar aman.
    if (mb_strlen($data['catatan']) > 500) {
        $errors[] = 'Catatan tambahan maksimal 500 karakter.';
    }

    return ['data' => $data, 'errors' => $errors];
}