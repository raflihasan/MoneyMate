## Tampilan Aplikasi

![Halaman Utama MoneyMate](assets/images/moneymate-home.png.png)
![Halaman Utama MoneyMate](assets/images/home2.png)
![Halaman Utama MoneyMate](assets/images/test999.png)
![Halaman Utama MoneyMate](assets/images/test1000.png)
![Halaman Utama MoneyMate](assets/images/test1001.png)
![Halaman Utama MoneyMate](assets/images/riwayat.png)
![Halaman Utama MoneyMate](assets/images/ringkasan.png)

# MoneyMate

**Aplikasi Pencatatan Pengeluaran Uang Mahasiswa Berbasis Web**

MoneyMate adalah aplikasi web sederhana untuk mencatat pengeluaran harian mahasiswa.
Pada tahap UTS, aplikasi memiliki **lima fitur**:

1. **Tambah Pengeluaran** – mencatat pengeluaran baru.
2. **Riwayat Pengeluaran** – melihat daftar pengeluaran dari database.
3. **Edit Pengeluaran** – mengubah data transaksi yang dipilih.
4. **Hapus Pengeluaran** – menghapus satu data dengan konfirmasi.
5. **Ringkasan Pengeluaran** – melihat total, jumlah transaksi, ringkasan per kategori, dan per bulan.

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
│   │   └── style.css          # Tema biru-putih, tabel riwayat, kartu ringkasan
│   ├── images/                # Screenshot tampilan aplikasi
│   └── js/
│       └── app.js             # Konfirmasi sebelum menghapus data
├── config/
│   └── database.php           # Koneksi PDO SQLite, validasi bersama, fungsi format
├── database/
│   ├── .gitkeep
│   └── moneymate.sqlite       # File database SQLite (data tersimpan di sini)
├── includes/
│   ├── header.php             # Navbar: Tambah, Riwayat, Ringkasan
│   └── footer.php             # Bagian bawah halaman (footer, script)
├── index.php                  # Halaman Tambah Pengeluaran
├── simpan.php                 # Proses validasi dan simpan data (POST)
├── riwayat.php                # Halaman Riwayat Pengeluaran (tombol Edit & Hapus)
├── edit.php                   # Halaman Edit Pengeluaran (form terisi data lama)
├── update.php                 # Proses validasi dan ubah data (POST)
├── hapus.php                  # Proses hapus data (POST)
├── ringkasan.php              # Halaman Ringkasan Pengeluaran
├── database.sql               # Struktur tabel (referensi)
├── README.md
└── .gitignore
```

### Fungsi Setiap File

| File | Fungsi |
|------|--------|
| `index.php` | Menampilkan formulir tambah pengeluaran, pesan kesalahan, dan konfirmasi data yang baru disimpan. |
| `simpan.php` | Menerima data lewat POST, memvalidasi di server lewat `validasiPengeluaran()`, lalu menyimpan ke SQLite dengan prepared statement. |
| `riwayat.php` | Menampilkan daftar pengeluaran dari database, urut tanggal terbaru. Setiap baris punya tombol **Edit** dan **Hapus**. Berisi tampilan kosong dan tampilan kartu untuk HP. |
| `edit.php` | Menampilkan formulir edit yang sudah terisi data lama dari database. Jika ID tidak ditemukan, tampil pesan "Data pengeluaran tidak ditemukan." |
| `update.php` | Menerima POST berisi `id` dan data baru, memvalidasi di server, lalu memperbarui baris dengan `id` tersebut memakai prepared statement. Tidak membuat transaksi baru. |
| `hapus.php` | Menerima POST berisi `id`, lalu menghapus satu baris dengan prepared statement. |
| `ringkasan.php` | Menampilkan total seluruh pengeluaran, jumlah seluruh transaksi, total bulan ini, ringkasan per kategori, dan ringkasan per bulan. Semua dihitung langsung dari SQLite dengan PDO. |
| `config/database.php` | Membuat koneksi PDO, membuat folder dan tabel otomatis, daftar kategori, fungsi `validasiPengeluaran()`, `formatRupiah()`, `formatTanggal()`, `formatBulan()`, dan konstanta `JUMLAH_MINIMAL = 1000`. |
| `includes/header.php` | HTML pembuka, CDN Bootstrap 5, dan navbar MoneyMate (Tambah, Riwayat, Ringkasan; responsif dengan tombol menu di HP). |
| `includes/footer.php` | Penutup halaman dan pemuatan JavaScript. |
| `assets/css/style.css` | Warna utama biru dan putih, gaya navbar, tabel riwayat, kartu ringkasan, progress bar kategori. |
| `assets/js/app.js` | Menampilkan dialog konfirmasi sebelum data dihapus. |
| `database/moneymate.sqlite` | Database SQLite berisi tabel dan data. |
| `database.sql` | Query SQL struktur tabel, untuk referensi/dokumentasi. |

### File yang Ditambahkan atau Diubah pada Tahap UTS (Edit, Ringkasan, Minimal Rp1.000)

| File | Status | Perubahan |
|------|--------|-----------|
| `edit.php` | Baru | Halaman edit pengeluaran: form terisi data lama, pesan validasi, pesan jika ID tidak ditemukan. |
| `update.php` | Baru | Proses edit lewat POST: validasi server, cek ID ada, `UPDATE ... WHERE id = :id` dengan prepared statement, notifikasi berhasil. |
| `ringkasan.php` | Baru | Halaman ringkasan: kartu total, jumlah transaksi, total bulan ini, ringkasan per kategori, ringkasan per bulan, dan tampilan kosong. |
| `config/database.php` | Diubah | Menambah `JUMLAH_MINIMAL = 1000`, `validasiPengeluaran()` (dipakai Tambah dan Edit), `formatBulan()`; `formatRupiah()` sekarang menulis `Rp25.000` tanpa spasi. |
| `simpan.php` | Diubah | Memakai `validasiPengeluaran()` dari `config/database.php`. Aturan jumlah berubah menjadi minimal Rp1.000 (sebelumnya lebih besar dari 0). |
| `index.php` | Diubah | Atribut `min="1000"` pada input jumlah dan teks bantuan "Jumlah pengeluaran minimal Rp1.000." |
| `riwayat.php` | Diubah | Menambah tombol **Edit** (tabel dan kartu HP) yang menuju `edit.php?id=...`; menambah notifikasi berhasil/gagal setelah edit. |
| `includes/header.php` | Diubah | Menambah menu **Ringkasan Pengeluaran**. |
| `assets/css/style.css` | Diubah | Menambah gaya tombol `btn-outline-primary`, kartu ringkasan, dan progress bar kategori. |
| `README.md` | Diubah | Dokumentasi fitur, aturan validasi Rp1.000, pengujian BVA dan regresi terbaru, arahan screenshot. |

Fitur yang sudah berjalan sebelumnya (tambah, riwayat, hapus, struktur tabel) tidak diubah
selain bagian yang perlu diperbarui untuk aturan minimal Rp1.000 dan tombol Edit.
Dialog konfirmasi hapus di `assets/js/app.js` dan `hapus.php` tidak berubah.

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

Halaman lain dapat dibuka lewat menu navbar atau alamat berikut:

- `http://localhost:8000/index.php` – Tambah Pengeluaran
- `http://localhost:8000/riwayat.php` – Riwayat Pengeluaran
- `http://localhost:8000/ringkasan.php` – Ringkasan Pengeluaran

