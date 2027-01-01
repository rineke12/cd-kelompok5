# Bengkel Motor Pak Darto

Aplikasi papan antrean servis motor. Proyek UAS Kelompok 5, PHP OOP dan MySQL. Semua data fiktif.

## Anggota dan fitur
| Anggota | Fitur | Model | Controller | View |
|---|---|---|---|---|
| Najwa Fikriani (24111068) | Papan antrean publik dan saringan status | `Aksi::tampilkan()`, `Servis::nomorPublik()` | `index.php` | `views/publik.php`, saringan di `js/script.js` |
| Naila Hanum Fakhri (24111057) | Tambah dan ubah servis, aturan 1 dan 2 | `Aksi::periksa()`, `simpan()`, `detail()` | `form.php`, `simpan.php` | `views/form.php`, validasi di `js/script.js` |
| Rineke Putri (24111049) | Kelola servis, ringkasan, hapus, aturan 3 | `Aksi::ringkasan()`, `hapus()`, `Servis::bolehDiubah()` | `admin.php`, `hapus.php` | `views/admin.php` |
| Akbar Ramadhani (24111043) | Login, logout, keamanan, halaman Tentang | `classes/Admin.php`, `keamanan.php` | `login.php`, `logout.php`, `tentang.php` | `views/login.php`, `views/tentang.php` |

## Aturan klien
1. Status hanya boleh maju: menunggu, dikerjakan, selesai.
2. Status selesai hanya bisa dipilih kalau biaya lebih dari 0.
3. Servis yang sudah selesai tidak bisa diubah atau dihapus.

## Cara memasang di laptop (XAMPP)
1. Salin folder `Bengkel_Motor_Pak_Darto` ke `C:/xampp/htdocs`.
2. Jalankan Apache dan MySQL di XAMPP.
3. Impor `bengkel.sql` lewat phpMyAdmin. Impor ulang akan menghapus data lama.
4. Salin `config.contoh.php` menjadi `config.php`, lalu isi:
   - host: `localhost`
   - user: `root`
   - pass: kosong (bawaan XAMPP)
   - nama: `bengkel_darto`
   - mode: `lokal`
5. Ganti `GANTI_PASSWORD` pada baris `$password` di `buat_admin.php`. File ini ada di zip pengumpulan, tidak di GitHub.
6. Buka `http://localhost/Bengkel_Motor_Pak_Darto/buat_admin.php` satu kali, lalu hapus file itu.
7. Buka `http://localhost/Bengkel_Motor_Pak_Darto/`, lalu login lewat menu Kelola Servis dengan username `admin`.

## Cara memasang di hosting
1. Buat database di panel hosting, lalu impor `bengkel_hosting.sql`.
2. Unggah semua file aplikasi ke folder `htdocs` domain, termasuk kedua file `.htaccess`.
3. Buat `config.php` berisi data database hosting dengan `"mode" => "hosting"`.
4. Buat akun admin lewat `buat_admin.php` satu kali, lalu hapus file itu.
5. Aktifkan SSL supaya website terbuka dengan https.

## Susunan MVC
- Model: folder `classes/`
- View: folder `views/`
- Controller: file PHP di folder utama

## Alamat website
https://bengkeldarto.my.id