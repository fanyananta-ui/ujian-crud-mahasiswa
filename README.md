# Proyek Ujian Akhir Semester: CRUD Data Mahasiswa

Aplikasi manajemen data mahasiswa berbasis web sederhana yang dibangun menggunakan PHP Native dan database MySQL/MariaDB. Proyek ini mencakup fungsi dasar manipulasi data (Create, Read, Update, Delete) serta fitur unggah foto.

## Profil Pembuat
- Nama: Fany Ananta Rahmah
- NIM: 2430511045
- Program Studi: Teknik Informatika

## Fitur Utama
- Menampilkan daftar mahasiswa dari database.
- Menambah data mahasiswa baru beserta unggah foto.
- Mengubah (Edit) data mahasiswa yang sudah ada.
- Menghapus data mahasiswa.
- Pratinjau foto mahasiswa pada halaman utama.

## Teknologi yang Digunakan
- Bahasa Pemrograman: PHP 7.x/8.x
- Database: MySQL / MariaDB
- Interface: HTML5, CSS3 (Internal Styling)
- Web Server: Laragon / XAMPP

## Struktur Folder
- `uploads/` : Folder untuk menyimpan file foto yang diunggah.
- `index.php` : Halaman utama (Menampilkan tabel data).
- `form.php` : Halaman formulir tambah dan edit data.
- `proses.php` : Logika backend untuk simpan, update, dan upload file.
- `hapus.php` : Logika backend untuk menghapus data.
- `koneksi.php` : Pengaturan koneksi ke database MySQL.
- `db_mahasiswa.sql` : File ekspor database untuk keperluan instalasi.

## Cara Instalasi
1. Pindahkan folder `crud_mahasiswa` ke dalam direktori server local Anda (`C:\laragon\www` atau `C:\xampp\htdocs`).
2. Nyalakan layanan Apache dan MySQL pada Control Panel (Laragon/XAMPP).
3. Buka PHPMyAdmin, buat database baru dengan nama `db_mahasiswa`.
4. Import file `db_mahasiswa.sql` ke dalam database tersebut.
5. Pastikan folder `uploads` tersedia di dalam direktori proyek dengan izin akses tulis (write permission).
6. Buka browser dan akses `localhost/crud_mahasiswa`.

---
*Proyek ini dibuat untuk memenuhi tugas Ujian Pemrograman Web Dasar.*