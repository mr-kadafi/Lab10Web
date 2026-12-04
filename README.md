# Praktikum 10 — PHP OOP dan Framework Modular

## Identitas Praktikum

| Keterangan | Informasi |
|---|---|
| Nama | Mu’ammar Kadafi |
| NIM | 312510192 |
| Program Studi / Semester | Teknik Informatika / 3 |
| Mata Kuliah | Pemrograman Web |
| Dosen Pengampu | Agung Nugroho, S.Kom., M.Kom. |
| Kelas | I253C |
| Hari / Tanggal | Sabtu, 5 Desember 2026 |
| Pertemuan | 12 (Offline) |

## 1. Deskripsi Project

Project ini merupakan implementasi pemrograman web menggunakan konsep *Object-Oriented Programming* (OOP) pada PHP serta struktur aplikasi modular.

Aplikasi ini mengintegrasikan class `Database` untuk mengelola koneksi dan operasi database serta class `Form` untuk membangun formulir secara dinamis. Aplikasi juga menerapkan konsep modular dengan memisahkan file berdasarkan fungsinya, yaitu `class`, `module`, dan `template`.

Fitur utama aplikasi adalah pengelolaan data barang (*CRUD*), yang meliputi:

- Menampilkan daftar barang.
- Menambahkan data barang.
- Mengubah data barang.
- Menghapus data barang.
- Mengunggah dan mengelola gambar barang.

## 2. Kebutuhan Perangkat

Perangkat lunak yang dibutuhkan:

- **Web Server:** Apache (XAMPP).
- **Bahasa Pemrograman:** PHP.
- **Database:** MySQL/MariaDB.
- **Database Driver:** MySQLi.
- **Web Browser:** Google Chrome atau browser lainnya.
- **Code Editor:** Visual Studio Code atau editor sejenis.

## 3. Instalasi

Ikuti langkah-langkah berikut:

1. Instal dan jalankan XAMPP.
2. Aktifkan layanan Apache dan MySQL melalui XAMPP Control Panel.
3. Salin folder `lab10_php_oop` ke direktori `htdocs` sesuai lokasi proyek.
4. Pastikan seluruh file dan folder proyek berada pada direktori yang benar.
5. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
6. Pastikan database `latihan1` dan tabel `data_barang` sudah tersedia.
7. Sesuaikan konfigurasi database pada file `config.php`.
8. Buka aplikasi melalui browser.

**Alamat aplikasi:**

`http://localhost/projek-mrkadafi/projek/pemrograman_web/lab10_php_oop/`

## 4. Konfigurasi Database

Aplikasi menggunakan database MySQL dengan nama `latihan1` dan tabel `data_barang`.

Konfigurasi koneksi database disimpan dalam file `config.php`.

Contoh konfigurasi:

```php
<?php

$config = [
    'host' => 'localhost',
    'username' => 'root',
    'password' => '',
    'db_name' => 'latihan1'
];
```

Class `Database` pada folder `class/` menggunakan konfigurasi tersebut untuk menghubungkan aplikasi dengan database melalui MySQLi.

Tabel `data_barang` memiliki kolom:

- `id_barang`
- `nama`
- `kategori`
- `harga_jual`
- `harga_beli`
- `stok`
- `gambar`

## 5. Struktur Folder

```text
lab10_php_oop/
│
├── .htaccess
├── config.php
├── index.php
├── README.md
│
├── class/
│   ├── Database.php
│   └── Form.php
│
├── module/
│   ├── artikel/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   │
│   └── barang/
│       ├── index.php
│       ├── tambah.php
│       ├── ubah.php
│       └── hapus.php
│
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
│
├── assets/
│   └── css/
│       └── style.css
│
├── gambar/
│
└── helpers/
```

## 6. Daftar Route

Berikut route yang digunakan dalam aplikasi:

| Route | Fungsi |
|---|---|
| `/` | Menampilkan halaman utama daftar barang |
| `/barang/index` | Menampilkan daftar barang |
| `/barang/tambah` | Menambahkan data barang |
| `/barang/ubah` | Mengubah data barang |
| `/barang/hapus` | Menghapus data barang |
| `/artikel/index` | Menampilkan halaman artikel |
| `/artikel/tambah` | Menambahkan artikel |
| `/artikel/ubah` | Mengubah artikel |

