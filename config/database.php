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