Untuk menghentikan server, tekan `Ctrl + C` di CMD.

> Catatan: perintah `php -S localhost:8000` harus dijalankan **di dalam folder proyek**
> agar semua alamat file (assets, config, database) ditemukan.

---

## 6. Cara Menggunakan Fitur

### Fitur 1 – Tambah Pengeluaran (`index.php`, `simpan.php`)

1. Buka `http://localhost:8000` (menu **Tambah Pengeluaran**).
2. Isi Nama Pengeluaran, Kategori, Jumlah (Rp), Tanggal, dan Catatan (opsional).
   Jumlah minimal Rp1.000.
3. Klik **Simpan Pengeluaran**.
4. Jika valid, muncul notifikasi "Pengeluaran berhasil dicatat!" dan ringkasan data.
5. Jika tidak valid, muncul pesan kesalahan dan isian sebelumnya tidak hilang.

### Fitur 2 – Riwayat Pengeluaran (`riwayat.php`)

1. Buka menu **Riwayat Pengeluaran** di navbar, atau `http://localhost:8000/riwayat.php`.
2. Daftar pengeluaran tampil dari database, diurutkan dari tanggal terbaru
   (jika tanggal sama, data yang paling baru disimpan tampil lebih dulu).
3. Di laptop/tablet tampil sebagai tabel. Di layar HP tampil sebagai kartu.
4. Setiap transaksi memiliki tombol **Edit** dan **Hapus**.
5. Jika belum ada data, muncul tampilan "Belum ada pengeluaran" dengan tombol
   untuk mencatat pengeluaran pertama.

