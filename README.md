<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# Personal Portfolio — Laravel + TailwindCSS

Repository ini merupakan source code website portofolio pribadi yang dibangun menggunakan Laravel dan TailwindCSS. Website ini digunakan untuk menampilkan profil, pengalaman, keahlian, proyek yang pernah dikerjakan, serta sebagai media profesional untuk kebutuhan akademik maupun industri.

## Fitur Utama
- Responsive UI dengan TailwindCSS
- Animasi halus (Intersection Observer + CSS)
- Section tentang, keahlian, proyek, dan kontak
- Struktur kode rapi sesuai standar Laravel
- Mudah dikembangkan dan dikustomisasi

## Teknologi yang Digunakan
- Laravel 10
- TailwindCSS 3
- Blade Templating
- JavaScript (Intersection Observer)
- Vite Asset Bundler

## Cara Menjalankan (Local)
```bash
git clone https://github.com/dpw17/personal-portfolio-laravel.git
cd personal-portfolio-laravel
composer install
npm install && npm run dev
cp .env.example .env
php artisan key:generate
php artisan serve
