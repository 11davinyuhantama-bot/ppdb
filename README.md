# Sistem Informasi PPDB — SMK PGRI 2 Ponorogo

Aplikasi pendaftaran siswa baru menggunakan PHP Native, MySQLi, Bootstrap 5, dan JavaScript vanilla.

## Menjalankan di XAMPP

1. Unduh dan pasang XAMPP dari situs Apache Friends.
2. Buka XAMPP Control Panel, lalu jalankan **Apache** dan **MySQL**.
3. Letakkan folder proyek ini di `C:\xampp\htdocs\ppdb` (atau folder `htdocs` milik instalasi XAMPP).
4. Buka `http://localhost/phpmyadmin`, pilih **Import**, pilih file `database.sql`, lalu jalankan impor. File tersebut membuat `db_ppdb` dan tabel `pendaftaran`.
5. Koneksi bawaan ada di `config/koneksi.php`: host `localhost`, user `root`, password kosong, database `db_ppdb`. Ubah nilai ini bila konfigurasi MySQL lokalmu berbeda.
6. Buka aplikasi di browser: **http://localhost/ppdb/**.

## Menguji pendaftaran

1. Klik **Daftar Sekarang**, isi semua field, dan pilih RPL atau TKJ.
2. Coba data kosong atau format NISN/HP salah untuk melihat validasi. Jurusan, nama, NISN, dan nomor HP juga menampilkan respons interaktif.
3. Tekan **Konfirmasi Pendaftaran**, tinjau ringkasan modal, lalu pilih **Perbaiki Data** atau **Kirim Pendaftaran**.
4. Setelah berhasil, halaman hasil menampilkan nama, NISN, jurusan, dan waktu pendaftaran dari database.
5. Coba daftar lagi dengan NISN yang sama untuk memastikan duplikasi ditolak.
6. Untuk memeriksa data, buka phpMyAdmin → `db_ppdb` → tabel `pendaftaran` → **Browse/Jelajahi**.

## File utama

- `index.php`: beranda dan informasi jurusan.
- `form.php`: formulir dan modal konfirmasi.
- `proses_pendaftaran.php`: validasi server dan insert MySQLi prepared statement.
- `hasil.php`: hasil yang diambil kembali dari database.
- `database.sql`: skema database.
- `config/koneksi.php`: koneksi MySQLi.
- `assets/css/style.css`, `assets/js/script.js`: tampilan dan interaksi.
- `docs/`: diagram use case, activity, dan flowchart Mermaid.

Bootstrap 5 dan Bootstrap Icons dimuat dari CDN sehingga browser perlu akses internet untuk aset tersebut.
