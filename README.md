# Lab10 - PHP OOP DAN FRAMEWORK MODULAR
## Nama : Damar Satryo Pambudi
## NIM : 312510161
## Kelas : I251B
## Mata Kuliah : Pemrograman Web


---

# Praktikum 12 - REST API, JSON, dan Fetch

Lokasi kode: folder `tugas_integrasi`.

## Cara menjalankan
1. Salin project ke `htdocs` dengan nama folder `lab10_php_oop` (XAMPP) sehingga ada `htdocs/lab10_php_oop/tugas_integrasi`.
2. Jalankan Apache dan MySQL.
3. Di phpMyAdmin: database baru, import `database.sql`. Database lama sudah ada, cukup import `database_praktikum12.sql`.
4. Buka `http://localhost/lab10_php_oop/tugas_integrasi/artikel/api-demo`.
5. Login: `admin` / `admin123` (akun untuk latihan lokal).

## Endpoint
Base: `http://localhost/lab10_php_oop/tugas_integrasi/api/artikel.php`

| Method | URL | Login + CSRF | Sukses | Fungsi |
|---|---|---|---|---|
| GET | `artikel.php` | Tidak | 200 | Daftar artikel |
| GET | `artikel.php?id=1` | Tidak | 200 | Detail artikel |
| POST | `artikel.php` | Ya | 201 | Tambah artikel |
| PUT | `artikel.php?id=1` | Ya | 200 | Ganti seluruh data |
| PATCH | `artikel.php?id=1` | Ya | 200 | Ubah sebagian data |
| DELETE | `artikel.php?id=1` | Ya | 200 | Hapus artikel |

Request POST:
```
Content-Type: application/json
X-CSRF-Token: (token dari meta csrf-token)

{"judul":"Belajar API","isi":"Isi artikel","kategori_id":1,"status":"draft","tag":"api"}
```
Response 201:
```json
{"success":true,"message":"Artikel berhasil ditambahkan","id":1}
```
Response gagal:
```json
{"success":false,"message":"Judul dan isi wajib diisi"}
```
Status error: 400 input tidak valid, 401 belum login, 403 token CSRF salah, 404 tidak ditemukan, 405 method tidak diizinkan, 500 kesalahan server.

## Autentikasi dan keamanan
Login berbasis session, password di-hash (`password_hash`), token CSRF pada form dan request API, prepared statement, dan output ditampilkan dengan `textContent`. Halaman tambah, ubah, dan hapus wajib login.

## Kendala dan debugging
- Contoh kode GET pada modul menolak semua method selain GET, sehingga POST selalu 405. Solusi: daftar method diperiksa sekali di awal, lalu dipisah per method.
- Properti `$conn` pada `Database` bersifat private. Solusi: memakai method `all()`, `one()`, `execute()`.
- Module melakukan redirect setelah header HTML dicetak. Solusi: `ob_start()` di `index.php`.
- Jika API 404 atau halaman tanpa CSS, periksa nama folder harus sesuai `/lab10_php_oop/tugas_integrasi/`.
