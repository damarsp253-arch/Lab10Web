# Lab10 - PHP OOP DAN FRAMEWORK MODULAR
## Nama : Damar Satryo Pambudi
## NIM : 312510189
## Kelas : I251B
## Mata Kuliah : Pemrograman Web

### 1. Class dan Object

Latihan ini membuat class Mahasiswa dengan property NIM, nama, dan program studi. Constructor digunakan untuk mengisi data mahasiswa, sedangkan method digunakan untuk menampilkan dan mengubah program studi. Kemudian dibuat tiga object mahasiswa dengan data yang berbeda.

Ouput:
![alt text](images/latihan1.png)

### 2. Pengembangan Form

Latihan ini mengembangkan class Form untuk membuat elemen input HTML secara dinamis, seperti text, password, textarea, select, radio, dan checkbox. Form juga diuji menggunakan metode POST, validasi, serta penampilan kembali data yang dikirimkan.

Output 1:

![alt text](images/latihan2-gambar1.png)

Output 2:

![alt text](images/latihan2-gambar2.png)

### 3. Class Database

Latihan ini membuat class Database menggunakan MySQLi untuk mengelola koneksi dan operasi database. Database latihan_oop dibuat dengan tabel users, kemudian dilakukan pengujian koneksi, membaca data, menambahkan data, dan menghapus data pengguna.

Output 1:

![alt text](images/latihan3-gambar1.png)

Output 2:

![alt text](images/latihan3-gambar2.png)

### 4. Integrasi Class Form dan Database

Pada tahap ini, class Form dan Database digabungkan untuk membangun aplikasi CRUD. Class Form digunakan untuk membuat form input, sedangkan class Database digunakan untuk mengelola koneksi dan penyimpanan data.

Output:

![alt text](images/create-database.png)

![alt text](images/create-database.png)

### 5. Integrasi Class Form dan Database

Pada tahap ini, class Form dan Database digabungkan untuk membangun aplikasi CRUD. Class Form digunakan untuk membuat form input, sedangkan class Database digunakan untuk mengelola koneksi dan penyimpanan data.

Output:

![alt text](<images/daftar artikel.png>)

![alt text](<images/tambah artikel.png>)

![alt text](<images/daftar kategori.png>)

![alt text](<images/tambah kategori.png>)

### 6. Pengembangan Class

Pengayaan ini membuat class Produk dengan property kode, nama, harga, dan stok. Class dilengkapi constructor serta method untuk mengubah harga, menambah stok, dan menampilkan informasi produk.

Output:

![alt text](<images/pengayaan a.png>)

### 7. Form Dinamis

Pengayaan ini membuat form artikel yang berisi judul, kategori, status, tag, dan isi artikel. Form dilengkapi validasi pada sisi server untuk memastikan data wajib diisi dan menampilkan pesan kesalahan apabila terdapat input yang tidak sesuai.

Output:

![alt text](<images/pengayaan b.png>)


---

# Praktikum 11 - Autentikasi dan Manajemen Sesi PHP

Fitur autentikasi ditambahkan ke project `tugas_integrasi` (Praktikum 10) tanpa mengubah konsep CRUD, class Form, class Database, template, dan routing whitelist.

## Struktur Tambahan

```
tugas_integrasi/
├── index.php                 [DIUBAH] session_start, BASE_URL, route auth, protectedRoutes, adminRoutes
├── class/
│   ├── Database.php          [DIUBAH] + findUserByEmail, registerUser, getAllUsers
│   └── Auth.php              [BARU]
├── module/
│   ├── auth/                 [BARU] register.php, login.php, logout.php
│   ├── dashboard/index.php   [BARU]
│   ├── profil/index.php      [BARU]
│   └── admin/kelola.php      [BARU] khusus role admin
└── template/
    ├── header.php            [DIUBAH] BASE_URL + info user login
    └── sidebar.php           [DIUBAH] menu sesuai status login/role
```

