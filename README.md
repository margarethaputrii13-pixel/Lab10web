# Lab10Web — Aplikasi Modular PHP OOP

nama:margarretha futri irwan

kelas:1253E

nim:312510337

Aplikasi web modular berbasis PHP OOP dengan router whitelist (`PATH_INFO`), clean URL (`mod_rewrite`), template terpisah, dan operasi CRUD artikel menggunakan PDO.

## Deskripsi Project
Project ini merupakan hasil praktikum Lab 10 Pemrograman Web yang mengintegrasikan latihan dasar OOP (`Mobil`, `Form`) ke dalam aplikasi modular CRUD artikel (`index`, `tambah`, `ubah`
## Kebutuhan Perangkat
- macOS dengan **XAMPP** (Apache, PHP, MySQL/MariaDB)
- Editor kode (VS Code)
- Browser modern

## Instalasi & Konfigurasi Database
1. Pastikan Apache dan MySQL/MariaDB di XAMPP sudah berjalan
2. Salin folder project ke `/Applications/XAMPP/xamppfiles/htdocs/lab10_php_oop`
3. Buat database `latihan_oop` beserta tabel `artikel` di phpMyAdmin / MySQL
4. Periksa `config.php` (`host`, `username`, `password`, `db_name`).
5. Pastikan `class/Database.php` mendukung key tersebut (atau menggunakan fallback `??` agar kompatibel dengan key `dbname`, `charset`, `user`, `pass`).
6. Pastikan `mod_rewrite` aktif agar routing clean URL bekerja.

## Struktur Folder
- `class/` — `Database.php`, `Form.php`
- `module/artikel/` — `index.php`, `tambah.php`, `ubah.php
- `template/` — `header.php`, `sidebar.php`, `footer.php`
- `config.php` — Konfigurasi koneksi database
- `index.php` — Front controller / router whitelist berbasis `PATH_INFO`
- `.htaccess` — Aturan rewrite URL
- File latihan pendukung — `mobil.php`, `form_input.php`, `proses_form.php`, `mahasiswa.php`, `tambah_user.php`

## Daftar Route
- `GET /artikel/index` — Menampilkan daftar artikel
- `GET|POST /artikel/tambah` — Form tambah artikel dan validasi input
- `GET|POST /artikel/ubah?id=<id>` — Form ubah artikel dan validasi input
- Route di luar whitelist — Mengembalikan `404`

## Langkah Pengujian
1. Buka `http://localhost/lab10_php_oop/artikel/tambah`, uji submit kosong (pastikan muncul pesan error tanpa mereset field), lalu simpan data artikel.
2. Cek data yang tersimpan di `http://localhost/lab10_php_oop/artikel/index`.
3. Buka `http://localhost/lab10_php_oop/artikel/ubah?id=<id>`, ubah data, lalu pastikan perubahan tersimpan].
4. Uji rute tidak valid (misalnya `/admin/rahasia`) dan pastikan muncul `404`.

## dokumentasi latihan
1.<img width="964" height="628" alt="1" src="https://github.com/user-attachments/assets/27040851-7192-4c24-8a04-589d846678b7" />

2.<img width="1061" height="606" alt="Tangkapan Layar 2026-12-26 pukul 16 07 23" src="https://github.com/user-attachments/assets/150e433a-d596-49e7-895e-4fb3452377e2" />
<img width="916" height="505" alt="Tangkapan Layar 2026-12-26 pukul 16 08 20" src="https://github.com/user-attachments/assets/31390f61-bc1b-436a-80a4-3d19251f6317" />

3.<img width="858" height="434" alt="3a" src="https://github.com/user-attachments/assets/068e3969-5da5-4d58-9f42-a06c3c481f70" />
<img width="1332" height="536" alt="3" src="https://github.com/user-attachments/assets/98f0ddec-83b6-4b5e-b542-2ec90528b9db" />

4.<img width="837" height="502" alt="Tangkapan Layar 2026-12-26 pukul 18 14 46" src="https://github.com/user-attachments/assets/dd9015b8-c992-4d09-b338-05ace367480d" />



## Kendala & Solusi
- **Ketidaksesuaian key konfigurasi PDO:** Key di `config.php` (`username`, `password`, `db_name`) berbeda dengan yang dibaca `Database.php` (`dbname`, `charset`, `user`, `pass`), yang memicu warning dan `PDOException`. Solusi: menyelaraskan key / menambahkan fallback `??` di konstruktor `Database.php`
- **Parse error di `tambah.php`:** Sempat terjadi baris/instansiasi duplikat yang memicu syntax error. Solusi: merapikan blok inisialisasi dan menyimpan ulang file
- **Warning editor vs runtime:** Peringatan variabel `$config` di VS Code muncul karena file modul di-include melalui router `index.php`; pengujian dilakukan langsung di browser.
