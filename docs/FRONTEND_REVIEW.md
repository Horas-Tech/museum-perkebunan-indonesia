# Frontend & UI/UX Code Review — Museum Perkebunan Indonesia (Musperin)

> **Tanggal review:** 27 November 2026
> **Basis branch:** `feat/activity-filter-ajax`
> **Branch perbaikan kritis:** `fix/frontend-critical-findings`
> **Cakupan:** Seluruh halaman publik (`user/*`, `partials/user/*`), halaman error (`errors/*`), panel admin (`admin/*`, `partials/admin/*`), serta seluruh file CSS dan JavaScript terkait.

---

## Ringkasan Prioritas

| Prioritas | Keterangan | Jumlah | Nomor |
|---|---|---|---|
| 🔴 **Wajib Diperbaiki** | Bug fungsi nyata, celah keamanan atribut/redirect, & *scroll* mobile macet | 8 | 1 – 8 |
| 🟡 **Sebaiknya Diperbaiki** | Kendala UI/UX form, bentrok selector CSS, gambar pecah, & layout halaman error | 8 | 9 – 16 |
| 🟢 **Penyempurnaan** | Perbaikan kecil interaksi, kelengkapan informasi tabel, SEO/Open Graph, & beban aset | 4 | 17 – 20 |

---

## 🔴 Wajib Diperbaiki (Bug Fungsi, Keamanan & Kerusakan UI Mobile)

- [ ] **1. Form `<form>` bersarang di Tab Struktur Organisasi Admin membuat tombol "Simpan Staff" mati & berisiko salah hapus** — `resources/views/admin/profile.blade.php:338-377`
  - **Apa ini:** Form tambah/edit divisi staf (`#staff-form`) di `/admin/profil` tab Struktur Organisasi.
  - **Masalah:** Di dalam `<form id="staff-form">` terdapat perulangan `<form method="POST"> @method('DELETE')` untuk hapus divisi. Karena HTML5 melarang `<form>` di dalam `<form>`, parser browser menutup `#staff-form` lebih awal pada `</form>` pertama (membuat tombol **Simpan Staff** berada di luar form dan mati total) serta menyerap `<input name="_method" value="DELETE">` ke dalam `#staff-form` (menekan `Enter` saat mengedit divisi justru mengirim `DELETE` dan menghapus data).
  - **Perbaikan:** Pindahkan daftar `.division-list` (beserta form hapus divisinya) ke luar tag penutup `</form>` milik `#staff-form`.
  - **Kalau dibiarkan:** Admin tidak dapat menyimpan divisi staf melalui tombol Simpan dan berisiko menghapus divisi secara tidak sengaja saat mengedit.

