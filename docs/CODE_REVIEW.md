# Code Review — Museum Perkebunan Indonesia (Musperin)

> **Tanggal review:** 27 November 2026
> **Basis commit:** `2268307` (`main`)
> **Branch perbaikan kritis:** `fix/review-critical-findings`
> **Branch perbaikan penting:** `fix/review-important-findings`
> **Asumsi beban:** Satu server produksi, trafik kecil–menengah (ratusan hingga beberapa ribu kunjungan per hari), beberapa staf admin aktif bersamaan.

---

## Ringkasan Prioritas

| Prioritas | Keterangan | Jumlah | Nomor |
|---|---|---|---|
| 🔴 **Wajib Diperbaiki** | Bug logika nyata & keamanan sesi | 5 | 1 – 5 |
| 🟡 **Sebaiknya Diperbaiki** | Skalabilitas, cakupan test, performa query & kebersihan kode | 7 | 6 – 12 |
| 🟢 **Opsional** | Penyempurnaan pencarian, reduksi duplikasi & perapihan kecil | 3 | 13 – 15 |

---

## 🔴 Wajib Diperbaiki (Bug Logika & Keamanan Sesi)

- [x] **1. Gambar utama berita hilang (atau gagal disimpan) saat slot Gambar 1 dihapus di form Berita** — `resources/views/admin/news-form.blade.php:341-405`, `app/Http/Controllers/Admin/NewsController.php:58-68,123-148`
  - **Apa ini:** Pengaturan nomor posisi gambar (`position` 1, 2, 3) saat menambah atau mengedit berita.
  - **Masalah:**
    1. Saat **Tambah Berita**, jika admin menekan `+ Tambah Gambar` lalu menghapus Slot 1, fungsi `updateImageLabels()` mengubah teks label slot kedua menjadi *"Gambar 1"*, tetapi membiarkan `data-position="2"` dan `name="image_2"`. Saat disimpan, server menolak dengan *"Gambar utama wajib diunggah"* (`image_1` kosong).
    2. Saat **Edit Berita** yang memiliki lebih dari 1 gambar, jika admin menghapus Gambar 1 lalu menyimpan, gambar berikutnya tetap berada di `position = 2` (tidak naik menjadi `1`), atau jika admin sekaligus menambah gambar baru di slot kedua, terjadi bentrok posisi dengan baris lama di `position = 2`. Padahal Beranda, Daftar Berita, dan Hero Detail Berita hanya mengambil gambar dengan `position = 1`.
  - **Perbaikan:** Di `news-form.blade.php`, set atribut `name` input file berurutan `image_1..image_3` mengikuti urutan slot di DOM (`i + 1`). Di `NewsController@store` dan `NewsController@update`, rapatkan ulang (`compact`) kolom `position` gambar yang tersisa menjadi `1, 2, ...` secara berurutan setelah penghapusan dan setelah penyimpanan gambar baru.
  - **Kalau dibiarkan:** Admin gagal menyimpan berita baru jika pernah menghapus slot pertama, dan berita yang gambar pertamanya dihapus kehilangan sampul di seluruh halaman publik.

- [x] **2. Deklarasi `function fmtDate()` di Blade memicu Fatal Error jika view dirender lebih dari sekali** — `resources/views/admin/activities.blade.php:10-13,72-76`
  - **Apa ini:** Fungsi PHP pemformat tanggal `d/m/Y` di bagian atas template daftar kegiatan admin (`/admin/kegiatan`).
  - **Masalah:** `function fmtDate($d)` dideklarasikan di scope global PHP tanpa `function_exists`. Jika proses PHP merender view ini lebih dari sekali dalam satu eksekusi (misalnya pada pengujian PHPUnit yang memanggil `GET /admin/kegiatan` dua kali, atau pada Laravel Octane), PHP berhenti dengan `FatalError: Cannot redeclare fmtDate()`.
  - **Perbaikan:** Hapus deklarasi `fmtDate()` dan gunakan `$activity->start_date?->format('d/m/Y')` serta `$activity->end_date?->format('d/m/Y')` secara langsung karena keduanya sudah di-cast sebagai `date` di `app/Models/Activity.php:27-28`.
  - **Kalau dibiarkan:** Pengujian otomatis pada halaman kegiatan admin crash dengan error fatal dan view tidak aman dirender berulang.