Route diproses melalui `index.php` menggunakan mekanisme *whitelist* untuk membatasi halaman yang dapat diakses.

## 7. Langkah Pengujian

Pengujian dilakukan untuk memastikan seluruh fitur aplikasi berjalan dengan baik sesuai fungsinya.

### 7.1 Pengujian Koneksi Database

Langkah-langkah pengujian:

1. Jalankan Apache dan MySQL melalui XAMPP.
2. Pastikan database `latihan1` dapat diakses.
3. Buka aplikasi melalui browser.
4. Pastikan data barang berhasil ditampilkan.

**Dokumentasi pengujian:**

![Pengujian Koneksi Database](screenshots/tampilan_awal_db.png)

![Tampilan Awal Aplikasi](screenshots/tampilan_awal.png)

### 7.2 Pengujian Tambah Data

Langkah-langkah pengujian:

1. Buka menu tambah barang.
2. Isi nama, kategori, harga jual, harga beli, dan stok.
3. Unggah gambar barang jika diperlukan.
4. Simpan data.
5. Pastikan data baru muncul pada daftar barang.

**Dokumentasi pengujian:**

![Form Tambah Data](screenshots/tambah_data.png)

![Hasil Tambah Data](screenshots/hasil_tambah_data.png)

### 7.3 Pengujian Ubah Data

Langkah-langkah pengujian:

1. Pilih salah satu barang.
2. Klik tombol **Ubah**.
3. Perbarui informasi barang.
4. Simpan perubahan.
5. Pastikan data berhasil diperbarui.

**Dokumentasi pengujian:**

![Form Ubah Data](screenshots/ubah_data.png)

![Hasil Ubah Data](screenshots/hasil_ubah_data.png)

![Hasil Perubahan pada Database](screenshots/hasil_ubah_data_db.png)

### 7.4 Pengujian Hapus Data

Langkah-langkah pengujian:

1. Pilih barang yang akan dihapus.
2. Klik tombol **Hapus**.
3. Konfirmasikan penghapusan data.
4. Pastikan data tidak lagi muncul pada daftar barang.

**Dokumentasi pengujian:**

![Konfirmasi Hapus Data](screenshots/hapus_data.png)

![Hasil Hapus Data](screenshots/hasil_hapus_data.png)

![Hasil Penghapusan pada Database](screenshots/hasil_hapus_data_db.png)

### 7.5 Pengujian Routing

Pengujian routing dilakukan untuk memastikan setiap route dapat diakses sesuai konfigurasi serta aplikasi dapat menangani route yang tidak terdaftar.

Langkah-langkah pengujian:

1. Akses setiap route yang tersedia melalui browser.
2. Pastikan halaman yang diminta berhasil ditampilkan.
3. Coba akses route yang tidak terdaftar.
4. Pastikan aplikasi menampilkan halaman **404 (Page Not Found)**.

**Daftar Artikel:**

`http://localhost/projek-mrkadafi/projek/pemrograman_web/lab10_php_oop/artikel/index`

**Tambah Artikel:**

`http://localhost/projek-mrkadafi/projek/pemrograman_web/lab10_php_oop/artikel/tambah`

**Daftar Barang:**

`http://localhost/projek-mrkadafi/projek/pemrograman_web/lab10_php_oop/barang/index`

**Form Tambah Barang:**

`http://localhost/projek-mrkadafi/projek/pemrograman_web/lab10_php_oop/barang/tambah`

**Ubah Barang:**

```text
http://localhost/projek-mrkadafi/projek/pemrograman_web/lab10_php_oop/barang/ubah?id=11
http://localhost/projek-mrkadafi/projek/pemrograman_web/lab10_php_oop/barang/ubah?id=12
http://localhost/projek-mrkadafi/projek/pemrograman_web/lab10_php_oop/barang/ubah?id=9
```

**Route yang Tidak Terdaftar:**

`http://localhost/projek-mrkadafi/projek/pemrograman_web/lab10_php_oop/admin/rahasia`

**Dokumentasi Pengujian 404:**

![Pengujian Route yang Tidak Terdaftar](screenshots/route_tidak_terdaftar.png)
