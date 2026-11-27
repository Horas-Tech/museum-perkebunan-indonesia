<?php

declare(strict_types=1);

/**
 * Deterministic SQLite database initializer for Playwright visual regression.
 * Operates exclusively on database/visual_testing.sqlite — never touches
 * database/database.sqlite or any production database.
 */

$root = dirname(__DIR__, 2);
$dbPath = $root . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'visual_testing.sqlite';

if (file_exists($dbPath)) {
    @unlink($dbPath);
}
touch($dbPath);

// Force environment variables BEFORE booting Laravel
$_ENV['APP_ENV'] = 'testing';
$_ENV['APP_DEBUG'] = 'false';
$_ENV['DB_CONNECTION'] = 'sqlite';
$_ENV['DB_DATABASE'] = $dbPath;
$_ENV['CACHE_STORE'] = 'array';
$_ENV['SESSION_DRIVER'] = 'file';
$_ENV['ADMIN_DEFAULT_USERNAME'] = 'admin';
$_ENV['ADMIN_DEFAULT_PASSWORD'] = 'changeme123';

putenv('APP_ENV=testing');
putenv('APP_DEBUG=false');
putenv('DB_CONNECTION=sqlite');
putenv('DB_DATABASE=' . $dbPath);
putenv('CACHE_STORE=array');
putenv('SESSION_DRIVER=file');
putenv('ADMIN_DEFAULT_USERNAME=admin');
putenv('ADMIN_DEFAULT_PASSWORD=changeme123');

require $root . '/vendor/autoload.php';

/** @var \Illuminate\Foundation\Application $app */
$app = require $root . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Ensure SQLite connection points strictly to visual_testing.sqlite
config([
    'database.default' => 'sqlite',
    'database.connections.sqlite.database' => $dbPath,
    'cache.default' => 'array',
]);

\Illuminate\Support\Facades\Artisan::call('migrate:fresh', ['--force' => true]);
\Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\DatabaseSeeder', '--force' => true]);
\Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\DemoContentSeeder', '--force' => true]);

// Add deterministic extra fixtures so pagination, upcoming events, inactive banners,
// multiple account roles, audit logs, and dashboard chart are all populated identically.
$fixedNow = '2026-11-20 10:00:00';

// 1. Extra accounts (admin + staff) for Accounts list & role badges
$owner = \App\Models\User::where('username', 'admin')->firstOrFail();
$adminUser = \App\Models\User::firstOrCreate(['username' => 'kurator_admin'], [
    'full_name' => 'Siti Rahma',
    'password' => 'password123',
    'role' => 'admin',
]);
$staffUser = \App\Models\User::firstOrCreate(['username' => 'staf_edukasi'], [
    'full_name' => 'Budi Santoso',
    'password' => 'password123',
    'role' => 'staff',
]);