- [x] **3. Judul atau Tag berita yang hanya berisi simbol/karakter non-Latin menghasilkan `slug` kosong** — `app/Http/Controllers/Admin/NewsController.php:43-48,71-83,151-165`
  - **Apa ini:** Pembuatan URL berita (`slug`) dan slug tag memakai `Str::slug(...)`.
  - **Masalah:** Jika judul atau nama tag hanya berisi simbol/tanda baca (misalnya `"+++"`) yang menghasilkan string kosong `""` dari `Str::slug()`, berita tersimpan dengan `slug = ""` (URL `/berita/` tertangkap rute daftar berita sehingga artikel tidak bisa dibuka), sedangkan tag dengan slug kosong saling menimpa pada baris `slug = ""` yang sama.
  - **Perbaikan:** Berikan fallback `'berita-' . Str::lower(Str::random(6))` bila `Str::slug($validated['title']) === ''`, dan lewati pembuatan tag apabila `Str::slug($name) === ''`.
  - **Kalau dibiarkan:** Berita dengan judul non-alfanumerik tidak dapat diakses publik dan tag bersimbol tergabung secara salah.

- [x] **4. Pencarian Kegiatan di halaman publik (`/kegiatan`) berbeda hasil antara saat mengetik dan saat tekan Enter** — `app/Http/Controllers/User/ActivityController.php:22-24`, `public/js/user/activity.js:40-44`
  - **Apa ini:** Kotak pencarian kegiatan bagi pengunjung di `/kegiatan`.
  - **Masalah:** Saat pengunjung mengetik kata kunci yang ada di deskripsi kegiatan (misalnya `"sangrai"`), filter JavaScript menampilkan kartunya karena memeriksa judul (`h3`) **dan** deskripsi (`.excerpt-text`). Namun ketika pengunjung menekan **Enter**, `User\ActivityController@index` hanya mencari pada kolom `name`, sehingga kegiatan tersebut menghilang.
  - **Perbaikan:** Perluas query pencarian di `User\ActivityController@index` menjadi mencari pada `name` atau `description` di dalam closure `where(function ($q) ...)` agar tetap menghormati filter `status = 'active'` dan `type`.
  - **Kalau dibiarkan:** Pengunjung mendapati hasil pencarian yang muncul saat mengetik tiba-tiba hilang setelah menekan Enter.

- [x] **5. Penggantian password akun oleh Owner tidak langsung memutus sesi aktif akun tersebut** — `app/Http/Controllers/Admin/AccountController.php:83-88`, `config/session.php:21,89`
  - **Apa ini:** Proses pembaruan password akun staf/admin melalui `/admin/akun/{account}`.
  - **Masalah:** Aplikasi memakai `SESSION_DRIVER=database` (masa aktif 120 menit) tanpa middleware `AuthenticateSession`. Ketika sebuah akun terindikasi bocor dan `owner` mengganti password akun tersebut, baris sesi aktif milik akun itu di tabel `sessions` tidak dihapus sehingga pengguna yang sudah terlanjur login masih tetap memiliki akses hingga 2 jam.
  - **Perbaikan:** Di `AccountController@update`, apabila password akun pengguna lain diubah, hapus seluruh sesi aktif miliknya di tabel `sessions` (`where('user_id', $account->id)->delete()`) dan perbarui `remember_token`.
  - **Kalau dibiarkan:** Reset password darurat tidak segera menghentikan akses sesi yang sedang aktif.

---

## 🟡 Sebaiknya Diperbaiki (Skalabilitas, Test, Performa & Kebersihan Kode)

- [x] **6. Alur paling berisiko belum memiliki Feature Test otomatis menyeluruh** — `tests/Feature/`
  - **Apa ini:** Cakupan pengujian otomatis di `tests/Feature` (`AuthTest`, `ContentCrudTest`, `ErrorPagesTest`, `PublicPageTest`, `RoleAccessTest`, `ShareApiTest`, `ExampleTest`).
  - **Masalah:** Belum semua skenario berisiko tinggi (seperti CRUD 7 sub-fitur Profil termasuk penolakan XSS `map_embed`, larangan `admin` mengedit sesama `admin`, penyaringan hash password di `AuditObserver`, dan command `app:prune-old-data`) memiliki test regresi.
  - **Perbaikan:** Tambahkan Feature Test terfokus untuk skenario-skenario tersebut.
  - **Kalau dibiarkan:** Regresi pada fitur profil, otorisasi akun, atau jadwal pembersihan data tidak terdeteksi otomatis.

