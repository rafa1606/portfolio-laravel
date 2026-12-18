# Portfolio Laravel

Website portfolio pribadi dengan panel admin untuk mengelola project, kategori, skill, dan pesan masuk. Proyek ini dibuat sebagai praktikum Pemrograman Web Lanjut (PPWL) sekaligus bahan UAS, dan mencakup materi Pertemuan 8 sampai 14.

- Nama: Rafa Irhamniyansyah Achmad
- NIM: 25/557712/SV/26222
- Kelas: B1, TRPL, Sekolah Vokasi UGM
- Domain: portfolio pribadi (project, galeri, skill, kontak)
- Video demo: https://youtu.be/BOZKPGPb0uc

## Teknologi

Laravel 13, PHP 8.3, MySQL/MariaDB, Blade, Tailwind CSS v4 dengan Vite, Laravel Breeze (autentikasi), Laravel Sanctum, dan Docker Compose. Font (Newsreader, Inter, JetBrains Mono) dipasang lewat npm, tanpa CDN.

## Fitur

Pengunjung:

- Halaman Home berisi hero, bagian Tentang, project unggulan, skill, serta pengalaman dan prestasi.
- Daftar project dengan pencarian, filter kategori dan teknologi, pengurutan, dan paginasi (9 project per halaman) yang mempertahankan query string.
- Halaman detail project dengan galeri gambar, tautan demo, dan tautan repository.
- Form kontak dengan validasi dan batas 3 kiriman per menit. Kiriman ke-4 dijawab 429.
- Tema gelap sebagai tampilan utama, dengan tombol untuk beralih ke tema terang.

Admin (`/admin`, wajib login dengan role admin):

- Dashboard ringkasan: jumlah project, kategori, skill, dan pesan belum dibaca.
- CRUD project dengan upload thumbnail, galeri gambar, kategori, dan teknologi.
- CRUD kategori, ubah level skill, dan kotak masuk pesan kontak.
- Modul Posts (CRUD artikel dengan soft delete dan restore), khusus admin.

Di balik layar:

- REST API JSON dengan rate limiting 60 permintaan per menit.
- Cache untuk data Home dan dropdown kategori. Cache dihapus otomatis saat kategori berubah.
- Queue database untuk notifikasi pesan kontak, dikerjakan oleh queue worker.
- 51 Feature Test.

## Pemetaan materi

| Pertemuan | Materi | Di proyek ini |
| --- | --- | --- |
| 8 | Seeder dan Pagination | `PortfolioSeeder`, `RealProjectSeeder`, paginasi project |
| 9 | Authentication dan Middleware | Login Breeze, registrasi ditutup, middleware `admin` |
| 10 | Dashboard, Upload, Gallery | Dashboard admin, upload thumbnail, galeri project |
| 11 | Search, Filter, Sorting | Pencarian, filter kategori dan teknologi, pengurutan |
| 12 | REST API dan Rate Limiting | `/api/*` dengan `throttle`, throttle form kontak |
| 13 | Cache dan Queue | Cache Home dan kategori, job `SendContactNotification` |
| 14 | Testing dan Deployment | Feature Test, Dockerfile, Docker Compose |

## Field khusus domain

Project portfolio memiliki field `project_url` (demo), `repository_url`, `project_date`, `status` (draft atau published), dan `is_featured`. Field ini dilacak dari migration, `$fillable` pada model `Project`, validasi di `ProjectController`, form admin, sampai halaman detail publik.

## ERD

```mermaid
erDiagram
    CATEGORIES ||--o{ PROJECTS : "mengelompokkan"
    PROJECTS ||--o{ PROJECT_IMAGES : "memiliki galeri"
    PROJECTS ||--o{ PROJECT_TECHNOLOGY : "memakai"
    TECHNOLOGIES ||--o{ PROJECT_TECHNOLOGY : "dipakai"

    CATEGORIES {
        bigint id PK
        string name
        string slug
    }
    TECHNOLOGIES {
        bigint id PK
        string name
        string slug
    }
    PROJECTS {
        bigint id PK
        bigint category_id FK
        string name
        string slug
        string short_description
        text description
        string thumbnail
        string status
        date project_date
        boolean is_featured
        string project_url
        string repository_url
    }
    PROJECT_IMAGES {
        bigint id PK
        bigint project_id FK
        string image
        string caption
        int sort_order
    }
    PROJECT_TECHNOLOGY {
        bigint project_id PK, FK
        bigint technology_id PK, FK
    }
    SKILLS {
        bigint id PK
        string name
        int level
    }
    CONTACTS {
        bigint id PK
        string name
        string email
        string subject
        text message
        boolean is_read
    }
    USERS {
        bigint id PK
        string name
        string email
        string password
        string role
    }
    POSTS {
        bigint id PK
        string title
        text content
        string status
        timestamp deleted_at
    }
```

Tabel `users` memakai kolom `role` (`admin` atau `user`) untuk membatasi akses panel admin. Tabel `posts` adalah modul artikel dari pertemuan sebelumnya dan berdiri sendiri.