// 2. Extra collections (bring total to 14 so /koleksi & /admin/koleksi render pagination)
$catIds = \App\Models\CollectionCategory::pluck('id', 'name');
$extraCollections = [
    ['name' => 'Mesin Penggiling Karet 1932', 'cat' => 'Peralatan Pertanian', 'img' => 'collections/Dondang.jpg', 'cond' => 'Baik', 'views' => 142, 'date' => '2024-04-10 09:00:00'],
    ['name' => 'Peta Konsesi Deli 1898', 'cat' => 'Dokumen Sejarah', 'img' => 'collections/Brankas.jpg', 'cond' => 'Perlu Perawatan', 'views' => 210, 'date' => '2024-04-12 09:00:00'],
    ['name' => 'Lampu Petromaks Kebun', 'cat' => 'Peralatan Rumah Tangga', 'img' => 'collections/Kompor.jpg', 'cond' => 'Baik', 'views' => 88, 'date' => '2024-04-14 09:00:00'],
    ['name' => 'Buku Catatan Panen Tembakau', 'cat' => 'Dokumen Sejarah', 'img' => 'collections/Timbangan Surat.jpg', 'cond' => 'Rusak Ringan', 'views' => 76, 'date' => '2024-04-16 09:00:00'],
    ['name' => 'Foto Pekerja Kebun 1928', 'cat' => 'Foto Sejarah', 'img' => 'collections/Lincak.jpg', 'cond' => 'Baik', 'views' => 134, 'date' => '2024-04-18 09:00:00'],
    ['name' => 'Alat Sortir Biji Kopi Kuno', 'cat' => 'Peralatan Dapur', 'img' => 'collections/Kompor.jpg', 'cond' => 'Baik', 'views' => 91, 'date' => '2024-04-20 09:00:00'],
    ['name' => 'Stem Cap Perkebunan Sumatera', 'cat' => 'Peralatan Kantor', 'img' => 'collections/Timbangan Surat.jpg', 'cond' => 'Baik', 'views' => 64, 'date' => '2024-04-22 09:00:00'],
    ['name' => 'Keranjang Angkut Daun Teh', 'cat' => 'Peralatan Pertanian', 'img' => 'collections/Dondang.jpg', 'cond' => 'Perlu Perawatan', 'views' => 59, 'date' => '2024-04-24 09:00:00'],
];
foreach ($extraCollections as $ec) {
    $col = \App\Models\Collection::create([
        'name' => $ec['name'],
        'category_id' => $catIds[$ec['cat']],
        'description' => 'Artefak dokumentasi sejarah perkebunan Nusantara yang tersimpan rapi di ruang pamer Museum Perkebunan Indonesia.',
        'dimension' => '50cm x 40cm x 30cm',
        'weight' => 6.5,
        'material' => 'Besi dan kayu',
        'condition' => $ec['cond'],
        'history' => 'Berasal dari koleksi arsip perkebunan Sumatera Utara.',
        'conservation' => 'Perawatan berkala di ruang penyimpanan terkendali.',
        'image' => $ec['img'],
        'view_count' => $ec['views'],
    ]);
    \Illuminate\Support\Facades\DB::table('collections')->where('id', $col->id)->update([
        'created_at' => $ec['date'],
        'updated_at' => $ec['date'],
    ]);
}

// 3. Deterministic upcoming special activities (future dates in 2028 so always upcoming)
$act1 = \App\Models\Activity::create([
    'name' => 'Pameran Arsip Tembakau Deli',
    'type' => 'special',
    'start_date' => '2028-01-29',
    'end_date' => '2028-02-02',
    'time' => '09.00 - 16.00 WIB',
    'price' => 25000,
    'features' => ['Tur kuratorial', 'Pameran peta langka', 'Diskusi sejarah'],
    'contact' => '+62 822-8723-3036',
    'description' => 'Pameran khusus yang mengulas jejak sejarah tembakau Deli di Sumatera Utara melalui arsip foto dan dokumen asli.',
    'image' => 'activities/bangunan.jpg',
    'status' => 'active',
]);
\Illuminate\Support\Facades\DB::table('activities')->where('id', $act1->id)->update([
    'created_at' => '2026-11-15 09:00:00',
    'updated_at' => '2026-11-15 09:00:00',
]);

$act2 = \App\Models\Activity::create([
    'name' => 'Festival Kopi & Teh Nusantara',
    'type' => 'special',
    'start_date' => '2028-03-10',
    'end_date' => '2028-03-12',
    'time' => '10.00 - 17.00 WIB',
    'price' => 0,
    'features' => ['Seduh manual', 'Edukasi komoditas', 'Bazar UMKM'],
    'contact' => '+62 822-8723-3036',
    'description' => 'Rangkaian acara edukasi dan apresiasi komoditas kopi serta teh dari berbagai sentra perkebunan Indonesia.',
    'image' => 'activities/peresmian.jpg',
    'status' => 'active',
]);
\Illuminate\Support\Facades\DB::table('activities')->where('id', $act2->id)->update([
    'created_at' => '2026-11-16 09:00:00',
    'updated_at' => '2026-11-16 09:00:00',
]);

