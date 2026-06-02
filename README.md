# SMAK Santa Maria Malang Website

Website profil SMAK Santa Maria Malang yang dibangun menggunakan Laravel, Filament, dan Tailwind CSS.

Project ini terdiri dari:

* Website publik untuk pengunjung
* Panel admin berbasis Filament untuk mengelola seluruh konten website

Konten seperti berita, galeri, visi & misi, asrama, dan perguruan tinggi kerjasama dapat dikelola melalui panel admin tanpa perlu mengubah kode.

---

## Teknologi yang Digunakan

* PHP 8.3+
* Laravel 13
* Filament 4
* Livewire 3
* Tailwind CSS 4
* MySQL / MariaDB
* Spatie Laravel Settings
* Spatie Media Library
* Laravel Shield
* TomatoPHP CMS

---

## Fitur

### Frontend

* Beranda
* Visi & Misi
* Ekstrakurikuler
* Asrama
* Perguruan Tinggi Kerjasama
* Berita
* Detail Berita
* Galeri
* Kontak

### Backend

* Manajemen konten menggunakan Filament
* Pengaturan halaman beranda
* Pengaturan visi & misi
* Pengaturan asrama
* Pengaturan kontak
* Manajemen guru
* Manajemen perguruan tinggi kerjasama
* Upload media
* Role & Permission menggunakan Laravel Shield

---

## Struktur Konten

Website menggunakan satu tabel `posts` sebagai pusat manajemen konten.

Jenis konten dibedakan menggunakan kolom `type`.

Contoh:

* `news`
* `gallery`
* `extracurricular`
* `boarding`
* `page`

Pendekatan ini dipilih agar struktur database tetap sederhana dan mudah dikembangkan tanpa membuat banyak tabel dengan struktur yang serupa.

---

## Instalasi Development (DDEV)

### Menjalankan Project

```bash
git clone <repository-url>
cd sekolah

ddev start

ddev composer install
ddev pnpm install

cp .env.example .env

ddev artisan key:generate

ddev artisan migrate

ddev artisan migrate --path=database/settings

ddev artisan storage:link

ddev artisan db:seed
```

### Menjalankan Frontend

```bash
ddev pnpm run dev
```

### Build Asset

```bash
ddev pnpm run build
```

### Command yang Sering Digunakan

```bash
ddev artisan migrate

ddev artisan db:seed

ddev artisan shield:generate --all

ddev artisan optimize

ddev pint --dirty

ddev artisan test
```

---

## Instalasi Production

### Kebutuhan Server

* Ubuntu 24.04 LTS (atau setara)
* Nginx
* PHP 8.3+
* MySQL / MariaDB
* Composer
* Node.js
* PNPM

### Clone Project

```bash
git clone <repository-url>
cd sekolah
```

### Install Dependency

```bash
composer install --no-dev --optimize-autoloader

pnpm install
```

### Konfigurasi Environment

```bash
cp .env.example .env
```

Sesuaikan konfigurasi berikut:

```env
APP_NAME="SMAK Santa Maria Malang"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-sekolah.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=database_name
DB_USERNAME=database_user
DB_PASSWORD=database_password

FILESYSTEM_DISK=public
```

### Generate Key

```bash
php artisan key:generate
```

### Migrasi Database

```bash
php artisan migrate --force

php artisan migrate --path=database/settings --force
```

### Storage Link

```bash
php artisan storage:link
```

### Build Asset

```bash
pnpm run build
```

### Optimasi Laravel

```bash
php artisan optimize
```

---

## Konfigurasi Nginx

```nginx
server {
    listen 80;
    server_name your-domain.com;

    root /var/www/sekolah/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

---

## Permission Folder

Pastikan folder berikut dapat ditulis oleh web server:

```bash
storage/
bootstrap/cache/
```

Contoh:

```bash
sudo chown -R www-data:www-data storage bootstrap/cache

sudo chmod -R 775 storage bootstrap/cache
```

---

## Login Admin

Setelah menjalankan seeder:

| Role        | Email                                         | Password |
| ----------- | --------------------------------------------- | -------- |
| Super Admin | [admin@sekolah.web](mailto:admin@sekolah.web) | password |

URL Panel Admin:

```text
/panel/login
```

---

## Struktur Project

```text
app/
├── Filament/
├── Http/
├── Models/
├── Providers/
├── Settings/

database/
├── migrations/
├── settings/
├── seeders/

resources/
├── views/
├── css/
├── js/

routes/
└── web.php
```

---

## Database Utama

Tabel yang paling sering digunakan:

| Tabel               | Keterangan                       |
| ------------------- | -------------------------------- |
| posts               | Menyimpan seluruh konten website |
| categories          | Kategori konten                  |
| media               | File upload                      |
| teachers            | Data guru                        |
| university_partners | Perguruan tinggi kerjasama       |
| users               | User panel admin                 |
| settings            | Pengaturan website               |

---

## Media Management

Media yang dikelola melalui panel admin:

* Logo sekolah
* Video beranda
* Foto guru
* Logo perguruan tinggi kerjasama
* Thumbnail berita
* Foto galeri

Semua file disimpan menggunakan disk `public`.

Jangan lupa menjalankan:

```bash
php artisan storage:link
```

atau

```bash
ddev artisan storage:link
```

agar file dapat diakses dari browser.

---

## Role & Permission

Project menggunakan Laravel Shield untuk mengelola role dan permission.

Role utama:

* super_admin

Permission akan dibuat otomatis oleh Shield berdasarkan resource Filament yang tersedia.

---

## Cakupan Project

Project ini memenuhi kebutuhan website sekolah yang mencakup:

* Beranda
* Profil Sekolah
* Visi & Misi
* Ekstrakurikuler
* Asrama
* Berita
* Galeri
* Data Guru
* Perguruan Tinggi Kerjasama
* Panel Administrasi

---

## Catatan

Beberapa hal yang belum diimplementasikan:

* Contact form
* Queue worker
* Scheduled task
* Sitemap generator
* Public teacher directory

Fitur tersebut dapat ditambahkan di tahap pengembangan berikutnya.

---

## License

MIT
