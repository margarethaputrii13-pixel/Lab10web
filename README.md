# Lab10Web — Aplikasi Modular PHP OOP

nama:margarretha futri irwan
kelas:1253E
nim:312510337

Aplikasi web modular berbasis PHP OOP dengan router whitelist (`PATH_INFO`), clean URL (`mod_rewrite`), template terpisah, dan operasi CRUD artikel menggunakan PDO[cite: 3, 14].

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
- `class/` — `Database.php`, `Form.php`[cite: 3]
- `module/artikel/` — `index.php`, `tambah.php`, `ubah.php`[cite: 3]
- `template/` — `header.php`, `sidebar.php`, `footer.php`[cite: 3]
- `config.php` — Konfigurasi koneksi database[cite: 3, 11]
- `index.php` — Front controller / router whitelist berbasis `PATH_INFO`[cite: 3, 14]
- `.htaccess` — Aturan rewrite URL[cite: 3]
- File latihan pendukung — `mobil.php`, `form_input.php`, `proses_form.php`, `mahasiswa.php`, `tambah_user.php`[cite: 3]

## Daftar Route
- `GET /artikel/index` — Menampilkan daftar artikel[cite: 3, 14]
- `GET|POST /artikel/tambah` — Form tambah artikel dan validasi input[cite: 3, 13, 14]
- `GET|POST /artikel/ubah?id=<id>` — Form ubah artikel dan validasi input[cite: 8, 9, 14]
- Route di luar whitelist — Mengembalikan `404`[cite: 3, 14]

## Langkah Pengujian
1. Buka `http://localhost/lab10_php_oop/artikel/tambah`, uji submit kosong (pastikan muncul pesan error tanpa mereset field), lalu simpan data artikel[cite: 1, 13, 14].
2. Cek data yang tersimpan di `http://localhost/lab10_php_oop/artikel/index`[cite: 13, 14].
3. Buka `http://localhost/lab10_php_oop/artikel/ubah?id=<id>`, ubah data, lalu pastikan perubahan tersimpan[cite: 8, 9, 14].
4. Uji rute tidak valid (misalnya `/admin/rahasia`) dan pastikan muncul `404`[cite: 3, 14].

## Kendala & Solusi
- **Ketidaksesuaian key konfigurasi PDO:** Key di `config.php` (`username`, `password`, `db_name`) berbeda dengan yang dibaca `Database.php` (`dbname`, `charset`, `user`, `pass`), yang memicu warning dan `PDOException`. Solusi: menyelaraskan key / menambahkan fallback `??` di konstruktor `Database.php`[cite: 10, 11, 12, 14].
- **Parse error di `tambah.php`:** Sempat terjadi baris/instansiasi duplikat yang memicu syntax error. Solusi: merapikan blok inisialisasi dan menyimpan ulang file[cite: 2, 6, 7, 14].
- **Warning editor vs runtime:** Peringatan variabel `$config` di VS Code muncul karena file modul di-include melalui router `index.php`; pengujian dilakukan langsung di browser[cite: 3, 9, 10, 13, 14].
