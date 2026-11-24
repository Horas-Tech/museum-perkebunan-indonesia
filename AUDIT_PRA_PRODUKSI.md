# Audit Lengkap Pra-Produksi & Produksi — Musperin

> **Tanggal audit & perbaikan:** 24 November 2026 · **Base Commit:** `455334b` (branch `main`)
> **Cakupan:** Backend (Routes, Middleware, Controllers, Form Requests, Models, Observers, Services, Migrations, Seeder, Config) **dan** Frontend (seluruh Blade Views Admin/User/Errors + seluruh file JavaScript di `public/js` dan `resources/js`).
> **Status:** ✅ **Seluruh 31 temuan (Tahap 1 s.d. Tahap 5) telah diperbaiki.**

**Apa yang dilakukan aplikasi ini:** Website Museum Perkebunan Indonesia (Medan) berbasis Laravel 13 + PHP 8.3 + MySQL + Vite. Pengunjung umum melihat koleksi, kegiatan, berita, dan profil museum. Staf museum (role `owner`, `admin`, `staff`) mengelola seluruh konten melalui panel `/admin`.

**Asumsi beban:** Satu server produksi, trafik pengunjung kecil–menengah (ratusan hingga ribuan kunjungan per hari), beberapa staf admin aktif bersamaan.

---

## Ringkasan Temuan

| Tingkat Prioritas | Jumlah | Nomor Temuan | Status |
|---|---|---|---|
| 🔴 **Wajib Diperbaiki** (Fitur utama rusak / Celah keamanan / Data salah) | **9** | **1 – 9** | ✅ **Selesai Diperbaiki** |
| 🟡 **Sebaiknya Diperbaiki** (Bug fungsional, glitch UI/UX, integritas data) | **15** | **10 – 24** | ✅ **Selesai Diperbaiki** |
| 🟢 **Opsional & Edge Cases** (Polish UI, optimasi kecil, data dummy) | **7** | **25 – 31** | ✅ **Selesai Diperbaiki** |

---

## 🔴 Wajib Diperbaiki (Sebelum Go-Live)

