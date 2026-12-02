# Dokumentasi Teknis — MUSPERIN (Museum Perkebunan Indonesia)

> Dokumen ini dibuat untuk keperluan **handover** kepada developer baru.

---

## 1. Gambaran Umum Project

### Fungsi Utama
Website resmi **Museum Perkebunan Indonesia (Musperin)** — sebuah CMS (Content Management System) untuk mengelola dan menampilkan informasi museum kepada publik, meliputi: koleksi museum, berita/artikel, kegiatan/event, profil organisasi, dan carousel homepage.

### Target Pengguna
| Peran | Deskripsi |
|-------|-----------|
| **Pengunjung (Public)** | Masyarakat umum yang mengakses informasi museum |
| **Owner** | Pemilik/pengelola tertinggi — akses penuh ke semua fitur admin termasuk manajemen akun |
| **Admin** | Pengelola konten — akses ke semua fitur konten & akun Staff, tidak bisa melihat akun Owner maupun mengubah/menghapus sesama Admin |
| **Staff** | Pengelola konten dasar — akses ke semua fitur konten, **tidak bisa** mengakses manajemen akun |

### Teknologi / Stack

| Komponen | Teknologi | Versi |
|----------|-----------|-------|
| Backend Framework | Laravel | 13.x |
| Bahasa | PHP | ≥ 8.4 |
| Database (Dev Lokal & Production) | MySQL | 8.0 (direkomendasikan) |
| Database (Testing Default) | SQLite (`:memory:`) & MySQL (`musperin_test`) | - |
| Frontend Build | Vite | 8.x (butuh Node.js ≥ 22.12 atau ^20.19) |
| Styling | Tailwind CSS v4 (dibundel via Vite) | 4.x |
| Frontend Library | JavaScript vanilla, Chart.js (dashboard admin) | - |
| Font | Google Fonts (Poppins, Playfair Display, Plus Jakarta Sans) | - |
| Icon | Font Awesome | 6.x |
| Testing | PHPUnit | 12.x |

---

## 2. Cara Menjalankan Project (Getting Started)

### Prasyarat
- **PHP** ≥ 8.4 (dengan ekstensi: `pdo_mysql`, `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`, `gd` dengan dukungan WebP, `exif`, `intl`). `composer.lock` memakai Symfony 8 yang mewajibkan PHP 8.4.
- **Composer** ≥ 2.x
- **Node.js** ≥ 22.12 LTS (atau ^20.19) & **npm** ≥ 10 — syarat Vite 8 / `laravel-vite-plugin` 3
- **MySQL** 8.0 (untuk development lokal & production; mis. via MySQL Community Server, Laragon, XAMPP, DBngin, Herd Pro, atau `docker compose up -d`)
- **Git**

### Setup Database MySQL Lokal

Sebelum menjalankan migrasi, pastikan layanan MySQL berjalan di port `3306` dan buat dua database kosong:
- `musperin` — untuk development harian di browser.
- `musperin_test` — khusus untuk menjalankan automated test di MySQL (`phpunit.mysql.xml`) agar data development utama tidak terhapus oleh `RefreshDatabase`.

```sql
CREATE DATABASE IF NOT EXISTS musperin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS musperin_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Contoh lewat terminal CLI MySQL (jika `mysql` ada di `PATH` dan user `root` tanpa password):

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS musperin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; CREATE DATABASE IF NOT EXISTS musperin_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Pastikan ekstensi `pdo_mysql` aktif di PHP yang Anda gunakan (mis. Laravel Herd):

```bash
php -m | grep -i pdo_mysql
```

Lalu sesuaikan bagian database di file `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=musperin
DB_USERNAME=root
DB_PASSWORD=
```

> **Penting:** Jika sebelumnya config pernah di-cache, jalankan `php artisan config:clear` setelah mengubah `.env`.

### Langkah Setup Project

```bash
# 1. Clone repository
git clone <repo-url> musperin
cd musperin

# 2. Install dependency PHP
composer install

# 3. Copy file environment
cp .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Pastikan database MySQL `musperin` sudah dibuat & kredensial `.env` sudah sesuai

