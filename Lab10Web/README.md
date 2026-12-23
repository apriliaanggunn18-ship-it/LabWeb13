# Lab10Web — Praktikum 10, 11, dan 12

Project ini mempertahankan project Praktikum 10 dan menambahkan autentikasi session sederhana serta integrasi REST API, JSON, dan Fetch/AJAX untuk Praktikum 12.

## 1. Kebutuhan
- XAMPP (Apache, MySQL/MariaDB)
- PHP 8.x dengan ekstensi mysqli
- Browser dan VS Code

## 2. Instalasi
1. Ekstrak folder `Lab10Web` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka `http://localhost/phpmyadmin`.
4. Import `database.sql` jika database belum tersedia.
5. Pilih database `latihan_oop`, lalu jalankan isi file `database_migration.sql` melalui tab SQL. Ini menambahkan `password_hash` dan `role` pada tabel users lama.
6. Pastikan pengaturan `config.php` sesuai XAMPP lokal (default: host localhost, user root, password kosong, database latihan_oop).
7. Buka `http://localhost/Lab10Web/artikel/api-demo`.
8. Daftar akun, lalu login untuk mencoba POST dan DELETE.

## 3. URL penting
- Daftar artikel: `http://localhost/Lab10Web/artikel/index`
- Demo Fetch: `http://localhost/Lab10Web/artikel/api-demo`
- Daftar akun: `http://localhost/Lab10Web/auth/register`
- Login: `http://localhost/Lab10Web/auth/login`
- Endpoint API: `http://localhost/Lab10Web/api/artikel.php`

## 4. Dokumentasi endpoint
Semua response menggunakan `Content-Type: application/json; charset=utf-8`.

| Method | URL | Fungsi | Login |
|---|---|---|---|
| GET | `/api/artikel.php` | Membaca semua artikel | Tidak |
| GET | `/api/artikel.php?id=1` | Membaca satu artikel | Tidak |
| POST | `/api/artikel.php` | Menambah artikel | Ya |
| PUT | `/api/artikel.php?id=1` | Mengganti data artikel | Ya |
| PATCH | `/api/artikel.php?id=1` | Memperbarui sebagian data | Ya |
| DELETE | `/api/artikel.php?id=1` | Menghapus artikel | Ya |

Contoh body JSON POST/PUT:
```json
{"judul":"Belajar REST API","isi":"Materi pengenalan API","kategori":"Teknologi","status":"Draft","tag":"PHP, API"}
```
PATCH dapat mengirim sebagian field, misalnya:
```json
{"judul":"Judul diperbarui"}
```

Contoh response berhasil:
```json
{"success":true,"message":"Artikel berhasil ditambahkan.","id":1}
```

## 5. Pengujian yang perlu didokumentasikan
1. GET endpoint menampilkan JSON dan status 200.
2. GET saat tabel artikel kosong menampilkan `data: []`.
3. POST tanpa judul atau isi menampilkan status 400.
4. POST tanpa login menampilkan status 401.
5. POST setelah login menampilkan status 201 dan data tersimpan.
6. Method tidak didukung menampilkan status 405.
7. Uji PUT/PATCH dan DELETE setelah login.
8. DevTools > Network: simpan bukti URL, method, status, payload, dan response.
9. phpMyAdmin: simpan bukti data artikel bertambah/berubah/terhapus.
10. Uji teks seperti `<script>alert(1)</script>`; teks harus tampil sebagai teks biasa karena frontend memakai `textContent`.

## 6. Keamanan dan catatan
- Query tulis menggunakan prepared statement.
- Password disimpan dengan `password_hash()` dan diverifikasi memakai `password_verify()`.
- Operasi tulis API memerlukan session login dan token CSRF pada header `X-CSRF-Token`.
- Input divalidasi di server.
- Error detail database hanya dicatat di error log, bukan dikirim ke browser.
- Untuk penerapan publik, tambahkan token CSRF pada semua request tulis berbasis session cookie dan gunakan HTTPS.
- Prefix URL `/Lab10Web` di file JavaScript dan template perlu disesuaikan jika nama folder project diubah.

## 7. Struktur tambahan Praktikum 12
- `api/artikel.php` — endpoint REST API.
- `assets/js/artikel-api.js` — Fetch GET/POST/DELETE.
- `module/artikel/api-demo.php` — halaman demo.
- `module/auth/` — register, login, logout untuk pengujian session.
- `class/Auth.php` — pengelolaan autentikasi.
- `database_migration.sql` — penambahan kolom autentikasi pada tabel users lama.
