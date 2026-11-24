<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Carousel;
use App\Models\Collection;
use App\Models\CollectionCategory;
use App\Models\News;
use App\Models\NewsImage;
use App\Models\NewsSubsection;
use App\Models\OrgMember;
use App\Models\ProfileAchievement;
use App\Models\ProfileHistory;
use App\Models\ProfileHistoryImage;
use App\Models\ProfileLocation;
use App\Models\ProfilePartner;
use App\Models\ProfileVisionMission;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Owner account — the password is auto-hashed by the User model's cast.
        // Use firstOrCreate so re-running the seeder never resets an existing owner's password.
        $defaultUsername = env('ADMIN_DEFAULT_USERNAME', 'admin');
        $defaultPassword = env('ADMIN_DEFAULT_PASSWORD', 'changeme123');

        if (app()->isProduction() && ($defaultPassword === '' || $defaultPassword === 'changeme123')) {
            throw new \RuntimeException('ADMIN_DEFAULT_PASSWORD wajib diubah dari nilai default sebelum menjalankan seeder di production.');
        }

        User::firstOrCreate(['username' => $defaultUsername], [
            'full_name' => 'Staff IT',
            'username' => $defaultUsername,
            'password' => $defaultPassword,
            'role' => 'owner',
        ]);

        // Copy the original local images into Laravel's public disk. The records
        // below therefore work after a fresh migrate --seed without external URLs.
        $this->copyReferenceMedia();

        $categories = [
            'Peralatan Dapur',
            'Peralatan Pertanian',
            'Peralatan Kantor',
            'Peralatan Rumah Tangga',
            'Dokumen Sejarah',
            'Foto Sejarah',
        ];

        foreach ($categories as $cat) {
            CollectionCategory::firstOrCreate(['name' => $cat]);
        }

        $categoryIds = CollectionCategory::pluck('id', 'name');

        $collections = [
            ['name' => 'Alat Pemrosesan Teh Antik Tahun 1920', 'category' => 'Peralatan Dapur', 'description' => 'Koleksi baru alat pemrosesan teh dari era kolonial Belanda. Alat ini digunakan di perkebunan teh untuk membantu proses pengolahan hasil panen secara tradisional.', 'dimension' => '80cm x 50cm x 60cm', 'weight' => 24.5, 'material' => 'Besi cor dan kayu jati', 'condition' => 'Baik', 'history' => 'Digunakan pada perkebunan teh di Sumatera Utara sejak dekade 1920-an.', 'conservation' => 'Pembersihan berkala dan pelapisan pelindung anti-karat.', 'image' => 'collections/Brankas.jpg', 'view_count' => 245, 'created_at' => '2025-06-15 09:00:00'],
            ['name' => 'Alat Tani Tradisional', 'category' => 'Peralatan Pertanian', 'description' => 'Alat pertanian tradisional yang digunakan sejak era kolonial dengan material besi tempa. Peralatan ini menjadi saksi perkembangan perkebunan rakyat di Sumatera Utara.', 'dimension' => '120cm x 35cm x 20cm', 'weight' => 8.0, 'material' => 'Besi tempa dan kayu', 'condition' => 'Baik', 'history' => 'Peralatan kerja lapangan pada perkebunan rakyat.', 'conservation' => 'Dibersihkan dan disimpan di ruang dengan kelembapan terkontrol.', 'image' => 'collections/Dondang.jpg', 'view_count' => 320, 'created_at' => '2024-03-15 09:00:00'],
            ['name' => 'Kompor Perkebunan', 'category' => 'Peralatan Dapur', 'description' => 'Kompor tradisional yang digunakan untuk kebutuhan dapur dan pengolahan bahan makanan di lingkungan perkebunan.', 'dimension' => '45cm x 45cm x 55cm', 'weight' => 12.0, 'material' => 'Besi dan baja', 'condition' => 'Baik', 'history' => 'Peralatan dapur untuk kebutuhan pekerja perkebunan.', 'conservation' => 'Pembersihan jelaga dan pelindung logam.', 'image' => 'collections/Kompor.jpg', 'view_count' => 168, 'created_at' => '2024-02-10 09:00:00'],
            ['name' => 'Timbangan Surat', 'category' => 'Peralatan Kantor', 'description' => 'Timbangan surat bersejarah yang dipakai untuk menimbang korespondensi dan dokumen administrasi perkebunan.', 'dimension' => '28cm x 18cm x 22cm', 'weight' => 3.2, 'material' => 'Kuningan dan besi', 'condition' => 'Baik', 'history' => 'Bagian dari perlengkapan administrasi perusahaan perkebunan.', 'conservation' => 'Pembersihan kering dan pengawetan logam.', 'image' => 'collections/Timbangan Surat.jpg', 'view_count' => 117, 'created_at' => '2024-01-05 09:00:00'],
            ['name' => 'Brankas Administrasi Perkebunan', 'category' => 'Dokumen Sejarah', 'description' => 'Brankas penyimpanan dokumen penting perkebunan, termasuk catatan produksi dan distribusi dari awal abad ke-20.', 'dimension' => '100cm x 60cm x 150cm', 'weight' => 180.0, 'material' => 'Baja', 'condition' => 'Perlu Perawatan', 'history' => 'Brankas untuk arsip dan uang kas perusahaan perkebunan.', 'conservation' => 'Pengendalian karat pada bagian engsel dan kunci.', 'image' => 'collections/Brankas.jpg', 'view_count' => 95, 'created_at' => '2023-12-20 09:00:00'],
            ['name' => 'Lincak Kayu Tradisional', 'category' => 'Peralatan Rumah Tangga', 'description' => 'Lincak kayu yang digunakan sebagai tempat beristirahat dan berkumpul bagi pekerja perkebunan.', 'dimension' => '180cm x 70cm x 45cm', 'weight' => 22.0, 'material' => 'Kayu jati', 'condition' => 'Baik', 'history' => 'Furnitur umum di lingkungan rumah dinas perkebunan.', 'conservation' => 'Pemeriksaan serangga kayu dan pelapisan ulang berkala.', 'image' => 'collections/Lincak.jpg', 'view_count' => 86, 'created_at' => '2023-11-12 09:00:00'],
        ];

        foreach ($collections as $data) {
            Collection::updateOrCreate(['name' => $data['name']], [
                'category_id' => $categoryIds[$data['category']],
                'description' => $data['description'],
                'image' => $data['image'],
                'view_count' => $data['view_count'],
                'dimension' => $data['dimension'],
                'weight' => $data['weight'],
                'material' => $data['material'],
                'condition' => $data['condition'],
                'history' => $data['history'],
                'conservation' => $data['conservation'],
                'created_at' => $data['created_at'],
            ]);
        }

        $activities = [
            ['name' => 'Pameran Sejarah Perkebunan', 'type' => 'special', 'start_date' => '2025-03-15', 'end_date' => '2025-03-30', 'time' => '09.00 - 17.00 WIB', 'price' => null, 'features' => ['Tur interaktif', 'Demo pengolahan', 'Sesi foto vintage'], 'contact' => '+62 822-8723-3036', 'description' => 'Pameran ini menghadirkan perjalanan panjang sejarah perkebunan di Indonesia melalui koleksi artefak, diorama interaktif, foto dokumentasi, dan alat tradisional serta modern yang digunakan pada berbagai era.', 'image' => 'activities/bangunan.jpg', 'status' => 'active', 'created_at' => '2025-03-01 09:00:00'],
            ['name' => 'Sejarah Perkebunan Indonesia', 'type' => 'permanent', 'start_date' => null, 'end_date' => null, 'time' => '08.00 - 16.00 WIB', 'price' => null, 'features' => ['Koleksi alat tradisional', 'Dokumentasi sejarah', 'Peta perkebunan kuno'], 'contact' => '+62 822-8723-3036', 'description' => 'Pameran permanen yang menampilkan perkembangan perkebunan di Indonesia dari masa ke masa, termasuk artefak bersejarah dan diorama interaktif yang menggambarkan transformasi teknologi pertanian.', 'image' => 'activities/musperin-2.jpg', 'status' => 'active', 'created_at' => '2025-02-20 09:00:00'],
            ['name' => 'Lokakarya Pengolahan Teh', 'type' => 'special', 'start_date' => '2025-04-22', 'end_date' => '2025-04-22', 'time' => '13.00 - 16.00 WIB', 'price' => 150000, 'features' => ['Materi teori & praktek', 'Sertifikat peserta', 'Goodie bag eksklusif'], 'contact' => '+62 822-8723-3036', 'description' => 'Pelajari teknik pengolahan teh tradisional langsung dari para ahli perkebunan dengan fasilitas lengkap dan bahan premium, dari pemetikan daun hingga pengemasan.', 'image' => 'activities/peresmian.jpg', 'status' => 'active', 'created_at' => '2025-04-01 09:00:00'],
            ['name' => 'Teknologi Perkebunan Modern', 'type' => 'permanent', 'start_date' => null, 'end_date' => null, 'time' => '08.00 - 16.00 WIB', 'price' => 0, 'features' => ['Alat pengolahan modern', 'Teknologi ramah lingkungan', 'Demonstrasi interaktif'], 'contact' => '+62 822-8723-3036', 'description' => 'Pameran yang menampilkan inovasi teknologi terkini dalam industri perkebunan berkelanjutan, termasuk alat pengolahan modern dan demonstrasi interaktif.', 'image' => 'activities/Banner.jpg', 'status' => 'active', 'created_at' => '2025-01-15 09:00:00'],
            ['name' => 'Workshop Pengolahan Kopi Tradisional', 'type' => 'special', 'start_date' => '2025-06-22', 'end_date' => '2025-06-22', 'time' => '09.00 - 16.00 WIB', 'price' => null, 'features' => ['Praktik sangrai kopi', 'Materi pengolahan tradisional', 'Sesi tanya jawab'], 'contact' => '+62 822-8723-3036', 'description' => 'Ikuti workshop pengolahan kopi tradisional dengan metode manual. Pelajari teknik sangrai, giling, dan seduh kopi bersama tim edukasi museum.', 'image' => 'activities/musperin-2.jpg', 'status' => 'active', 'created_at' => '2025-06-22 09:00:00'],
        ];

        foreach ($activities as $data) {
            Activity::updateOrCreate(['name' => $data['name']], $data);
        }

        foreach ([
            ['image' => 'carousels/Banner.jpg', 'sort_order' => 1, 'is_active' => true],
            ['image' => 'carousels/Banner Museum.jpeg', 'sort_order' => 2, 'is_active' => true],
        ] as $data) {
            Carousel::updateOrCreate(['image' => $data['image']], $data);
        }

        $this->seedNews();
        $this->seedProfile();
    }

    private function copyReferenceMedia(): void
    {
        $files = [
            'carousels/Banner.jpg' => 'images/carousels/Banner.jpg',
            'carousels/Banner Museum.jpeg' => 'images/carousels/Banner Museum.jpeg',
            'collections/Brankas.jpg' => 'images/collections/Brankas.jpg',
            'collections/Dondang.jpg' => 'images/collections/Dondang.jpg',
            'collections/Kompor.jpg' => 'images/collections/Kompor.jpg',
            'collections/Lincak.jpg' => 'images/collections/Lincak.jpg',
            'collections/Timbangan Surat.jpg' => 'images/collections/Timbangan Surat.jpg',
            'activities/bangunan.jpg' => 'images/profile/bangunan.jpg',
            'activities/musperin-2.jpg' => 'images/profile/musperin 2.jpg',
            'activities/peresmian.jpg' => 'images/profile/peresmian.jpg',
            'activities/Banner.jpg' => 'images/carousels/Banner.jpg',
            'news/bangunan.jpg' => 'images/profile/bangunan.jpg',
            'news/musperin-2.jpg' => 'images/profile/musperin 2.jpg',
            'news/peresmian.jpg' => 'images/profile/peresmian.jpg',
            'news/gallery1.jpg' => 'images/profile/gallery1.jpg',
            'news/gallery2.jpg' => 'images/profile/gallery2.jpg',
            'profile/bangunan.jpg' => 'images/profile/bangunan.jpg',
            'profile/peresmian.jpg' => 'images/profile/peresmian.jpg',
            'partners/Kemendikbud.png' => 'images/logos/Kemendikbud.png',
            'partners/kemenparekraf.png' => 'images/logos/kemenparekraf.png',
        ];

        foreach ($files as $target => $source) {
            $sourcePath = public_path($source);
            if (File::exists($sourcePath)) {
                Storage::disk('public')->put($target, File::get($sourcePath));
            }
        }
    }

    private function seedNews(): void
    {
        $newsItems = [
            [
                'title' => 'Pameran Sejarah Perkebunan Indonesia Dibuka untuk Umum',
                'slug' => 'pameran-sejarah-perkebunan-indonesia-dibuka-untuk-umum',
                'author' => 'Tim Museum Perkebunan Indonesia',
                'content' => 'Museum Perkebunan Indonesia membuka pameran khusus yang menampilkan sejarah perkembangan perkebunan di Indonesia dari masa kolonial hingga modern.',
                'tags' => ['Pameran', 'Sejarah Perkebunan'],
                'image' => 'news/bangunan.jpg',
                'created_at' => '2025-06-15 09:00:00',
            ],
            [
                'title' => 'Workshop Pengolahan Kopi Tradisional Sukses Digelar',
                'slug' => 'workshop-pengolahan-kopi-tradisional-sukses-digelar',
                'author' => 'Tim Edukasi Musperin',
                'content' => 'Lebih dari 100 peserta mengikuti workshop pengolahan kopi tradisional yang diadakan di Museum Perkebunan Indonesia.',
                'tags' => ['Workshop', 'Edukasi'],
                'image' => 'news/musperin-2.jpg',
                'created_at' => '2025-06-10 09:00:00',
            ],
            [
                'title' => 'Siswa SD Belajar Sejarah Perkebunan di Museum',
                'slug' => 'siswa-sd-belajar-sejarah-perkebunan-di-museum',
                'author' => 'Tim Edukasi Musperin',
                'content' => 'Sebanyak 150 siswa SD mengunjungi museum untuk belajar tentang sejarah perkebunan Indonesia melalui program edukasi interaktif.',
                'tags' => ['Edukasi'],
                'image' => 'news/gallery1.jpg',
                'created_at' => '2025-06-05 09:00:00',
            ],
            [
                'title' => 'Restorasi Artefak Perkebunan Berhasil Diselesaikan',
                'slug' => 'restorasi-artefak-perkebunan-berhasil-diselesaikan',
                'author' => 'Tim Koleksi Musperin',
                'content' => 'Tim restorasi museum berhasil menyelesaikan pemulihan 15 artefak perkebunan bersejarah yang akan dipamerkan bulan depan.',
                'tags' => ['Koleksi'],
                'image' => 'news/peresmian.jpg',
                'created_at' => '2025-06-01 09:00:00',
            ],
            [
                'title' => 'Museum Jalin Kerjasama dengan Lembaga Sejarah Belanda',
                'slug' => 'museum-jalin-kerjasama-dengan-lembaga-sejarah-belanda',
                'author' => 'Tim Museum Perkebunan Indonesia',
                'content' => 'Museum Perkebunan Indonesia menandatangani MoU dengan lembaga sejarah Belanda untuk pertukaran arsip dan penelitian bersama.',
                'tags' => ['Kerjasama', 'Sejarah Perkebunan'],
                'image' => 'news/gallery2.jpg',
                'created_at' => '2025-05-28 09:00:00',
            ],
            [
                'title' => 'Festival Teh Nusantara Akan Digelar Akhir Bulan Ini',
                'slug' => 'festival-teh-nusantara-akan-digelar-akhir-bulan-ini',
                'author' => 'Tim Edukasi Musperin',
                'content' => 'Museum akan menjadi tuan rumah Festival Teh Nusantara yang menampilkan berbagai jenis teh dari seluruh Indonesia.',
                'tags' => ['Event'],
                'image' => 'news/musperin-2.jpg',
                'created_at' => '2025-05-20 09:00:00',
            ],
            [
                'title' => 'Sejarah Panjang Perkebunan Kelapa Sawit di Indonesia',
                'slug' => 'sejarah-panjang-perkebunan-kelapa-sawit-di-indonesia',
                'author' => 'Dr. Ahmad Setiawan',
                'quote' => 'Perkembangan perkebunan kelapa sawit di Indonesia tidak lepas dari inovasi teknologi dan kerja keras para pekerja perkebunan sejak masa kolonial. Mereka meletakkan fondasi bagi industri yang kini menjadi andalan ekonomi nasional.',
                'content' => 'Perkebunan kelapa sawit di Indonesia memiliki sejarah panjang yang dimulai sejak masa kolonial Belanda. Pada tahun 1911, perkebunan kelapa sawit pertama dibuka di Sumatera Utara, tepatnya di daerah Pematang Siantar. Inisiatif ini didorong oleh meningkatnya permintaan minyak nabati di Eropa.\n\nPada tahun 1920-an, pemerintah kolonial Belanda mulai serius mengembangkan perkebunan kelapa sawit sebagai alternatif karet yang harganya sedang tidak stabil. Teknologi pengolahan minyak sawit pun mulai diperkenalkan, termasuk penemuan proses sterilisasi tandan buah segar yang revolusioner pada masa itu.\n\nSetelah kemerdekaan Indonesia, perkebunan kelapa sawit sempat mengalami masa sulit akibat ketidakstabilan politik dan ekonomi. Namun pada tahun 1970-an, pemerintah mulai menggalakkan program transmigrasi dan membuka lahan-lahan baru untuk perkebunan kelapa sawit.',
                'tags' => ['Sejarah Perkebunan', 'Kelapa Sawit', 'Ekonomi Indonesia', 'Agrikultur', 'Warisan Budaya'],
                'image' => 'news/bangunan.jpg',
                'gallery' => [
                    ['image' => 'news/gallery1.jpg', 'caption' => 'Perkebunan sawit masa kolonial Belanda (1925)'],
                    ['image' => 'news/gallery2.jpg', 'caption' => 'Proses panen sawit tradisional tahun 1950-an'],
                ],
                'subsections' => [
                    ['title' => 'Perkembangan Modern', 'content' => 'Pada dekade 1990-an, industri kelapa sawit Indonesia mengalami transformasi besar. Pemerintah mengeluarkan kebijakan yang mendorong investasi di sektor perkebunan, termasuk pembukaan lahan skala besar di Kalimantan dan Papua.\n\nDi Museum Perkebunan Indonesia, pengunjung dapat melihat berbagai artefak sejarah perkembangan perkebunan kelapa sawit, mulai dari alat panen tradisional, dokumen penting, hingga model pabrik pengolahan minyak sawit pertama di Indonesia.'],
                    ['title' => 'Dampak Ekonomi dan Lingkungan', 'content' => 'Saat ini Indonesia merupakan produsen minyak sawit terbesar di dunia dengan kontribusi signifikan terhadap perekonomian nasional. Namun, perkembangan industri ini juga membawa tantangan lingkungan, terutama terkait deforestasi dan kerusakan habitat satwa liar.\n\nMuseum Perkebunan Indonesia menampilkan informasi seimbang tentang perkembangan industri sawit, termasuk inisiatif keberlanjutan seperti sertifikasi ISPO yang bertujuan memastikan praktik perkebunan ramah lingkungan dan bertanggung jawab secara sosial.'],
                ],
                'created_at' => '2025-05-15 09:00:00',
            ],
        ];

        foreach ($newsItems as $data) {
            $news = News::updateOrCreate(['slug' => $data['slug']], [
                'title' => $data['title'],
                'author' => $data['author'],
                'quote' => $data['quote'] ?? null,
                'content' => $data['content'],
                'created_at' => $data['created_at'],
            ]);

            $tagIds = collect($data['tags'])->map(function (string $name) {
                return Tag::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name])->id;
            });
            $news->tags()->sync($tagIds);

            NewsImage::where('news_id', $news->id)->delete();
            NewsImage::create(['news_id' => $news->id, 'image' => $data['image'], 'position' => 1]);
            foreach ($data['gallery'] ?? [] as $index => $image) {
                NewsImage::create(['news_id' => $news->id, 'image' => $image['image'], 'caption' => $image['caption'], 'position' => $index + 2]);
            }

            NewsSubsection::where('news_id', $news->id)->delete();
            foreach ($data['subsections'] ?? [] as $index => $subsection) {
                NewsSubsection::create([
                    'news_id' => $news->id,
                    'title' => $subsection['title'],
                    'content' => $subsection['content'],
                    'sort_order' => $index + 1,
                ]);
            }
        }
    }

    private function seedProfile(): void
    {
        foreach ([
            ['year' => 2010, 'title' => 'Ide Pendirian', 'description' => 'Gagasan awal pendirian museum muncul dari para ahli sejarah perkebunan dan praktisi industri.'],
            ['year' => 2014, 'title' => 'Pembangunan Gedung', 'description' => 'Pemugaran bangunan bersejarah peninggalan era kolonial dimulai di dua lokasi strategis di Medan.'],
            ['year' => 2016, 'title' => 'Peresmian', 'description' => 'Museum resmi dibuka untuk umum dengan koleksi awal 500 artefak sejarah perkebunan.'],
            ['year' => 2020, 'title' => 'Ekspansi Digital', 'description' => 'Peluncuran platform digital dan virtual tour untuk memperluas jangkauan edukasi.'],
        ] as $history) {
            ProfileHistory::updateOrCreate(['year' => $history['year']], $history);
        }

        foreach ([
            ['image' => 'profile/bangunan.jpg', 'caption' => 'Proses pembangunan gedung utama'],
            ['image' => 'profile/peresmian.jpg', 'caption' => 'Momen peresmian museum'],
        ] as $image) {
            ProfileHistoryImage::updateOrCreate(['image' => $image['image']], $image);
        }

        ProfileVisionMission::updateOrCreate(['id' => 1], [
            'vision' => 'Menjadi pusat preservasi dan edukasi warisan budaya perkebunan Indonesia yang berkelas dunia pada tahun 2030.',
            'missions' => [
                'Melestarikan bukti sejarah perkembangan perkebunan Indonesia',
                'Menyediakan sarana edukasi tentang budaya perkebunan',
                'Mengembangkan pusat penelitian sejarah perkebunan',
                'Mendorong inovasi berbasis warisan budaya perkebunan',
            ],
        ]);

        foreach ([
            ['name' => 'Dr. Ahmad Syafii', 'position_title' => 'Direktur Utama', 'position_number' => 1, 'is_staff' => false, 'details' => 'PhD Sejarah Ekonomi; Bergabung sejak 2015'],
            ['name' => 'Maria Siregar, M.Hum', 'position_title' => 'Wakil Direktur', 'position_number' => 2, 'is_staff' => false],
            ['name' => 'Budi Santoso, S.S', 'position_title' => 'Kepala Divisi Koleksi', 'position_number' => 3, 'is_staff' => false],
            ['name' => 'Siti Aminah, M.Pd', 'position_title' => 'Kepala Divisi Edukasi', 'position_number' => 3, 'is_staff' => false],
            ['name' => 'Rudi Hermawan, ST', 'position_title' => 'Kepala Divisi Teknis', 'position_number' => 3, 'is_staff' => false],
            ['name' => null, 'position_title' => 'Tim Koleksi', 'is_staff' => true, 'staff_division' => 'Koleksi', 'staff_count' => 5],
            ['name' => null, 'position_title' => 'Tim Edukasi', 'is_staff' => true, 'staff_division' => 'Edukasi', 'staff_count' => 8],
            ['name' => null, 'position_title' => 'Tim Teknis', 'is_staff' => true, 'staff_division' => 'Teknis', 'staff_count' => 6],
        ] as $member) {
            OrgMember::updateOrCreate(['position_title' => $member['position_title']], $member);
        }

        $maps = [
            'Musperin 1' => 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d248.8834125907005!2d98.68917518874265!3d3.556448522145945!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30313049053a852d%3A0xabbdd59e512b1d5a!2sMuseum%20Perkebunan%20Indonesia%20(MUSPERIN-1)!5e0!3m2!1sid!2sid!4v1753561355621!5m2!1sid!2sid',
            'Musperin 2' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d248.8758309311707!2d98.68053767411446!3d3.584421351903523!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3031317a94519557%3A0x98858f1ea7439af2!2sMuseum%20Perkebunan%20Indonesia%20-%202!5e0!3m2!1sid!2sid!4v1753561396909!5m2!1sid!2sid',
        ];

        foreach ([
            ['name' => 'Musperin 1', 'address' => 'Jl. Brigjen Katamso No. 53, Kp. Baru, Kec. Medan Maimun, Kota Medan, Sumatera Utara 20151', 'operating_hours' => 'Selasa-Minggu, 08:00-16:00 WIB', 'phone' => '(061) 4531234', 'facilities' => ['Ruang Pamer Utama', 'Perpustakaan', 'Auditorium', 'Kafe Museum']],
            ['name' => 'Musperin 2', 'address' => 'Gedung BKSPPS Lt. 3, Jl. Pemuda No. 12, Alur, Kec. Medan Maimun, Kota Medan, Sumatera Utara 20221', 'operating_hours' => 'Rabu-Minggu, 09:00-17:00 WIB', 'phone' => '(061) 4567890', 'facilities' => ['Galeri Interaktif', 'Ruang Workshop', 'Toko Souvenir', 'Ruang Multimedia']],
        ] as $location) {
            $location['map_embed'] = $maps[$location['name']];
            ProfileLocation::updateOrCreate(['name' => $location['name']], $location);
        }

        foreach ([
            ['year' => 2018, 'title' => 'Museum Terbaik Sumatera Utara', 'description' => 'Penghargaan dari Kementerian Pendidikan dan Kebudayaan untuk kategori museum dengan tata kelola terbaik.', 'image' => 'https://images.unsplash.com/photo-1561070791-2526d30994b5?crop=entropy&cs=tinysrgb&fit=crop&fm=jpg&h=200&w=200', 'category' => 'Kategori Tata Kelola'],
            ['year' => 2019, 'title' => 'Penghargaan Inovasi Digital', 'description' => 'Untuk pengembangan virtual tour museum yang inovatif dari Kemenparekraf.', 'image' => 'https://images.unsplash.com/photo-1559028012-481c04fa702d?crop=entropy&cs=tinysrgb&fit=crop&fm=jpg&h=200&w=200', 'category' => 'Inovasi Teknologi'],
            ['year' => 2021, 'title' => 'Sertifikasi ISO 9001:2015', 'description' => 'Untuk sistem manajemen mutu dalam pengelolaan museum.', 'image' => 'https://images.unsplash.com/photo-1600880292089-90a7e086ee0c?crop=entropy&cs=tinysrgb&fit=crop&fm=jpg&h=200&w=200', 'category' => 'Standar Internasional'],
            ['year' => 2023, 'title' => 'Penghargaan Museum Edukasi', 'description' => 'Penghargaan atas kontribusi dalam edukasi sejarah perkebunan di Indonesia.', 'image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?crop=entropy&cs=tinysrgb&fit=crop&fm=jpg&h=200&w=200', 'category' => 'Pendidikan Sejarah'],
        ] as $achievement) {
            ProfileAchievement::updateOrCreate(['year' => $achievement['year']], $achievement);
        }

        foreach ([
            ['name' => 'Kementerian Pendidikan dan Kebudayaan', 'logo' => 'partners/Kemendikbud.png'],
            ['name' => 'Kementerian Pariwisata', 'logo' => 'partners/kemenparekraf.png'],
        ] as $partner) {
            ProfilePartner::updateOrCreate(['name' => $partner['name']], $partner);
        }
    }
}
