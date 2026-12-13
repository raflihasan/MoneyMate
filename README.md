## Tampilan Aplikasi

![Halaman Utama MoneyMate](assets/images/moneymate-home.png.png)
![Halaman Utama MoneyMate](assets/images/creenshot 2026-12-13 191737.png)



# MoneyMate

**Aplikasi Pencatatan Pengeluaran Uang Mahasiswa Berbasis Web**

MoneyMate adalah aplikasi web sederhana untuk mencatat pengeluaran harian mahasiswa.
Untuk tahap TUGAS, aplikasi hanya memiliki **satu fitur utama: Tambah/Catat Pengeluaran**.

- PHP Native (tanpa framework)
- Database SQLite (tanpa server database)
- PDO untuk koneksi database
- Bootstrap 5 untuk tampilan

---

## 1. Struktur Folder

```
MoneyMate-PHP-SQLite/
├── assets/
│   ├── css/
│   │   └── style.css          # Tema biru-putih dan penyesuaian tampilan
│   └── js/
│       └── app.js             # Bantuan kecil di sisi browser
├── config/
│   └── database.php           # Koneksi PDO SQLite + pembuatan tabel otomatis
├── database/
│   ├── .gitkeep
│   └── moneymate.sqlite       # File database SQLite (data tersimpan di sini)
├── includes/
│   ├── header.php             # Bagian atas halaman (navbar, Bootstrap)
│   └── footer.php             # Bagian bawah halaman (footer, script)
├── index.php                  # Halaman utama + formulir pencatatan
├── simpan.php                 # Proses validasi dan simpan data (POST)
├── database.sql               # Struktur tabel (referensi)
├── README.md
└── .gitignore
```

### Fungsi Setiap File

| File | Fungsi |
|------|--------|
| `index.php` | Menampilkan formulir, pesan kesalahan, dan konfirmasi data yang baru disimpan. |
| `simpan.php` | Menerima data lewat POST, memvalidasi di server, lalu menyimpan ke SQLite dengan prepared statement. |
| `config/database.php` | Membuat koneksi PDO, membuat folder dan tabel otomatis, serta mendefinisikan daftar kategori. |
| `includes/header.php` | HTML pembuka, CDN Bootstrap 5, dan navbar MoneyMate. |
| `includes/footer.php` | Penutup halaman dan pemuatan JavaScript. |
| `assets/css/style.css` | Warna utama biru dan putih, tampilan responsif. |
| `assets/js/app.js` | Mencegah nominal negatif di kolom jumlah (validasi utama tetap di server). |
| `database/moneymate.sqlite` | Database SQLite berisi tabel dan data. |
| `database.sql` | Query SQL struktur tabel, untuk referensi/dokumentasi. |

---

## 2. Persyaratan

1. **PHP 8.0 atau lebih baru** (dites dengan PHP 8.6).
2. Ekstensi **PDO** dan **pdo_sqlite** aktif.
3. Browser modern (Chrome, Edge, Firefox).
4. Tidak perlu MySQL, XAMPP, Laragon, atau Docker.

---

## 3. Cara Memeriksa PHP melalui CMD Windows

Buka **Command Prompt** (CMD), lalu jalankan:

```cmd
php -v
```

Jika PHP sudah terpasang, akan muncul versi PHP. Jika muncul pesan
`'php' is not recognized`, PHP belum terpasang atau belum masuk PATH.

Cara memasang PHP di Windows:

1. Unduh PHP versi ZIP (Thread Safe) dari <https://windows.php.net/download/>.
2. Ekstrak ke folder, misalnya `C:\php`.
3. Tambahkan `C:\php` ke **Environment Variables > Path**.
4. Tutup dan buka kembali CMD, lalu jalankan `php -v` lagi.

---

## 4. Cara Memeriksa Ekstensi PDO SQLite

Jalankan di CMD:

```cmd
php -m
```

Cari baris `pdo_sqlite` dan `sqlite3` pada daftar. Jika belum ada, buka file `php.ini`:

1. Cari lokasi `php.ini` dengan perintah `php --ini`.
2. Buka `php.ini` di Notepad.
3. Hapus tanda titik koma di awal dua baris berikut:

```ini
extension=pdo_sqlite
extension=sqlite3
```

4. Simpan, lalu jalankan `php -m` lagi untuk memastikan ekstensinya muncul.

---

## 5. Cara Menjalankan Aplikasi

Buka CMD, masuk ke folder proyek:

```cmd
cd C:\path\ke\MoneyMate-PHP-SQLite
```

Jalankan PHP Built-in Development Server:

```cmd
php -S localhost:8000
```

Buka browser dan akses:

```
http://localhost:8000
```

Untuk menghentikan server, tekan `Ctrl + C` di CMD.

> Catatan: perintah `php -S localhost:8000` harus dijalankan **di dalam folder proyek**
> agar semua alamat file (assets, config, database) ditemukan.