- [x] **7. Potensi *race condition* 500 pada pencatatan pengunjung bersamaan (`Visitor::firstOrCreate`)** — `app/Http/Middleware/TrackVisitor.php:38-41`
  - **Apa ini:** Penyimpanan kunjungan harian dengan constraint unik `UNIQUE(session_id, visited_date)`.
  - **Masalah:** `firstOrCreate()` menjalankan `SELECT` lalu `INSERT` biasa. Dua request paralel dengan cookie `musperin_visitor_id` yang sama saat sesi baru dimulai dapat sama-sama lolos `SELECT` lalu memicu error MySQL `1062 Duplicate entry`.
  - **Perbaikan:** Ganti `Visitor::firstOrCreate(...)` dengan `Visitor::createOrFirst(...)`.
  - **Kalau dibiarkan:** Request ganda simultan dari pengunjung yang sama berpotensi menghasilkan HTTP 500.

- [x] **8. Query N+1 pada "Koleksi Terkait" & pemuatan gambar berlebih di Daftar Berita** — `app/Http/Controllers/User/CollectionController.php:53-56`, `app/Http/Controllers/User/NewsController.php:13,44-51`
  - **Apa ini:** Pengambilan data relasi pada halaman publik koleksi dan berita.
  - **Masalah:** `$related` di `User\CollectionController@show` belum memanggil `with('category')` padahal view mengakses `$item->category->name` (`resources/views/user/collection-detail.blade.php:113`), dan ikut mencocokkan koleksi tanpa kategori bila `category_id` bernilai `null`. Selain itu, `User\NewsController` memuat semua gambar (`with('images')`) padahal kartu daftar hanya memerlukan `position = 1`, serta tetap menjalankan query `$related` saat `$tagIds` kosong.
  - **Perbaikan:** Tambahkan `with('category')` pada `$related` koleksi (hanya jika `category_id` tidak `null`), batasi `images` ke `position = 1` di daftar berita, dan kembalikan koleksi kosong bila `$tagIds->isEmpty()`.
  - **Kalau dibiarkan:** Halaman detail menjalankan sejumlah query database tambahan yang tidak perlu.

- [x] **9. Penyisipan teks ke `innerHTML` tanpa escaping di modal galeri berita & chip form admin** — `public/js/user/page_news.js:23-29`, `resources/views/admin/news-form.blade.php:302`, `resources/views/admin/activities-form.blade.php:369`
  - **Apa ini:** Pembuatan elemen DOM dinamis dengan template string `innerHTML`.
  - **Masalah:** Jika judul/caption gambar di `page_news.js` atau input tag/fitur di admin mengandung karakter `"` atau `<`, struktur HTML pada modal/chip dapat rusak atau diinterpretasikan sebagai markup HTML.
  - **Perbaikan:** Gunakan `document.createElement(...)` dan tetapkan teks menggunakan `.textContent` / properti `.alt`.
  - **Kalau dibiarkan:** Karakter kutip atau kurung sudut merusak tampilan modal galeri dan chip input.

- [x] **10. `layout.css` dimuat dua kali di seluruh halaman Admin dan berisiko menimpa CSS responsif** — `resources/views/layouts/admin.blade.php:14-17`, `resources/css/musperin-admin.css:2`
  - **Apa ini:** Urutan pemuatan stylesheet utama di `<head>` layout admin.
  - **Masalah:** `@vite('resources/css/musperin-admin.css')` sudah membundel `layout.css`, tetapi baris 17 di `layouts/admin.blade.php` memuat lagi `<link rel="stylesheet" href="{{ asset('css/admin/layout.css') }}">` setelah `@stack('styles')`.
  - **Perbaikan:** Hapus tag `<link>` duplikat untuk `css/admin/layout.css` di `layouts/admin.blade.php`.
  - **Kalau dibiarkan:** Unduhan CSS berulang dan potensi konflik spesifisitas terhadap `responsive.css` / `blade-compat.css`.

- [x] **11. Dependensi `axios` & `tailwindcss` beserta entrypoint `app.js` / `app.css` tidak pernah dipakai** — `package.json:10-15`, `vite.config.js:9-10,31`, `resources/css/app.css:1-9`, `resources/js/app.js:1`, `resources/js/bootstrap.js:1-4`
  - **Apa ini:** Paket npm dan entrypoint bawaan skeleton awal Laravel.
  - **Masalah:** Tidak ada satu pun template Blade yang memuat `resources/css/app.css` atau `resources/js/app.js`, namun ketiganya tetap diinstal dan dibundel pada setiap `npm run build`.
  - **Perbaikan:** Hapus `app.css`, `app.js`, `bootstrap.js`, bersihkan dari `vite.config.js`, dan lepas `axios`, `tailwindcss`, serta `@tailwindcss/vite` dari `package.json`.
  - **Kalau dibiarkan:** Menambah ukuran `node_modules`, waktu build, dan permukaan audit dependensi tanpa terpakai.