### Fitur 3 – Edit Pengeluaran (`edit.php`, `update.php`)

1. Di halaman riwayat, klik tombol **Edit** pada transaksi yang dipilih.
2. Form edit terbuka dan sudah berisi data lama: nama, kategori, jumlah, tanggal, catatan.
   Alamat form: `edit.php?id=<id transaksi>`.
3. Ubah isian yang perlu, lalu klik **Simpan Perubahan**.
4. Data dikirim lewat POST ke `update.php`. Jika valid, data di SQLite diperbarui
   (bukan transaksi baru), lalu muncul notifikasi "Pengeluaran ... berhasil diperbarui."
5. Hanya transaksi dengan ID yang dipilih yang berubah.
6. Jika input tidak valid, muncul pesan kesalahan dan isian yang gagal tidak hilang.
7. Jika ID tidak ditemukan (misalnya `edit.php?id=99999`), tampil pesan
   "Data pengeluaran tidak ditemukan." dan tombol kembali ke riwayat.

### Fitur 4 – Hapus Pengeluaran (`hapus.php`)

1. Di halaman riwayat, klik tombol **Hapus** pada data yang dipilih.
2. Browser menampilkan konfirmasi. Klik **OK** untuk menghapus, **Cancel** untuk membatalkan.
3. Setelah dihapus, muncul notifikasi "Pengeluaran ... berhasil dihapus."
4. Hanya baris dengan id yang dipilih yang terhapus. Data lain tidak berubah.

### Fitur 5 – Ringkasan Pengeluaran (`ringkasan.php`)

1. Buka menu **Ringkasan Pengeluaran** di navbar, atau `http://localhost:8000/ringkasan.php`.
2. Tampil kartu ringkasan:
   - **Total Seluruh Pengeluaran** – jumlah semua nominal di database.
   - **Jumlah Seluruh Transaksi** – banyaknya baris di database.
   - **Total Pengeluaran bulan ini** – total untuk bulan berjalan (contoh: Desember 2026), dihitung dari tanggal pengeluaran.
3. Tampil **Ringkasan per Kategori**: nama kategori, jumlah transaksi, total rupiah,
   dan persentase dari total pengeluaran.
4. Tampil **Ringkasan per Bulan**: nama bulan, jumlah transaksi, dan total rupiah,
   urut dari bulan terbaru.
5. Semua angka dihitung langsung dari SQLite dengan PDO memakai `COUNT`, `SUM`, `GROUP BY`,
   tanpa angka contoh atau data statis. Angka otomatis berubah setelah tambah, edit, atau hapus.
6. Jika belum ada transaksi, tampil "Belum ada pengeluaran" dan tombol
   "Catat Pengeluaran Pertama".
7. Format uang Rupiah, misalnya `Rp1.000`, `Rp25.000`, `Rp105.000`.

---

## 7. Database SQLite

