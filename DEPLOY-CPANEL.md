# Panduan Deploy — MAM 2 Banjaranyar (Laravel) ke cPanel

Panduan ini khusus untuk hosting shared cPanel yang mendukung PHP 8.2+ dan MySQL (misal Rumahweb, Niagahoster, Hostinger, Domainesia).

> **Aplikasi ini tidak butuh Node.js di server.** Node.js hanya dipakai saat build aset (di laptop Anda). Server hanya menjalankan PHP.

## Prasyarat

- Akun cPanel dengan PHP **8.2 atau lebih baru** (cek di **Select PHP Version**).
- Akses **SSH** atau **File Manager** (SSH sangat direkomendasikan).
- Database **MySQL/MariaDB**.
- Laptop Anda harus punya: PHP 8.2+, Composer, Node.js 20+ (untuk build).

## Ringkasan Arsitektur Deploy

```
Laptop Anda                               cPanel Server
-----------                               ------------
git clone                                 DocumentRoot = ~/public_html
composer install  →  vendor/
npm ci && npm run build  →  public/build/
---- upload semua file ---->
                                          ~/mam2-app/         ← app Laravel
                                          ~/public_html/      ← folder publik
                                          (sudah di-symlink)
```

---

## Langkah 1 — Build di Laptop

```bash
git clone https://github.com/sekawan26/mam2-banjaranyar-laravel.git
cd mam2-banjaranyar-laravel

# PHP dependencies — production only
composer install --no-dev --optimize-autoloader

# Build assets (CSS + JS)
npm ci
npm run build
```

Sekarang folder `vendor/` dan `public/build/` sudah siap.

## Langkah 2 — Siapkan Database di cPanel

1. Login cPanel → **MySQL® Databases**.
2. **Create New Database**: nama `mam2` (akan jadi `cpaneluser_mam2`).
3. **Add New User**: username `mam2user` (akan jadi `cpaneluser_mam2user`) + password kuat.
4. **Add User To Database**: pilih user & database → centang **ALL PRIVILEGES**.
5. Catat: `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` (password jangan share ke siapa pun).

## Langkah 3 — Upload ke Server

### Opsi A: SSH + Git (direkomendasikan)

```bash
ssh user@server.rumahweb.co.id
cd ~
git clone https://github.com/sekawan26/mam2-banjaranyar-laravel.git mam2-app
cd mam2-app

# Install composer deps di server (kalau composer tersedia)
composer install --no-dev --optimize-autoloader

# Kalau composer TIDAK ada di server, upload folder vendor/ dari laptop via SFTP/rsync:
# rsync -avz ./vendor/ user@server:~/mam2-app/vendor/
```

### Opsi B: Upload via File Manager

1. Di laptop: `zip -r mam2-app.zip . -x ".git/*" "node_modules/*"`
2. Upload `mam2-app.zip` ke `~/mam2-app/` via File Manager → Extract.

## Langkah 4 — Konfigurasi `.env`

```bash
cd ~/mam2-app
cp .env.example .env
nano .env
```

Edit nilai berikut:

```env
APP_NAME="MAM 2 Banjaranyar"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://mam2banjaranyar.sch.id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cpaneluser_mam2
DB_USERNAME=cpaneluser_mam2user
DB_PASSWORD=isi_password_anda
```

Generate APP_KEY:

```bash
php artisan key:generate
```

## Langkah 5 — Migrate & Seed

```bash
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
```

Ini membuat semua tabel dan mengisi data awal (admin user, profil sekolah, berita, program, dsb).

**Admin default:** `admin@mam2banjaranyar.sch.id` / `admin123` — **WAJIB** diganti setelah login.

## Langkah 6 — Arahkan DocumentRoot ke `public/`

Ada dua cara; pilih salah satu.

### Cara A: Pindahkan isi `public/` ke `public_html/` dan edit `index.php`

1. Backup `public_html/` (kalau ada isinya):

   ```bash
   mv ~/public_html ~/public_html_old
   mkdir ~/public_html
   ```

2. Copy isi `public/` dari aplikasi ke `public_html/`:

   ```bash
   cp -R ~/mam2-app/public/. ~/public_html/
   ```

