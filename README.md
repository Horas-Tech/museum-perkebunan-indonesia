# Museum Perkebunan Indonesia (Musperin)

Aplikasi web dan Content Management System (CMS) resmi **Museum Perkebunan Indonesia (Musperin)** untuk menampilkan serta mengelola koleksi artefak, berita, kegiatan edukasi, profil museum, dan statistik kunjungan.

## Fitur Utama

- **Halaman Publik:** Beranda dengan carousel dinamis, katalog & detail koleksi, berita & artikel (multi-gambar, sub-bab, tag, hitung bagikan), agenda kegiatan tetap & khusus, serta profil lengkap museum (sejarah, visi-misi, struktur organisasi, lokasi & peta, pencapaian, mitra).
- **Panel Admin (`/admin`):** Dashboard statistik kunjungan harian/bulanan, CRUD koleksi, berita, kegiatan, carousel, 7 sub-fitur profil, manajemen akun berbasis peran (`owner`, `admin`, `staff`), serta pencatatan histori perubahan otomatis (`AuditObserver`).
- **Optimasi & Keamanan:** Konversi gambar unggahan otomatis (`ImageOptimizer`), pembatasan percobaan login, pencabutan sesi aktif saat reset password, sanitasi URL Google Maps Embed, dan jadwal pembersihan data lawas (`app:prune-old-data`).

## Teknologi

- **Backend:** PHP ≥ 8.4, Laravel 13.x
- **Database:** MySQL 8.x (produksi) / SQLite (pengembangan & pengujian)
- **Frontend Asset Bundler:** Vite 8.x + Tailwind CSS v4 (butuh Node.js ≥ 22.12 atau ^20.19)
- **Pengujian Otomatis:** PHPUnit 12.x

## Instalasi Singkat

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
npm install
npm run build
```

Jalankan `php artisan db:seed --class=DemoContentSeeder` secara manual untuk mengisi konten contoh di lingkungan pengembangan.

> Akun awal hasil seeder di lingkungan `local`: username `admin`, password `changeme123` (`owner`). Di staging/production, isi `ADMIN_DEFAULT_PASSWORD` (minimal 12 karakter) sebelum `db:seed`; seeder menolak berjalan tanpa password kuat.
>
> Checklist deploy lengkap: [Audit_Check.md](Audit_Check.md).

## Menjalankan Pengembangan & Pengujian

```bash
# Menjalankan server pengembangan lokal
php artisan serve
npm run dev

# Menjalankan seluruh pengujian otomatis
php artisan test
```

## Dokumentasi Lebih Lanjut

- Panduan arsitektur, skema database, alur autentikasi, dan deployment lengkap: [DOKUMENTASI.md](DOKUMENTASI.md)
- Daftar audit pra-produksi: [AUDIT_PRA_PRODUKSI.md](AUDIT_PRA_PRODUKSI.md)
- Checklist code review lanjutan: [docs/CODE_REVIEW.md](docs/CODE_REVIEW.md)
