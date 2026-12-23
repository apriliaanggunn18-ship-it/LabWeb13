# Lab10Web — PHP OOP dan Framework Modular

## Deskripsi
Project Praktikum 10 Pemrograman Web. Project menerapkan class dan object, class library Form dan Database, koneksi MySQLi, CRUD artikel, template bersama, front controller, routing whitelist, dan URL rewrite.

## Kebutuhan
- XAMPP (Apache, PHP, MySQL/MariaDB)
- Visual Studio Code
- Browser

## Instalasi
1. Salin folder `Lab10Web` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL melalui XAMPP.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih tab Import, pilih file `database.sql`, lalu klik Import/Go. Alternatif: buka tab SQL dan jalankan isi file tersebut.
5. Pastikan `config.php` berisi host `localhost`, username `root`, password kosong (default XAMPP), database `latihan_oop`.
6. Buka `http://localhost/Lab10Web/`.

## Struktur Folder
- `class/`: Form.php dan Database.php.
- `module/artikel/`: halaman daftar, tambah, ubah, dan hapus artikel.
- `template/`: header, sidebar, footer.
- `assets/`: CSS tampilan.
- `config.php`: konfigurasi database.
- `index.php`: front controller dan router.
- `.htaccess`: URL rewrite.
- `database.sql`: pembuatan database serta tabel `artikel` dan `users`.
- `test_database.php`: pengujian koneksi dan operasi user (tambah, tampil, hapus).
- `mobil.php`, `mahasiswa.php`, `produk.php`: latihan class dan object.
- `form_input.php`, `proses_form.php`: latihan form dinamis dan penerima POST.

## Daftar Route
- `/Lab10Web/artikel/index`
- `/Lab10Web/artikel/tambah`
- `/Lab10Web/artikel/ubah?id=ID`
- `/Lab10Web/artikel/hapus?id=ID`
- Route tidak terdaftar menampilkan halaman 404.

## Pengujian
1. Buka daftar artikel.
2. Tambahkan artikel dengan judul, kategori, status, tag, dan isi.
3. Pastikan data muncul pada daftar.
4. Klik Ubah dan simpan perubahan.
5. Klik Hapus dan konfirmasi.
6. Buka route tidak valid, misalnya `/Lab10Web/admin/rahasia`, pastikan tampil 404.
7. Uji `mobil.php`, `mahasiswa.php`, `produk.php`, dan `form_input.php`.

## Catatan
Jika URL rewrite tidak bekerja, periksa Apache `mod_rewrite`, `AllowOverride All`, dan nilai `RewriteBase` pada `.htaccess`. Jika koneksi gagal, pastikan MySQL aktif dan nama database sesuai.