- [ ] **2. Celah *JavaScript Breakout* (`SyntaxError` / XSS) pada atribut `onsubmit` konfirmasi hapus akun** — `resources/views/admin/accounts.blade.php:85`
  - **Apa ini:** Dialog konfirmasi hapus akun di `/admin/akun` (`onsubmit="return confirm('Yakin hapus akun {{ $account->username }}?')"`).
  - **Masalah:** Di dalam atribut event HTML `onsubmit`, entitas `&#039;` hasil escaping Blade didekode kembali menjadi kutip tunggal `'` oleh parser HTML sebelum diserahkan ke mesin JavaScript. Jika `username` mengandung karakter `'` atau `\`, string JS terputus (`SyntaxError` sehingga konfirmasi gagal atau mengeksekusi ekspresi JS).
  - **Perbaikan:** Pindahkan pesan konfirmasi ke atribut `data-confirm="Yakin hapus akun {{ $account->username }}?"` pada `<form>` dan tangani lewat event listener `submit` di JavaScript.
  - **Kalau dibiarkan:** Akun dengan karakter kutip merusak konfirmasi hapus dan membuka celah injeksi skrip di halaman manajemen akun.

- [ ] **3. Modal *lightbox* galeri foto Berita tidak memiliki CSS sama sekali** — `public/js/user/page_news.js:19-52`, `public/css/user/page_news.css:1-773`
  - **Apa ini:** Fitur perbesar foto saat pengunjung mengklik Gambar 2 / Gambar 3 di halaman detail `/berita/{slug}`.
  - **Masalah:** `page_news.js` menambahkan elemen `.image-modal`, `.modal-content`, `.modal-caption`, dan `.modal-close` ke `document.body`, tetapi `page_news.css` tidak memiliki aturan CSS untuk keempat class tersebut. Saat diklik, tidak ada popup overlay yang tampil dan gambar justru menumpuk mentah di bawah `<footer>`.
  - **Perbaikan:** Tambahkan styling overlay modal tetap (*fixed*) untuk `.image-modal`, `.modal-content`, `.modal-caption`, dan `.modal-close` di `page_news.css`, serta dukungan tombol `Escape` dan penguncian *scroll* latar di `page_news.js`.
  - **Kalau dibiarkan:** Klik foto galeri tampak rusak dan mengacaukan bagian bawah halaman berita.

- [ ] **4. Layar HP macet tidak bisa di-*scroll* vertikal pada "Struktur Organisasi" (`/profil`) & "Berita Terkait" (`/berita/{slug}`)** — `public/js/user/profile.js:107-160`, `public/css/user/profile.css:1149,1422,1515`, `public/js/user/page_news.js:67-143`
  - **Apa ini:** Penanganan sentuhan jari (`touchmove` dengan `{ passive: false }`) pada bagian Struktur Organisasi dan deretan Berita Terkait.
  - **Masalah:** Di `/profil` layar mobile, CSS mengunci `.profile-section.struktur { overflow: hidden !important; }` sementara `profile.js` tetap memanggil `e.preventDefault()` pada geseran vertikal. Di `/berita/{slug}`, `page_news.js` memanggil `e.preventDefault()` pada setiap `touchmove` di atas `.related-news-grid` tanpa memeriksa apakah geseran pengguna mengarah vertikal atau horizontal.
  - **Perbaikan:** Hapus pencegahan `touchmove` vertikal yang memblokir *scroll* halaman, gunakan *native touch scrolling* CSS yang mulus pada mobile, dan batasi *drag-scroll* kursor untuk interaksi horizontal yang aman.
  - **Kalau dibiarkan:** Pengunjung di ponsel terjebak tidak bisa menggulir halaman naik/turun saat jari menyentuh area tersebut.

- [ ] **5. Empat form Admin menaruh atribut `required` pada `<input type="file">` yang berstatus `display: none`** — `resources/views/admin/collections-form.blade.php:140-141,222`, `resources/views/admin/activities-form.blade.php:109,284`, `resources/views/admin/profile.blade.php:100,727`, `public/css/admin/add_profile.css:375-377`, `public/js/admin/add_profile.js:55,481`
  - **Apa ini:** Validasi wajib unggah gambar pada form Koleksi, Kegiatan, Foto Sejarah, dan Mitra.
  - **Masalah:** Browser memblokir submit form secara diam-diam (`An invalid form control with name='...' is not focusable`) tanpa menampilkan pesan apa pun di layar apabila input yang berstatus `required` disembunyikan dengan `display: none`.
  - **Perbaikan:** Hapus atribut HTML `required` pada input file yang tersembunyi dan ganti dengan pemeriksaan JavaScript saat `submit` yang menampilkan pesan peringatan terlihat jelas (dengan validasi server tetap menjadi penjaga akhir).
  - **Kalau dibiarkan:** Tombol Simpan tampak mati total tanpa petunjuk saat admin lupa memilih gambar.

- [ ] **6. Celah *Open Redirect* di halaman error `419` & kebocoran `window.opener` (*Reverse Tabnabbing*) pada tautan eksternal** — `resources/views/errors/419.blade.php:32`, `resources/views/user/news-detail.blade.php:169`, `resources/views/partials/user/footer.blade.php:27-29`
  - **Apa ini:** Tombol *"Kembali ke Halaman Sebelumnya"* pada halaman 419 (`url()->previous()`) serta pembukaan tab eksternal pada tombol bagikan berita dan ikon media sosial footer.
  - **Masalah:** `url()->previous()` mengambil nilai header HTTP `Referer` secara langsung sehingga POST lintas-domain tanpa CSRF yang memicu 419 akan menautkan tombol utama kembali ke domain eksternal pengirim. Selain itu, `window.open(shareUrl, '_blank')` belum menyertakan `'noopener,noreferrer'` dan tautan sosial di footer belum memiliki `rel="noopener noreferrer"`.
  - **Perbaikan:** Validasi agar URL tujuan di `419.blade.php` hanya dipakai bila berasal dari host aplikasi yang sama (fallback ke `route('home')`), tambahkan `'noopener,noreferrer'` pada `window.open`, serta `rel="noopener noreferrer"` pada link footer.
  - **Kalau dibiarkan:** Halaman 419 dapat memantulkan tautan ke situs luar, dan tab baru dari `window.open` masih mengekspos `window.opener`.

- [ ] **7. Penyisipan `innerHTML` tanpa escaping & kebocoran pratinjau/file lama saat pindah item Edit di `/admin/profil`** — `public/js/admin/add_profile.js:192-198,368-374,653-659,706-712,889-907`
  - **Apa ini:** Pembuatan pratinjau gambar pada form Foto Sejarah, Anggota Organisasi, Prestasi, dan Mitra di `/admin/profil`.
  - **Masalah:** Pratinjau dibangun menggunakan template string `innerHTML` dari atribut `data-*-url`, serta ketika admin berpindah mengedit baris lain yang tidak memiliki gambar (`null`), pratinjau item sebelumnya tidak dibersihkan dan `input[type="file"].value` tidak dikosongkan.
  - **Perbaikan:** Buat elemen pratinjau menggunakan `document.createElement('img')` + `createElement('button')`, selalu kosongkan `fileInput.value = ''` saat membuka mode Edit, dan panggil `resetImagePreview(preview)` bila item tidak memiliki gambar.
  - **Kalau dibiarkan:** Foto milik data sebelumnya tampak terbawa ke form data lain dan file yang belum tersimpan dapat menimpa data berikutnya.

- [ ] **8. Teks literal `\n\n` tercetak mentah di artikel Berita Sawit & baris baru tunggal hilang di detail Berita** — `database/seeders/DatabaseSeeder.php:208,216,217`, `resources/views/user/news-detail.blade.php:9,51,75-77,81-82`
  - **Apa ini:** Data awal artikel panjang kelapa sawit di seeder dan perenderan paragraf di `/berita/{slug}`.
  - **Masalah:** Di `DatabaseSeeder.php`, pemisah paragraf `\n\n` ditulis di dalam kutip tunggal PHP (`'...\n\n...'`) sehingga tersimpan sebagai karakter literal `\` dan `n` dan tampil mentah di halaman berita. Selain itu, `<p>{{ $p }}</p>` menghilangkan baris baru tunggal (`\n`) di dalam paragraf maupun sub-bab.
  - **Perbaikan:** Ubah string konten ber-`\n\n` di `DatabaseSeeder.php` ke kutip ganda (atau normalisasi `\r\n` / literal `\\n\\n` saat merender), dan gunakan `{!! nl2br(e($p)) !!}` pada paragraf isi serta sub-bab di `news-detail.blade.php`.
  - **Kalau dibiarkan:** Artikel contoh utama menampilkan karakter `\n\n` mentah dan format baris baru dari admin tidak tampil sesuai ketikan.

---

## 🟡 Sebaiknya Diperbaiki (Kendala UI/UX, Bentrok CSS & Gambar Pecah)

- [ ] **9. Gagal validasi di `/admin/profil` me-reset tab ke "Sejarah", menutup form, dan menghapus seluruh ketikan** — `resources/views/admin/profile.blade.php:30-790`, `app/Http/Controllers/Admin/Profile/*.php`
- [ ] **10. Ikon avatar Struktur Organisasi putih di atas putih (`/profil`) & 5 gambar avatar pecah (`via.placeholder.com`) di `/admin/profil`** — `resources/views/user/profile.blade.php:114,138`, `resources/views/admin/profile.blade.php:402`
- [ ] **11. Selector global `header` bocor ke `<article><header>` di Detail Koleksi & posisi `.card-date` Koleksi Terkait bertumpuk** — `public/css/user/header.css:1-17`, `resources/views/user/collection-detail.blade.php:29-37`, `public/css/user/page_collection.css:365-487`
- [ ] **12. Toast salin kontak di `/kegiatan` memanjang setinggi layar penuh & link `tel:` terblokir di HP** — `resources/views/user/activity.blade.php:118,150`, `public/css/user/activity.css:451-475`, `public/js/user/activity.js:310-324`
- [ ] **13. Pengunjung terjebak pada filter Tag di `/berita` tanpa tombol reset & filter `/koleksi` masih me-reload halaman penuh** — `resources/views/user/news.blade.php:17-19`, `resources/views/user/collection.blade.php:12-55`
- [ ] **14. Iframe peta meluber keluar kartu di `/admin/profil`, tabel terpotong `overflow: hidden`, & `scale(0.88)` merusak `/profil` mobile** — `resources/views/admin/profile.blade.php:577-580`, `public/css/admin/blade-compat.css:109-111`, `public/css/user/profile.css:1000-1021`
- [ ] **15. Ketidaksinkronan validasi form Admin (`end_date` Kegiatan, Sub-bab Berita, Login tanpa `$errors`, & tanpa pencegah klik ganda)** — `resources/views/admin/activities-form.blade.php:140-145`, `resources/views/admin/news-form.blade.php:207-229`, `resources/views/admin/login.blade.php:24-28`
- [ ] **16. Halaman Error (`404`, `419`, `500`, `502`, `503`): kotak deskripsi terbelah akibat `<div>` di dalam `<p>`, logo gepeng, dan *scroll* terkunci** — `resources/views/errors/404.blade.php:27-45`, `public/css/errors/404.css:21-58`, `resources/views/errors/503.blade.php:25-27`

---

## 🟢 Penyempurnaan UI/UX, Performa & Aksesibilitas

- [ ] **17. Klik salin kontak di `/profil` gagal pada HTTP non-localhost & request kosong saat tutup modal zoom koleksi** — `public/js/user/profile.js:952`, `public/js/user/page_collection.js:20-33`
- [ ] **18. Tabel `/admin/histori` menyembunyikan deskripsi item yang diubah & peringatan *Leave site?* tetap muncul setelah klik Batal di `/admin/profil`** — `resources/views/admin/audit-log.blade.php:98-136`, `public/js/admin/add_profile.js:1105-1140`
- [ ] **19. Logo Header belum berupa link ke Beranda, kontak Footer belum interaktif, & detail Berita/Koleksi belum memiliki tag Open Graph** — `resources/views/partials/user/header.blade.php:2-8`, `resources/views/partials/user/footer.blade.php:15-24`, `resources/views/layouts/user.blade.php:6-8`
- [ ] **20. Beban aset berlebih: `Chart.js` dimuat di semua halaman Admin, CSS per halaman Admin belum lewat Vite, & `home.css` ikut terbundel di `/kegiatan`** — `resources/views/layouts/admin.blade.php:47`, `resources/css/musperin-user-activity.css:2`