## Instalasi lokal

Prasyarat: PHP 8.3, Composer, Node.js 22, dan MySQL (misalnya lewat Laragon).

```bash
git clone https://github.com/rafa1606/portfolio-laravel.git
cd portfolio-laravel
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Buat database `portofolio`, lalu sesuaikan nilai `DB_*` di `.env`. Atur juga `QUEUE_CONNECTION=database` dan `CACHE_STORE=database`. Kemudian:

```bash
php artisan migrate:fresh --seed
php artisan storage:link
npm run build
php artisan serve
```

`migrate:fresh --seed` mengisi 2 akun, data Posts, 22 project contoh (20 terbit dan 2 draft), serta dua project asli (KosKita dan Cleanesia) lengkap dengan gambarnya. Seeder project asli juga bisa dijalankan sendiri tanpa menghapus data lain:

```bash
php artisan db:seed --class=RealProjectSeeder
```

Untuk mengerjakan antrean, jalankan di terminal lain:

```bash
php artisan queue:work
```

Selama pengembangan, gunakan `npm run dev` sebagai pengganti `npm run build`. Hentikan `npm run dev` sebelum menjalankan demo dan hapus berkas `public/hot` bila tersisa, karena berkas itu membuat Laravel memuat aset dari server Vite.

## Akun admin contoh

Dibuat oleh seeder untuk lingkungan lokal:

| Email | Password | Role |
| --- | --- | --- |
| admin@example.com | password123 | admin |
| user@example.com | password123 | user |

Akun ini hanya untuk pengembangan. Registrasi publik ditutup, jadi admin baru dibuat lewat seeder atau tinker.

## Endpoint API

| Method | URL | Keterangan |
| --- | --- | --- |
| GET | `/api/projects` | Daftar project yang sudah terbit |
| GET | `/api/projects/{slug}` | Detail satu project |
| GET | `/api/categories` | Daftar kategori beserta jumlah project |
| GET | `/api/technologies` | Daftar teknologi |

Semua endpoint dibatasi 60 permintaan per menit per klien. Kelebihan permintaan dijawab dengan status 429.

## Pengujian

```bash
php artisan test
```

Suite berisi 51 test (SQLite in-memory): halaman publik, pencarian dan filter, akses admin, CRUD kategori dan invalidasi cache, form kontak dengan rate limit, autentikasi, serta API.

## Menjalankan dengan Docker

Berkas yang dipakai: `Dockerfile` (multi-stage: build aset dengan Node, lalu PHP 8.3 dengan Apache), `docker-compose.yml` (service `app`, `queue`, dan `db` dengan MariaDB 11.4), dan `.env.production` (tidak masuk Git).

1. Buat `.env.production` dengan isi: `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY` (hasil `docker run --rm portfolio-uji php artisan key:generate --show` setelah image dibangun), `APP_URL`, `DB_CONNECTION=mariadb`, `DB_HOST=db`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `MARIADB_ROOT_PASSWORD`, `MARIADB_DATABASE`, `MARIADB_USER`, `MARIADB_PASSWORD`, serta `SESSION_DRIVER`, `CACHE_STORE`, dan `QUEUE_CONNECTION` bernilai `database`. Nilai `DB_PASSWORD` dan `MARIADB_PASSWORD` harus sama.
2. Jalankan stack:

```bash
docker compose up -d --build
docker compose exec -u www-data app php artisan migrate --force
docker compose exec -u www-data app php artisan db:seed --class=PortfolioSeeder --force
docker compose exec -u www-data app php artisan db:seed --class=RealProjectSeeder --force
docker compose exec -u www-data app php artisan optimize
```

3. Buat akun admin dengan password sendiri:

```bash
docker compose exec -u www-data -e HOME=/tmp app php artisan tinker
```

Di tinker, jalankan `\App\Models\User::forceCreate([...])` dengan `role` bernilai `admin` dan password yang kamu pilih.

4. Buka `http://localhost:8012`.

## Catatan deployment

- Aplikasi berjalan di tiga container: web (Apache, port host 8012), queue worker, dan database. Data database dan folder `storage` (termasuk gambar unggahan) disimpan di volume Docker.
- Mode production: `APP_ENV=production`, `APP_DEBUG=false`, dan konfigurasi, route, view, serta event di-cache lewat `php artisan optimize`. Setelah `.env.production` diubah, jalankan `php artisan optimize:clear` di container lalu `optimize` lagi.
- Queue worker dijalankan dengan `--tries=3 --max-time=3600` dan otomatis hidup kembali bila berhenti.
- Deploy ulang: `git pull`, `docker compose up -d --build`, `php artisan migrate --force`, lalu `php artisan optimize`. Jangan memakai `docker compose down -v`, karena volume database dan unggahan ikut terhapus.
- Perintah artisan di container dijalankan dengan `-u www-data` agar berkas yang dibuat dimiliki pengguna web server.
- Proyek ini belum dipasang di server publik. Deployment didemonstrasikan dengan Docker Compose di laptop.