-- Struktur tabel MoneyMate (SQLite)
-- File ini hanya referensi. Tabel juga dibuat otomatis oleh config/database.php.

CREATE TABLE IF NOT EXISTS table_pengeluaran (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nama_pengeluaran TEXT NOT NULL,
    kategori TEXT NOT NULL,
    jumlah NUMERIC NOT NULL,
    tanggal_pengeluaran TEXT NOT NULL,
    catatan TEXT NULL,
    created_at TEXT NOT NULL
);
