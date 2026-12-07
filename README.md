# JB GARAGE — Marketplace Motor & Mobil Bekas (Laravel 12)

Proyek UAS Semester 3 — **Zamzam Firdaus (2500853)**, Pendidikan Sistem dan Teknologi Informasi.

Aplikasi ini adalah hasil migrasi proyek PHP native `jb_garage` ke framework **Laravel 12**
(MVC, Eloquent ORM, migration, seeder, Blade, Form Request, Policy, middleware, dan feature test).
Sumber: `jb_garage_new` (versi tanpa chatbot AI).

## Fitur

| Peran | Fitur |
|---|---|
| Tamu | Lihat katalog iklan (cari, filter, urut, pagination), detail iklan + galeri foto, daftar inspektor, form kontak |
| Pembeli | Chat & negosiasi harga dengan penjual (tawaran harga opsional), pesan diperbarui otomatis tiap 4 detik, badge pesan belum dibaca |
| Penjual / Admin | Pasang iklan (1–20 foto), dashboard statistik, tandai terjual, hapus iklan, balas chat pembeli, **rekap stok & riwayat unit terjual** |

## Teknologi

Laravel 12 · PHP 8.2+ · MySQL (atau SQLite) · Blade · Bootstrap 5 · JavaScript (fetch) · PHPUnit

## Instalasi

Kebutuhan: **PHP ≥ 8.2** (ekstensi `mbstring`, `fileinfo`, `pdo_mysql`, `curl`, `gd`/`zip`), **Composer**, dan MySQL (XAMPP sudah cukup).

```bash
# 1. Pasang dependensi
composer install

# 2. Siapkan environment
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate

# 3. Buat database kosong "jb_garage" lewat phpMyAdmin, cek DB_* di .env, lalu:
php artisan migrate --seed

# 4. Tautan folder foto unggahan (WAJIB, kalau tidak foto iklan tidak tampil)
php artisan storage:link

# 5. Jalankan
php artisan serve             # buka http://localhost:8000
```

Atau cukup `composer run setup` (langkah 1–4 sekaligus, setelah database dibuat).

> **Tanpa MySQL?** Di `.env` ganti `DB_CONNECTION=sqlite`, hapus baris `DB_HOST/PORT/DATABASE/USERNAME/PASSWORD`,
> lalu jalankan `touch database/database.sqlite` (Windows: `type nul > database\database.sqlite`) sebelum `migrate`.
>
> **Pakai XAMPP/Apache langsung?** Letakkan folder di `htdocs` lalu buka `http://localhost/<nama-folder>/public`.
> Semua URL (termasuk JavaScript) memakai base URL otomatis, jadi tetap jalan di subfolder.

### Akun demo (password semuanya `Demo1234`)

| Peran | Email |
|---|---|
| Penjual | penjual@jbgarage.test |
| Pembeli | pembeli@jbgarage.test |
| Pembeli 2 | pembeli2@jbgarage.test |

Seeder juga membuat 14 iklan, 6 inspektor (4 berstatus Tersedia), dan 3 contoh percakapan/negosiasi.
Seeder aman dijalankan berulang kali (`php artisan db:seed`) tanpa menggandakan data.
Reset total: `php artisan migrate:fresh --seed`.

## Fitur penjual: Terjual & Stok

Di **Dashboard Penjual → tab "Terjual & Stok"** penjual bisa melihat:

- stok **Motor** dan **Mobil** terpisah: Tersedia / Direview / Terjual
- total nilai penjualan, jumlah terjual bulan ini, dan stok yang masih tersedia
- riwayat unit terjual (foto, jenis, kota, harga, **tanggal terjual**), bisa difilter Motor/Mobil
- tombol **Aktifkan kembali** jika unit ternyata batal terjual (tanggal terjual otomatis dikosongkan)

Tanggal dicatat otomatis di kolom `listings.sold_at` saat iklan ditandai terjual (tombol "Tandai terjual" di Katalog Saya
atau halaman Pasang Iklan). Kartu statistik "Unit Terjual" juga ditambahkan di bagian atas dashboard.

**Sudah punya database dari versi sebelumnya?** Cukup jalankan `php artisan migrate`. Kolom `sold_at` ditambahkan dan
iklan lama berstatus Terjual diisi tanggalnya dari waktu update terakhir (data tidak hilang, tidak perlu `migrate:fresh`).

## Menjalankan test

```bash
php artisan test          # atau: vendor/bin/phpunit
```

35 test (SQLite in-memory) mencakup: registrasi & login, pembatasan peran,
katalog hanya iklan Aktif, upload 1–20 foto, validasi format/ukuran, hak akses ubah/hapus iklan, penghapusan file foto,
hitungan views, chat & tawaran harga, isolasi percakapan antar pengguna, form kontak, seeder, rekap stok/penjualan, dan migrasi `sold_at`.