- Lokasi file: `database/moneymate.sqlite` (di dalam folder proyek).
- Path memakai lokasi relatif, jadi aman saat folder dipindahkan ke laptop lain.
- File database **dibuat otomatis** saat halaman pertama kali dibuka.
- Tabel `table_pengeluaran` juga **dibuat otomatis** jika belum ada.
- Data yang sudah tersimpan **tidak dihapus** saat aplikasi dijalankan ulang.
- Struktur tabel tidak berubah (tidak ada kolom atau tabel baru), jadi data lama tetap utuh.

Struktur tabel:

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id` | INTEGER | Primary key, autoincrement |
| `nama_pengeluaran` | TEXT | Wajib diisi |
| `kategori` | TEXT | Salah satu kategori yang tersedia |
| `jumlah` | NUMERIC | Minimal 1000 |
| `tanggal_pengeluaran` | TEXT | Format `YYYY-MM-DD` |
| `catatan` | TEXT | Boleh NULL |
| `created_at` | TEXT | Waktu data disimpan (tidak diubah saat edit) |

---

## 8. Aturan Validasi dan Keamanan

Validasi dilakukan di sisi server melalui fungsi bersama `validasiPengeluaran()`
di `config/database.php`. Fungsi ini dipakai oleh `simpan.php` (Tambah) dan
`update.php` (Edit), sehingga aturannya sama persis:

- Nama pengeluaran tidak boleh kosong (maksimal 150 karakter).
- Kategori harus salah satu dari: Makanan dan Minuman, Transportasi, Pendidikan,
  Kebutuhan Pribadi, Hiburan, Lainnya.
- **Jumlah harus berupa angka dan minimal Rp1.000.** Jumlah di bawah Rp1.000 ditolak
  dengan pesan "Jumlah pengeluaran minimal Rp1.000." Jumlah bukan angka ditolak dengan
  pesan "Jumlah pengeluaran harus berupa angka."
- Tanggal harus valid dengan format `YYYY-MM-DD`.
- Catatan boleh kosong (maksimal 500 karakter).

Atribut `min="1000"` ada di form Tambah dan form Edit, tetapi validasi utama tetap
di server. Pengguna yang mengirim POST langsung tanpa perlindungan HTML tetap ditolak.

Nilai jumlah yang tersimpan di SQLite diubah dulu ke angka (`(float) $data['jumlah']`),
jadi yang tersimpan selalu angka yang valid.

Keamanan:

- Tambah (`simpan.php`), edit (`update.php`), dan hapus (`hapus.php`) hanya menerima POST.
- Semua query memakai PDO prepared statement.
- `edit.php`, `update.php`, dan `hapus.php` memvalidasi `id` sebagai bilangan bulat positif
  dengan `filter_var`.
- Edit memakai `UPDATE ... WHERE id = :id` dan mengecek ID ada di database, jadi hanya
  baris yang dipilih yang berubah dan ID yang tidak ada ditolak.
- Semua output data pengguna memakai `htmlspecialchars`.

---

## 9. Pengujian Boundary Value Analysis (BVA)

**Aturan yang diuji:** Jumlah pengeluaran minimal Rp1.000.
**Batas minimum:** Rp1.000.

| Kasus | Input jumlah | Hasil yang diharapkan |
|-------|-------------:|----------------------|
| Di bawah batas | Rp999 | Ditolak |
| Tepat pada batas | Rp1.000 | Diterima |
| Di atas batas | Rp1.001 | Diterima |

### Data Uji (data lain valid dan sama untuk setiap percobaan)

| Kolom | Nilai |
|-------|-------|
| Nama Pengeluaran | `Uji BVA` |
| Kategori | `Makanan dan Minuman` |
| Tanggal Pengeluaran | `2026-12-17` |
| Catatan Tambahan | `Pengujian BVA` |

### Langkah Pengujian melalui Antarmuka

1. Jalankan server: `php -S localhost:8000`.
2. Buka `http://localhost:8000`.
3. Untuk setiap kasus, isi formulir dengan data uji di atas, lalu isi kolom
   **Jumlah Pengeluaran** sesuai nilai kasus (999, 1000, atau 1001).