# 6. Jalankan migrasi & seeder ke MySQL
php artisan migrate
php artisan db:seed
# Opsional untuk pengembangan: php artisan db:seed --class=DemoContentSeeder

# 7. Buat symbolic link untuk storage
php artisan storage:link

# 8. Install dependency Node.js & build asset
npm install
npm run build
```

### Menjalankan Development Server

```bash
# Cara cepat (menjalankan semua service sekaligus):
composer dev
# Ini menjalankan: php artisan serve, queue:listen, pail (log), dan vite secara bersamaan

# Atau jalankan manual satu per satu:
php artisan serve          # Backend di http://localhost:8000
npm run dev                # Vite dev server (hot reload)
# Catatan: php artisan queue:listen bersifat opsional karena saat ini belum ada job asinkron
```

### Build Production

```bash
npm run build
```

### Konfigurasi Environment Variable (.env)

| Variable | Deskripsi | Contoh |
|----------|-----------|--------|
| `APP_NAME` | Nama aplikasi | `Musperin` |
| `APP_ENV` | Environment | `local` / `production` |
| `APP_DEBUG` | Mode debug | `true` / `false` |
| `APP_URL` | URL aplikasi | `http://localhost` |
| `DB_CONNECTION` | Driver database | `mysql` / `sqlite` |
| `DB_HOST` | Host database | `127.0.0.1` |
| `DB_PORT` | Port database | `3306` |
| `DB_DATABASE` | Nama database | `musperin` |
| `DB_USERNAME` | Username DB | `root` |
| `DB_PASSWORD` | Password DB | `****` |
| `SESSION_DRIVER` | Driver session | `database` |
| `QUEUE_CONNECTION` | Driver queue | `database` |
| `CACHE_STORE` | Driver cache | `database` |
| `FILESYSTEM_DISK` | Disk penyimpanan file | `local` |
| `TRUSTED_PROXIES` | Isi `*` atau daftar IP proxy **hanya** jika di belakang reverse proxy / load balancer / CDN (Cloudflare). Kosongkan jika tidak. | `*` |
| `ADMIN_DEFAULT_USERNAME` | Username owner pertama yang dibuat `db:seed` | `admin` |
| `ADMIN_DEFAULT_PASSWORD` | Password owner pertama. Wajib ≥ 12 karakter di luar `local`/`testing` | `****` |
| `LOG_STACK` / `LOG_LEVEL` | Rotasi & level log. Produksi: `daily` / `warning` | `daily` |

> **Catatan:** Di `APP_ENV=local`/`testing`, bila `ADMIN_DEFAULT_PASSWORD` kosong, seeder membuat owner `admin` dengan password `changeme123`. Di environment lain seeder **menolak berjalan** tanpa password kuat. Kredensial dibaca lewat `config('app.admin_default')`, sehingga tetap terbaca setelah `config:cache`.

---

## 3. Struktur Folder dan File

