# Pengumpulan UAS Pemrograman Web Dasar

## Identitas Mahasiswa

- Nama: Jaya Prasetia
- NIM: 2405101074
- Kelas: 5E
- Program Studi: Teknik Informatika
- Mata Kuliah: Pemrograman Web Dasar
- Tahun Akademik: 2026/2027 (Semester Ganjil)

## Deskripsi Aplikasi

**Seblak & Bakso Aci Bang Jayy** adalah aplikasi web pemesanan makanan untuk usaha seblak dan bakso aci. Pelanggan dapat melihat katalog menu, membuat pesanan dengan racikan sendiri (custom prasmanan), dan melacak status pesanan. Admin dapat login untuk mengelola menu dan memproses pesanan yang masuk. Seluruh data disimpan di database MySQL dan diakses melalui backend PHP Native.

## Teknologi yang Digunakan

- Frontend: HTML, CSS, JavaScript, Tailwind CSS
- Backend: PHP Native (REST API pada folder `api/`)
- Database: MySQL
- Tools: Visual Studio Code, XAMPP, Git, GitHub

## Fitur yang Diimplementasikan

1. Halaman beranda dengan banner dan informasi usaha.
2. Katalog menu seblak dan bakso aci.
3. Custom pesanan (prasmanan): pelanggan memilih sendiri isian dan level pedas.
4. Pelacakan status pesanan.
5. Login admin.
6. Halaman admin untuk mengelola menu dan pesanan (tambah, tampil, edit, hapus).
7. Koneksi database dengan Prepared Statements.

## Struktur Folder

```
2405101074_5E_UTS/
│
├── seblak/
│   ├── api/
│   │   ├── admin.php
│   │   ├── bootstrap.php
│   │   ├── menu.php
│   │   └── order.php
│   ├── css/
│   │   ├── admin.css
│   │   └── style.css
│   ├── database/
│   │   └── seblak.sql        # File export database
│   ├── images/               # Gambar menu dan background
│   ├── includes/             # Komponen halaman (header, dll)
│   ├── js/                   # Script JavaScript
│   ├── screnshot/            # Screenshot hasil implementasi
│   ├── admin.php
│   ├── config.php            # Konfigurasi koneksi database
│   ├── index.php             # Halaman beranda
│   ├── menu.php              # Katalog menu
│   ├── prasmanan.php         # Custom pesanan
│   ├── status.php            # Lacak status pesanan
│   └── CARA_PASANG.txt
│
└── README.md
```

## Cara Instalasi dan Menjalankan Aplikasi

1. Clone repository GitHub:
   ```
   git clone https://github.com/jayyprass08/2405101074_5E_Seblak.git
   ```
2. Pindahkan folder hasil clone ke direktori web server XAMPP (`C:\xampp\htdocs\`).
3. Jalankan **Apache** dan **MySQL** melalui XAMPP Control Panel.
4. Buka phpMyAdmin (`http://localhost/phpmyadmin`) lalu buat database baru bernama `seblak`.
5. Import file `seblak/database/seblak.sql` melalui menu **Import** di phpMyAdmin.
6. Sesuaikan konfigurasi koneksi database pada file `seblak/config.php` (host, user, password, dan nama database).
7. Jalankan aplikasi melalui browser:
   ```
   http://localhost/2405101074_5E_Seblak/seblak/
   ```

## Database

- DBMS: MySQL
- Versi Database: MariaDB 10.4 (bawaan XAMPP)
- Nama Database: `seblak`
- File Database: `seblak/database/seblak.sql`

## Screenshot Hasil Implementasi

Seluruh screenshot hasil implementasi aplikasi tersedia di folder `seblak/screnshot/`, meliputi:

- `beranda.png` : halaman beranda
- `katalog menu.png` : katalog menu
- `custom prasmanan.png` : halaman custom pesanan
- `lacak status.png` : halaman lacak status pesanan
- `hal login.png` dan `login.png` : halaman login

## Referensi

- Dokumentasi PHP: https://www.php.net/docs.php
- Tailwind CSS: https://tailwindcss.com/docs
- Dokumentasi MySQL: https://dev.mysql.com/doc/