### 1. Form Tambah & Edit Berita di Panel Admin rusak total — tidak bisa tambah berita, dan edit berita menghapus semua tag & sub-bab
([resources/views/admin/news-form.blade.php:86-88, 170, 376](file:///e:/Website/Musperin/resources/views/admin/news-form.blade.php#L86-L88), [app/Http/Controllers/Admin/NewsController.php:59-96, 123-168](file:///e:/Website/Musperin/app/Http/Controllers/Admin/NewsController.php#L59-L96), [app/Http/Requests/Admin/StoreNewsRequest.php:21-28](file:///e:/Website/Musperin/app/Http/Requests/Admin/StoreNewsRequest.php#L21-L28))
- **Apa ini:** Halaman form tambah dan edit berita di `/admin/berita/create` dan `/admin/berita/{news}/edit`.
- **Masalah:** Nama input di `news-form.blade.php` (hasil adaptasi dari prototipe statis) **tidak cocok** dengan yang dibaca oleh `StoreNewsRequest`, `UpdateNewsRequest`, dan `NewsController`:
  1. **Gambar:** Form membuat `<input type="file" name="images[]">` dan `name="delete_image_ids[]"`, sedangkan request & controller memeriksa `image_1` (wajib saat tambah), `image_2`, dan `image_3`. Akibatnya, **Tambah Berita selalu gagal validasi** dengan pesan *"Gambar utama wajib diunggah"*, dan **Edit Berita mengabaikan semua perubahan/penghapusan gambar**.
  2. **Tag/Kategori:** Form menyimpan daftar tag sebagai JSON di `<input type="hidden" name="tags_array">` (sedangkan `<input id="news-tags">` tidak punya atribut `name`). Sebaliknya, controller memeriksa `$request->filled('tags')` (string dipisah koma). Saat admin mengedit berita lalu menyimpan, karena `tags` kosong, controller menjalankan `$news->tags()->detach()` sehingga **semua tag berita terhapus**.
  3. **Sub-bab:** Form menyimpan sub-bab sebagai JSON di `name="subs_titles"` dan `name="subs_contents"`, sedangkan controller menghapus semua sub-bab lama (`$news->subsections()->delete()`) lalu mencari array `$request->subsections` (`subsections[i][title]` dan `subsections[i][content]`). Saat admin mengedit berita, **semua sub-bab berita terhapus permanen**.
- **Perbaikan:** Sesuaikan `news-form.blade.php` (atau `NewsController` + `StoreNewsRequest`/`UpdateNewsRequest`) agar memakai kontrak field yang sama untuk gambar (`image_1`..`image_3` + penghapusan gambar), `tags`, dan `subsections`.
- **Kalau dibiarkan:** Admin sama sekali tidak bisa membuat berita baru lewat panel admin, dan setiap kali mengedit berita yang ada, tag serta sub-bab berita tersebut hilang.

### 2. Form "Tambah/Edit Staff Divisi" di Profil Admin selalu gagal diam-diam + tombol `+ Tambah` mengosongkan form
([resources/views/admin/profile.blade.php:325-366](file:///e:/Website/Musperin/resources/views/admin/profile.blade.php#L325-L366), [app/Http/Controllers/Admin/Profile/OrgMemberController.php:17,40](file:///e:/Website/Musperin/app/Http/Controllers/Admin/Profile/OrgMemberController.php#L17), [public/js/admin/add_profile.js:776-815](file:///e:/Website/Musperin/public/js/admin/add_profile.js#L776-L815))
- **Apa ini:** Form pengelolaan jumlah staf per divisi pada tab **Struktur Organisasi** di `/admin/profil`.
- **Masalah:**
  1. `OrgMemberController@store` dan `@update` mewajibkan `'position_title' => 'required|string|max:255'`. Namun `#staff-form` hanya mengirim `is_staff=1`, `staff_division`, dan `staff_count` **tanpa `position_title`**. Saat tombol "Simpan Staff" / "Perbarui Staff" diklik, validasi server selalu gagal. Karena `admin/profile.blade.php` tidak menampilkan `$errors->any()`, halaman hanya reload tanpa pesan error dan data tidak tersimpan.
  2. Tombol `+ Tambah` (`#add-division`) di samping input divisi menjalankan script prototipe (`add_profile.js:778-804`) yang hanya menambahkan elemen `<span>` semu ke layar lalu **mengosongkan nilai input** `division-name` dan `division-staff`, sehingga form justru tidak bisa di-submit.
  3. Tombol hapus divisi (`.remove-division`) di dalam form DELETE (`profile.blade.php:355`) dicegat oleh `add_profile.js:809-815`, memunculkan dua dialog `confirm()` berturut-turut dan menghapus elemen dari DOM.
- **Perbaikan:** Di `OrgMemberController`, ubah validasi `position_title` menjadi `'nullable|required_if:is_staff,false|string|max:255'` dan isi otomatis `$validated['position_title'] = $validated['position_title'] ?? ('Tim ' . $validated['staff_division'])` jika `is_staff` bernilai `true`. Hapus tombol `#add-division` beserta listener `.remove-division` di `add_profile.js`.
- **Kalau dibiarkan:** Data staf divisi tidak bisa ditambah atau diedit sama sekali dari panel admin.

### 3. Tombol Collapse Sidebar & Hamburger Menu Mobile di seluruh Panel Admin mati (`ReferenceError`)
([resources/views/layouts/admin.blade.php:18,47](file:///e:/Website/Musperin/resources/views/layouts/admin.blade.php#L18), [resources/views/partials/admin/sidebar.blade.php:48](file:///e:/Website/Musperin/resources/views/partials/admin/sidebar.blade.php#L48), [public/js/admin/sidebar.js:33,65](file:///e:/Website/Musperin/public/js/admin/sidebar.js#L33))
- **Apa ini:** Tombol `☰` (`#hamburger-btn`) untuk membuka menu admin di HP dan tombol `<<` (`.toggle-button`) untuk mengecilkan sidebar di desktop.
- **Masalah:** Kedua tombol memakai atribut HTML `onclick="toggleMobileSidebar()"` dan `onclick="toggleSidebar()"`. File `sidebar.js` di-bundle melalui `@vite('resources/js/musperin-admin.js')` yang dimuat browser sebagai ES Module (`<script type="module">`). Di dalam ES Module, deklarasi `function toggleSidebar()` tidak otomatis terdaftar di `window`. Mengklik salah satu tombol langsung memunculkan error `Uncaught ReferenceError: toggleSidebar is not defined`.
- **Perbaikan:** Tambahkan `window.toggleSidebar = toggleSidebar; window.toggleMobileSidebar = toggleMobileSidebar;` di `public/js/admin/sidebar.js`, atau pasang listener lewat `addEventListener` di dalam `DOMContentLoaded`.
- **Kalau dibiarkan:** Panel admin tidak bisa berpindah menu sama sekali ketika dibuka dari HP/tablet, dan sidebar desktop tidak bisa di-collapse.

### 4. Kolom "Map Embed" bisa disisipi script (Stored XSS) — akun `staff` bisa mengambil alih akun `owner`
([resources/views/user/profile.blade.php:177](file:///e:/Website/Musperin/resources/views/user/profile.blade.php#L177), [resources/views/admin/profile.blade.php:555](file:///e:/Website/Musperin/resources/views/admin/profile.blade.php#L555), [app/Http/Controllers/Admin/Profile/LocationController.php:20,35](file:///e:/Website/Musperin/app/Http/Controllers/Admin/Profile/LocationController.php#L20))
- **Apa ini:** Kolom `map_embed` pada Lokasi Museum yang dirender mentah menggunakan `{!! $location->map_embed !!}` di halaman profil publik **dan** halaman profil admin.
- **Masalah:** Validasi di `LocationController` hanya `'map_embed' => 'nullable|string'`. Akun dengan role terendah (`staff`) memiliki akses penuh ke rute `/admin/profil/location`. Jika akun `staff` memasukkan `<script>...</script>`, script tersebut dieksekusi di browser semua pengunjung website dan di browser `owner` saat membuka `/admin/profil` (memungkinkan pembuatan akun `owner` baru secara diam-diam).
- **Perbaikan:** Simpan hanya URL embed Google Maps, validasi dengan `nullable|url|regex:/^https:\/\/(www\.)?google\.com\/maps\/embed\?/`, atau ekstrak `src` dari `<iframe>` di controller lalu render tag `<iframe src="{{ $location->map_embed }}" ...>` secara aman di Blade.
- **Kalau dibiarkan:** Pembobolan satu akun `staff` berarti pengambilalihan penuh seluruh sistem dan serangan XSS ke pengunjung publik.

### 5. Password owner default `changeme123` tertulis di repo publik & `db:seed` mereset password owner
([database/seeders/DatabaseSeeder.php:31-36](file:///e:/Website/Musperin/database/seeders/DatabaseSeeder.php#L31-L36), [composer.json:38](file:///e:/Website/Musperin/composer.json#L38))
- **Apa ini:** Pembuatan akun awal `owner` di `DatabaseSeeder`.
- **Masalah:** Seeder menggunakan `env('ADMIN_DEFAULT_USERNAME', 'admin')` dan `env('ADMIN_DEFAULT_PASSWORD', 'changeme123')`. Variabel tersebut tidak dicantumkan di `.env.example`, sementara `composer setup` menjalankan `php artisan migrate --force --seed`. Selain itu, karena memakai `User::updateOrCreate(...)`, menjalankan `db:seed` lagi di server produksi akan **menimpa password owner yang sudah diganti** kembali ke `changeme123`.
- **Perbaikan:** Gunakan `User::firstOrCreate(['username' => ...], ...)`, tambahkan `ADMIN_DEFAULT_USERNAME` & `ADMIN_DEFAULT_PASSWORD` ke `.env.example`, dan hentikan seeder jika `app()->isProduction()` tetapi password masih `changeme123` / kosong.
- **Kalau dibiarkan:** Siapa pun yang melihat repository GitHub ini dapat login sebagai `owner` jika variabel env lupa diset saat deploy.

### 6. Hash password & token tersimpan di tabel log audit
([app/Observers/AuditObserver.php:20,34-35,49](file:///e:/Website/Musperin/app/Observers/AuditObserver.php#L34-L35))
- **Apa ini:** Pencatatan perubahan data ke tabel `audit_logs`.
- **Masalah:** Pada event `updated`, `AuditObserver` menyimpan `$model->getOriginal()` ke `old_values` dan `$model->getChanges()` ke `new_values`. Berbeda dengan `$model->toArray()`, fungsi `getOriginal()` dan `getChanges()` **tidak** menyaring atribut `$hidden` (`password`, `remember_token`). Setiap kali akun diedit, hash password lama dan baru tersimpan dalam bentuk JSON di `audit_logs` selama 365 hari.
- **Perbaikan:** Bungkus dengan `Arr::except($model->getOriginal(), $model->getHidden())` dan `Arr::except($model->getChanges(), $model->getHidden())`.
- **Kalau dibiarkan:** Kebocoran backup atau akses baca ke tabel `audit_logs` membocorkan seluruh riwayat hash bcrypt semua akun admin/owner.

### 7. Zona waktu aplikasi masih `UTC`, bukan `Asia/Jakarta` (WIB)
([config/app.php:68](file:///e:/Website/Musperin/config/app.php#L68))
- **Apa ini:** Konfigurasi `'timezone' => 'UTC'`.
- **Masalah:** Seluruh pencatatan waktu (`Carbon::now()`, `Carbon::today()`, `created_at`) berjalan di UTC (selisih −7 jam dari Medan/WIB). Kunjungan pukul 00:00–06:59 WIB tercatat sebagai kunjungan **hari sebelumnya** pukul 17:00–23:59. Grafik "Pengunjung Hari Ini" di dashboard, hitungan pengunjung bulanan, tanggal berita, dan jam di tabel Histori semuanya bergeser 7 jam.
- **Perbaikan:** Ubah menjadi `'timezone' => 'Asia/Jakarta'` di `config/app.php`.
- **Kalau dibiarkan:** Semua laporan waktu dan grafik pengunjung harian/bulanan meleset 7 jam.

### 8. Cookie pengunjung langsung kedaluwarsa (efek Carbon 3), jumlah pengunjung membengkak
([app/Http/Middleware/TrackVisitor.php:42-43](file:///e:/Website/Musperin/app/Http/Middleware/TrackVisitor.php#L42-L43))
- **Apa ini:** Perhitungan masa berlaku cookie `musperin_visitor_id` hingga akhir bulan.
- **Masalah:** Proyek ini memakai Carbon v3.11 (`composer.lock`). Di Carbon 3, parameter `$absolute` pada `diffInMinutes()` default-nya `false` (bertanda positif/negatif). Karena `Carbon::now()->endOfMonth()->diffInMinutes(Carbon::now())` memanggil `future->diffInMinutes(now)`, nilainya **negatif** (mis. `-8640`). Cookie yang dikirim ke browser langsung dianggap kedaluwarsa (`Max-Age` di masa lalu) dan dihapus browser. Akibatnya, begitu sesi Laravel habis (120 menit) atau browser ditutup, pengunjung yang sama dihitung lagi sebagai pengunjung unik baru.
- **Perbaikan:** Ubah menjadi `$expiry = (int) Carbon::now()->diffInMinutes(Carbon::now()->endOfMonth());`.
- **Kalau dibiarkan:** Statistik pengunjung bulanan dan harian di dashboard membengkak dan tidak akurat.

### 9. Tahun sebelum 1901 memicu error 500 di Sejarah & Pencapaian
([database/migrations/2026_03_29_200019_create_profile_histories_table.php:16](file:///e:/Website/Musperin/database/migrations/2026_03_29_200019_create_profile_histories_table.php#L16), [database/migrations/2026_03_29_200024_create_profile_achievements_table.php:16](file:///e:/Website/Musperin/database/migrations/2026_03_29_200024_create_profile_achievements_table.php#L16), [app/Http/Controllers/Admin/Profile/HistoryController.php:17,28](file:///e:/Website/Musperin/app/Http/Controllers/Admin/Profile/HistoryController.php#L17), [app/Http/Controllers/Admin/Profile/AchievementController.php:16,32](file:///e:/Website/Musperin/app/Http/Controllers/Admin/Profile/AchievementController.php#L16))
- **Apa ini:** Penyimpanan kolom `year` pada tabel `profile_histories` dan `profile_achievements`.
- **Masalah:** Form HTML dan validasi controller mengizinkan tahun mulai `1800` (`min:1800`), sangat wajar untuk sejarah perkebunan era kolonial (abad ke-19). Namun migrasi database mendefinisikan `$table->year('year')`. Tipe data `YEAR` di MySQL hanya menerima rentang **1901–2155** (atau `0000`). Memasukkan tahun `1863` lolos validasi Laravel tetapi gagal dengan `QueryException` (HTTP 500) saat disimpan ke MySQL. (Test PHPUnit tidak menangkap ini karena berjalan di SQLite).
- **Perbaikan:** Buat migrasi untuk mengubah kolom `year` di kedua tabel menjadi `unsignedSmallInteger('year')`.
- **Kalau dibiarkan:** Admin akan mengalami error 500 setiap kali menambahkan sejarah perkebunan sebelum tahun 1901.

---

## 🟡 Sebaiknya Diperbaiki (Bug Fungsional & Glitch UI/UX)

### 10. Misi baru yang ditambah lewat `+ Tambah Misi` hilang saat disimpan, dan Fasilitas Lokasi tidak bisa dikelola dari Admin
([public/js/admin/add_profile.js:738-741](file:///e:/Website/Musperin/public/js/admin/add_profile.js#L738-L741), [resources/views/admin/profile.blade.php:209-225, 464-495](file:///e:/Website/Musperin/resources/views/admin/profile.blade.php#L209-L225))
- **Apa ini:** Input dinamis pada tab **Visi & Misi** dan tab **Lokasi** di `/admin/profil`.
- **Masalah:**
  1. Saat admin mengklik tombol `+ Tambah Misi`, `add_profile.js:739` membuat `<input type="text" placeholder="Misi baru">` **tanpa atribut `name="missions[]"`** (bandingkan dengan baris 212 di Blade yang memakai `name="missions[]"`). Akibatnya, semua baris misi baru yang ditambahkan lewat tombol tersebut tidak pernah ikut terkirim saat form disimpan.
  2. `LocationController` memvalidasi `'facilities' => 'nullable|array'` dan halaman publik `/profil` menampilkan daftar fasilitas museum, tetapi `#location-form` di `admin/profile.blade.php:464-495` **tidak memiliki field input fasilitas sama sekali** (meskipun `add_profile.js:754-773` punya kode untuk `.add-facility-button`, yang juga lupa diberi `name="facilities[]"`).
  3. Field nomor telepon lokasi (`#location-phone` di `admin/profile.blade.php:484`) tidak memiliki atribut `required` di HTML, padahal di `LocationController:17,32` wajib diisi (`'phone' => 'required'`).
- **Perbaikan:** Tambahkan `name="missions[]" required` pada template input di `add_profile.js:739`, tambahkan daftar input `name="facilities[]"` beserta tombol `.add-facility-button` di `#location-form`, dan tambahkan `required` pada `#location-phone`.
- **Kalau dibiarkan:** Admin hanya bisa mengedit jumlah misi yang sudah ada (tidak bisa menambah poin misi baru), dan tidak pernah bisa menambah/mengubah fasilitas gedung museum dari panel admin.

### 11. Halaman Profil Admin (`/admin/profil`) menelan semua pesan error validasi & JS menolak upload `.webp`
([resources/views/admin/profile.blade.php](file:///e:/Website/Musperin/resources/views/admin/profile.blade.php), [public/js/admin/add_profile.js:871-886, 1056](file:///e:/Website/Musperin/public/js/admin/add_profile.js#L871-L886), [app/Http/Controllers/Admin/Profile/PartnerController.php:17,28](file:///e:/Website/Musperin/app/Http/Controllers/Admin/Profile/PartnerController.php#L17))
- **Apa ini:** Penanganan validasi form dan file upload di `/admin/profil`.
- **Masalah:**
  1. `layouts/admin.blade.php` hanya menampilkan `session('success')` dan `session('error')`, bukan `$errors->any()`. Berbeda dengan form koleksi/berita/kegiatan, `admin/profile.blade.php` **tidak punya blok `@if($errors->any())`**. Jika salah satu dari 7 form di halaman profil gagal validasi server, halaman hanya me-reload kembali ke tab pertama ("Sejarah") tanpa pesan error apa pun.
  2. `add_profile.js:881` membatasi tipe file ke `['image/jpeg', 'image/jpg', 'image/png', 'image/gif']`. Ini **menolak file `.webp`** di browser (padahal semua controller profil mengizinkan `webp`) dan sebaliknya **mengizinkan `.gif`** (yang kemudian ditolak diam-diam oleh server tanpa pesan error).
  3. `PartnerController` membatasi ukuran logo mitra maksimal **1MB** (`max:1024`), tetapi `add_profile.js:871` mengizinkan hingga **2MB**. Mengunggah logo 1,5MB lolos di browser lalu gagal diam-diam di server.
  4. `add_profile.js:1056` menampilkan pesan error merah *"Maksimal 1000 karakter"* saat blur pada semua `<textarea>` yang panjangnya > 1000 karakter, padahal database (`text`) dan server tidak membatasi 1000 karakter.
- **Perbaikan:** Tambahkan blok `@if($errors->any())` di `admin/profile.blade.php` (atau langsung di `layouts/admin.blade.php`), ubah `allowedTypes` di `add_profile.js:881` menjadi `['image/jpeg', 'image/jpg', 'image/png', 'image/webp']`, dan samakan batas ukuran file.
- **Kalau dibiarkan:** Admin kebingungan ketika simpan data profil gagal tanpa alasan yang terlihat.

### 12. Form Kegiatan Admin mewajibkan `Tanggal Mulai` untuk Pameran Tetap, salah batas ukuran gambar (5MB vs 2MB), dan menghilangkan Fitur saat validasi gagal
([resources/views/admin/activities-form.blade.php:17, 130-132, 295](file:///e:/Website/Musperin/resources/views/admin/activities-form.blade.php#L17), [app/Http/Requests/Admin/StoreActivityRequest.php:19,26](file:///e:/Website/Musperin/app/Http/Requests/Admin/StoreActivityRequest.php#L19))
- **Apa ini:** Form tambah/edit kegiatan di `/admin/kegiatan/create` dan `/admin/kegiatan/{activity}/edit`.
- **Masalah:**
  1. Di backend (`StoreActivityRequest` & `UpdateActivityRequest`), `start_date` hanya wajib jika jenis kegiatan adalah `special` (`nullable|required_if:type,special|date`), dan data seeder untuk Pameran Tetap memiliki `start_date = null`. Namun di `activities-form.blade.php:132`, input `<input type="date" id="activityStartDate" name="start_date" required>` dipaksa `required` untuk semua jenis kegiatan.
  2. Validasi JS di `activities-form.blade.php:295` mengizinkan gambar hingga **5MB**, sedangkan server (`StoreActivityRequest:26`) menolak gambar di atas **2MB** (`max:2048`).
  3. Saat validasi server gagal (mis. karena gambar 3MB), baris 17 membaca `$oldFeatures = old('features', $existingFeatures)`, padahal form mengirim input bernama `features_json`. Akibatnya, semua fitur/highlight yang baru ditambahkan admin hilang saat halaman kembali dari validasi.
- **Perbaikan:** Hanya aktifkan `required` pada `#activityStartDate` saat `#activityType` bernilai `special`, ubah batas ukuran gambar di JS menjadi `2 * 1024 * 1024` (atau naikkan limit server), dan baca `old('features_json') ? json_decode(old('features_json'), true) : $existingFeatures`.
- **Kalau dibiarkan:** Admin tidak bisa menyimpan/mengedit Pameran Tetap tanpa mengisi tanggal palsu, dan kehilangan isian fitur jika salah unggah gambar > 2MB.

### 13. Halaman Koleksi Publik (`/koleksi`): script `collection.js` error & merusak tombol pagination, serta fitur Filter Kategori & Sortir tidak ada di UI
([public/js/user/collection.js:4-53](file:///e:/Website/Musperin/public/js/user/collection.js#L4-L53), [resources/views/user/collection.blade.php:10-58](file:///e:/Website/Musperin/resources/views/user/collection.blade.php#L10-L58), [app/Http/Controllers/User/CollectionController.php:15-38](file:///e:/Website/Musperin/app/Http/Controllers/User/CollectionController.php#L15-L38))
- **Apa ini:** Halaman daftar koleksi pengunjung di `/koleksi`.
- **Masalah:**
  1. `user/collection.blade.php:57` memuat `public/js/user/collection.js` yang berisi logika pagination palsu dari prototipe statis (`let currentPage = 1`).
     - Jika jumlah koleksi ≤ 12 (hanya 1 halaman), elemen `.prev-next` tidak dirender oleh Blade, sehingga `prevButton.addEventListener(...)` di baris 34 langsung crash dengan `Uncaught TypeError: Cannot read properties of null`.
     - Jika jumlah koleksi > 12 dan pengunjung membuka halaman 2 (`/koleksi?page=2`), `updatePagination()` di baris 52 tetap menjalankan `currentPage = 1`: menghapus class `.active` dari tombol halaman 2, memindahkannya ke halaman 1, dan men-disable tombol **"Sebelumnya"** (`prevButton.disabled = true`) sehingga pengunjung tidak bisa klik kembali di halaman 2+.
  2. `User\CollectionController@index` sudah melakukan query dan caching `$categories` serta mendukung filter `?category=` dan urutan `?sort=popular|newest`, lalu mengirim `compact('collections', 'categories', 'sort')` ke view. Namun `user/collection.blade.php` **tidak merender filter kategori maupun pilihan urutan sama sekali**.
- **Perbaikan:** Kosongkan/hapus logika pagination palsu di `public/js/user/collection.js` (pagination sudah ditangani server lewat link `<a href>`), dan tambahkan dropdown kategori serta sort (`Terbaru` / `Terpopuler`) di form pencarian `user/collection.blade.php`.
- **Kalau dibiarkan:** Navigasi halaman koleksi rusak di halaman 2 ke atas, dan pengunjung tidak bisa memfilter koleksi berdasarkan kategori maupun mengurutkan koleksi terpopuler.

### 14. Halaman Kegiatan Publik (`/kegiatan`): klik nomor telepon malah menyalin teks `"null"`, ditambah bentrok handler modal & tab
([public/js/user/activity.js:7-86, 128-180](file:///e:/Website/Musperin/public/js/user/activity.js#L7-L86), [resources/views/user/activity.blade.php:27-31, 87, 99-101, 131-147](file:///e:/Website/Musperin/resources/views/user/activity.blade.php#L87))
- **Apa ini:** Interaksi kartu kegiatan di `/kegiatan`.
- **Masalah:**
  1. **Klik nomor telepon menyalin `"null"`:** Di `user/activity.blade.php:99`, nomor kontak dirender sebagai `<a href="tel:..." class="contact-number">` **tanpa atribut `data-phone`**. Namun `activity.js:65-86` mencegat klik pada `.contact-number` dengan `e.preventDefault()` (sehingga aplikasi telepon tidak terbuka), lalu mengambil `this.getAttribute('data-phone')` yang bernilai `null`, dan menjalankan `navigator.clipboard.writeText(null)`. Hasilnya: aplikasi telepon gagal terbuka dan clipboard pengunjung berisi tulisan **`"null"`**.
  2. **Duplikasi modal "Baca selengkapnya":** Tombol `.read-more-text` dipasangi inline `onclick="showModal('...', '...')"` di `activity.blade.php:87` **sekaligus** event listener di `activity.js:139`. Pemakaian `addslashes()` di dalam atribut HTML `onclick="..."` rawan rusak jika deskripsi mengandung karakter kutip/backslash, dan handler penutup modal inline (`activity.blade.php:138-146`) tidak mengembalikan `document.body.style.overflow = 'auto'` yang dikunci oleh `activity.js:154`.
  3. **Tab aktif berubah sendiri saat mengetik pencarian:** Saat pengunjung berada di tab "Pameran Tetap" (`/kegiatan?type=permanent`) lalu mengetik di kotak pencarian, `activity.js:54-57` langsung memindahkan highlight tab aktif ke "Semua", padahal kartu yang ada di halaman dan `<input type="hidden" name="type" value="permanent">` masih memfilter khusus Pameran Tetap.
- **Perbaikan:** Tambahkan `data-phone="{{ $activity->contact ?? '+62 822-8723-3036' }}"` pada `.contact-number` (atau hapus `e.preventDefault()` agar `tel:` berfungsi di HP), hapus script inline `showModal` di `activity.blade.php:87, 131-147` (cukup gunakan handler di `activity.js`), dan hapus reset tab di `activity.js:54-57`.
- **Kalau dibiarkan:** Pengunjung yang mengklik nomor kontak kegiatan tidak bisa menelepon dan justru menyalin teks `"null"`.

### 15. Klik gambar galeri di detail berita memunculkan error JavaScript
([public/js/user/page_news.js:22](file:///e:/Website/Musperin/public/js/user/page_news.js#L22), [resources/views/user/news-detail.blade.php:58-68](file:///e:/Website/Musperin/resources/views/user/news-detail.blade.php#L58-L68))
- **Apa ini:** Fitur zoom modal saat gambar ke-2 atau ke-3 di artikel berita diklik.
- **Masalah:** `page_news.js:22` membaca `this.nextElementSibling.textContent`. Di `news-detail.blade.php:60,66`, elemen `.gallery-caption` hanya dirender jika `$images[2]->caption` tidak kosong — sedangkan form admin berita tidak memiliki input caption untuk gambar. Akibatnya `this.nextElementSibling` selalu `null`, memicu `Uncaught TypeError: Cannot read properties of null (reading 'textContent')`, dan modal gambar tidak pernah muncul.
- **Perbaikan:** Ubah menjadi `${this.nextElementSibling?.textContent ?? ''}` di `page_news.js:22`.
- **Kalau dibiarkan:** Klik gambar galeri di halaman berita tidak berfungsi sama sekali.

### 16. Angka "Jumlah Pegawai" di Dashboard Admin salah hitung & sejumlah data Profil tidak sinkron dengan tampilan publik
([app/Http/Controllers/Admin/DashboardController.php:28](file:///e:/Website/Musperin/app/Http/Controllers/Admin/DashboardController.php#L28), [resources/views/user/profile.blade.php:47, 119-123](file:///e:/Website/Musperin/resources/views/user/profile.blade.php#L47), [resources/views/user/home.blade.php:29,36,87](file:///e:/Website/Musperin/resources/views/user/home.blade.php#L29), [resources/views/partials/user/footer.blade.php:18-52](file:///e:/Website/Musperin/resources/views/partials/user/footer.blade.php#L18-L52))
- **Apa ini:** Konsistensi antara data yang dikelola admin dengan yang tampil di dashboard dan halaman publik.
- **Masalah:**
  1. **Jumlah Pegawai di Dashboard salah:** `DashboardController:28` menghitung `'totalEmployees' => OrgMember::count()`. Di tabel `org_members`, pimpinan disimpan 1 baris per orang (`is_staff = false`), sedangkan staf disimpan 1 baris per divisi dengan angka jumlah staf di kolom `staff_count` (`is_staff = true`). Dengan data awal (5 pimpinan + 3 divisi yang berisi 5+8+6 = 19 staf, total **24 pegawai**), dashboard menampilkan **8** (jumlah baris tabel).
  2. **Galeri Sejarah di `/profil` dipotong maksimal 2 foto:** `user/profile.blade.php:47` menulis `@foreach($historyImages->take(2) as $img)`. Foto sejarah ke-3 dan seterusnya yang diunggah admin di `/admin/profil` tidak akan pernah muncul di halaman publik.
  3. **Detail anggota organisasi (`details`) tidak pernah ditampilkan:** Di admin (`admin/profile.blade.php:313`), setiap pimpinan punya field "Detail Tambahan" (pendidikan, tahun bergabung). Namun `user/profile.blade.php:119-123` mengabaikan `$member->details` dan justru menampilkan teks statis `"Memimpin Musperin"` hanya untuk `position_number == 1`.
  4. **Jam buka & alamat di Beranda dan Footer masih statis & berbeda dengan database:** Perubahan Lokasi/Jam Operasional di `/admin/profil` tidak mengubah jam buka di Beranda (`user/home.blade.php:29,36`) maupun alamat/telepon di Footer (`partials/user/footer.blade.php`). Bahkan saat ini datanya bertentangan: Beranda menulis Musperin 2 buka `09.00 - 15.00 WIB` di **lantai 1 dan 4** Gedung BKSPPS, sedangkan data Lokasi di `/profil` menulis `09:00-17:00 WIB` di **Lt. 3** Gedung BKSPPS.
- **Perbaikan:** Hitung pegawai dengan `OrgMember::where('is_staff', false)->count() + (int) OrgMember::where('is_staff', true)->sum('staff_count')`; hapus `->take(2)` atau sesuaikan grid galeri sejarah; tampilkan `{{ $member->details }}` jika terisi; dan ambil jam buka/lokasi dari cache `ProfileLocation`.
- **Kalau dibiarkan:** Admin mengubah data di panel admin tetapi angka di dashboard dan informasi di halaman depan/profil tetap salah atau tidak berubah.

### 17. Pencarian/filter hilang saat pindah halaman di 4 menu panel admin
([app/Http/Controllers/Admin/AccountController.php:29](file:///e:/Website/Musperin/app/Http/Controllers/Admin/AccountController.php#L29), [app/Http/Controllers/Admin/ActivityController.php:26](file:///e:/Website/Musperin/app/Http/Controllers/Admin/ActivityController.php#L26), [app/Http/Controllers/Admin/CollectionController.php:24](file:///e:/Website/Musperin/app/Http/Controllers/Admin/CollectionController.php#L24), [app/Http/Controllers/Admin/NewsController.php:27](file:///e:/Website/Musperin/app/Http/Controllers/Admin/NewsController.php#L27))
- **Apa ini:** Pagination di daftar Akun, Kegiatan, Koleksi, dan Berita pada panel admin.
- **Masalah:** Keempat controller memanggil `->paginate(10)` tanpa `->withQueryString()`. Ketika admin mencari kata kunci lalu menekan halaman 2, parameter `?search=...` hilang dan halaman 2 menampilkan seluruh data tanpa filter.
- **Perbaikan:** Tambahkan `->withQueryString()` setelah `paginate(10)` di keempat controller tersebut (seperti yang sudah dilakukan di `AuditLogController:65`).
- **Kalau dibiarkan:** Pencarian data lebih dari 10 item di panel admin tidak bisa berpindah halaman.

### 18. File `.webp` tidak pernah ikut terhapus, dan upload gagal 500 jika ekstensi GD tidak aktif
([app/Services/ImageOptimizer.php:55,72](file:///e:/Website/Musperin/app/Services/ImageOptimizer.php#L55-L72))
- **Apa ini:** Service `ImageOptimizer` yang membuat salinan `.webp` untuk setiap gambar yang diunggah.
- **Masalah:**
  1. Saat gambar diganti atau dihapus di controller (`CollectionController`, `ActivityController`, `NewsController`, `CarouselController`, `AchievementController`, `HistoryController`, `OrgMemberController`, `PartnerController`), controller hanya memanggil `Storage::disk('public')->delete($path)` untuk file asli. File `.webp` pendampingnya tidak pernah dihapus dan menumpuk di storage.
  2. `ImageOptimizer::createWebpVariant` langsung memanggil `@imagecreatefromstring(...)` dan `imagewebp(...)`. Di PHP 8+, operator `@` **tidak** menahan fatal `Error` ketika fungsi tidak ada (jika ekstensi `gd` belum diaktifkan atau dikompilasi tanpa dukungan WebP). Akibatnya semua upload gambar gagal dengan error 500.
- **Perbaikan:** Tambahkan guard `if (!function_exists('imagecreatefromstring') || !function_exists('imagewebp')) return;` di `ImageOptimizer`, tambahkan `"ext-gd": "*"` di `composer.json`, dan buat helper `ImageOptimizer::delete(?string $path)` yang menghapus file asli sekaligus `self::webpPath($path)`.
- **Kalau dibiarkan:** Ruang disk server terus penuh oleh file `.webp` yatim, atau upload gambar crash di server baru yang belum mengaktifkan `ext-gd`.

### 19. Admin bisa mengambil alih akun admin lain, dan owner terakhir bisa menurunkan role dirinya sendiri
([app/Http/Controllers/Admin/AccountController.php:63-112](file:///e:/Website/Musperin/app/Http/Controllers/Admin/AccountController.php#L63-L112))
- **Apa ini:** Pembatasan hak akses di manajemen akun (`/admin/akun`).
- **Masalah:**
  1. `authorizeAccess()` hanya melarang `admin` mengedit `owner`, tetapi mengizinkan `admin` mengedit, mengganti password, menurunkan role, atau menghapus sesama `admin` lain.
  2. Tidak ada pencegahan perubahan `role` pada akun sendiri (`$account->id === auth()->id()`). Seorang `owner` satu-satunya yang tidak sengaja mengubah role dirinya menjadi `admin` atau `staff` akan langsung kehilangan akses ke pengelolaan akun `owner` secara permanen.
- **Perbaikan:** Larang perubahan `role` jika `$account->id === auth()->id()` (atau pastikan minimal tersisa 1 `owner`), dan batasi agar role `admin` hanya boleh mengelola akun `staff` (serta akun dirinya sendiri).
- **Kalau dibiarkan:** Risiko terkunci dari akun `owner` atau saling hapus antar-admin.

### 20. Log audit tidak mencatat perubahan profil, filter "Profile" & label filter "User" keliru, dan kunjungan admin mengotori log
([app/Providers/AppServiceProvider.php:39-44](file:///e:/Website/Musperin/app/Providers/AppServiceProvider.php#L39-L44), [app/Http/Controllers/Admin/AuditLogController.php:15-22, 54-74](file:///e:/Website/Musperin/app/Http/Controllers/Admin/AuditLogController.php#L15-L22), [resources/views/admin/audit-log.blade.php:63-70](file:///e:/Website/Musperin/resources/views/admin/audit-log.blade.php#L63-L70))
- **Apa ini:** Pencatatan dan penyaringan di menu **Histori** (`/admin/histori`).
- **Masalah:**
  1. `AppServiceProvider` hanya memasang `AuditObserver` pada `Collection`, `News`, `Activity`, `User`, `Carousel`, dan `OrgMember`. Enam model profil lainnya (`ProfileHistory`, `ProfileHistoryImage`, `ProfileVisionMission`, `ProfileLocation`, `ProfileAchievement`, `ProfilePartner`) **tidak di-observe** sama sekali.
  2. Di `AuditLogController::OBJECT_MAP`, label `'Profile'` dipetakan ke `'App\Models\Profile'` (class yang tidak ada), sedangkan `OrgMember` tidak ada di `OBJECT_MAP`. Akibatnya memilih filter **Objek: Profile** selalu menghasilkan 0 data, dan log `OrgMember` tampil dengan nama teknis `OrgMember`.
  3. Di `audit-log.blade.php:63-70`, dropdown berlabel **"User"** ("Semua User") sebenarnya mengirim parameter `name="role"` yang berisi daftar role dari user yang masih aktif di tabel `users` (`$users->pluck('role')->unique()`). Jika belum ada user ber-role `staff`, opsi `Staff` tidak muncul.
  4. Ketika admin yang sedang login membuka halaman detail koleksi atau berita publik, `$collection->increment('view_count')` memicu `AuditObserver@updated`, sehingga tabel Histori dipenuhi catatan palsu *"Admin mengubah Collection/News"*.
- **Perbaikan:** Daftarkan semua model profil ke `AuditObserver` dan petakan semuanya ke label `'Profile'` di `AuditLogController`; abaikan event `updated` di `AuditObserver` jika `array_diff(array_keys($model->getChanges()), ['view_count', 'share_count', 'updated_at'])` kosong; serta perbaiki label dropdown filter menjadi **Role** dengan opsi tetap `['owner', 'admin', 'staff']`.
- **Kalau dibiarkan:** Menu Histori kehilangan jejak perubahan profil dan dipenuhi log sampah dari `view_count`.

### 21. Library CDN tanpa versi tetap & tanpa SRI
([resources/views/layouts/admin.blade.php:11,46](file:///e:/Website/Musperin/resources/views/layouts/admin.blade.php#L11), [resources/views/layouts/user.blade.php:13,15-16,28-29](file:///e:/Website/Musperin/resources/views/layouts/user.blade.php#L13))
- **Apa ini:** Pemuatan Chart.js, Font Awesome, jQuery, dan Slick Carousel dari CDN.
- **Masalah:** `layouts/admin.blade.php:46` memuat `https://cdn.jsdelivr.net/npm/chart.js` **tanpa nomor versi** (selalu mengambil versi terbaru yang bisa membawa *breaking changes*). Font Awesome yang dipakai di layout admin & user masih versi beta lama (`6.0.0-beta3`, sedangkan `login.blade.php` memakai `6.4.0`), dan semua tag `<script>`/`<link>` CDN belum dilengkapi atribut `integrity` (SRI).
- **Perbaikan:** Kunci versi Chart.js (mis. `chart.js@4.4.8/dist/chart.umd.min.js`), samakan Font Awesome ke versi stabil (`6.5.2`), dan tambahkan atribut `integrity` + `crossorigin="anonymous"`.
- **Kalau dibiarkan:** Grafik dashboard bisa rusak sewaktu-waktu saat Chart.js merilis versi mayor baru.

### 22. Input angka (`sort_order` & `weight`) tanpa batas atas memicu error 500
([app/Http/Controllers/Admin/CarouselController.php:25,44](file:///e:/Website/Musperin/app/Http/Controllers/Admin/CarouselController.php#L25), [app/Http/Requests/Admin/StoreCollectionRequest.php:21](file:///e:/Website/Musperin/app/Http/Requests/Admin/StoreCollectionRequest.php#L21), [app/Http/Requests/Admin/UpdateCollectionRequest.php:21](file:///e:/Website/Musperin/app/Http/Requests/Admin/UpdateCollectionRequest.php#L21))
- **Apa ini:** Validasi batas maksimum angka sebelum disimpan ke MySQL.
- **Masalah:** Kolom `carousels.sort_order` bertipe `unsignedTinyInteger` (maks 255), tetapi validasinya hanya `integer|min:0`. Kolom `collections.weight` bertipe `decimal(8,1)` (maks `9999999.9`), tetapi validasinya hanya `numeric|min:0`. Nilai di atas batas kolom menyebabkan `QueryException` (HTTP 500).
- **Perbaikan:** Tambahkan `max:255` pada `sort_order` dan `max:9999999.9` pada `weight`.
- **Kalau dibiarkan:** Input angka terlalu besar menghasilkan error 500 alih-alih pesan validasi.

### 23. Kode & aset mati sekitar 3.400 baris + 4,5 MB gambar + `favicon.ico` 0 byte
- **Apa ini:** File sisa prototipe statis yang tidak pernah dipanggil oleh aplikasi Laravel maupun Vite.
- **Masalah:**
  - **File JS tidak terpakai (2.592 baris):** `public/js/admin/add_account.js` (430), `add_activity.js` (664), `add_carousel.js` (149), `add_collection.js` (438), `add_news.js` (539), `charts.js` (41), `history.js` (252), `public/js/user/page.js` (26), `pagination.js` (53). *(Selain itu, `public/js/admin/logout.js` hanya berisi 3 baris komentar kosong).*
  - **File CSS tidak terpakai (1.848 baris):** `public/css/user/test.css` (1.410), `page.css` (408), `search.css` (30).
  - **Gambar tidak terpakai (~4,56 MB):** `public/images/layouts/background.png` (3 MB), `image1.png` (471 KB), `image2.png` (537 KB), `image3.png` (411 KB), `public/images/profile/gallery3.jpg` (139 KB).
  - **`public/favicon.ico` berukuran 0 byte (kosong):** Browser yang meminta `/favicon.ico` mendapat file kosong/rusak.
  - **`analysis_report.md` sudah usang:** Masih memuat laporan lama yang sudah tidak sesuai dengan kondisi kode saat ini.
- **Perbaikan:** Hapus file JS/CSS/gambar yang mati tersebut, isi `public/favicon.ico` dengan ikon museum yang valid (atau `<link rel="icon" href="{{ asset('images/logos/logo.webp') }}">` di layout), dan hapus `analysis_report.md` lama.
- **Kalau dibiarkan:** Membebani ukuran repository dan membingungkan developer saat mencari file yang aktif.

### 24. `.env.example` belum siap dijadikan acuan konfigurasi produksi
([.env.example](file:///e:/Website/Musperin/.env.example))
- **Apa ini:** File contoh konfigurasi environment.
- **Masalah:** Masih menggunakan `APP_NAME=Laravel`, `APP_ENV=local`, `LOG_LEVEL=debug`, serta belum mencantumkan `SESSION_SECURE_COOKIE=true`, `ADMIN_DEFAULT_USERNAME`, dan `ADMIN_DEFAULT_PASSWORD`.
- **Perbaikan:** Ubah `APP_NAME="Museum Perkebunan Indonesia"` dan tambahkan variabel `ADMIN_DEFAULT_USERNAME`, `ADMIN_DEFAULT_PASSWORD`, serta komentar panduan nilai untuk production (`APP_ENV=production`, `APP_DEBUG=false`, `LOG_LEVEL=warning`, `SESSION_SECURE_COOKIE=true`).
- **Kalau dibiarkan:** Deploy yang menyalin `.env.example` berisiko berjalan dengan konfigurasi lokal/debug.

---

## 🟢 Opsional & Edge Cases (Polish UI & Optimasi Kecil)

### 25. Notifikasi sukses muncul ganda (double alert) & wrapper `.main-content` bersarang di panel admin
([resources/views/layouts/admin.blade.php:25-36](file:///e:/Website/Musperin/resources/views/layouts/admin.blade.php#L25-L36), [resources/views/admin/news.blade.php:10-17](file:///e:/Website/Musperin/resources/views/admin/news.blade.php#L10-L17), [resources/views/admin/activities.blade.php:16,161](file:///e:/Website/Musperin/resources/views/admin/activities.blade.php#L16), [resources/views/admin/carousels.blade.php:147](file:///e:/Website/Musperin/resources/views/admin/carousels.blade.php#L147), [resources/views/admin/audit-log.blade.php:218](file:///e:/Website/Musperin/resources/views/admin/audit-log.blade.php#L218))
- `layouts/admin.blade.php` sudah merender banner hijau `session('success')` dan `session('error')` di bagian atas `<main class="main-content">`. Namun halaman `news`, `news-form`, `activities`, `carousels`, dan `audit-log` juga merender toast `session('success')` sendiri, sehingga setiap selesai simpan/hapus muncul **dua notifikasi sukses sekaligus**.
- Selain itu, `accounts`, `accounts-form`, `activities`, `activities-form`, `news`, dan `news-form` membungkus kontennya dengan `<div class="main-content">` di dalam `<main class="main-content">` milik layout.

### 26. Tombol hapus preview gambar di Edit Koleksi & Edit Kegiatan menipu + tombol Batal/Selesai di Carousel tidak berfungsi
([resources/views/admin/collections-form.blade.php:215-223](file:///e:/Website/Musperin/resources/views/admin/collections-form.blade.php#L215-L223), [resources/views/admin/activities-form.blade.php:283-287](file:///e:/Website/Musperin/resources/views/admin/activities-form.blade.php#L283-L287), [resources/views/admin/carousels.blade.php:110-117](file:///e:/Website/Musperin/resources/views/admin/carousels.blade.php#L110-L117))
- Saat mengedit Koleksi atau Kegiatan, mengklik tombol `×` pada preview gambar akan menghapus gambar dari layar dan mengosongkan `<input type="file">`. Namun jika admin langsung menekan "Simpan/Update" tanpa memilih gambar baru, controller melihat tidak ada file baru dan **tetap mempertahankan gambar lama**. Saat tombol `×` diklik di mode edit, sebaiknya set `imageInput.required = true` agar admin tahu mereka wajib memilih gambar pengganti.
- Di halaman Carousel (`/admin/carousel`), setiap upload/ganti/hapus langsung men-submit form secara otomatis. Tombol **"Batal"** dan **"Selesai"** di bagian bawah (`carousels.blade.php:110-117`) hanyalah link `<a href="/admin/carousel">` yang me-reload halaman dan tidak membatalkan perubahan. Rute `PATCH /admin/carousel/{carousel}/toggle` (`CarouselController@toggle`) juga tidak memiliki tombol di UI.

### 27. Tidak ada halaman error `419` (sesi/CSRF kedaluwarsa) dan `503` (maintenance)
([resources/views/errors](file:///e:/Website/Musperin/resources/views/errors))
- Folder `resources/views/errors` hanya berisi `403`, `404`, `500`, dan `502`. Jika admin membiarkan tab form terbuka lebih dari 120 menit lalu klik Simpan, Laravel memunculkan halaman `419 Page Expired` bawaan tanpa desain Musperin. Tambahkan `419.blade.php` dan `503.blade.php`.

### 28. Judul berita yang dibagikan lewat tombol Share bisa menampilkan `&#039;` / `&amp;`
([resources/views/user/news-detail.blade.php:159](file:///e:/Website/Musperin/resources/views/user/news-detail.blade.php#L159))
- `const title = encodeURIComponent('{{ $news->title }}');` melakukan HTML-escaping di dalam string JS. Jika judul berita memuat karakter `&` atau `'`, teks yang terkirim ke WhatsApp/Twitter menjadi `"Kopi &amp; Teh"` (atau error sintaks JS jika judul mengandung backslash sebelum kutip tunggal). Gunakan `const title = encodeURIComponent(@js($news->title));`.

### 29. Gambar pencapaian dari seeder rusak di preview panel admin
([resources/views/admin/profile.blade.php:662](file:///e:/Website/Musperin/resources/views/admin/profile.blade.php#L662), [database/seeders/DatabaseSeeder.php:302-305](file:///e:/Website/Musperin/database/seeders/DatabaseSeeder.php#L302-L305))
- Seeder mengisi `ProfileAchievement.image` dengan URL eksternal Unsplash (`https://images.unsplash.com/...`). Halaman publik `/profil` mengecek `Str::startsWith(..., ['http://', 'https://'])`, tetapi tombol edit di `admin/profile.blade.php:662` langsung memakai `asset('storage/' . $a->image)`, menghasilkan URL rusak `/storage/https://images.unsplash.com/...` saat mengedit prestasi bawaan seeder.

### 30. Konten contoh (dummy) di `DatabaseSeeder.php` & Visi-Misi dipaksa `id = 1`
([database/seeders/DatabaseSeeder.php](file:///e:/Website/Musperin/database/seeders/DatabaseSeeder.php), [app/Http/Controllers/Admin/Profile/VisionController.php:19-22](file:///e:/Website/Musperin/app/Http/Controllers/Admin/Profile/VisionController.php#L19-L22))
- `DatabaseSeeder` berisi nama pejabat fiktif ("Dr. Ahmad Syafii", dll.), nomor telepon contoh `(061) 4531234`, penghargaan "ISO 9001:2015", serta artikel berita dan kegiatan contoh. Pastikan data dummy dibersihkan atau diganti data asli sebelum produksi.
- `VisionController@update` menyimpan dengan `ProfileVisionMission::updateOrCreate(['id' => 1], $validated)`, sedangkan halaman publik dan admin membaca `ProfileVisionMission::first()`. Gunakan `ProfileVisionMission::firstOrNew()` agar tidak bergantung pada angka `id = 1`.

### 31. Detail teknis kecil lainnya (I/O `.webp`, `SoftDeletes` file gambar, kunjungan 404, race condition carousel)
- **Cek disk `.webp` di Blade:** `partials/user/carousel.blade.php:6`, `user/activity.blade.php:48`, dan `user/profile.blade.php:234` memanggil `Storage::disk('public')->exists($webpPath)` untuk setiap item pada setiap request. Aman untuk jumlah data sedikit, namun lebih cepat jika dicek sekali atau selalu dibuat saat upload.
- **File gambar langsung dihapus saat `SoftDeletes`:** Model `Collection`, `News`, dan `Activity` memakai trait `SoftDeletes`, tetapi metoda `destroy()` di controllernya langsung menghapus file gambar dari disk sebelum `$model->delete()`. Jika baris dipulihkan (`restore()`) di masa depan, gambarnya sudah hilang.
- **Kunjungan ke rute yang menghasilkan 404 (mis. `/koleksi/99999` atau `/berita/slug-tidak-ada`):** Karena `TrackVisitor` membungkus grup rute publik dan tidak memeriksa `$response->getStatusCode() < 400`, request ke ID koleksi/berita yang tidak ditemukan tetap tercatat sebagai kunjungan di tabel `visitors`.
- **Race condition batas 3 carousel aktif:** `CarouselController@store` dan `@toggle` menghitung `Carousel::where('is_active', true)->count()` tanpa lock transaksi.

---

## ✅ Checklist Deploy Produksi

Langkah konfigurasi wajib di server produksi sebelum go-live:

- [ ] **PHP 8.3+** dengan ekstensi `gd` (dukungan WebP aktif), `pdo_mysql`, `mbstring`, `fileinfo`, `openssl`
- [ ] **Konfigurasi `.env` produksi:**
  - `APP_NAME="Museum Perkebunan Indonesia"`
  - `APP_ENV=production`
  - `APP_DEBUG=false`
  - `APP_URL=https://domain-resmi-musperin.id`
  - `LOG_LEVEL=warning`
  - `SESSION_SECURE_COOKIE=true`
  - `ADMIN_DEFAULT_USERNAME` & `ADMIN_DEFAULT_PASSWORD` diisi password kuat sebelum seeding
- [ ] Jalankan `php artisan key:generate`
- [ ] Jalankan `php artisan migrate --force` (jalankan `--seed` hanya sekali di awal jika ingin data awal)
- [ ] Jalankan `php artisan storage:link` dan pastikan `storage/` serta `bootstrap/cache/` writable oleh web server
- [ ] Jalankan `npm ci && npm run build` untuk mem-bundle seluruh aset Vite ke `public/build`
- [ ] Jalankan `php artisan config:cache && php artisan route:cache && php artisan view:cache`
- [ ] Pasang Cron Job untuk scheduler pembersihan data harian (`app:prune-old-data`):
  `* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1`
- [ ] Aktifkan HTTPS (SSL) dan redirect semua trafik HTTP ke HTTPS di Nginx/Apache
- [ ] Jadwalkan backup berkala untuk database MySQL dan folder `storage/app/public`

---

## Kesimpulan & Bagian yang Belum Diuji Secara Runtime

- **Kesimpulan:** Aplikasi **belum siap langsung naik ke produksi** sebelum minimal temuan **1 s.d. 9** (dan idealnya **10 s.d. 18**) diperbaiki. Kabar baiknya, arsitektur dasarnya sudah rapi sehingga semua temuan di atas dapat diperbaiki langsung tanpa perlu merombak struktur database atau membuat ulang halaman.
- **Sudah diperiksa 100% secara statis (baris demi baris):** Seluruh file PHP (`app/`, `routes/`, `config/`, `database/`, `tests/`), seluruh Blade template (`resources/views/`), dan seluruh file JavaScript (`public/js/`, `resources/js/`).
- **Belum diuji secara runtime:** Eksekusi `php artisan test` dan uji visual CSS/layout langsung di browser belum dijalankan karena mesin lokal ini belum terpasang runtime PHP & MySQL.
