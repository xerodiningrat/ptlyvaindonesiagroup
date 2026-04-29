# PT LYVA INDONESIA GROUP

Website profil korporat PT LYVA INDONESIA GROUP, perusahaan induk digital Indonesia yang mengembangkan ekosistem layanan transaksi, komunitas reseller, integrasi merchant, dan perdagangan produk digital melalui brand LYVA Indonesia.

## Ringkasan

- Nama perusahaan: PT LYVA INDONESIA GROUP
- Tanggal berdiri: 28 April 2026
- Nomor AHU: AHU-A0849697.AH.01.30.TAHUN 2026
- Brand utama: LYVA Indonesia
- Unit bisnis: LYVA Indonesia, LYVA Community, LYVA Store

## Halaman Utama

- `/` - Profil utama perusahaan
- `/legalitas` - Informasi legalitas dan identitas resmi
- `/kemitraan` - Informasi kerja sama reseller, merchant API, komunitas, dan provider produk digital
- `/artikel/{slug}` - Artikel SEO dan penjelasan ekosistem LYVA

## Fokus Konten SEO

Website ini dibuat agar mesin pencari dan AI lebih mudah memahami:

- Apa itu PT LYVA INDONESIA GROUP
- Bidang usaha LYVA Indonesia
- Legalitas dan identitas perusahaan
- Ekosistem top up game, voucher digital, reseller, saldo, dan merchant API
- Peluang kemitraan produk digital bersama LYVA

## Teknologi

- Laravel 13
- PHP 8.4
- Blade template
- Sitemap dan robots.txt
- JSON-LD structured data untuk Organization, WebPage, Article, BreadcrumbList, dan FAQPage

## Setup Lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Jika menggunakan SQLite lokal, buat file berikut sebelum migrasi:

```bash
type nul > database/database.sqlite
```

## Catatan Keamanan

File `.env`, `vendor`, `node_modules`, dan database SQLite lokal tidak ikut disimpan ke repository.
