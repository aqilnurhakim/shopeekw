# MallKita Laravel 12 Marketplace Sederhana

Proyek ini adalah revisi desain dari ecommerce marketplace sebelumnya. Alur sistem tetap dipertahankan, tetapi tampilan pembeli dan admin sudah dibuat berbeda.

Tampilan pembeli memakai gaya toko online umum: header pencarian, hero promo, kategori, product card, keranjang, checkout, riwayat pesanan, dan print struk. Tampilan admin memakai gaya panel operasional: sidebar gelap, dashboard statistik, tabel produk, tabel pesanan, data pembeli, dan manajemen status order.

## Fitur Utama

### Admin
- Login admin
- Dashboard statistik
- CRUD produk
- Kategori produk dari seeder
- Kelola stok produk
- Lihat semua pesanan pembeli
- Ubah status pesanan: pending, paid, processing, shipped, completed, cancelled
- Print struk thermal 80 mm
- Lihat data pembeli

### Pembeli
- Register dan login pembeli
- Halaman toko atau katalog produk
- Filter kategori dan pencarian produk
- Detail produk
- Keranjang belanja
- Checkout dengan alamat dan metode pembayaran
- Riwayat pesanan
- Detail pesanan
- Print struk thermal

## Revisi Desain

- Nama tampilan toko diubah menjadi MallKita.
- Halaman pembeli dibuat lebih mirip marketplace sederhana.
- Halaman admin dibuat berbeda dari toko, dengan sidebar gelap dan gaya dashboard.
- Product card dibuat lebih rapi dengan badge kategori, gambar, harga, stok, dan tombol beli.
- Dashboard admin dibuat lebih profesional dengan kartu statistik dan tabel operasional.
- Desain tetap tanpa Vite, npm, Bootstrap, atau Tailwind agar mudah dijalankan.

## Kebutuhan

- PHP 8.2 atau lebih baru
- Composer
- MySQL atau MariaDB

## Setup MySQL

Buat database:

```sql
CREATE DATABASE ecommerce_marketplace CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

## Cara Menjalankan

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Buka:

```text
http://127.0.0.1:8000
```

## Akun Demo

Admin:

```text
Email: admin@example.com
Password: password
```

Pembeli:

```text
Email: buyer@example.com
Password: password
```

## Konfigurasi .env MySQL

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce_marketplace
DB_USERNAME=root
DB_PASSWORD=
```

Jika MySQL Anda memakai password, isi bagian `DB_PASSWORD`.

## Struktur Menu

- `/` halaman toko
- `/login` login
- `/register` daftar pembeli
- `/admin/dashboard` dashboard admin
- `/admin/products` kelola produk
- `/admin/orders` kelola pesanan
- `/buyer/dashboard` dashboard pembeli
- `/keranjang` keranjang pembeli
- `/checkout` checkout
- `/pesanan` riwayat pesanan pembeli

## Catatan

- Desain utama berada di `public/css/marketplace.css`.
- Gambar produk memakai URL agar tidak perlu upload file terlebih dahulu.
- Jika muncul error permission storage, jalankan:

```bash
chmod -R 775 storage bootstrap/cache
```
