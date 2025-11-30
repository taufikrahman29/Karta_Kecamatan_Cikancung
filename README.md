# Sistem Informasi Karang Taruna Kecamatan Cikancung
Versi sederhana: PHP (native) + MySQL (mysqli).  
Isi: Frontend publik + Admin panel dengan CRUD untuk Struktur Kepengurusan (pengurus), Anggota, Kegiatan, Pengumuman.

## Cara pakai (lokal)
1. Siapkan PHP & MySQL (XAMPP / Laragon / LAMP).
2. Letakkan folder `karang_taruna_cikancung` di `htdocs` (atau folder web server).
3. Buat database `karang_taruna` lalu impor file `database.sql`.
4. Sesuaikan `config/database.php` jika user/password berbeda.
5. Buka `http://localhost/karang_taruna_cikancung/` untuk halaman publik.
6. Admin login: 
   - username: `admin`
   - password: `admin123`

## Struktur file (ringkas)
- index.php, tentang.php, kegiatan.php, pengumuman.php, data_anggota.php
- /admin: login.php, dashboard.php, CRUD untuk pengurus/anggota/kegiatan/pengumuman
- /config/database.php : koneksi DB
- /assets/css/style.css
- /database.sql : dump schema dan sample data

