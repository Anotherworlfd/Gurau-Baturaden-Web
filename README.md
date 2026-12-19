# Gurau Baturraden — Sistem Informasi Reservasi & E-Ticketing Wisata

<img src="public/images/gurau/logo-gurau.png" alt="Tampilan Beranda" width="700">

Aplikasi web reservasi tiket masuk, paket wisata (*Outbound*, *Camping*, *Event/Makrab*), dan sewa tempat (*Gazebo*) untuk destinasi wisata alam **Gurau Baturraden**, dibangun menggunakan **Laravel 13** dan **CSS murni** (tanpa NPM/Vite) dengan dukungan **REST API (GET)** serta siap deploy ke **Vercel (FrankenPHP) + Railway (MySQL)**.

---

## Fitur Utama

### Customer & Pengunjung
- **Katalog & Beranda:** Tampilan hero, 3 kategori layanan (Tiket Masuk, Paket Wisata, Sewa Tempat), paket populer, pencarian & filter kategori, serta status ketersediaan gazebo secara real-time.
- **Autentikasi & Profil:** Login multi-identitas (Email / No. HP), mode login Pengguna/Admin, registrasi, edit profil, dan hapus akun.
- **Keranjang & Checkout 3-Langkah:** Tambah/ubah jumlah/centang item keranjang, checkout langsung (*single item*) maupun dari keranjang, pilih tanggal kunjungan, opsi bayar **Lunas / DP 50%**, metode **QRIS** & **Transfer BCA**, unggah bukti pembayaran, dan **E-Tiket Digital** (`BK-YYYYMMDD-XXXXXX`).
- **FAQ & Tanya Jawab (`/faq`):** Pelanggan dapat mengajukan pertanyaan, melihat jawaban, dan admin dapat menjawab langsung.

### Admin (`/admin`)
- **Dashboard KPI:** Ringkasan total pesanan, antrean verifikasi, pesanan terkonfirmasi, total pendapatan, dan panel 1-klik toggle status *Tersedia / Tidak Tersedia* untuk 4 gazebo.
- **Verifikasi Pembayaran:** Setujui pembayaran (menerbitkan kode booking `BK-...` secara transaksional dengan `lockForUpdate`), minta unggah ulang bukti, atau batalkan pesanan.
- **CRUD Produk Wisata:** Tambah, edit, dan hapus/nonaktifkan paket wisata & gazebo.

---
## Alur Bisnis

**Checkout & Pembayaran**
- Mendukung 2 jalur: *Direct Buy* (`/pesan/{slug}`) dan *Selected Cart* (hanya item tercentang di `/keranjang`)
- Total dihitung ulang di sisi server (`subtotal + admin_fee Rp1.000`); jika skema `dp_50`, `paid_amount = 50%` dari `total_amount`
- Kode pesanan acak anti-bentrok: `GR-YYYYMMDD-XXXXXX` (`Str::upper(Str::random(6))`)
- Customer memilih metode pembayaran (`qris` atau `transfer_bca`) dan mengunggah foto bukti bayar (JPG/PNG maks. 5 MB) ke `storage/app/public/payment_proofs`

**Status pesanan**

```text
menunggu_pembayaran → menunggu_verifikasi → dikonfirmasi (terbit E-Tiket BK-YYYYMMDD-XXXXXX)
                            │
                            ├──► perlu_perbaikan (admin kirim catatan → customer unggah ulang)
                            └──► dibatalkan (terkunci permanen)
```

## Pembagian Tugas Tim (4 Anggota)

| Anggota | Branch Fitur | Tanggung Jawab Utama | Endpoint REST API (`GET`) |
|---|---|---|---|
| **Muhammad Taqiy Mumtaz** | `feature/auth-database` & `api/users` | 6 Migration & Model utama, Seeder, Middleware (`admin` & `customer`), Auth, CRUD Profil, `auth-profile.css` | `GET /api/users` (`?role=customer\|admin`) |
| **Sifi Nuraeni** | `feature/katalog-wisata` & `api/katalog` | Beranda, Katalog Paket & Gazebo, Detail Produk, CRUD FAQ (`/faq`), `katalog-faq.css` | `GET /api/products` (`?kategori=...`) |
| **Atha Lalita Nursani** | `feature/keranjang-pembayaran` & `api/transaksi` | CRUD Keranjang, Checkout 3-Langkah, Pembayaran QRIS/BCA, Upload Bukti, E-Tiket Digital, `transaksi.css` | `GET /api/orders` (`?status=...`) |
| **Gideon Ompusunggu** | `feature/admin-dashboard` & `api/admin` | Dashboard KPI, Toggle Gazebo, Verifikasi/Tolak/Batal Pembayaran, CRUD Produk, `admin.css` | `GET /api/admin/summary` |

---

## Teknologi