3. Edit `~/public_html/index.php`. Cari dua baris `require __DIR__...` dan ubah path-nya dari `../` menjadi menunjuk ke `~/mam2-app`:

   ```php
   // Sebelum:
   require __DIR__.'/../vendor/autoload.php';
   $app = require_once __DIR__.'/../bootstrap/app.php';

   // Sesudah:
   require __DIR__.'/../mam2-app/vendor/autoload.php';
   $app = require_once __DIR__.'/../mam2-app/bootstrap/app.php';
   ```

### Cara B: Symlink (hanya kalau cPanel Anda mengizinkan)

```bash
rm -rf ~/public_html
ln -s ~/mam2-app/public ~/public_html
```

> Beberapa hosting tidak mengizinkan symlink folder `public_html`. Kalau error, pakai Cara A.

### Cara C: Arahkan via `.htaccess` (hosting apache) di `~/public_html/`

Kalau Anda hanya punya akses ke File Manager dan tidak bisa rename `public_html`:

1. Upload **isi** folder `public/` ke `~/public_html/`.
2. Simpan folder lainnya (`app/`, `config/`, `database/`, `routes/`, `resources/`, `vendor/`, dll) **DI LUAR** `public_html` (mis. di `~/mam2-app/`).
3. Edit `~/public_html/index.php` sama seperti Cara A.

## Langkah 7 — Cache & Optimasi

```bash
cd ~/mam2-app
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan filament:cache-components
```

## Langkah 8 — Set Permissions

```bash
chmod -R 755 ~/mam2-app
chmod -R 775 ~/mam2-app/storage ~/mam2-app/bootstrap/cache
```

Kalau hosting pakai user group Apache berbeda, baca dokumentasi provider Anda.

## Langkah 9 — Domain

1. cPanel → **Domains** → tambahkan `mam2banjaranyar.sch.id` sebagai primary/addon.
2. Kalau belum, arahkan DNS dari registrar ke nameserver Rumahweb (biasanya `ns1.rumahweb.com` dan `ns2.rumahweb.com`).
3. Aktifkan SSL gratis via **AutoSSL** di cPanel.

## Langkah 10 — Test

Buka:

- `https://mam2banjaranyar.sch.id/` → harus tampil halaman beranda.
- `https://mam2banjaranyar.sch.id/admin` → halaman login Filament.

Login dengan:

- Email: `admin@mam2banjaranyar.sch.id`
- Password: `admin123`

Setelah login:

1. Ganti password (klik avatar → **Edit profile**).
2. Buka **Profil Sekolah** di sidebar Pengaturan → isi data sekolah yang sebenarnya.
3. Hapus data dummy (berita/guru/galeri) yang tidak relevan.

---

## Troubleshooting

| Gejala | Penyebab | Fix |
|---|---|---|
| `500 Error` + blank page | Belum `php artisan key:generate` atau cache lama | `php artisan key:generate`, lalu `php artisan config:clear` |
| Halaman putih, admin panel tidak muncul CSS | Belum `storage:link` atau path `APP_URL` salah | `php artisan storage:link` + cek `APP_URL` di `.env` |
| Error `SQLSTATE[HY000] [2002]` | DB_HOST salah | Rumahweb pakai `127.0.0.1` atau `localhost` |
| Error `Access denied for user` | Password / grants DB salah | Cek di **MySQL Databases**, user punya ALL PRIVILEGES |
| Error `SQLSTATE[42S02]: Base table not found` | Migrate belum dijalankan | `php artisan migrate --force` |
| Error `Target class [...] does not exist` | Autoload cache lama | `composer dump-autoload -o` |
| Halaman admin redirect ke `/admin/login` terus | User bukan admin | Di tinker: `User::where('email','...')->update(['is_admin'=>true])` |

## Update / Deploy Ulang

```bash
cd ~/mam2-app
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan queue:restart # kalau ada queue worker
```

Build assets di **laptop** lalu upload `public/build/` ke server:

```bash
# Di laptop:
npm run build
rsync -avz public/build/ user@server:~/mam2-app/public/build/
```

## Checklist Pasca-Deploy

- [ ] Halaman publik tampil dengan benar.
- [ ] Login admin berhasil, sidebar Filament muncul.
- [ ] Password default sudah diganti.
- [ ] Profil sekolah sudah diupdate.
- [ ] SSL aktif (https:// + gembok hijau).
- [ ] Backup database dijadwalkan di cPanel (**Backup Wizard**).
- [ ] `APP_DEBUG=false` di `.env`.

---

Untuk pertanyaan lanjutan, hubungi support hosting atau cek dokumentasi Laravel: https://laravel.com/docs/11.x/deployment