## Struktur proyek

```
app/
  Http/Controllers/
    PageController.php           halaman Blade (beranda, jual, dashboard, chat)
    Auth/LoginController.php     login, logout        Auth/RegisterController.php  registrasi
    Api/ListingController.php    katalog, iklan saya, pasang/hapus iklan, tandai terjual, hitung views
    Api/ChatController.php       daftar chat, isi chat, kirim pesan/tawaran, jumlah belum dibaca
    Api/SalesController.php      rekap stok & riwayat terjual
    Api/ContactController.php    form kontak
  Http/Middleware/EnsureRole.php alias `role:penjual,admin`
  Http/Requests/                 validasi (pesan error berbahasa Indonesia)
  Http/Resources/ListingResource.php  bentuk JSON iklan
  Models/                        User, Listing, ListingImage, ListingView, Conversation, Message,
                                 Inspector, ContactMessage
  Policies/ListingPolicy.php     hanya pemilik/admin boleh ubah & hapus iklan
bootstrap/app.php                alias middleware + format error JSON untuk /api/*
database/migrations, factories, seeders
resources/views/                 layouts/app, partials/ (navbar, kartu inspektor), auth/, home, sell, dashboard, chat
public/assets/                   style.css, app.js, js/ (skrip per halaman), img/
routes/web.php                   semua route (halaman + /api/*)
tests/Feature/                   35 feature test
```

## Peta migrasi dari proyek lama

| Proyek PHP native | Laravel |
|---|---|
| `database.sql` | `database/migrations/*` + `database/seeders/*` |
| `config/db.php` (PDO) | `.env` + Eloquent |
| `api/bootstrap.php` (session, CSRF manual, helper JSON) | middleware Laravel (session, CSRF `VerifyCsrfToken`, `auth`, `throttle`) + `bootstrap/app.php` |
| `api/login/register/logout/me.php` | `Auth/*Controller` (form POST biasa + validasi server); user dikirim ke JS lewat `window.JB_USER` |
| `api/listings.php`, `view.php` | `Api/ListingController` + `ListingResource` + `ListingPolicy` |
| `api/chat.php` | `Api/ChatController` + `Conversation`/`Message` |
| `api/inspectors.php` | `Inspector::available()` dirender langsung di Blade (`partials/inspector-card`) |
| `api/contact.php` | `Api/ContactController` |
| `*.html`, `index.php` | `resources/views/*.blade.php` (satu layout + navbar bersama) |
| `uploads/` | `storage/app/public/listings` (disk `public` + `storage:link`) |
| `assets/*.js` | `public/assets/` (skrip inline tiap halaman dipindah ke `assets/js/`) |

Perubahan yang disengaja: kolom `users.nama_lengkap` menjadi `users.name` (konvensi Laravel); halaman login/register memakai
form POST + redirect (bukan fetch); endpoint `api/me`, `api/login`, `api/register`, `api/logout`, `api/inspectors` ditiadakan
karena fungsinya kini ditangani Laravel/Blade; halaman `dashboard` dan `jual` dilindungi middleware sehingga pembeli dialihkan ke beranda.

## Endpoint JSON (`/api/*`, memakai session + header `X-CSRF-TOKEN`)

| Method & path | Akses | Fungsi |
|---|---|---|
| `GET /api/listings` | publik | iklan berstatus Aktif |
| `POST /api/listings/{id}/view` | publik | catat kunjungan (hanya iklan Aktif) |
| `POST /api/contact` | publik, throttle | simpan pesan kontak |
| `GET /api/listings/mine` | penjual/admin | iklan saya + jumlah chat |
| `POST /api/listings` | penjual/admin | pasang iklan (multipart, `images[]` 1–20) |
| `GET /api/sales` | penjual/admin | rekap stok per jenis, nilai penjualan, riwayat terjual |
| `PATCH /api/listings/{id}/status` | pemilik/admin | Terjual ⇄ Aktif (mencatat/menghapus `sold_at`) |
| `DELETE /api/listings/{id}` | pemilik/admin | hapus iklan + foto |
| `GET /api/chat`, `/api/chat/unread`, `/api/chat/{id}?after=` | login | daftar, jumlah belum dibaca, isi percakapan |
| `POST /api/chat` | login | mulai (`listingId`) atau balas (`conversationId`), opsional `offer` |

Semua error `/api/*` berbentuk `{"success": false, "message": "..."}`.

## Catatan keamanan

Password di-hash (bcrypt), session di-regenerate saat login, CSRF aktif untuk semua request, login/register/kontak
dibatasi `throttle`, semua query lewat Eloquent (prepared statement), output di-escape di Blade dan JS, upload divalidasi
tipe & ukuran, percakapan hanya bisa diakses kedua pesertanya.
Untuk produksi: set `APP_ENV=production`, `APP_DEBUG=false`, dan arahkan document root ke folder `public/`.