4. Klik **Simpan Pengeluaran**.
5. Catat pesan yang muncul dan periksa apakah data bertambah di halaman Riwayat.
6. Untuk menguji **Edit**, buka halaman Riwayat, klik **Edit** pada salah satu data
   `Uji BVA`, ubah jumlahnya sesuai nilai kasus, lalu klik **Simpan Perubahan**.
   Periksa pesan yang muncul dan nilai di database.

Hasil di bawah juga dipastikan dengan mengirim POST langsung memakai `curl` (tanpa
atribut HTML), sehingga membuktikan validasi berjalan di server.

### Tabel Hasil Pengujian Tambah

| ID | Kasus | Input Jumlah | Data Lain | Hasil yang Diharapkan | Hasil Aktual | Status |
|----|-------|-------------:|-----------|-----------------------|--------------|:------:|
| BVA-T1 | Di bawah batas | 999 | Valid | Ditolak, muncul pesan validasi; data tidak tersimpan | Muncul pesan "Jumlah pengeluaran minimal Rp1.000."; baris `Uji BVA` dengan jumlah 999 tidak ada di database | **Lulus** |
| BVA-T2 | Tepat pada batas | 1000 | Valid | Diterima dan berhasil disimpan | Muncul notifikasi "Pengeluaran berhasil dicatat!"; tersimpan dengan jumlah 1000 (id 14) | **Lulus** |
| BVA-T3 | Di atas batas | 1001 | Valid | Diterima dan berhasil disimpan | Muncul notifikasi "Pengeluaran berhasil dicatat!"; tersimpan dengan jumlah 1001 (id 15) | **Lulus** |

### Tabel Hasil Pengujian Edit

Data yang diedit: baris `Uji BVA` dengan jumlah awal 1000 (id 14).

| ID | Kasus | Input Jumlah | Hasil yang Diharapkan | Hasil Aktual | Status |
|----|-------|-------------:|-----------------------|--------------|:------:|
| BVA-E1 | Di bawah batas | 999 | Ditolak, data lama tidak berubah | Muncul pesan "Perubahan belum dapat disimpan" dan "Jumlah pengeluaran minimal Rp1.000."; form tetap menampilkan isian 999; nilai id 14 di database tetap 1000 | **Lulus** |
| BVA-E2 | Tepat pada batas | 1000 | Diterima, data berubah, tidak membuat baris baru | Muncul notifikasi "Pengeluaran "Uji BVA Edit" berhasil diperbarui."; id 14 berubah (nama `Uji BVA Edit`, kategori `Transportasi`, tanggal `2026-12-16`, catatan `Ubah data`, jumlah 1000); jumlah baris tidak bertambah | **Lulus** |
| BVA-E3 | Di atas batas | 1001 | Diterima, data berubah, tidak membuat baris baru | Muncul notifikasi "Pengeluaran "Uji BVA Edit" berhasil diperbarui."; id 14 tersimpan dengan jumlah 1001 | **Lulus** |

Catatan: data uji (id 14 dan id 15) dihapus lagi setelah pengujian selesai,
sehingga database kembali berisi 5 baris data demonstrasi awal (id 1, 4, 7, 8, 9).

### Pengujian Tambahan yang Sudah Dilakukan