```
musperin/
├── app/
│   ├── Console/Commands/
│   │   └── PruneOldData.php          # Artisan command: hapus data lama (visitor & audit log)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/                # Controller panel admin
│   │   │   │   ├── AuthController.php        # Login, logout, rate limiting
│   │   │   │   ├── DashboardController.php   # Dashboard & statistik visitor
│   │   │   │   ├── CollectionController.php  # CRUD koleksi museum
│   │   │   │   ├── NewsController.php        # CRUD berita (+ gambar, tag, subsection)
│   │   │   │   ├── ActivityController.php    # CRUD kegiatan/event
│   │   │   │   ├── CarouselController.php    # CRUD carousel homepage
│   │   │   │   ├── AccountController.php     # CRUD akun admin (role-based)
│   │   │   │   ├── AuditLogController.php    # Histori perubahan data
│   │   │   │   ├── ProfileController.php     # Halaman profil (index)
│   │   │   │   └── Profile/                  # Sub-controller profil
│   │   │   │       ├── HistoryController.php
│   │   │   │       ├── VisionController.php
│   │   │   │       ├── OrgMemberController.php
│   │   │   │       ├── LocationController.php
│   │   │   │       ├── AchievementController.php
│   │   │   │       └── PartnerController.php
│   │   │   └── User/                 # Controller halaman publik
│   │   │       ├── HomeController.php        # Homepage
│   │   │       ├── CollectionController.php  # Halaman koleksi publik
│   │   │       ├── NewsController.php        # Halaman berita publik
│   │   │       ├── ActivityController.php    # Halaman kegiatan publik
│   │   │       ├── ProfileController.php     # Halaman profil publik
│   │   │       └── ShareController.php       # API share berita
│   │   ├── Middleware/
│   │   │   ├── RoleAccess.php        # Cek role (owner/admin/staff)
│   │   │   └── TrackVisitor.php      # Tracking pengunjung via cookie
│   │   └── Requests/Admin/           # Form Request validation
│   ├── Models/                       # 18 Eloquent model (lihat bagian Database)
│   ├── Observers/
│   │   └── AuditObserver.php         # Auto-logging setiap CRUD ke audit_logs
│   ├── Providers/
│   │   └── AppServiceProvider.php    # Register observer, cache invalidation & view composer
│   └── Services/
│       └── ImageOptimizer.php        # Resize & konversi gambar unggahan ke WebP
├── database/
│   ├── migrations/                   # 25 file migrasi
│   └── seeders/
│       ├── DatabaseSeeder.php        # Seed akun owner awal
│       └── DemoContentSeeder.php     # Konten contoh, dijalankan manual
├── resources/css/tailwind.css        # Satu-satunya stylesheet: token tema, komponen (@layer components) & utility Tailwind v4
├── resources/js/                     # Entry Vite yang mengimpor JS di public/js
├── lang/id/                          # Terjemahan pesan validasi, auth & pagination (Bahasa Indonesia)
├── resources/views/
│   ├── layouts/
│   │   ├── admin.blade.php           # Layout utama admin (sidebar, flash msg)
│   │   └── user.blade.php            # Layout utama publik (header, footer)
│   ├── admin/                        # 13 view admin (dashboard, form, list, login)
│   ├── user/                         # 7 view publik (home, koleksi, berita, profil, dll)
│   ├── partials/                     # Komponen reusable (sidebar, header, footer, pagination)
│   └── errors/                       # Custom error pages (403, 404, 413, 419, 500, 502, 503)
├── public/
│   ├── js/admin/                     # 2 file JS admin
│   ├── js/user/                      # 8 file JS publik
│   └── images/                       # Asset gambar statis (logo, carousel, dll)
├── routes/
│   ├── web.php                       # Semua route (user + admin)
│   └── console.php                   # Schedule: prune data harian jam 02:00
├── tests/Feature/                    # Feature Test PHPUnit (lihat bagian Testing)
├── tests/Frontend/                   # Unit test JS (`node --test tests/Frontend/*.test.mjs`)
├── tests/visual/                     # Regresi visual Playwright (`node tests/visual/visual-regression.mjs`)
├── .env.example                      # Template environment (default MySQL)
├── composer.json                     # Dependency & script PHP (`composer test`, `composer test:mysql`)
├── package.json                      # Dependency Node.js
├── phpunit.xml                       # Konfigurasi test default (SQLite `:memory:`)
├── phpunit.mysql.xml                 # Konfigurasi test opsional MySQL (`musperin_test`)
└── vite.config.js                    # Konfigurasi bundling asset Vite
```

---

## 4. Alur Kerja Sistem (Flow)

### 4.1 Alur Request Secara Umum

```
Browser → Route (web.php) → Middleware → Controller → Model/DB → Blade View → Response
```

### 4.2 Alur Autentikasi Admin

```
1. User akses /admin/* (route terproteksi)
2. Middleware bawaan Laravel ('auth') memeriksa sesi autentikasi
   ├── Tidak login → redirect ke /admin/login (dikonfigurasi di bootstrap/app.php)
   └── Sudah login → lanjut ke controller
3. Di halaman login:
   - Rate limiting: max 5 percobaan/menit per IP+username
   - Validasi credentials via Auth::attempt()
   - Session regeneration setelah login sukses
4. Saat password akun lain diubah oleh Owner/Admin:
   - Sesi aktif akun tersebut di tabel sessions langsung dihapus & remember_token dirotasi
5. Logout: session invalidate + token regenerate → redirect ke login
```

### 4.3 Alur Role-Based Access

```
User login → Middleware RoleAccess cek role
├── Route /admin/akun/* → hanya role 'owner' dan 'admin'
│   ├── Admin tidak bisa melihat/mengedit akun Owner maupun mengubah/menghapus sesama Admin
│   └── Akun Owner terakhir tidak dapat diturunkan rolenya atau dihapus
├── Route admin lainnya → semua role (owner, admin, staff)
└── Tidak punya akses → HTTP 403
```

### 4.4 Alur Tracking Pengunjung

```
1. Pengunjung akses halaman publik (/, /koleksi, /berita, dll)
2. Middleware TrackVisitor:
   - Cek cookie 'musperin_visitor_id'
   - Jika tidak ada → buat UUID baru sebagai session_id
   - Cek apakah sudah dicatat hari ini (unique per session_id + tanggal)
   - Jika belum → simpan record ke tabel visitors
   - Set cookie berlaku sampai akhir bulan
```

### 4.5 Alur Audit Log (Otomatis)

```
1. Admin melakukan operasi CRUD pada model tertentu
2. AuditObserver (terdaftar di AppServiceProvider) menangkap event:
   - created → log data baru
   - updated → log data lama & perubahan
   - deleted → log data yang dihapus
3. Record disimpan ke tabel audit_logs dengan info: user, aksi, target, deskripsi, values
```

Model yang di-observe (12 model): `Collection`, `News`, `Activity`, `User`, `Carousel`, `OrgMember`, `ProfileHistory`, `ProfileHistoryImage`, `ProfileVisionMission`, `ProfileLocation`, `ProfileAchievement`, `ProfilePartner` (atribut sensitif seperti `password`/`remember_token` disaring otomatis dan perubahan counter `view_count`/`share_count` diabaikan).

---

## 5. Penjelasan Fitur Utama

### Halaman Publik (User-Facing)

| Fitur | Route | Deskripsi |
|-------|-------|-----------|
| **Homepage** | `/` | Menampilkan carousel aktif (max 3) + 3 item terbaru dari koleksi/berita/kegiatan |
| **Koleksi Museum** | `/koleksi` | Daftar koleksi museum dengan detail per item (`/koleksi/{id}`) |
| **Berita** | `/berita` | Daftar berita/artikel, detail via slug (`/berita/{slug}`) |
| **Kegiatan** | `/kegiatan` | Daftar kegiatan/event museum (permanent & special) |
| **Profil Museum** | `/profil` | Sejarah, visi-misi, struktur organisasi, lokasi, prestasi, mitra |
| **Share Berita** | `POST /api/berita/{slug}/share` | API increment share count (rate limited: 10 req/menit) |

### Panel Admin

| Fitur | Route | Deskripsi |
|-------|-------|-----------|
| **Dashboard** | `/admin` | Statistik: visitor bulanan, total konten, grafik visitor per jam (Chart.js) |
| **Kelola Koleksi** | `/admin/koleksi` | CRUD koleksi museum + upload gambar + kategori |
| **Kelola Berita** | `/admin/berita` | CRUD berita + multi gambar (max 3) + tag + subsection |
| **Kelola Kegiatan** | `/admin/kegiatan` | CRUD kegiatan + filter tipe (permanent/special) |
| **Kelola Carousel** | `/admin/carousel` | Upload, urutan, toggle aktif/nonaktif (max 3 aktif) |
| **Kelola Profil** | `/admin/profil` | Sejarah, visi-misi, struktur organisasi, lokasi, prestasi, mitra |
| **Kelola Akun** | `/admin/akun` | CRUD akun admin (hanya Owner & Admin). Owner bisa buat semua role |
| **Histori Audit** | `/admin/histori` | Log semua perubahan data + filter (aksi, objek, role, tanggal) |

---

## 6. API / Endpoint

### Endpoint Publik

| Method | Endpoint | Deskripsi | Response |
|--------|----------|-----------|----------|
| `GET` | `/` | Homepage | HTML |
| `GET` | `/koleksi` | Daftar koleksi | HTML |
| `GET` | `/koleksi/{id}` | Detail koleksi | HTML |
| `GET` | `/berita` | Daftar berita | HTML |
| `GET` | `/berita/{slug}` | Detail berita | HTML |
| `GET` | `/kegiatan` | Daftar kegiatan | HTML |
| `GET` | `/profil` | Profil museum | HTML |
| `POST` | `/api/berita/{slug}/share` | Increment share count | `{"success": true, "new_count": 5}` |

### Endpoint Admin (Dilindungi Middleware `auth`)

| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| `GET/POST` | `/admin/login` | Halaman & proses login (publik/tamu) |
| `POST` | `/admin/logout` | Logout |
| `GET` | `/admin` | Dashboard |
| `GET` | `/admin/api/visitors-today` | JSON data visitor per jam hari ini |
| `GET/POST` | `/admin/koleksi[/create]` | List & create koleksi |
| `GET/PUT` | `/admin/koleksi/{id}/edit` | Edit koleksi |
| `DELETE` | `/admin/koleksi/{id}` | Hapus koleksi |
| `GET/POST` | `/admin/berita[/create]` | List & create berita |
| `GET/PUT` | `/admin/berita/{id}/edit` | Edit berita |
| `DELETE` | `/admin/berita/{id}` | Hapus berita |
| `GET/POST` | `/admin/kegiatan[/create]` | List & create kegiatan |
| `GET/PUT` | `/admin/kegiatan/{id}/edit` | Edit kegiatan |
| `DELETE` | `/admin/kegiatan/{id}` | Hapus kegiatan |
| `GET/POST` | `/admin/carousel` | List & upload carousel |
| `PUT/PATCH` | `/admin/carousel/{id}` | Update carousel |
| `PATCH` | `/admin/carousel/{id}/toggle` | Toggle aktif/nonaktif |
| `DELETE` | `/admin/carousel/{id}` | Hapus carousel |
| `GET` | `/admin/profil` | Halaman kelola profil |
| `POST/PUT/DELETE` | `/admin/profil/history[/{id}]` | CRUD sejarah |
| `POST/PUT/DELETE` | `/admin/profil/history-image[/{id}]` | CRUD foto sejarah |
| `PUT` | `/admin/profil/vision` | Update visi-misi |
| `POST/PUT/DELETE` | `/admin/profil/org-member[/{id}]` | CRUD anggota organisasi |
| `POST/PUT/DELETE` | `/admin/profil/location[/{id}]` | CRUD lokasi |
| `POST/PUT/DELETE` | `/admin/profil/achievement[/{id}]` | CRUD prestasi |
| `POST/PUT/DELETE` | `/admin/profil/partner[/{id}]` | CRUD mitra |
| `GET/POST` | `/admin/akun[/create]` | List & create akun ⚠️ Owner & Admin only |
| `GET/PUT` | `/admin/akun/{id}/edit` | Edit akun ⚠️ Owner & Admin only |
| `DELETE` | `/admin/akun/{id}` | Hapus akun ⚠️ Owner & Admin only |
| `GET` | `/admin/histori` | Audit log |

---

## 7. Database & Model Data

### Diagram Relasi (ERD Singkat)

```
users ──1:N──> audit_logs

collection_categories ──1:N──> collections

news ──1:N──> news_images
news ──1:N──> news_subsections
news ──N:N──> tags  (pivot: news_tag)

visitors (standalone)
carousels (standalone)
activities (standalone)

profile_histories (standalone)
profile_history_images (standalone)
profile_vision_missions (standalone)
org_members (standalone)
profile_locations (standalone)
profile_achievements (standalone)
profile_partners (standalone)
```

### Skema Tabel

#### `users`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | Auto increment |
| full_name | string | Nama lengkap |
| username | string UNIQUE | Username login |
| password | string | Hashed (auto via cast) |
| role | enum(`owner`,`admin`,`staff`) | Default: `staff` |
| timestamps | | created_at, updated_at |

#### `collections`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| name | string | Nama koleksi |
| category_id | FK → collection_categories | Nullable |
| description | text | Deskripsi |
| image | string | Path gambar di storage |
| view_count | unsigned int | Default: 0 |
| timestamps + soft_deletes | | |

#### `collection_categories`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| name | string UNIQUE | Nama kategori |
| timestamps | | |

Kategori default (dari seeder): Peralatan Dapur, Peralatan Pertanian, Peralatan Kantor, Peralatan Rumah Tangga, Dokumen Sejarah, Foto Sejarah.

#### `news`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| title | string | Judul berita |
| slug | string UNIQUE | URL-friendly identifier |
| author | string | Nama penulis |
| quote | text nullable | Kutipan |
| content | longText | Isi berita |
| share_count | unsigned int | Default: 0 |
| view_count | unsigned int | Default: 0 |
| timestamps + soft_deletes | | |

#### `news_images`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| news_id | FK → news | Cascade delete |
| image | string | Path gambar |
| position | tinyint unsigned | Posisi gambar (1-3) |
| caption | string nullable | Keterangan gambar |

#### `news_subsections`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| news_id | FK → news | Cascade delete |
| title | string | Judul sub-bagian |
| content | text | Isi sub-bagian |
| sort_order | tinyint unsigned | Urutan |

#### `tags` & `news_tag` (pivot)
| Tabel | Kolom | Keterangan |
|-------|-------|------------|
| tags | id, name, slug | Tag berita |
| news_tag | news_id, tag_id | Pivot many-to-many (composite PK) |

#### `activities`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| name | string | Nama kegiatan |
| type | enum(`permanent`,`special`) | Jenis kegiatan |
| start_date | date nullable | Tanggal mulai |
| end_date | date nullable | Tanggal selesai |
| description | text | Deskripsi |
| image | string | Path gambar |
| status | enum(`active`,`inactive`) | Default: `active` |
| timestamps + soft_deletes | | |

#### `carousels`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| image | string | Path gambar |
| sort_order | tinyint unsigned | Default: 0 |
| is_active | boolean | Default: true. Max 3 aktif |

#### `visitors`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| session_id | string(100) | UUID dari cookie |
| visited_date | date | Tanggal kunjungan |
| visited_hour | tinyint unsigned | Jam kunjungan (0-23) |
| UNIQUE constraint | | (session_id, visited_date) |

#### `audit_logs`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint PK | |
| user_id | FK → users nullable | Null on delete |
| action | string(50) | `created` / `updated` / `deleted` |
| target_type | string(100) | Full class name model |
| target_id | bigint nullable | ID record target |
| description | text | Deskripsi aksi dalam bahasa Indonesia |
| old_values | JSON nullable | Data sebelum perubahan |
| new_values | JSON nullable | Data sesudah perubahan |

#### Tabel Profil Museum
| Tabel | Kolom Utama |
|-------|-------------|
| `profile_histories` | year, title, description |
| `profile_history_images` | image, caption |
| `profile_vision_missions` | vision (text), missions (JSON array) |
| `org_members` | name, position_title, photo, position_number, is_staff, staff_division, staff_count, details |
| `profile_locations` | name, address, operating_hours, phone, facilities (JSON), map_embed |
| `profile_achievements` | year, title, description, image, category |
| `profile_partners` | name, logo |

---

## 8. Hal Penting Lainnya

### Scheduled Task (Cron Job)
Terdapat satu scheduled command yang **harus** di-setup di server production:

```bash
# Tambahkan ke crontab:
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

**Command yang terjadwal:**
- `app:prune-old-data` — berjalan **setiap hari jam 02:00**
  - Hapus data `visitors` lebih dari 90 hari
  - Hapus data `audit_logs` lebih dari 365 hari
  - Bisa dikustomisasi: `php artisan app:prune-old-data --visitor-days=60 --audit-days=180`

### File Upload & Storage
- Semua file upload disimpan di `storage/app/public/` melalui disk `public`
- Sub-folder: `collections/`, `news/`, `activities/`, `carousels/`
- **Wajib** jalankan `php artisan storage:link` agar file bisa diakses publik
- Format gambar yang diterima: `jpg, jpeg, png, webp` — max **5MB** (carousel), 2MB (berita/kegiatan/profil), 1MB (koleksi/logo mitra)
- Setiap upload otomatis dibuatkan varian WebP (rotasi EXIF dari kamera HP ikut diterapkan) yang dipakai halaman publik lewat `<picture>`
- Batas upload PHP diatur di `public/.user.ini` (PHP-FPM/CGI) dan `public/.htaccess` (mod_php): `upload_max_filesize=6M`, `post_max_size=16M`. **Nginx wajib** ditambah `client_max_body_size 16m;`

### Akun & Akses Default
| Akun | Username | Password | Role |
|------|----------|----------|------|
| Default Owner (local/testing) | `admin` | `changeme123` | owner |
| Default Owner (staging/production) | `ADMIN_DEFAULT_USERNAME` | `ADMIN_DEFAULT_PASSWORD` (wajib diisi) | owner |

> ⚠️ **PENTING:** Ganti password owner segera setelah deployment. Password akun baru minimal 8 karakter dan wajib mengandung huruf serta angka.

### Fitur Keamanan yang Sudah Diterapkan
- **Rate Limiting Login:** Max 5 percobaan/menit per IP + username
- **Session Regeneration:** Setelah login sukses
- **Session Invalidation:** Setelah logout
- **CSRF Protection:** Otomatis oleh Laravel di semua form POST/PUT/DELETE
- **Password Auto-Hashing:** Melalui `hashed` cast di model User
- **Soft Deletes:** Untuk `news`, `collections`, `activities` — data tidak benar-benar hilang
- **Role-Based Access:** Middleware `RoleAccess` membatasi akses per role
- **Throttle API:** Share endpoint dibatasi 10 request/menit
- **Security Headers:** Middleware `SecurityHeaders` mengirim `X-Content-Type-Options`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy`, `Permissions-Policy`, HSTS (saat HTTPS), dan `X-Robots-Tag: noindex` untuk `/admin`
- **Input Hardening:** Middleware `RejectArrayQueryInput` membuang parameter query berbentuk array (`?search[]=x`); pencarian memakai macro `whereContains()` yang meng-escape `%` dan `_`
- **SRI:** Font Awesome & Chart.js dari CDN dikunci dengan atribut `integrity`
- **Trusted Proxies:** Dikonfigurasi lewat `TRUSTED_PROXIES` agar HTTPS & IP klien terbaca benar di belakang proxy/CDN

### Testing

Proyek menyediakan dua mode pengujian otomatis yang terisolasi dari database development utama (`musperin`):

#### 1. Testing Cepat di SQLite `:memory:` (Default — `phpunit.xml`)
Digunakan untuk verifikasi cepat sehari-hari tanpa menyentuh server MySQL:

```bash
php artisan test
# atau
composer test
```

#### 2. Testing di MySQL (`musperin_test` — `phpunit.mysql.xml`)
Digunakan untuk memverifikasi kesesuaian query, tipe kolom, *strict mode*, dan indeks terhadap mesin MySQL yang sama dengan production.

1. Pastikan database kosong `musperin_test` sudah dibuat satu kali di MySQL:
   ```sql
   CREATE DATABASE IF NOT EXISTS musperin_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
2. Pastikan `DB_HOST`, `DB_PORT`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env` sesuai dengan MySQL lokal Anda (`phpunit.mysql.xml` otomatis mengunci `DB_CONNECTION=mysql` dan `DB_DATABASE=musperin_test` dengan `force="true"`, sehingga database `musperin` tidak akan tersentuh).
3. Jalankan test suite di MySQL:
   ```bash
   php artisan test --configuration=phpunit.mysql.xml
   # atau melalui script Composer:
   composer test:mysql
   # atau langsung lewat binary PHPUnit:
   vendor/bin/phpunit -c phpunit.mysql.xml
   ```

#### Daftar Feature Test (`tests/Feature`)
- `ActivityFilterTest` — Filter tipe kegiatan tanpa reload (progressive enhancement), pencarian deskripsi + pagination
- `AuthTest` — Login, logout, rate limiting, redirect tamu/autentikasi
- `ContentCrudTest` — CRUD koleksi & kegiatan khusus beserta detail referensi
- `ErrorPagesTest` — Custom error pages (`404`, `500`)
- `ExampleTest` — Smoke test halaman utama
- `FrontendCriticalFixesTest` — Regresi temuan kritis frontend (form staf tidak bersarang, `data-confirm`, anti-open-redirect `419`, paragraf berita)
- `FrontendImportantBatch1Test` — Regresi state tab/form `/admin/profil`, avatar inisial lokal, dan pembatasan `.site-header`
- `ImportantFlowsTest` — CRUD berita lengkap, 7 sub-fitur profil (+ validasi `map_embed`), proteksi akun sesama admin & owner terakhir, `AuditObserver`, prune data
- `PublicPageTest` — Aksesibilitas seluruh halaman publik & `404` resource hilang
- `ReviewCriticalFixesTest` — Regresi urutan gambar berita, slug simbol, pencarian kegiatan, pencabutan sesi akun
- `RoleAccessTest` — Pembatasan hak akses per role (`owner`, `admin`, `staff`)
- `ShareApiTest` — API share berita & validasi 404

### Troubleshooting

| Masalah | Solusi |
|---------|--------|
| **Gambar tidak muncul** | Jalankan `php artisan storage:link`. Pastikan folder `storage/app/public` writable |
| **Login gagal terus** | Cek apakah terkena rate limit. Tunggu 60 detik atau clear cache: `php artisan cache:clear` |
| **Migration error** | Pastikan database sudah dibuat. Cek kredensial di `.env`. Untuk dev bisa pakai `DB_CONNECTION=sqlite` |
| **Vite error / CSS tidak load** | Jalankan `npm run dev` (development) atau `npm run build` (production) |
| **Queue job tidak berjalan** | Jika menambahkan fitur queue di masa depan, jalankan `php artisan queue:listen` atau `composer dev` |
| **Session expired / CSRF mismatch** | Clear session di tabel `sessions` atau bersihkan cookies browser |
| **Error 500 di production** | Set `APP_DEBUG=false`, cek log di `storage/logs/laravel.log` |
| **Carousel tidak tampil** | Pastikan ada minimal 1 carousel dengan `is_active = true`. Max 3 carousel aktif |

### Dependency External (CDN)
Website menggunakan beberapa library dari CDN — **butuh koneksi internet**:
- Font Awesome 6.5.2 (ikon, cdnjs, dengan SRI)
- Google Fonts: Poppins & Playfair Display (publik), Plus Jakarta Sans (admin)
- Chart.js 4.4.8 (dashboard admin, jsDelivr, dengan SRI)

### Catatan Deployment Production
Checklist lengkap ada di [Audit_Check.md](Audit_Check.md). Ringkasnya:

1. Server: PHP ≥ 8.4, MySQL 8, HTTPS aktif, document root ke `public/`
2. `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://...`, `SESSION_SECURE_COOKIE=true`, `LOG_STACK=daily`, `LOG_LEVEL=warning`, `ADMIN_DEFAULT_PASSWORD` kuat, `TRUSTED_PROXIES` bila di belakang proxy/CDN
3. Jalankan berurutan:
   ```bash
   composer install --optimize-autoloader --no-dev
   php artisan key:generate          # hanya instalasi pertama
   php artisan migrate --force
   php artisan db:seed --force       # hanya instalasi pertama
   php artisan storage:link
   npm ci && npm run build           # pastikan public/hot TIDAK ikut ter-upload
   php artisan optimize
   ```
4. Nginx: tambahkan `client_max_body_size 16m;` (Apache memakai `public/.htaccess` + `public/.user.ini`)
5. Setup cron job untuk scheduler (`* * * * * cd /path && php artisan schedule:run`)
6. Pastikan folder `storage/` dan `bootstrap/cache/` writable oleh web server
7. Arahkan uptime monitor ke `/up` (bukan `/`)
8. Queue worker via Supervisor bersifat **opsional** (saat ini aplikasi belum mendispatch job ke antrean)

---

*Dokumentasi diperbarui terakhir: 28 November 2026*
*Versi Laravel: 13.x | PHP: ≥ 8.4*