- **Backend:** PHP 8.3+, Laravel 13, Eloquent ORM, MySQL
- **Frontend:** Laravel Blade + 5 file CSS flat (`base.css`, `auth-profile.css`, `katalog-faq.css`, `transaksi.css`, `admin.css`)
- **Deployment:** Vercel Container (FrankenPHP + Caddy) & Railway MySQL
- **Testing:** PHPUnit (`tests/Feature/GurauBookingFlowTest.php`) & Postman

---

## Instalasi Lokal (Laragon / XAMPP)

```bash
# 1. Clone repository
git clone https://github.com/Anotherworlfd/Gurau-Baturaden-Web.git
cd Gurau-Baturaden-Web

# 2. Install dependency PHP
composer install

# 3. Salin konfigurasi environment & buat APP_KEY
copy .env.example .env
php artisan key:generate
php artisan storage:link
```

Sesuaikan koneksi database di `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gurau_baturraden
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migrasi, seeder, dan server lokal:
```bash
php artisan migrate --seed
php artisan serve
```

### Akun Default (Seeder)
| Role | Email | Password |
|---|---|---|
| **Admin** | `admin@guraubaturraden.id` | `password123` | 
| **Customer** | `pengguna@example.com` | `password123` |

---

## Dokumentasi REST API (`GET`)

Seluruh endpoint API dibatasi **`throttle:60,1`** (60 request/menit), **`limit(50)`**, memakai validasi whitelist server-side (mengembalikan JSON `422` jika parameter tidak valid), dan tidak mengekspos data pribadi (password, email, nomor HP, maupun `booking_code` tiket).

| Method | Endpoint | Query Opsional | Keterangan |
|---|---|---|---|
| `GET` | `/api/users` | `?role=customer\|admin` | Daftar user (tanpa password/email) |
| `GET` | `/api/products` | `?kategori=tiket_masuk\|paket_wisata\|sewa_tempat` | Daftar produk wisata & gazebo |
| `GET` | `/api/orders` | `?status=menunggu_pembayaran\|menunggu_verifikasi\|perlu_perbaikan\|dikonfirmasi\|dibatalkan` | Daftar pesanan beserta item |
| `GET` | `/api/admin/summary` | — | Ringkasan KPI & jumlah produk aktif |

---

## Desain Database

| Tabel | Fungsi |
|---|---|
| `users` | Akun admin dan customer (`name`, `email`, `phone`, `role`, `password`) |
| `products` | Master tiket masuk, paket wisata, dan 4 gazebo (`slug`, `category`, `price`, `capacity`, `includes` JSON, `is_active`, `is_popular`) |
| `cart_items` | Keranjang belanja customer berbasis database (`user_id`, `product_id`, `quantity`, `visit_date`, `is_selected`) |
| `orders` | Header transaksi (`order_code`, `booking_code`, `visit_date`, `subtotal`, `admin_fee`, `total_amount`, `payment_scheme`, `paid_amount`, `payment_method`, `payment_proof_path`, `status`, `rejection_note`, `verified_by`, `verified_at`) |
| `order_items` | Detail item pesanan; nama dan harga disimpan sebagai snapshot saat checkout |
| `reviews` | Rating & ulasan pengunjung yang tampil di halaman beranda |
| `faqs` | Pertanyaan pengunjung/customer dan jawaban admin di `/faq` |
| `sessions`, `cache`, `jobs` | Session, cache, dan queue bawaan Laravel di database (mendukung container production stateless) |

## Pengujian Otomatis

```bash
php artisan test
```
---

## Deployment

- **Hosting:** Vercel (Container Runtime) dengan `Dockerfile.vercel`, `Caddyfile` (FrankenPHP), `.dockerignore`, dan `vercel.json`
- **Database:** Railway MySQL (`MYSQL_PUBLIC_URL`); migrasi & seeder dijalankan dari lokal dengan `$env:DB_URL="..." ; php artisan migrate --force --seed`
- **Environment production:** `APP_NAME`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY`, `APP_URL`, `DB_CONNECTION=mysql`, `DB_URL`, `SESSION_DRIVER=database`, `CACHE_STORE=database`, `LOG_CHANNEL=stderr`
- `trustProxies(at: '*')` aktif di `bootstrap/app.php` dan `php artisan storage:link` dijalankan saat build container
- `APP_KEY` dan `DB_URL` / password database tidak boleh masuk repository
- Penyimpanan file container bersifat sementara, sehingga foto bukti bayar yang diunggah akan terhapus saat *redeploy*

## Tim Pengembang

- **Muhammad Taqiy Mumtaz** (`109062500135`)
- **Silfi Nuraeni** (`109062500094`)
- **Gideon Ompusunggu** (`109062500085`)
- **Atha Lalita Nursani** (`109062500139`)