| Pengujian | Hasil Aktual | Status |
|-----------|--------------|:------:|
| Validasi jumlah bukan angka (`abc`) pada Tambah | Muncul pesan "Jumlah pengeluaran harus berupa angka."; data tidak tersimpan | Lulus |
| Validasi jumlah bukan angka (`abc`) pada Edit (id 1) | Muncul pesan "Perubahan belum dapat disimpan" dan "Jumlah pengeluaran harus berupa angka."; data id 1 tetap 25000 | Lulus |
| Validasi jumlah negatif (`-5000`) pada Tambah | Muncul pesan "Jumlah pengeluaran minimal Rp1.000."; data tidak tersimpan | Lulus |
| Validasi jumlah `1.000` (dianggap angka 1 oleh PHP) pada Tambah | Ditolak dengan pesan "Jumlah pengeluaran minimal Rp1.000."; data tidak tersimpan | Lulus |
| Hanya transaksi terpilih yang berubah saat edit | Setelah edit id 14, baris id 1, 4, 7, 8, 9 tidak berubah | Lulus |
| Buka `edit.php?id=14` | Form terisi data lama: nama `Uji BVA Edit`, kategori Transportasi, jumlah 1001, tanggal 2026-12-16, catatan `Ubah data` | Lulus |
| Buka `edit.php?id=99999` dan `edit.php` tanpa id | Muncul pesan "Data pengeluaran tidak ditemukan." | Lulus |
| POST `update.php` dengan id 99999 | Dialihkan ke `riwayat.php`; muncul pesan "Data pengeluaran tidak ditemukan." | Lulus |
| Buka `update.php` lewat GET | Dialihkan (302) ke `riwayat.php`; data tidak berubah | Lulus |
| Ringkasan berisi 7 transaksi (sebelum data uji dihapus) | Tampil Total Seluruh Pengeluaran `Rp107.002`, jumlah transaksi 7, Total Pengeluaran Desember 2026 `Rp107.002`; angka sama dengan query SQL pembanding (`SUM=107002`, `COUNT=7`) | Lulus |
| Ringkasan per kategori (7 transaksi) | Makanan dan Minuman 4 transaksi `Rp66.001`; Transportasi 2 transaksi `Rp31.001`; Lainnya 1 transaksi `Rp10.000`; sama dengan `GROUP BY kategori` di SQL | Lulus |
| Ringkasan per bulan (7 transaksi) | Desember 2026: 7 transaksi, `Rp107.002`; sama dengan `GROUP BY substr(tanggal_pengeluaran,1,7)` di SQL | Lulus |
| Ringkasan otomatis berubah setelah hapus | Setelah id 15 dihapus: 6 transaksi, total `Rp106.001`. Setelah id 14 dihapus: 5 transaksi, total `Rp105.000` | Lulus |
| Tampilan ringkasan kosong (salinan sementara tanpa database) | Database dan tabel dibuat otomatis; muncul "Belum ada pengeluaran" dan tombol "Catat Pengeluaran Pertama" | Lulus |
| Riwayat urut tanggal terbaru | Data 17-12-2026 tampil di atas, lalu 16-12, 13-12, 12-12, 10-12 | Lulus |
| Tombol Edit di riwayat | Tautan `edit.php?id=...` muncul untuk setiap transaksi di tabel dan kartu HP | Lulus |
| Hapus satu data (POST id=16) | Muncul pesan "Pengeluaran ... berhasil dihapus."; baris turun 1; data lain tetap ada | Lulus |
| Hapus id yang tidak ada (99999) | Muncul pesan "Data pengeluaran tidak ditemukan." | Lulus |
| Buka `hapus.php?id=1` lewat GET | Dialihkan (302) ke `riwayat.php`; data tidak terhapus | Lulus |
| Navbar di semua halaman | Menu Tambah Pengeluaran, Riwayat Pengeluaran, Ringkasan Pengeluaran tampil | Lulus |
| Error PHP atau SQL di log server | Tidak ada warning, notice, fatal error, atau exception di log server | Lulus |

Catatan: tampilan visual di browser (navbar, tabel, kartu HP, dialog konfirmasi,
progress bar ringkasan) belum diverifikasi secara visual; pengujian di atas memakai
respons HTML dari server.

---

## 10. Arahan Screenshot Bukti Pengujian

Ambil screenshot berikut untuk laporan UTS:

1. **Halaman Tambah Pengeluaran** – formulir kosong (`http://localhost:8000`).
2. **BVA-T1 (jumlah 999)** – setelah klik Simpan, tampilkan pesan kesalahan
   "Jumlah pengeluaran minimal Rp1.000." dan isian formulir.