- [x] **12. File mati (`AdminAuth.php`, `welcome.blade.php`), import `Storage` menganggur, dan dokumentasi belum mutakhir** — `app/Http/Middleware/AdminAuth.php:1-20`, `resources/views/welcome.blade.php:1-9`, `DOKUMENTASI.md:150,201,244,537,557`, `README.md:1-58`
  - **Apa ini:** Sisa file bawaan dan dokumen handover teknis.
  - **Masalah:** `AdminAuth.php` dan `welcome.blade.php` tidak dipakai oleh rute mana pun; 7 controller admin menyisakan `use Illuminate\Support\Facades\Storage;` yang tidak terpakai; `README.md` masih berisi template bawaan Laravel; dan `DOKUMENTASI.md` masih menyebut `AdminAuth`, `queue:listen` wajib di production, serta hanya 6 model audit.
  - **Perbaikan:** Hapus file dan import yang menganggur, serta perbarui `README.md` dan `DOKUMENTASI.md`.
  - **Kalau dibiarkan:** Developer berikutnya dapat salah memahami arsitektur saat membaca dokumentasi.

---

## 🟢 Opsional / Penyempurnaan Kecil

- [ ] **13. Karakter `%` dan `_` pada input pencarian `LIKE` belum di-escape** — `app/Http/Controllers/Admin/AccountController.php:24-25`, `app/Http/Controllers/Admin/ActivityController.php:20`, `app/Http/Controllers/Admin/CollectionController.php:21`, `app/Http/Controllers/Admin/NewsController.php:24`, `app/Http/Controllers/Admin/AuditLogController.php:38-41`, `app/Http/Controllers/User/ActivityController.php:23`, `app/Http/Controllers/User/CollectionController.php:19`, `app/Http/Controllers/User/NewsController.php:16`
  - **Apa ini:** Pencarian teks menggunakan operator SQL `LIKE`.
  - **Masalah:** Input `%` atau `_` dibaca SQL sebagai *wildcard*, sehingga mengembalikan seluruh baris data alih-alih mencocokkan karakter literal.
  - **Perbaikan:** Escape menggunakan `addcslashes($request->search, '%_\\')` sebelum dibungkus `'%'`.
  - **Kalau dibiarkan:** Pencarian kata yang memuat simbol `%` atau `_` mengembalikan hasil yang terlalu luas.

- [ ] **14. Duplikasi kode pemrosesan Tag, Sub-bab, dan `prepareForValidation` Berita** — `app/Http/Controllers/Admin/NewsController.php:71-96,151-179`, `app/Http/Requests/Admin/StoreNewsRequest.php:14-56`, `app/Http/Requests/Admin/UpdateNewsRequest.php:14-53`
  - **Apa ini:** Blok logika identik di pasangan tambah dan ubah berita.
  - **Masalah:** Sekitar 65 baris kode ditulis berulang di `store()`/`update()` dan `StoreNewsRequest`/`UpdateNewsRequest`.
  - **Perbaikan:** Ekstrak method privat `syncTags()` & `syncSubsections()` di `NewsController`, dan buat `UpdateNewsRequest` mewarisi `StoreNewsRequest`.
  - **Kalau dibiarkan:** Perubahan aturan input berita di masa depan harus selalu diedit di banyak tempat.

- [ ] **15. Kategori Koleksi kosong (0 koleksi) tetap tampil di filter halaman publik** — `app/Http/Controllers/User/CollectionController.php:32-34`, `app/Providers/AppServiceProvider.php:83-92`
  - **Apa ini:** Daftar kategori di dropdown filter `/koleksi`.
  - **Masalah:** Kategori yang dibuat dari salah ketik melalui `CollectionCategory::firstOrCreate` tetap muncul di dropdown pengunjung walaupun semua koleksinya sudah dipindah atau dihapus.
  - **Perbaikan:** Gunakan `CollectionCategory::whereHas('collections')` pada cache `'public:collection-categories'` dan bersihkan cache tersebut saat `Collection` berubah.
  - **Kalau dibiarkan:** Kategori kosong sisa salah ketik ikut terlihat oleh pengunjung.
