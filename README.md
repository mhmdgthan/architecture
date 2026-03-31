# Architecture Web Design

Website company profile untuk jasa arsitektur, dibangun dengan Laravel 12 dan Tailwind CSS. Menampilkan portofolio proyek, layanan, dan halaman about, dilengkapi panel admin untuk manajemen konten.

## Tech Stack

- **Backend:** Laravel 12, PHP 8.2+
- **Frontend:** Tailwind CSS 4, Vite, AOS (Animate on Scroll)
- **Database:** SQLite (default) / MySQL
- **Package:** spatie/laravel-sitemap

## Fitur

**Publik**
- Halaman Home dengan hero carousel
- Halaman About
- Form kontak

**Admin Panel** (`/admin`)
- Manajemen Proyek (CRUD + upload PDF)
- Manajemen Layanan
- Manajemen Hero & About
- Inbox pesan kontak
- Pengaturan kontak & site settings
- Fitur pencarian konten

## Instalasi

```bash
git clone <repo-url>
cd architecture
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
npm install
npm run build
php artisan serve
```

Atau gunakan script setup otomatis:

```bash
composer run setup
```

## Development

```bash
composer run dev
```

Menjalankan Laravel server, queue worker, log watcher, dan Vite secara bersamaan.

## Login Admin

Setelah seeding, akses admin di `/login`. Kredensial default ada di `database/seeders/AdminUserSeeder.php`.

## Struktur Direktori Penting

```
app/Http/Controllers/
├── Admin/          # Controller panel admin
├── Auth/           # Autentikasi
├── HomeController.php
├── AboutController.php
└── ContactController.php

resources/views/
├── admin/          # Tampilan panel admin
├── home/           # Halaman publik
└── layouts/        # Layout utama (header, footer)
```

## Lisensi

MIT