3. **BVA-T2 (jumlah 1000)** – notifikasi "Pengeluaran berhasil dicatat!" dengan data `Uji BVA`, jumlah Rp1.000.
4. **BVA-T3 (jumlah 1001)** – notifikasi "Pengeluaran berhasil dicatat!" dengan data `Uji BVA`, jumlah Rp1.001.
5. **Halaman Riwayat Pengeluaran** – tampilan tabel berisi data dan tombol **Edit** serta **Hapus**.
6. **Form Edit Pengeluaran** – form terisi data lama (`edit.php?id=...`).
7. **BVA-E1 (jumlah 999 di Edit)** – pesan "Jumlah pengeluaran minimal Rp1.000." dan isian yang gagal.
8. **Edit berhasil** – notifikasi "Pengeluaran ... berhasil diperbarui." di halaman riwayat.
9. **ID tidak ditemukan** – halaman `edit.php?id=99999` dengan pesan "Data pengeluaran tidak ditemukan."
10. **Dialog konfirmasi hapus** – klik Hapus, tangkap dialog browser sebelum klik OK.
11. **Notifikasi hapus berhasil** – halaman riwayat setelah data dihapus.
12. **Halaman Ringkasan Pengeluaran** – kartu total, jumlah transaksi, total bulan ini,
    ringkasan per kategori, dan ringkasan per bulan.
13. **Ringkasan berubah setelah tambah/edit/hapus** – bandingkan angka sebelum dan sesudah.
14. **Ringkasan kosong** – tampilan "Belum ada pengeluaran" (bisa pakai salinan database kosong).
15. **Riwayat kosong** – tampilan "Belum ada pengeluaran" (bisa pakai salinan database kosong).
16. **Tampilan HP** – riwayat dalam bentuk kartu dan menu navbar terbuka (gunakan mode perangkat di F12).
17. **Bukti database** – hasil query isi tabel, misalnya:

```cmd
php -r "$p=new PDO('sqlite:database/moneymate.sqlite'); foreach($p->query('SELECT * FROM table_pengeluaran') as $r) echo $r['id'].' - '.$r['nama_pengeluaran'].' - '.$r['jumlah'].PHP_EOL;"
```

---

## 11. Memindahkan Proyek ke Laptop Lain

1. Pastikan server sudah dihentikan.
2. Kompres seluruh folder `MoneyMate-PHP-SQLite` menjadi ZIP.
3. Pastikan file `database/moneymate.sqlite` **ikut** di dalam ZIP.
4. Di laptop tujuan, pasang PHP dan aktifkan `pdo_sqlite`.
5. Ekstrak ZIP, buka CMD di folder proyek, lalu jalankan `php -S localhost:8000`.
6. Data demonstrasi tetap tersedia.

Proyek tidak memakai path khusus laptop pembuat dan tidak butuh server database eksternal.

---

## 12. Panduan Mengunggah ke GitHub

1. Buat repository baru bernama `MoneyMate-PHP-SQLite` di <https://github.com>.
2. Buka CMD di folder proyek, lalu jalankan:

```cmd
git add .
git commit -m "UTS MoneyMate: edit, ringkasan, validasi minimal Rp1.000"
git push
```

3. Jika repository belum terhubung:

```cmd
git init
git branch -M main
git remote add origin https://github.com/USERNAME/MoneyMate-PHP-SQLite.git
git push -u origin main
```

4. Ganti `USERNAME` dengan nama akun GitHub Anda.
5. File `.gitignore` sudah disiapkan. File `moneymate.sqlite` **tidak diabaikan**
   agar data demonstrasi ikut terunggah.

---

## 13. Catatan Pengembangan Selanjutnya (UAS)

Fitur berikut **belum dibuat** karena termasuk ruang lingkup UAS:

- Login dan registrasi
- Pencarian, filter
- Dashboard statistik lanjutan
- CFG, Cyclomatic Complexity, dan Path Testing
