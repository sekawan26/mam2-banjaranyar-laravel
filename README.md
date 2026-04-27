# MAM 2 Banjaranyar — Laravel

Website resmi **Madrasah Aliyah Muhammadiyah 2 Banjaranyar** (`mam2banjaranyar.sch.id`), dibangun dengan Laravel 11 + Filament v3 + Tailwind CSS. Versi ini adalah **alternatif PHP** dari [versi Next.js](https://github.com/sekawan26/school-website) untuk deploy ke shared hosting cPanel yang tidak mendukung Node.js.

## Fitur

### Halaman Publik
- Beranda (hero, program, berita terbaru, galeri)
- Profil (visi, misi, sejarah, kontak)
- Program pendidikan
- Guru & Karyawan
- Berita (list + detail)
- Galeri foto
- PPDB online (form pendaftaran)
- Kontak (form pesan)

### Admin Dashboard (`/admin`)
- Dibangun dengan **Filament v3** — CRUD lengkap dengan search, filter, sorting, image upload.
- Modul:
  - **Konten**: Berita, Program, Galeri
  - **SDM**: Guru, Karyawan
  - **Akademik**: Siswa, Mata Pelajaran
  - **Inbox**: PPDB (pendaftar), Pesan masuk (dengan badge notifikasi)
  - **Pengaturan**: Profil Sekolah

## Tech Stack

| Layer | Teknologi |
|---|---|
| Backend | Laravel 11, PHP 8.2+ |
| Admin Panel | Filament v3 (Livewire 3) |
| Frontend | Blade + Tailwind CSS + Alpine.js |
| Database | MySQL (prod) / SQLite (dev) |
| Asset Bundler | Vite |

## Setup Lokal

Prasyarat: PHP 8.2+, Composer 2, Node.js 20+, SQLite (atau MySQL).

```bash
git clone https://github.com/sekawan26/mam2-banjaranyar-laravel.git
cd mam2-banjaranyar-laravel

composer install
npm install

cp .env.example .env
php artisan key:generate

# Kalau pakai SQLite (default untuk dev):
# Edit .env → set DB_CONNECTION=sqlite dan hapus DB_HOST/DATABASE/USERNAME/PASSWORD
touch database/database.sqlite

php artisan migrate --seed

# Jalankan dev server
npm run dev &
php artisan serve
```

Buka:
- `http://127.0.0.1:8000/` — halaman publik
- `http://127.0.0.1:8000/admin` — admin panel

**Kredensial admin default:**
- Email: `admin@mam2banjaranyar.sch.id`
- Password: `admin123`

> ⚠️ Wajib ganti password setelah deploy ke production.

## Scripts

| Perintah | Keterangan |
|---|---|
| `composer dev` | Dev server + queue + logs + vite (concurrent) |
| `php artisan serve` | Hanya PHP server |
| `npm run dev` | Vite hot reload |
| `npm run build` | Build asset untuk production |
| `php artisan migrate:fresh --seed` | Reset DB + seed ulang |
| `./vendor/bin/pint` | Format PHP code (Laravel Pint) |
| `php artisan test` | Jalankan test |

## Struktur Folder

```
app/
├── Filament/              # Resource admin panel
│   ├── Pages/
│   │   └── ManageSchoolProfile.php
│   └── Resources/
│       ├── NewsResource.php
│       ├── TeacherResource.php
│       ├── ...
├── Http/Controllers/PublicController.php  # Controller halaman publik
├── Models/                # Eloquent models (11 model)
└── Providers/Filament/AdminPanelProvider.php

database/
├── migrations/            # 11 migration (users + school_profiles + 9 lainnya)
└── seeders/DatabaseSeeder.php

resources/views/
├── layouts/public.blade.php
├── public/                # 9 halaman publik
└── filament/pages/

routes/web.php             # Route publik
```

## Deploy ke Production

Baca panduan lengkap di [DEPLOY-CPANEL.md](./DEPLOY-CPANEL.md). Ringkasan:

1. Build asset di laptop: `composer install --no-dev -o && npm ci && npm run build`.
2. Upload ke cPanel via SSH/SFTP/ZIP.
3. Buat MySQL DB + user di cPanel.
4. Isi `.env` di server.
5. `php artisan migrate --seed`.
6. Arahkan DocumentRoot ke `public/`.
7. Cache: `php artisan config:cache && route:cache && view:cache`.

## Security Checklist (sebelum live)

- [ ] `APP_ENV=production` dan `APP_DEBUG=false` di `.env`
- [ ] `APP_KEY` sudah di-generate
- [ ] Password admin default sudah diganti
- [ ] Isi `SESSION_DOMAIN` jika pakai subdomain
- [ ] Backup database aktif (cPanel Backup Wizard)
- [ ] HTTPS aktif (AutoSSL cPanel)

## Lisensi

Proprietary — dibuat untuk MAM 2 Banjaranyar.