// 4. Extra news articles (bring total to 13 so /berita & /admin/berita render pagination)
$defaultTag = \App\Models\Tag::first();
for ($i = 1; $i <= 6; $i++) {
    $date = sprintf('2025-05-%02d 09:00:00', 10 - $i);
    $n = \App\Models\News::create([
        'title' => "Catatan Kuratorial Arsip Perkebunan Seri {$i}",
        'slug' => "catatan-kuratorial-arsip-perkebunan-seri-{$i}",
        'author' => 'Tim Kurator Musperin',
        'content' => "Dokumentasi riset dan pelestarian koleksi perkebunan Nusantara seri ke-{$i} yang disusun oleh tim Museum Perkebunan Indonesia di Kota Medan.",
        'view_count' => 30 + $i * 5,
    ]);
    \Illuminate\Support\Facades\DB::table('news')->where('id', $n->id)->update([
        'created_at' => $date,
        'updated_at' => $date,
    ]);
    if ($defaultTag) {
        $n->tags()->sync([$defaultTag->id]);
    }
    \App\Models\NewsImage::create([
        'news_id' => $n->id,
        'image' => $i % 2 === 0 ? 'news/gallery1.jpg' : 'news/bangunan.jpg',
        'position' => 1,
    ]);
}

// 5. Add 1 inactive carousel slide so /admin/carousel tests both active & inactive states
$car = \App\Models\Carousel::create([
    'image' => 'carousels/Banner.jpg',
    'sort_order' => 3,
    'is_active' => false,
]);
\Illuminate\Support\Facades\DB::table('carousels')->where('id', $car->id)->update([
    'created_at' => $fixedNow,
    'updated_at' => $fixedNow,
]);

// 6. Deterministic Audit Logs for /admin/histori
$auditFixtures = [
    ['user' => $owner, 'action' => 'created', 'type' => \App\Models\Collection::class, 'id' => 1, 'desc' => 'Staff IT menambahkan Collection: Alat Pemrosesan Teh Antik Tahun 1920', 'at' => '2026-11-20 09:10:00'],
    ['user' => $adminUser, 'action' => 'updated', 'type' => \App\Models\News::class, 'id' => 1, 'desc' => 'Siti Rahma mengubah News: Pameran Sejarah Perkebunan Indonesia Dibuka untuk Umum', 'at' => '2026-11-20 09:25:00'],
    ['user' => $staffUser, 'action' => 'deleted', 'type' => \App\Models\Activity::class, 'id' => 1, 'desc' => 'Budi Santoso menghapus Activity: Agenda Uji Arsip', 'at' => '2026-11-20 09:40:00'],
    ['user' => $owner, 'action' => 'updated', 'type' => \App\Models\ProfileLocation::class, 'id' => 1, 'desc' => 'Staff IT mengubah ProfileLocation: Musperin 1', 'at' => '2026-11-20 09:55:00'],
];
foreach ($auditFixtures as $af) {
    $log = \App\Models\AuditLog::create([
        'user_id' => $af['user']->id,
        'actor_name' => $af['user']->full_name,
        'actor_role' => $af['user']->role,
        'action' => $af['action'],
        'target_type' => $af['type'],
        'target_id' => $af['id'],
        'description' => $af['desc'],
    ]);
    \Illuminate\Support\Facades\DB::table('audit_logs')->where('id', $log->id)->update([
        'created_at' => $af['at'],
        'updated_at' => $af['at'],
    ]);
}

// 7. Deterministic Visitor records for baseline-locked date (so Dashboard chart is always non-zero & identical across days)
$todayStr = '2026-11-27';
\App\Models\Visitor::create([
    'session_id' => 'visual-fixture-visitor-1',
    'visited_date' => $todayStr,
    'visited_hour' => 9,
]);
\App\Models\Visitor::create([
    'session_id' => 'visual-fixture-visitor-2',
    'visited_date' => $todayStr,
    'visited_hour' => 10,
]);
\App\Models\Visitor::create([
    'session_id' => 'visual-fixture-visitor-3',
    'visited_date' => $todayStr,
    'visited_hour' => 14,
]);

// Normalize user timestamps so account ordering is deterministic
\Illuminate\Support\Facades\DB::table('users')->where('username', 'admin')->update(['created_at' => '2026-11-01 08:00:00', 'updated_at' => '2026-11-01 08:00:00']);
\Illuminate\Support\Facades\DB::table('users')->where('username', 'kurator_admin')->update(['created_at' => '2026-11-02 08:00:00', 'updated_at' => '2026-11-02 08:00:00']);
\Illuminate\Support\Facades\DB::table('users')->where('username', 'staf_edukasi')->update(['created_at' => '2026-11-03 08:00:00', 'updated_at' => '2026-11-03 08:00:00']);

echo "Visual test database ready: {$dbPath}\n";
