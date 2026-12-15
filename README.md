# Sistem Informasi Duatan Guest House (PBO, MVC, PDO)

Aplikasi admin guest house dengan PHP berorientasi objek, pola MVC, dan PDO.
Struktur database mengikuti ERD Tubes (ID berupa teks: K001, SW001, PB001, ...).
Tanpa framework dan tanpa Composer; semua class dimuat di `app/bootstrap.php`.

## Cara menjalankan (Laragon)
1. Salin folder `duatan-mvc` ke `C:\laragon\www\`.
2. Nyalakan Laragon (Start All), buka HeidiSQL, jalankan `database/database.sql`
   (File > Run SQL file). Database `db_duatan_guest_house` dibuat otomatis.
3. `config/config.php` sudah sesuai default Laragon (user `root`, password kosong, port 3306).
4. Buka `http://localhost/duatan-mvc/public/`.

Akun uji: **admin / admin123**.

## Fitur
Login/logout, dashboard, kamar (tambah, ubah, hapus), penyewa (daftar, tambah), sewa (tambah, selesaikan),
pembayaran (catat DP/Pelunasan, verifikasi atau tolak; admin pemverifikasi tercatat di `id_admin`).

## Struktur
```
config/         config.php (pengaturan DB)
database/       database.sql
public/         satu-satunya folder yang dibuka browser; tiap file memanggil satu method Controller
app/core/       Database, QueryBuilder, Model, Controller, Autentikasi, Aplikasi, Exceptions
app/models/     Pengguna (abstract), Admin, AturanPembayaran (interface), PembayaranDP, PembayaranPelunasan, Model per tabel
app/validators/ Validator (abstract) + validator per form
app/controllers/ Controller per fitur
app/views/      HTML saja (tanpa query)
app/helpers/    Tampilan (escape HTML, format rupiah/tanggal)
```
Alur: `public/kamar.php` -> `KamarController::daftar()` -> `KamarModel` -> View `kamar/daftar.php`.

## Penerapan materi
- **Class, object, constructor, encapsulation**: `Pengguna` (properti private + getter), `Database`, `Model`.
- **Inheritance**: semua Model turunan `Model`, Controller turunan `Controller`, validator turunan `Validator`, `Admin` turunan `Pengguna`.
- **Abstraction**: abstract class `Pengguna`, `Model`, `Controller`, `Validator`; interface `AturanPembayaran`.
- **Polymorphism**: `PembayaranDP` dan `PembayaranPelunasan` mengimplementasikan `periksa()` dengan aturan berbeda
  (DP harus lebih kecil dari sisa tagihan; Pelunasan harus sama dengan sisa tagihan). Dipilih di `PembayaranModel::aturanUntuk()`.
- **PDO**: `Database` (ERRMODE_EXCEPTION, emulate prepares off) dan prepared statement di seluruh query.
- **Query builder**: `QueryBuilder` (`pilih`, `gabung`, `dimana`, `urutkan`, `sisipkan`, `ubah`, `hapus`, dst). UPDATE/DELETE tanpa WHERE ditolak.
- **Exception handling**: `ValidasiException` (input salah), `DataException` (aturan bisnis dilanggar), `PDOException` (error database, dicatat ke log dan ditampilkan sebagai pesan ramah).
- **Validasi class**: `KamarValidator`, `PenyewaValidator`, `SewaValidator`, `PembayaranValidator` (template method di `Validator`).
- **Transaksi database**: `SewaModel::tambah()` dan `PembayaranModel::tambah()` memakai `beginTransaction`/`commit`/`rollBack`; ID baru dibuat dengan `SELECT ... FOR UPDATE`.
- **Keamanan**: password di-hash (`password_verify`), output di-escape (`e()`), token CSRF di semua form POST, aksi hapus/verifikasi/selesai hanya lewat POST, `session_regenerate_id` saat login.

## Daftar uji manual
1. Login salah, lalu login `admin` / `admin123`.
2. Kamar: tambah (coba nomor kembar dan harga kosong), ubah, hapus kamar baru, hapus kamar yang dipakai sewa (harus ditolak dengan pesan).
3. Penyewa: tambah dengan nomor HP salah, lalu benar; coba nomor identitas yang sudah ada.
4. Sewa: tambah, coba kamar yang sama dua kali, klik Selesaikan.
5. Pembayaran: catat DP dengan jumlah sama dengan sisa (harus ditolak), catat Pelunasan dengan jumlah salah (ditolak), lalu yang benar; verifikasi dan tolak; cek kolom "Diproses Oleh" dan angka dashboard.

## Catatan
- Kolom `bukti_transfer` belum dipakai di form (upload berkas belum dibuat).
- Folder `public/images/` untuk gambar tipe kamar (nama berkas ada di kolom `gambar`, mis. `standard.jpg`).
- Set `debug` ke `false` di `config.php` jika ingin menyembunyikan pesan error PHP.