## Konfigurasi Database
Edit `tugas_integrasi/config.php` (default: host `localhost`, user `root`, password kosong, database `lab10_modular`).
Impor `tugas_integrasi/database.sql` melalui phpMyAdmin (sudah memuat tabel `users`).

## Perubahan Skema Tabel `users`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, PK, AUTO_INCREMENT | |
| nama | VARCHAR(100) | |
| email | VARCHAR(150) | UNIQUE |
| password_hash | VARCHAR(255) | hasil `password_hash()`, bukan password asli |
| role | VARCHAR(20) | default `user` |

## Daftar Route
| Route | Akses | Keterangan |
|---|---|---|
| artikel/index | Publik | Daftar artikel (tombol aksi hanya tampil jika login) |
| artikel/tambah, ubah, hapus | Login | Dilindungi di router |
| kategori/index | Publik | Daftar kategori |
| kategori/tambah, ubah | Login | Dilindungi di router |
| auth/register | Publik | Registrasi, role selalu `user` |
| auth/login | Publik | Login, membuat session |
| auth/logout | Publik | Menghapus session dan cookie |
| dashboard/index | Login | Dashboard |
| profil/index | Login | Nama, email, role dari session |
| admin/kelola | Role admin | Daftar pengguna; role `user` mendapat 403 |

## Akun Uji (tanpa password asli)
| Email | Role | Cara membuat |
|---|---|---|
| user@example.com | user | Registrasi lewat form |
| admin@example.com | admin | Registrasi lewat form, lalu `UPDATE users SET role='admin' WHERE email='admin@example.com';` |

Password akun uji dibuat sendiri saat registrasi dan tidak dicantumkan di repository.

## Langkah Menjalankan
1. Salin project ke `htdocs` (XAMPP) atau `www` (Laragon), misalnya `lab10_php_oop/`.
2. Aktifkan Apache (dengan `mod_rewrite`) dan MySQL.
3. Impor `tugas_integrasi/database.sql`.
4. Pastikan `RewriteBase` di `tugas_integrasi/.htaccess` sesuai folder project.
5. Buka `http://localhost/lab10_php_oop/tugas_integrasi/auth/register`.

## Keamanan yang Diterapkan
- `password_hash()` saat registrasi, `password_verify()` saat login.
- Prepared statement untuk seluruh query berisi input.
- `session_regenerate_id(true)` setelah login; logout menghapus session dan cookie.
- Pemeriksaan akses di router (server-side), bukan hanya menyembunyikan menu.
- Role dikunci `user` di `Database::registerUser()`, sehingga tidak bisa dipilih saat registrasi publik.
- Output ditampilkan dengan `htmlspecialchars()`.

## Screenshot
Simpan screenshot di folder `images/` lalu pastikan nama file sesuai:

![Struktur direktori](images/p11-struktur.png)
![Registrasi](images/p11-registrasi.png)
![Hash password di database](images/p11-hash.png)
![Login](images/p11-login.png)
![Dashboard](images/p11-dashboard.png)
![Logout](images/p11-logout.png)
![Akses tanpa login](images/p11-tanpa-login.png)
![Pengujian role](images/p11-role.png)

## Kendala dan Solusi
1. **Tabel `users` tidak ada di database project.** Tabel `users` dari Praktikum 10 berada di database `latihan_oop`, sedangkan `tugas_integrasi` memakai `lab10_modular`. Solusi: menambahkan tabel `users` (lengkap dengan `password_hash` dan `role`) ke `database.sql` project `tugas_integrasi`.
2. **URL redirect dan link tertulis permanen (`/lab10_php_oop/tugas_integrasi/...`).** Jika nama folder berbeda, redirect login dan menu rusak. Solusi: mendefinisikan `BASE_URL` otomatis di `index.php` dari `SCRIPT_NAME`, lalu dipakai di semua link dan redirect.
3. **Risiko "headers already sent".** Template `header.php` sudah menghasilkan HTML sebelum modul memanggil `header()` dan `session_regenerate_id()`. Solusi: `session_start()` di baris paling awal dan `ob_start()` di `index.php`.
