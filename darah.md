# PROMPT MEMBANGUN WEBSITE DARAHPEDULI

Bertindaklah sebagai seorang Full Stack Web Developer dan UI/UX Designer.

Buatkan sebuah website CRUD bernama **DarahPeduli** dengan slogan **"Setetes Darah, Sejuta Harapan."**

Website harus memiliki tampilan modern, sederhana, bersih, mudah digunakan, dan responsif sehingga dapat diakses dengan baik melalui desktop maupun smartphone.

## Teknologi yang digunakan

- PHP Native
- MySQL
- Bootstrap 5
- jQuery
- JavaScript
- CSS3
- DataTables
- Chart.js
- SweetAlert2
- Font Awesome

## Konsep UI

Gunakan desain **Claymorphism** dengan tampilan yang sederhana dan elegan.

Gunakan warna berikut sebagai identitas website:

- Merah : #97000e
- Abu-abu : #e1e1e1
- Hijau : #b8cab9
- Putih : #FFFFFF

Pastikan seluruh warna digunakan secara seimbang pada tombol, card, navbar, footer, dan elemen lainnya.

Logo sudah tersedia, sesuaikan tampilan website dengan logo tersebut.

## Hak Akses

Website hanya memiliki 2 jenis pengguna:

1. Admin
2. Pengunjung

### Admin

Admin dapat:

- Login
- Logout
- Mengelola seluruh data (CRUD)
- Melihat dashboard
- Melihat laporan

### Pengunjung

Pengunjung hanya dapat:

- Melihat informasi website
- Melihat berita
- Melihat jadwal donor
- Melihat stok darah
- Mengirim laporan atau informasi kepada admin

## Halaman Frontend

- Beranda
- Tentang
- Jadwal Donor
- Berita
- Stok Darah
- Kontak
- Login Admin

## Halaman Admin

- Dashboard
- Data Pendonor
- Data Kegiatan
- Data Berita
- Data Stok Darah
- Data Laporan
- Logout

## Dashboard

Tampilkan informasi dalam bentuk card:

- Total Pendonor
- Total Kegiatan
- Total Berita
- Total Stok Darah
- Total Laporan

Tambahkan grafik sederhana menggunakan Chart.js.

## Database

Gunakan 6 tabel:

1. admin
2. pendonor
3. kegiatan
4. berita
5. stok_darah
6. laporan

Semua tabel mendukung operasi CRUD.

Data hanya dapat ditambahkan melalui halaman Admin.

## Laporan

Buat halaman laporan yang dapat:

- Melihat data
- Mencari data
- Memfilter data
- Mencetak laporan menggunakan fitur Print Browser (window.print())

## Tampilan

Gunakan:

- Navbar sederhana
- Hero section pada halaman utama
- Card bergaya Claymorphism
- Tombol dengan efek hover
- Footer sederhana
- Ikon dari Font Awesome
- Animasi ringan menggunakan CSS

## Login

- Tidak ada registrasi pengguna.
- Admin dibuat langsung melalui database.
- Password menggunakan hash.
- Gunakan session untuk autentikasi.

## Struktur Folder

/assets
/css
/js
/img
/uploads
/admin
/config
/database
/index.php

## Tujuan

Hasil akhir harus berupa website donor darah yang sederhana, rapi, responsif, mudah digunakan, memiliki tampilan modern dengan konsep Claymorphism, serta siap dikembangkan di kemudian hari.