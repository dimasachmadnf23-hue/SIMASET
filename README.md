# SIMASET – Sistem Manajemen Aset

Aplikasi Sistem Manajemen Aset (SIMASET) berbasis PHP Native dan MySQL untuk mengelola data pengguna dan produk.

## Teknologi yang Digunakan
- PHP Native
- PDO
- MySQL
- Bootstrap
- SweetAlert2
- Laragon

## Struktur Folder
```text
UjikomPHP-Dimas/
├── config/
│   └── koneksi.php
├── database/
│   └── db_simaset.sql
├── .gitignore
├── README.md
├── create_pengguna.php
├── create_produk.php
├── delete.php
├── index.php
├── tes_koneksi.php
├── update_pengguna.php
└── update_produk.php
```

## Cara Menjalankan Aplikasi

1. Jalankan Laragon dan klik **Start All**.
2. Buat database bernama `db_simaset` melalui HeidiSQL.
3. Import file `database/db_simaset.sql` ke database tersebut.
4. Letakkan folder proyek di direktori web Laragon.
5. Pastikan konfigurasi database pada `config/koneksi.php` sesuai dengan pengaturan MySQL lokal.
6. Buka aplikasi melalui browser menggunakan alamat lokal Laragon.

## Fitur Aplikasi
- Menampilkan data pengguna.
- Menambahkan data pengguna.
- Mengubah data pengguna.
- Menghapus data pengguna.
- Menambahkan data produk.
- Mengubah data produk.
- Menghapus data produk.

## Database
Database menggunakan nama `db_simaset` dengan tabel:
- `pengguna`
- `produk`

## Pengembang
Proyek ini dibuat untuk memenuhi kebutuhan Uji Kompetensi (Ujikom).