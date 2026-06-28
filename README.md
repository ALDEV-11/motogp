<p align="center">
  <a href="https://motogp.com" target="_blank">
    <img src="images/motogp.png" alt="MotoGP Logo" width="400">
  </a>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-11.x-red" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.2-blue" alt="PHP">
  <img src="https://img.shields.io/badge/license-MIT-green" alt="License">
</p>

## 📸 Screenshot

<p align="center">
  <img src="images/Screenshot 2026-06-29 at 2.25.51 AM.png" alt="Screenshot Aplikasi" width="800">
</p>

## Tentang MotoGP Ticket

Sistem pemesanan tiket MotoGP berbasis web yang dibangun menggunakan **Laravel 11**. Aplikasi ini memungkinkan pengguna untuk melihat jadwal balapan, memilih tiket, dan melakukan pemesanan secara online.

## Fitur

- Manajemen jadwal balapan MotoGP
- Pemilihan kategori tiket (VIP, Tribune, General Admission)
- Sistem pemesanan dan pembayaran
- Manajemen pengguna
- Dashboard admin
- Cetak e-ticket

## Persyaratan Sistem

- PHP >= 8.2
- Composer
- MySQL / MariaDB
- Node.js & NPM (untuk asset frontend)

## Instalasi

```bash
git clone https://github.com/username/motogp-ticket.git
cd motogp-ticket

cp .env.example .env
composer install
npm install && npm run build

php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## Lisensi

Project ini menggunakan lisensi MIT.
