# Audit Kesiapan Deploy — Musperin

> **Tanggal audit:** 28 November 2026
> **Branch / commit:** `feat/tailwind-migration` @ `ec2085a`, plus perubahan yang belum di-commit di `resources/views/admin/profile.blade.php` dan `resources/css/tailwind.css`
> **Cakupan:** Seluruh backend (routes, middleware, controller, form request, model, observer, service, migration, seeder, config), seluruh Blade view (publik, admin, error), seluruh JavaScript (`public/js`, `resources/js`), pipeline aset (Vite + Tailwind v4), konfigurasi server (`.htaccess`, `.env.example`), dependensi (`composer.lock`, `package.json`).

## Cara audit dilakukan

| Pemeriksaan | Hasil |
|---|---|
| `php artisan test` (76 test) | ❌ **5 gagal**, 71 lolos |
| `vite build` (produksi) | ✅ Sukses (build diarahkan ke folder sementara, `public/build` tidak disentuh) |
| `php -l` untuk semua file PHP | ✅ Tidak ada syntax error |
| `php artisan route:list` | ✅ 63 route termuat |
| Uji runtime (skrip terpisah, SQLite in-memory) | ❌ **11 URL memicu error 500** (lihat temuan #4) |
| Pencocokan selector JS terhadap HTML setelah migrasi Tailwind | ✅ Semua ID/class yang dipakai JS masih ada |
| Nama file gambar case-sensitive (risiko pindah Windows → Linux) | ✅ Tidak ada salah huruf besar/kecil |
| Kebutuhan versi PHP dari `composer.lock` | ❌ **Butuh PHP ≥ 8.4**, dokumentasi menyebut 8.3 |

**Kesimpulan:** Website **belum siap deploy**. Ada **8 temuan wajib** yang bisa membuat deploy gagal, upload gagal, error 500, atau tampilan rusak. Kabar baiknya, semuanya bisa diperbaiki tanpa merombak arsitektur, dan fondasi keamanannya sudah baik (lihat bagian "Yang Sudah Dicek dan Aman").

---

## Status Perbaikan (28 November 2026)

Setelah perbaikan: **89 test lolos** (76 lama + 13 test regresi baru di `tests/Feature/DeployReadinessTest.php`), `composer audit` dan `npm audit` **0 vulnerability**, `php artisan optimize` sukses, `vite build` sukses.

| # | Status | Yang dilakukan |
|---|---|---|
| 1 | ✅ Diperbaiki | `composer.json` → `"php": "^8.4"` (sesuai isi lock), README/DOKUMENTASI diperbarui |
| 2 | ✅ Diperbaiki | Assertion diganti pencocokan class berbasis DOM (`Tests\TestCase::assertHasElementWithClasses`) |
| 3 | ✅ Diperbaiki | `lang/id/validation.php` (lengkap + nama field), `lang/id/auth.php`, `pagination.php`, `passwords.php`; `.env.example` fallback → `en` |
| 4 | ✅ Diperbaiki | Middleware `RejectArrayQueryInput` (grup `web`) membuang parameter query berbentuk array; 13 URL diuji |
| 5 | 🟡 Sebagian | **Migrasi Tailwind selesai**: Profil (melanjutkan WIP), Carousel, Akun (daftar & form), Histori; `public/css` & 9 entry CSS lama di Vite dihapus. Tersisa untuk Anda: commit & merge ke `main` |
| 6 | 🟡 Sebagian | `public/.user.ini` + blok `mod_php` di `.htaccess` (6M/16M), halaman error `413` baru. **Nginx tetap perlu** `client_max_body_size 16m;` di server |
| 7 | ✅ Diperbaiki | `TRUSTED_PROXIES` di `.env` → `config('app.trusted_proxies')` → `TrustProxies::at()` di `AppServiceProvider`. Isi saat deploy jika di belakang proxy/CDN |
| 8 | ✅ Diperbaiki | Seeder membaca `config('app.admin_default.*')`; di luar `local/testing` menolak password kosong/lemah (< 12 karakter) |
| 9 | ✅ Diperbaiki | `max:9999` untuk `position_number` & `staff_count` |
| 10 | ✅ Diperbaiki | `.htaccess`: CSS/JS non-Vite → `no-cache` (revalidasi), `/build` → immutable (sekaligus memperbaiki urutan merge Apache); `add_profile.js` diberi `?v=filemtime`; CSS admin lama sudah tidak ada (migrasi Tailwind) |
| 11 | ✅ Diperbaiki | `TrackVisitor` melewati bot/crawler/monitor/user-agent kosong dan request non-GET |
| 12 | ✅ Diperbaiki | `ImageOptimizer` menerapkan EXIF Orientation 3/6/8 sebelum membuat WebP (diuji dengan JPEG ber-EXIF sintetis) |
| 13 | ✅ Diperbaiki | Partial `partials/webp-source` dipakai di carousel, koleksi, detail koleksi, beranda, daftar & detail berita, kegiatan; `page_news.js` membaca caption via `<figure>` |
| 14 | ✅ Diperbaiki | Guard submit ganda global di `public/js/admin/sidebar.js` (menghormati `confirm()`/validasi JS yang membatalkan submit, aktif lagi saat kembali via tombol Back) |
| 15 | ✅ Diperbaiki | SRI untuk Font Awesome (dicocokkan dengan API cdnjs) & Chart.js (pindah ke `chart.umd.js` asli, dicocokkan dengan metadata jsDelivr); middleware `SecurityHeaders`; `noindex` di admin + `robots.txt` |
| 16 | ✅ Diperbaiki | README & DOKUMENTASI: PHP ≥ 8.4, Node ≥ 22.12, MySQL 8, variabel `.env` baru, langkah deploy |
| 17 | ✅ Diperbaiki | `Password::min(8)->letters()->numbers()` + petunjuk di form akun |
| 18 | ✅ Diperbaiki | `.env.example`: `LOG_STACK=daily`, `LOG_DAILY_DAYS=14` (set `LOG_LEVEL=warning` di produksi) |
| 19 | 🟡 Sebagian | `public/css/**` (30 file, ±200 KB) dan `resources/css/musperin-*.css` dihapus. Gambar tak terpakai/berat (`background.jpg`, `logo.png` 1 MB, dll.) belum disentuh |
| 20 | ✅ Diperbaiki | `console.log` & simulasi auto-save dihapus; `resetForm()` mereset flag "Leave site?" |
| 21 | ✅ Diperbaiki | `->whereNumber('id')` pada `/koleksi/{id}` |
| 22 | ✅ Diperbaiki | Macro `whereContains()` / `orWhereContains()` (escape `%`, `_` dengan `ESCAPE '!'`, kompatibel MySQL & SQLite) di 8 controller; kategori kosong disembunyikan dari filter publik |
| 23 | ✅ Diperbaiki | Meta description, canonical, Open Graph & Twitter card di layout publik; detail berita/koleksi mengisi judul, ringkasan, dan gambar |
| 24 | ✅ Diperbaiki | Migration `2026_11_28_000001_drop_duplicate_indexes.php` |
| 25 | ⏭️ Ditunda | Tanggal demo dipakai baseline test visual Playwright; mengubahnya akan merusak baseline |
| 26 | ℹ️ Catatan | Tidak ada perubahan kode; tetap ikuti daftar file yang tidak boleh di-upload |
| 27 | ⏳ **Perlu Anda** | Konfirmasi kontak & akun media sosial resmi di footer |
| 28 | ✅ Diperbaiki | Input file dikosongkan saat file > 2 MB ditolak |
| 29 (baru) | ✅ Diperbaiki | **54 advisory keamanan di 11 paket PHP** (termasuk Laravel 13.2 *critical*, ReDoS Symfony via header `Cache-Control`) → `composer update` ke Laravel 13.44.1 / Symfony 8.1.x; **6 celah npm** (Vite dev server, source-map-js) → `npm audit fix` |

---

## Ringkasan Temuan

| Prioritas | Jumlah | Nomor |
|---|---|---|
| 🔴 **Wajib diperbaiki sebelum deploy** (deploy gagal / fitur rusak / keamanan) | 8 | 1 – 8 |
| 🟡 **Sebaiknya diperbaiki** (bug fungsional, performa, data tidak akurat) | 10 | 9 – 18 |
| 🟢 **Opsional / perapian** | 10 | 19 – 28 |

---

## 🔴 Wajib Diperbaiki Sebelum Deploy

### 1. `composer install` akan gagal di server PHP 8.3, padahal dokumentasi menyebut PHP 8.3 cukup
- **Lokasi:** `composer.json:9` (`"php": "^8.3"`), `composer.lock`, `README.md:13`, `DOKUMENTASI.md:25,40`
- **Masalah:** `composer.lock` mengunci 19 paket Symfony versi **8.0.x** (`symfony/console`, `http-kernel`, `http-foundation`, `routing`, dll.) yang mensyaratkan **PHP ≥ 8.4**. Lockfile ini ter-resolve di mesin lokal yang memakai PHP 8.5.
- **Dampak:** Di server dengan PHP 8.3 (sesuai dokumentasi), `composer install` berhenti dengan error platform requirement dan aplikasi tidak bisa jalan.
- **Perbaikan (pilih salah satu):**
  - Siapkan server **PHP 8.4+**, lalu ubah `composer.json` menjadi `"php": "^8.4"` dan perbarui README/DOKUMENTASI; **atau**
  - Tambahkan `"config": { "platform": { "php": "8.3.0" } }` di `composer.json`, jalankan `composer update`, lalu jalankan ulang test (Symfony akan turun ke 7.x).

### 2. Test suite merah (5 test gagal), jadi pipeline CI/deploy yang menjalankan test akan berhenti
- **Lokasi:** `tests/Feature/ActivityFilterTest.php:33,111`, `tests/Feature/FrontendImportantBatch1Test.php:124,151`, `tests/Feature/HomeHeroCarouselTest.php:105`
- **Masalah:** Test mencocokkan string atribut `class` secara persis (mis. `class="m-page-header"`, `class="tab-button active" data-type="all"`, `class="avatar-fallback"`). Setelah migrasi Tailwind, elemen yang sama kini membawa utility class tambahan, jadi string-nya tidak lagi identik. Fiturnya **tidak rusak**: JS masih menemukan semua class tersebut.
- **Perbaikan:** Ubah assertion agar memeriksa keberadaan class, bukan string atribut utuh. Contohnya pakai DOM/XPath `contains(concat(' ', normalize-space(@class), ' '), ' m-page-header ')`, atau `assertSee('m-page-header', false)` plus `assertSee('data-type="all"', false)`. Untuk test `site_header...` (baris 151), header artikel di detail koleksi sekarang memiliki class utility, jadi ganti assertion `assertSame('', ...)` dengan memastikan class `site-header` tidak ada di sana.

### 3. Pesan error validasi tampil ke admin sebagai kode mentah `validation.required`, `validation.min.string`, dst.
- **Lokasi:** Folder `lang/` tidak ada; `.env.example:7-8` (`APP_LOCALE=id`, `APP_FALLBACK_LOCALE=id`)
- **Masalah:** Locale dan fallback sama-sama `id`, tetapi tidak ada file terjemahan bahasa Indonesia (Laravel hanya membawa `en`). **Terverifikasi di runtime:** semua rule tanpa pesan kustom menghasilkan teks seperti `validation.required`.
- **Dampak:** Form yang memakai `$request->validate()` tanpa `messages()` menampilkan pesan yang tidak bisa dipahami admin, mis. form **Akun** (username dobel, password kurang dari 6 / konfirmasi tidak cocok), **Carousel**, seluruh sub-form **Profil** (Sejarah, Visi-Misi, Struktur, Lokasi, Prestasi, Mitra), serta rule non-`required` di Koleksi/Berita/Kegiatan (mis. `mimes`, `max`, `after_or_equal`).
- **Perbaikan:** Jalankan `php artisan lang:publish`, lalu buat `lang/id/validation.php` (bisa salin dari paket komunitas seperti `laravel-lang/lang` lalu sesuaikan), termasuk `attributes` agar nama field tampil rapi (`full_name` → "Nama lengkap"). Minimal, ubah `APP_FALLBACK_LOCALE=en` agar setidaknya muncul kalimat berbahasa Inggris.

### 4. Parameter URL berbentuk array memicu error 500 di 11 halaman (publik & admin)
- **Lokasi & URL yang terbukti 500 saat uji runtime:**

  | URL | Penyebab | Lokasi |
  |---|---|---|
  | `/koleksi?search[]=a` | `'%' . array . '%'` | `app/Http/Controllers/User/CollectionController.php:19` |
  | `/koleksi?category[]=1` | `(string) request('category')` di view | `resources/views/user/collection.blade.php:38` |
  | `/berita?search[]=a` | sama | `app/Http/Controllers/User/NewsController.php:19` |
  | `/berita?tag[]=x` | `(string) request('tag')` di view | `resources/views/user/news.blade.php:6` |
  | `/kegiatan?search[]=a` | sama | `app/Http/Controllers/User/ActivityController.php:26-29` |
  | `/admin/koleksi?search[]=a` | sama | `app/Http/Controllers/Admin/CollectionController.php:20` |
  | `/admin/berita?search[]=a` | sama | `app/Http/Controllers/Admin/NewsController.php:23` |
  | `/admin/akun?search[]=a` | sama | `app/Http/Controllers/Admin/AccountController.php:27-28` |
  | `/admin/histori?search[]=a` | sama | `app/Http/Controllers/Admin/AuditLogController.php:38-42` |
  | `/admin/histori?role[]=x` | `strtolower(array)` → `TypeError` | `app/Http/Controllers/Admin/AuditLogController.php:61` |
  | `/admin/kegiatan?search[]=a` | sama | `app/Http/Controllers/Admin/ActivityController.php:19` |

- **Dampak:** Bot/scanner keamanan rutin mengirim input seperti ini. Setiap request menghasilkan error 500, log membengkak, dan jika ada alert error, tim akan banjir notifikasi palsu.
- **Perbaikan:** Ambil input sebagai string, mis. `$search = $request->string('search')->trim()->value();` dan `$request->string('category')`, atau validasi ringan `$request->validate(['search' => 'nullable|string|max:100', 'category' => 'nullable|integer', 'tag' => 'nullable|string', 'role' => 'nullable|string'])`. Sekalian escape wildcard LIKE (lihat #22).

### 5. Kode yang akan di-deploy belum final: `main` tertinggal 60 commit, migrasi Tailwind belum selesai, dan ada perubahan yang belum di-commit
- **Lokasi:** branch `feat/tailwind-migration` (60 commit di depan `main`); `git status` menunjukkan `resources/views/admin/profile.blade.php` dan `resources/css/tailwind.css` termodifikasi
- **Masalah:**
  - Jika deploy diambil dari `main`, seluruh perbaikan audit sebelumnya, redesign, dan migrasi Tailwind **tidak ikut**.
  - Halaman admin **Akun**, **Carousel**, dan **Histori** masih memuat CSS lama lewat `asset('css/admin/...')` (`accounts.blade.php:6`, `accounts-form.blade.php:6`, `carousels.blade.php:6`, `audit-log.blade.php:6`). Halaman **Profil Admin** sedang dimigrasi (belum di-commit), dan test `avatar-fallback` gagal karena perubahan ini.
- **Perbaikan:** Selesaikan migrasi halaman admin yang tersisa, commit, pastikan test hijau, merge ke `main`, lalu deploy **hanya dari `main`** (atau tag rilis). Lakukan uji visual singkat di halaman-halaman admin tersebut setelah merge.

### 6. Upload gambar besar akan gagal di server dengan konfigurasi default
- **Lokasi:** `app/Http/Controllers/Admin/CarouselController.php:23,45` (maks 5 MB); form Berita (3 × 2 MB per submit); php.ini lokal: `upload_max_filesize=2M`, `post_max_size=8M`
- **Masalah:**
  - Carousel mengizinkan 5 MB, tetapi PHP default hanya menerima **2 MB per file**. File 2–5 MB ditolak PHP sebelum masuk Laravel; admin mendapat error "gagal upload" (dan karena #3, pesannya `validation.uploaded`).
  - **Nginx** default `client_max_body_size 1m` → semua upload > 1 MB berakhir dengan halaman **413 Request Entity Too Large** (bukan halaman Laravel).
- **Perbaikan:** Di server set `upload_max_filesize = 6M`, `post_max_size = 16M` (cukup untuk 3 gambar berita + teks), dan di Nginx `client_max_body_size 16m;`. Alternatifnya, turunkan batas carousel ke 2 MB agar konsisten.

### 7. Jika server berada di belakang reverse proxy / CDN (Cloudflare, load balancer, Nginx proxy), CSS/JS/gambar bisa rusak karena mixed content
- **Lokasi:** `bootstrap/app.php:15-17` (tidak ada `trustProxies`)
- **Masalah:** Tanpa *trusted proxies*, Laravel menganggap request HTTPS yang di-terminate di proxy sebagai HTTP. Akibatnya `asset()`, `@vite`, `route()`, dan `url()` menghasilkan `http://...`, lalu browser memblokir aset di halaman HTTPS: tampilan polos tanpa CSS, JS tidak jalan, dan redirect login bisa loop. Selain itu `$request->ip()` selalu IP proxy, sehingga rate-limit login (`AuthController.php:24`) berlaku untuk semua orang sekaligus dan penyerang bisa mengunci akun `admin` asli dengan 5 percobaan gagal.
- **Perbaikan:** Di `bootstrap/app.php` tambahkan `$middleware->trustProxies(at: '*');` (atau daftar IP proxy yang spesifik) dan pastikan header `X-Forwarded-Proto` dikirim proxy. Set `APP_URL=https://...` dan `SESSION_SECURE_COOKIE=true`.

### 8. Seeder akun owner bisa membuat password `changeme123` di pre-production meskipun `.env` sudah diisi
- **Lokasi:** `database/seeders/DatabaseSeeder.php:14-19`
- **Masalah:** Seeder membaca `env('ADMIN_DEFAULT_PASSWORD')` langsung. Setelah `php artisan config:cache` (langkah standar deploy), Laravel **tidak memuat `.env` lagi**, sehingga `env()` mengembalikan `null` dan jatuh ke default `changeme123`.
  - Di `APP_ENV=production` → seeder melempar exception (aman, tetapi membingungkan karena `.env` sudah benar).
  - Di **pre-production/staging** (`APP_ENV=staging`) → akun owner **dibuat dengan password `changeme123` tanpa peringatan**.
- **Perbaikan:** Pindahkan ke config, mis. di `config/app.php`: `'admin_default' => ['username' => env('ADMIN_DEFAULT_USERNAME', 'admin'), 'password' => env('ADMIN_DEFAULT_PASSWORD')]`, lalu di seeder pakai `config('app.admin_default.password')`. Ubah guard menjadi `if (!app()->environment('local', 'testing') && in_array($password, [null, '', 'changeme123'], true))`. Setelah seeding pertama, segera ganti password owner lewat panel.

---

## 🟡 Sebaiknya Diperbaiki

### 9. Angka sangat besar di "Nomor Urut" / "Jumlah Staf" Struktur Organisasi akan memicu error 500 di MySQL
- **Lokasi:** `app/Http/Controllers/Admin/Profile/OrgMemberController.php:18,21,44,47`; kolom `unsignedInteger` di migration `2026_03_29_200022`
- **Masalah:** Validasi `integer|min:1` tanpa batas atas. Nilai seperti `99999999999` lolos validasi, lalu MySQL strict mode menolak dengan `Out of range value` → 500. (Di SQLite lokal tidak terjadi karena SQLite tidak menegakkan batas kolom; temuan ini dari analisis kode dan belum diuji di MySQL karena Docker tidak aktif saat audit.)
- **Perbaikan:** Tambahkan `max:9999` (atau `max:4294967295`) untuk `position_number` dan `staff_count`.

### 10. Setelah deploy update, admin bisa menjalankan JS/CSS versi lama selama 7 hari
- **Lokasi:** `resources/views/admin/profile.blade.php:926` (`asset('js/admin/add_profile.js')`, 68 KB), empat file CSS admin di temuan #5; `public/.htaccess` (`Cache-Control: max-age=604800` untuk semua `.js/.css`)
- **Masalah:** File ini dimuat **di luar Vite**, jadi URL-nya tidak pernah berubah antar rilis. `.htaccess` menyuruh browser menyimpannya 7 hari. Setelah update, browser admin memakai `add_profile.js` lama dengan HTML baru, dan form Profil bisa rusak tanpa error yang jelas.
- **Perbaikan:** Masukkan `add_profile.js` (dan CSS admin yang tersisa) ke `vite.config.js` lalu muat dengan `@vite(...)`. Alternatif cepat: `asset('js/admin/add_profile.js') . '?v=' . filemtime(public_path('js/admin/add_profile.js'))`.

### 11. Statistik pengunjung di Dashboard menggelembung oleh bot dan uptime monitor
- **Lokasi:** `app/Http/Middleware/TrackVisitor.php:22-44`
- **Masalah:** Penanda "sudah dihitung hari ini" disimpan di session/cookie. Bot, crawler, dan uptime monitor tidak menyimpan cookie, jadi **setiap request dihitung sebagai pengunjung unik baru** dan sekaligus membuat satu baris baru di tabel `sessions`. Satu uptime monitor yang memanggil `/` tiap menit menambah ±1.440 "pengunjung" per hari.
- **Perbaikan:** Lewati pencatatan jika user-agent cocok dengan pola bot (`/bot|crawl|spider|slurp|monitor|curl|wget|python|headless/i`) atau kosong. Arahkan uptime monitor ke `/up` (sudah tersedia, di luar `TrackVisitor`).

### 12. Foto dari HP bisa tampil miring (rotasi 90°) di halaman Kegiatan dan logo Mitra
- **Lokasi:** `app/Services/ImageOptimizer.php:172-189`
- **Masalah:** Varian WebP dibuat dengan `imagecreatefromstring()`, yang **mengabaikan tag EXIF Orientation**. Foto portrait dari kamera HP disimpan dalam posisi landscape plus tag rotasi. File JPG asli tampil benar (browser membaca EXIF), tetapi WebP hasil konversi tampil miring. Halaman yang memakai `<picture>` WebP (`user/activity.blade.php:107-112`, logo mitra di `user/profile.blade.php:354`) akan menampilkan versi miring di browser modern.
- **Perbaikan:** Sebelum resize, baca `exif_read_data()` (ekstensi `exif` tersedia) dan putar gambar sesuai `Orientation` (3 → 180°, 6 → -90°, 8 → 90°) dengan `imagerotate()`.

### 13. Gambar asli berukuran besar dikirim ke pengunjung; varian WebP dibuat tetapi tidak dipakai
- **Lokasi:** `resources/views/partials/user/carousel.blade.php:13`, `user/collection.blade.php:77`, `user/collection-detail.blade.php:26`, `user/news-detail.blade.php:45,62,68`, `user/news.blade.php:111,154`, `user/home.blade.php:158,209,255`
- **Masalah:** Banner carousel di beranda bisa mencapai **5 MB per gambar** dan langsung dikirim apa adanya. Koleksi (≤1 MB) dan berita (≤2 MB) juga sama. Padahal `ImageOptimizer` sudah membuat WebP terkompresi, yang baru dipakai di Kegiatan dan Mitra. Akibatnya beranda lambat dimuat, terutama lewat data seluler.
- **Perbaikan:** Gunakan pola `<picture><source srcset="...webp" type="image/webp"><img src="..."></picture>` (seperti di `activity.blade.php:107-112`) di semua tempat di atas, terutama carousel beranda.

### 14. Klik ganda tombol "Simpan" bisa membuat data dobel
- **Lokasi:** Semua form admin kecuali Carousel (`admin/carousels.blade.php:189` satu-satunya yang punya pengaman)
- **Masalah:** Tidak ada pengaman submit ganda. Saat upload gambar lambat, admin cenderung klik lagi dan terbentuk dua Koleksi/Berita/Kegiatan identik beserta file gambarnya.
- **Perbaikan:** Tambahkan satu handler global di `public/js/admin/sidebar.js`: saat `submit`, set `form.dataset.submitting = '1'` dan `disabled` pada tombol submit; abaikan submit berikutnya jika flag sudah ada.

### 15. Pengerasan keamanan standar belum ada
- **Lokasi:** `resources/views/layouts/user.blade.php:12`, `layouts/admin.blade.php:11`, `admin/login.blade.php:11`, `admin/dashboard.blade.php:185`; `public/.htaccess`
- **Masalah:**
  - Font Awesome (cdnjs) dan Chart.js (jsDelivr) dimuat **tanpa atribut `integrity` (SRI)**. Jika CDN disusupi, script bisa berjalan di panel admin.
  - Tidak ada header keamanan (`X-Frame-Options`/`frame-ancestors`, `X-Content-Type-Options`, `Referrer-Policy`, `Strict-Transport-Security`), sehingga panel admin bisa di-embed di iframe situs lain (clickjacking).
  - Halaman `/admin/*` tidak diberi `noindex`, dan `robots.txt` mengizinkan semua.
- **Perbaikan:** Tambahkan `integrity="sha384-..."` dari halaman CDN resmi (atau bundel lewat npm/Vite). Tambahkan header di Nginx/Apache. Tambahkan `<meta name="robots" content="noindex, nofollow">` di `layouts/admin.blade.php` dan `admin/login.blade.php`, plus `Disallow: /admin` di `public/robots.txt`.

### 16. Dokumentasi kebutuhan server tidak sesuai kondisi sebenarnya
- **Lokasi:** `README.md:13`, `DOKUMENTASI.md:25,40,42,26`
- **Masalah:** Tertulis PHP ≥ 8.3 (faktanya ≥ 8.4, lihat #1) dan **Node.js ≥ 18** (faktanya Vite 8 & `laravel-vite-plugin` 3 mensyaratkan **Node ^20.19 atau ≥ 22.12**; `npm run build` gagal di Node 18). Selain itu MySQL 5.7 disebut didukung tetapi belum pernah diuji.
- **Perbaikan:** Perbarui ke PHP ≥ 8.4, Node ≥ 22.12 (LTS), MySQL 8.0 (rekomendasi).

### 17. Password akun admin minimal hanya 6 karakter
- **Lokasi:** `app/Http/Controllers/Admin/AccountController.php:47,72`
- **Masalah:** Untuk akun yang bisa mengubah seluruh konten website publik, 6 karakter terlalu lemah.
- **Perbaikan:** Gunakan `Password::min(8)->letters()->numbers()` (dan `->uncompromised()` jika server punya akses internet).

### 18. File log produksi tumbuh tanpa batas
- **Lokasi:** `.env.example:18-21` (`LOG_STACK=single`, `LOG_LEVEL=debug`)
- **Masalah:** Semua log masuk ke satu `storage/logs/laravel.log` tanpa rotasi; dengan level `debug`, disk bisa penuh dalam beberapa bulan (diperparah oleh #4).
- **Perbaikan:** Produksi: `LOG_STACK=daily`, `LOG_DAILY_DAYS=14`, `LOG_LEVEL=warning`.

---

## 🟢 Opsional / Perapian

### 19. Aset & kode mati sisa migrasi Tailwind
- **Vite entry yang tidak dipakai view mana pun:** 9 file `resources/css/musperin-*.css` (masih di-build tetapi tidak pernah dimuat), di `vite.config.js:9-26`.
- **CSS lama yang tidak lagi direferensikan:** hampir seluruh `public/css/user/*`, `public/css/errors/*`, dan `public/css/admin/*` kecuali `add_account.css`, `history.css`, `add_carousel.css` (sekitar 200 KB).
- **Gambar tidak terpakai:** `public/images/layouts/background.jpg` (1,1 MB), `background.webp`, `image.png`.
- **Gambar terlalu berat:** `images/logos/logo.png` dan `images/errors/logo.png` (masing-masing 1 MB, duplikat; dipakai sebagai fallback `<img>`), `images/logos/kemenparekraf.png` (2,8 MB, dipakai seeder demo).
- **Fungsi JS mati:** handler `.table-search` (`add_profile.js:1345`), `.form-progress` (`add_profile.js:1447`), dan "simulasi auto-save" (`add_profile.js:1160-1168`).

### 20. `console.log` & peringatan "Leave site?" yang salah di Profil Admin
- **Lokasi:** `public/js/admin/add_profile.js:1165,1611,1622` (log debug), `add_profile.js:1171-1213`
- **Masalah:** Setelah admin mengetik lalu menekan **Batal**, flag `hasUnsavedChanges` tidak di-reset, sehingga pindah halaman tetap memunculkan dialog "Leave site?" (item #18 di `docs/FRONTEND_REVIEW.md` masih terbuka).
- **Perbaikan:** Hapus `console.log`; set `hasUnsavedChanges = false` di handler tombol Batal/Tutup form.

### 21. URL koleksi dengan ID tidak valid tetap terbuka di MySQL
- **Lokasi:** `routes/web.php:17`
- **Masalah:** Di MySQL, `/koleksi/1abc` dicocokkan ke koleksi ID 1 (string dikonversi ke angka), menghasilkan URL duplikat untuk konten yang sama.
- **Perbaikan:** `Route::get('/koleksi/{id}', ...)->whereNumber('id')`.

### 22. Item lama dari `docs/CODE_REVIEW.md` yang masih terbuka
- **#13:** Karakter `%` dan `_` di pencarian belum di-escape (mis. mencari `_` cocok ke semua data). Perbaiki dengan `addcslashes($search, '%_\\')`.
- **#15:** Kategori koleksi tanpa isi tetap muncul di dropdown filter `/koleksi`.

### 23. Belum ada meta SEO & Open Graph per halaman
- **Lokasi:** `resources/views/layouts/user.blade.php:6-7`
- **Masalah:** Semua halaman memakai `meta description` yang sama; tidak ada `og:title`, `og:image`, `og:description`, atau `canonical`. Saat berita dibagikan lewat tombol Share (WhatsApp/Facebook), pratinjaunya kosong tanpa gambar.
- **Perbaikan:** Tambahkan `@yield('meta_description')` dan `@stack('meta')` di layout; isi dari `news-detail` dan `collection-detail` (judul, ringkasan 160 karakter, gambar utama).

### 24. Index database dobel
- **Lokasi:** `org_members(is_staff, position_number)` dibuat di migration `2026_03_29_200022` **dan** `2026_09_09_000002` (nama berbeda); `news.slug` sudah `unique` lalu ditambah index biasa di `2026_05_04_000001`.
- **Dampak:** Hanya pemborosan ruang dan sedikit memperlambat penulisan. Hapus lewat migration baru jika diinginkan.

### 25. Konten demo sudah kedaluwarsa
- **Lokasi:** `database/seeders/DemoContentSeeder.php:73-77,295`
- **Masalah:** Semua kegiatan "Acara Khusus" bertanggal 2025, jadi tidak tampil lagi di website (hari ini sudah November 2026). Gambar prestasi memakai URL eksternal Unsplash. Seeder ini **tidak** dipanggil `DatabaseSeeder` (bagus), tetapi jangan dijalankan di produksi.

### 26. File yang tidak boleh ikut ter-commit / ter-upload ke server
- `public/hot`: saat ini ada (berisi `http://[::1]:5173`). Jika ikut ter-upload (mis. deploy via FTP/zip), **seluruh situs memuat CSS/JS dari localhost** dan tampil polos.
- `bootstrap/cache/*.php`: berisi daftar provider dev (Pail, Collision). Jika di-upload bersama `vendor` hasil `--no-dev`, bisa muncul error *class not found*.
- `.env` lokal (`APP_DEBUG=true`, SQLite), `storage/logs/*`, `node_modules/`, `.phpunit.result.cache`.
- `Checklist-Instal-Ulang-Windows.txt` (catatan pribadi) dan `docker-compose.yml` (MySQL tanpa password, hanya untuk dev) masih untracked di root repo.

### 27. Data kontak & media sosial di footer di-hardcode
- **Lokasi:** `resources/views/partials/user/footer.blade.php`
- **Masalah:** Telepon `+62 822-8723-3036`, `info@musperin.id`, `instagram.com/musperin`, `facebook.com/musperin` ditulis langsung di template, tidak diambil dari data Lokasi di panel admin. Pastikan semuanya akun dan alamat resmi yang aktif, karena perubahan berikutnya harus lewat developer.

### 28. Inkonsistensi kecil di form Berita
- **Lokasi:** `resources/views/admin/news-form.blade.php:350-356`
- **Masalah:** Jika file > 2 MB dipilih, muncul notifikasi "terlalu besar", tetapi input file **tidak dikosongkan**, sehingga file tetap terkirim dan seluruh form gagal validasi di server.
- **Perbaikan:** Tambahkan `fileInput.value = '';` sebelum `return`.

---

## ✅ Yang Sudah Dicek dan Aman

Bagian ini dicatat agar tidak perlu diaudit ulang:

- **XSS:** Semua output `{!! !!}` sudah melewati `e()` terlebih dahulu (`nl2br(e(...))`); data di atribut `data-*` di-escape Blade; modal kegiatan dan lightbox berita membangun DOM dengan `textContent`.
- **Map embed:** Hanya URL `https://www.google.com/maps/embed...` yang diterima (`ProfileLocation::extractMapEmbedUrl`); iframe di-render dari URL hasil validasi.
- **Otorisasi akun:** Admin tidak bisa melihat/mengubah owner atau admin lain; owner terakhir tidak bisa diturunkan/dihapus; sesi di-revoke saat password user lain diganti; seluruh operasi dibungkus transaksi dengan `lockForUpdate`.
- **Upload:** Hanya `jpg/jpeg/png/webp` (rule `image` + `mimes`), nama file di-hash oleh Laravel, file lama dihapus setelah commit, file baru dibersihkan jika transaksi gagal.
- **CSRF & sesi:** Semua form POST/PUT/DELETE ber-`@csrf`; login me-regenerate session; logout meng-invalidate session dan token.
- **Audit log:** Password & `remember_token` tidak tercatat; identitas aktor disimpan sebagai snapshot.
- **Null-safety view:** Semua akses `->category->name` dan `->tags->first()->name` sudah dijaga `@if`.
- **JS pasca-migrasi Tailwind:** Semua ID/class yang dipakai `button_mobile.js`, `home.js`, `banner-carousel.js`, `activity.js`, `page_collection.js`, `page_news.js`, `profile.js`, `sidebar.js`, `add_profile.js` masih ada di HTML. Fungsi untuk `onclick` inline (`toggleSidebar`, `toggleMobileSidebar`, `removeTagItem`, `removeFeatureItem`, `shareNews`) terdaftar global.
- **Logika slot gambar edit berita:** Penomoran ulang di JS (`updateImageLabels`) konsisten dengan pemadatan posisi di server (`compactImagePositions`); skenario hapus + ganti + tambah sudah ditelusuri dan aman.
- **Cache publik:** Carousel, lokasi, profil, dan kategori langsung di-invalidate saat data diubah admin.
- **Nama file gambar:** Semua referensi `images/...` cocok persis (case-sensitive) dengan file di disk.
- **Halaman 404:** `/koleksi/abc`, `/berita/slug-tidak-ada` → 404 dengan benar; kunjungan 404 tidak dihitung sebagai pengunjung.

---

## ✅ Checklist Deploy (Pre-Production & Production)

### A. Sebelum deploy
- [ ] Perbaiki temuan **#1 – #8**, jalankan `php artisan test` hingga **hijau 100%**.
- [ ] Merge ke `main`; deploy hanya dari `main` atau tag rilis.
- [ ] Uji migrasi di MySQL bersih: `php artisan migrate:fresh` menggunakan `phpunit.mysql.xml` / `composer test:mysql`.

### B. Kebutuhan server
- [ ] **PHP 8.4+** dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd` (dukungan WebP), `exif`, `intl`, `zip`
- [ ] **Node.js 22.12+ LTS** (di server build/CI)
- [ ] **MySQL 8.0** (`utf8mb4` / `utf8mb4_unicode_ci`)
- [ ] php.ini: `upload_max_filesize = 6M`, `post_max_size = 16M`, `memory_limit = 256M`
- [ ] Nginx: `client_max_body_size 16m;` dan document root ke folder `public/`
- [ ] HTTPS aktif, redirect HTTP → HTTPS, header keamanan (#15)

### C. `.env` produksi
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-resmi
APP_LOCALE=id
APP_FALLBACK_LOCALE=en
LOG_STACK=daily
LOG_DAILY_DAYS=14
LOG_LEVEL=warning
DB_CONNECTION=mysql
DB_PASSWORD=<kuat>
SESSION_SECURE_COOKIE=true
TRUSTED_PROXIES=*               # HANYA jika di belakang reverse proxy / CDN; kosongkan jika tidak
ADMIN_DEFAULT_USERNAME=<bukan "admin">
ADMIN_DEFAULT_PASSWORD=<kuat, minimal 12 karakter>
```

### D. Urutan perintah
```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate            # hanya pada instalasi pertama
php artisan migrate --force
php artisan db:seed --force         # hanya pertama kali (aman sebelum/sesudah config:cache)
php artisan storage:link
npm ci && npm run build             # pastikan public/hot TIDAK ada
php artisan optimize                # config, route, view, event cache
```
- [ ] Permission: `storage/` dan `bootstrap/cache/` writable oleh user web server.
- [ ] Cron scheduler (untuk `app:prune-old-data` jam 02:00):
  `* * * * * cd /path/ke/musperin && php artisan schedule:run >> /dev/null 2>&1`
- [ ] Queue worker **tidak diperlukan** (tidak ada job/mail yang di-dispatch).
- [ ] Backup terjadwal: database MySQL dan folder `storage/app/public`.
- [ ] Uptime monitor diarahkan ke `/up`, bukan `/` (#11).

### E. Smoke test setelah deploy
- [ ] Buka `/`, `/koleksi`, `/kegiatan`, `/berita`, `/profil` via HTTPS: CSS/JS termuat, tidak ada peringatan *mixed content* di DevTools Console.
- [ ] Login admin, ganti password owner default.
- [ ] Upload gambar 3–5 MB di Carousel dan 3 gambar di Berita: berhasil tanpa 413.
- [ ] Kirim form Akun dengan password 3 karakter: pesan error terbaca dalam kalimat, bukan `validation.min.string`.
- [ ] Buka `/koleksi?search[]=a`: tidak 500.
- [ ] Upload foto portrait dari HP di Kegiatan: tampil tegak di halaman publik.

---

## Batasan Audit

- **Belum diuji di MySQL:** Docker Desktop tidak aktif saat audit, jadi uji runtime memakai SQLite in-memory. Temuan #9 dan #21 berasal dari analisis kode.
- **Belum ada uji visual di browser:** Migrasi Tailwind sudah diverifikasi lewat build dan pencocokan selector, tetapi tampilan halaman admin yang masih memakai CSS lama (Akun, Carousel, Histori) dan Profil Admin yang sedang dimigrasi perlu dicek manual di desktop dan mobile.
- **Server produksi belum tersedia:** Konfigurasi Nginx/Apache, proxy/CDN, dan SSL dinilai berdasarkan praktik standar.