---

## 6. Database SQLite

- Lokasi file: `database/moneymate.sqlite` (di dalam folder proyek).
- Path memakai lokasi relatif, jadi aman saat folder dipindahkan ke laptop lain.
- File database **dibuat otomatis** saat halaman pertama kali dibuka.
- Tabel `table_pengeluaran` juga **dibuat otomatis** jika belum ada.
- Data yang sudah tersimpan **tidak dihapus** saat aplikasi dijalankan ulang.

Struktur tabel:

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id` | INTEGER | Primary key, autoincrement |
| `nama_pengeluaran` | TEXT | Wajib diisi |
| `kategori` | TEXT | Salah satu kategori yang tersedia |
| `jumlah` | NUMERIC | Lebih besar dari 0 |
| `tanggal_pengeluaran` | TEXT | Format `YYYY-MM-DD` |
| `catatan` | TEXT | Boleh NULL |
| `created_at` | TEXT | Waktu data disimpan |

---

## 7. Aturan Validasi

Validasi dilakukan di sisi server (`simpan.php`), bukan hanya HTML/JavaScript:

- Nama pengeluaran tidak boleh kosong (maksimal 150 karakter).
- Kategori harus salah satu dari: Makanan dan Minuman, Transportasi, Pendidikan,
  Kebutuhan Pribadi, Hiburan, Lainnya.
- Jumlah harus berupa angka dan lebih besar dari nol.
- Tanggal harus valid dengan format `YYYY-MM-DD`.
- Catatan boleh kosong (maksimal 500 karakter).

Keamanan: PDO prepared statement, output dengan `htmlspecialchars`, dan data disimpan lewat metode POST.

---

## 8. Cara Menguji Fitur Pencatatan

1. Jalankan server, buka `http://localhost:8000`.
2. Isi formulir dengan data valid, misalnya:
   - Nama: `Makan siang`
   - Kategori: `Makanan dan Minuman`
   - Jumlah: `25000`
   - Tanggal: `2026-12-13`
   - Catatan: `Nasi goreng`
3. Klik **Simpan Pengeluaran**.
4. Halaman menampilkan notifikasi "Pengeluaran berhasil dicatat!" beserta ringkasan data.
5. Ulangi dengan data berbeda. Setiap data disimpan sebagai baris baru.
6. Uji validasi:
   - Kirim formulir kosong.
   - Isi jumlah `0` atau angka negatif.
   - Pilih kategori yang tidak ada (bisa lewat alat developer browser).
   - Isi tanggal tidak valid, misalnya `2026-02-30`.
7. Cek isi database:

```cmd
php -r "$p=new PDO('sqlite:database/moneymate.sqlite'); foreach($p->query('SELECT * FROM table_pengeluaran') as $r) echo $r['id'].' - '.$r['nama_pengeluaran'].' - '.$r['jumlah'].PHP_EOL;"
```

8. Hentikan server (`Ctrl + C`), jalankan lagi, lalu muat ulang halaman.
   Data lama harus tetap ada.

---

## 9. Memindahkan Proyek ke Laptop Lain

1. Pastikan server sudah dihentikan.
2. Kompres seluruh folder `MoneyMate-PHP-SQLite` menjadi ZIP.
3. Pastikan file `database/moneymate.sqlite` **ikut** di dalam ZIP.
4. Di laptop tujuan, pasang PHP dan aktifkan `pdo_sqlite`.
5. Ekstrak ZIP, buka CMD di folder proyek, lalu jalankan `php -S localhost:8000`.
6. Data demonstrasi tetap tersedia.

Proyek tidak memakai path khusus laptop pembuat dan tidak butuh server database eksternal.

---

## 10. Panduan Mengunggah ke GitHub

1. Buat akun di <https://github.com> lalu buat repository baru bernama `MoneyMate-PHP-SQLite`.
2. Buka CMD di folder proyek, lalu jalankan:

```cmd
git init
git add .
git commit -m "Tugas MoneyMate: fitur catat pengeluaran PHP + SQLite"
git branch -M main
git remote add origin https://github.com/USERNAME/MoneyMate-PHP-SQLite.git
git push -u origin main
```

3. Ganti `USERNAME` dengan nama akun GitHub Anda.
4. File `.gitignore` sudah disiapkan. File `moneymate.sqlite` **tidak diabaikan**
   agar data demonstrasi ikut terunggah.

---

## 11. Catatan Pengembangan Selanjutnya

Struktur kode sudah dipisah (config, includes, assets) agar mudah dikembangkan.
Namun fitur berikut **belum dibuat** sesuai ruang lingkup tugas:

- Riwayat pengeluaran dan tabel transaksi
- Edit dan hapus pengeluaran
- Login dan registrasi
- Pencarian, filter, dan dashboard statistik
