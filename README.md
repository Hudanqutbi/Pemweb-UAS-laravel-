# RestoRasa - Website Reservasi Restoran

Aplikasi website reservasi restoran yang dibangun menggunakan Laravel dan MySQL.

## Teknologi
- PHP
- Laravel
- MySQL
- HTML, CSS, JavaScript
- Composer

## Persyaratan
- PHP sesuai versi yang didukung project
- Composer
- MySQL
- Git

## Cara Instalasi

1. Clone repository:

   ```bash
   git clone https://github.com/Hudanqutbi/Pemweb-UAS-laravel-.git
   ```

2. Masuk ke folder project:

   ```bash
   cd Pemweb-UAS-laravel-
   ```

3. Install dependency:

   ```bash
   composer install
   ```

4. Buat file konfigurasi:

   ```bash
   cp .env.example .env
   ```

   Untuk Windows PowerShell, gunakan:

   ```powershell
   Copy-Item .env.example .env
   ```

5. Buat application key:

   ```bash
   php artisan key:generate
   ```

6. Buat database MySQL dengan nama `laravel`.

7. Sesuaikan konfigurasi database pada file `.env`.

8. Jalankan migration dan seeder:

   ```bash
   php artisan migrate --seed
   ```

9. Jalankan server Laravel:

   ```bash
   php artisan serve
   ```

10. Buka website:

    http://127.0.0.1:8000

## Fitur Aplikasi
- Registrasi pelanggan
- Login pelanggan
- Reservasi meja
- Melihat daftar meja
- Melihat menu makanan dan minuman
- Melihat paket makanan
- Pemesanan menu
- Checkout pesanan
- Perhitungan diskon otomatis
- Konfirmasi pesanan

## Database
Database menggunakan MySQL. Struktur tabel dibuat melalui Laravel Migration dan data awal disediakan melalui Seeder.
