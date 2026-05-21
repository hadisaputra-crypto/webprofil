<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Order;
use App\Models\Page;
use App\Models\Product;
use App\Models\Promo;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles
        $adminRole = Role::create(['name' => 'admin']);
        Role::create(['name' => 'editor']);

        // Create admin user
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
        ]);
        $admin->assignRole('admin');

        // Settings
        $settings = [
            ['key' => 'site_name', 'value' => 'NasMedia Publishing', 'type' => 'text', 'group' => 'general'],
            ['key' => 'site_tagline', 'value' => 'Penerbit Buku Berkualitas & Terpercaya', 'type' => 'text', 'group' => 'general'],
            ['key' => 'site_description', 'value' => 'NasMedia adalah penerbit buku profesional yang menghadirkan karya-karya berkualitas tinggi untuk memajukan literasi Indonesia.', 'type' => 'textarea', 'group' => 'general'],
            ['key' => 'whatsapp_number', 'value' => '6281234567890', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'email', 'value' => 'info@nasmedia.id', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'phone', 'value' => '(021) 1234-5678', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'address', 'value' => 'Jl. Penerbitan No. 123, Jakarta Selatan, DKI Jakarta 12345', 'type' => 'textarea', 'group' => 'contact'],
            ['key' => 'instagram', 'value' => 'https://instagram.com/nasmedia', 'type' => 'text', 'group' => 'social'],
            ['key' => 'facebook', 'value' => 'https://facebook.com/nasmedia', 'type' => 'text', 'group' => 'social'],
            ['key' => 'youtube', 'value' => 'https://youtube.com/nasmedia', 'type' => 'text', 'group' => 'social'],
            ['key' => 'tiktok', 'value' => 'https://tiktok.com/@nasmedia', 'type' => 'text', 'group' => 'social'],
        ];
        foreach ($settings as $setting) {
            Setting::create($setting);
        }

        // Pages
        Page::create([
            'title' => 'Tentang Kami',
            'slug' => 'tentang-kami',
            'content' => '<h2>Tentang NasMedia Publishing</h2><p>NasMedia Publishing adalah penerbit buku terkemuka di Indonesia yang berdedikasi untuk menghadirkan karya-karya berkualitas tinggi. Didirikan pada tahun 2010, kami telah menerbitkan lebih dari 500 judul buku dari berbagai genre dan kategori.</p><p>Visi kami adalah menjadi penerbit terdepan yang memajukan literasi Indonesia melalui publikasi yang inovatif dan berkualitas. Kami berkomitmen untuk memberikan layanan penerbitan terbaik dengan standar internasional.</p><h3>Misi Kami</h3><ul><li>Menerbitkan buku-buku berkualitas yang bermanfaat bagi masyarakat</li><li>Mendukung penulis Indonesia untuk berkarya dan berkembang</li><li>Menyediakan layanan penerbitan yang profesional dan terpercaya</li><li>Menerapkan teknologi terkini dalam proses penerbitan</li></ul>',
            'meta_title' => 'Tentang Kami - NasMedia Publishing',
            'meta_description' => 'NasMedia Publishing adalah penerbit buku terkemuka di Indonesia yang menghadirkan karya-karya berkualitas.',
            'is_active' => true,
            'order' => 1,
        ]);

        Page::create([
            'title' => 'Cara Pemesanan',
            'slug' => 'cara-pemesanan',
            'content' => '<h2>Cara Pemesanan Buku</h2><div class="steps"><h3>1. Pilih Buku</h3><p>Telusuri katalog buku kami dan pilih buku yang Anda inginkan.</p><h3>2. Hubungi Kami</h3><p>Klik tombol "Pesan via WhatsApp" pada halaman detail buku.</p><h3>3. Konfirmasi Pesanan</h3><p>Tim kami akan mengkonfirmasi ketersediaan dan total pembayaran.</p><h3>4. Pembayaran</h3><p>Lakukan pembayaran melalui transfer bank yang tersedia.</p><h3>5. Pengiriman</h3><p>Buku akan dikirim ke alamat Anda setelah pembayaran dikonfirmasi.</p></div>',
            'meta_title' => 'Cara Pemesanan - NasMedia Publishing',
            'meta_description' => 'Panduan lengkap cara memesan buku di NasMedia Publishing.',
            'is_active' => true,
            'order' => 2,
        ]);

        Page::create([
            'title' => 'Syarat & Ketentuan',
            'slug' => 'syarat-ketentuan',
            'content' => '<h2>Syarat & Ketentuan</h2><p>Dengan menggunakan layanan NasMedia Publishing, Anda menyetujui syarat dan ketentuan berikut...</p>',
            'meta_title' => 'Syarat & Ketentuan - NasMedia Publishing',
            'is_active' => true,
            'order' => 3,
        ]);

        // Services
        $services = [
            [
                'title' => 'Penerbitan Buku',
                'slug' => 'penerbitan-buku',
                'excerpt' => 'Layanan penerbitan buku profesional dengan standar kualitas tinggi.',
                'description' => 'Kami menyediakan layanan penerbitan buku lengkap mulai dari editing, layout, desain cover, hingga pencetakan. Tim profesional kami siap membantu mewujudkan karya terbaik Anda.',
                'icon' => 'book-open',
                'is_active' => true,
                'order' => 1,
            ],
            [
                'title' => 'Self Publishing',
                'slug' => 'self-publishing',
                'excerpt' => 'Terbitkan buku Anda sendiri dengan dukungan penuh dari tim kami.',
                'description' => 'Program self publishing yang memungkinkan Anda menerbitkan buku dengan brand sendiri. Kami memberikan panduan dan dukungan teknis secara menyeluruh.',
                'icon' => 'pencil-square',
                'is_active' => true,
                'order' => 2,
            ],
            [
                'title' => 'Editing & Proofreading',
                'slug' => 'editing-proofreading',
                'excerpt' => 'Layanan editing dan proofreading oleh editor berpengalaman.',
                'description' => 'Tim editor berpengalaman kami akan memastikan naskah Anda bebas dari kesalahan dan memiliki kualitas terbaik.',
                'icon' => 'document-check',
                'is_active' => true,
                'order' => 3,
            ],
            [
                'title' => 'Desain Cover & Layout',
                'slug' => 'desain-cover-layout',
                'excerpt' => 'Desain cover dan layout buku yang menarik dan profesional.',
                'description' => 'Desainer grafis profesional kami akan membuat cover dan layout buku yang eye-catching dan sesuai standar penerbitan.',
                'icon' => 'paint-brush',
                'is_active' => true,
                'order' => 4,
            ],
            [
                'title' => 'ISBN & Distribusi',
                'slug' => 'isbn-distribusi',
                'excerpt' => 'Pengurusan ISBN dan distribusi buku ke seluruh Indonesia.',
                'description' => 'Kami mengurus ISBN dan mendistribusikan buku Anda ke toko-toko buku di seluruh Indonesia serta marketplace online.',
                'icon' => 'globe-alt',
                'is_active' => true,
                'order' => 5,
            ],
            [
                'title' => 'E-Book Publishing',
                'slug' => 'ebook-publishing',
                'excerpt' => 'Konversi dan distribusi buku digital di berbagai platform.',
                'description' => 'Layanan konversi buku ke format digital (ePub, PDF) dan distribusi ke platform e-book nasional dan internasional.',
                'icon' => 'device-tablet',
                'is_active' => true,
                'order' => 6,
            ],
        ];
        foreach ($services as $service) {
            Service::create($service);
        }

        // Categories
        $productCategories = [
            ['name' => 'Pendidikan', 'slug' => 'pendidikan', 'type' => 'product', 'description' => 'Buku-buku pendidikan berkualitas', 'order' => 1],
            ['name' => 'Agama & Spiritual', 'slug' => 'agama-spiritual', 'type' => 'product', 'description' => 'Buku agama dan spiritual', 'order' => 2],
            ['name' => 'Novel & Fiksi', 'slug' => 'novel-fiksi', 'type' => 'product', 'description' => 'Novel dan fiksi terbaru', 'order' => 3],
            ['name' => 'Bisnis & Ekonomi', 'slug' => 'bisnis-ekonomi', 'type' => 'product', 'description' => 'Buku bisnis dan ekonomi', 'order' => 4],
            ['name' => 'Anak-Anak', 'slug' => 'anak-anak', 'type' => 'product', 'description' => 'Buku cerita dan edukasi anak', 'order' => 5],
            ['name' => 'Referensi & Jurnal', 'slug' => 'referensi-jurnal', 'type' => 'product', 'description' => 'Buku referensi dan jurnal ilmiah', 'order' => 6],
        ];
        $articleCategories = [
            ['name' => 'Tips Menulis', 'slug' => 'tips-menulis', 'type' => 'article', 'description' => 'Tips dan trik menulis', 'order' => 1],
            ['name' => 'Berita Penerbitan', 'slug' => 'berita-penerbitan', 'type' => 'article', 'description' => 'Berita terbaru dunia penerbitan', 'order' => 2],
            ['name' => 'Review Buku', 'slug' => 'review-buku', 'type' => 'article', 'description' => 'Review dan rekomendasi buku', 'order' => 3],
        ];
        foreach (array_merge($productCategories, $articleCategories) as $cat) {
            Category::create($cat);
        }

        // Products (Books)
        $books = [
            [
                'category_id' => 1,
                'title' => 'Metodologi Penelitian Modern',
                'slug' => 'metodologi-penelitian-modern',
                'author' => 'Prof. Dr. Ahmad Suharto',
                'isbn' => '978-602-1234-01-1',
                'publisher' => 'NasMedia Publishing',
                'year' => 2024,
                'pages_count' => 350,
                'excerpt' => 'Panduan lengkap metodologi penelitian untuk mahasiswa dan akademisi.',
                'description' => '<p>Buku ini menyajikan panduan komprehensif tentang metodologi penelitian modern yang mencakup pendekatan kuantitatif, kualitatif, dan mixed methods.</p><p>Dilengkapi dengan contoh-contoh praktis dan studi kasus terkini.</p>',
                'price' => 125000,
                'sale_price' => 99000,
                'stock' => 50,
                'weight' => '400g',
                'is_featured' => true,
                'is_active' => true,
                'order' => 1,
            ],
            [
                'category_id' => 1,
                'title' => 'Statistika Terapan untuk Penelitian',
                'slug' => 'statistika-terapan-penelitian',
                'author' => 'Dr. Budi Pratama, M.Si',
                'isbn' => '978-602-1234-02-8',
                'publisher' => 'NasMedia Publishing',
                'year' => 2024,
                'pages_count' => 280,
                'excerpt' => 'Buku statistika praktis dengan pendekatan software modern.',
                'description' => '<p>Memahami statistika tidak harus sulit. Buku ini menyajikan konsep statistika dengan bahasa yang mudah dipahami, dilengkapi tutorial software SPSS dan R.</p>',
                'price' => 110000,
                'stock' => 35,
                'weight' => '350g',
                'is_featured' => true,
                'is_active' => true,
                'order' => 2,
            ],
            [
                'category_id' => 2,
                'title' => 'Tafsir Al-Quran Kontemporer',
                'slug' => 'tafsir-alquran-kontemporer',
                'author' => 'Ustadz Dr. Muhammad Ridwan',
                'isbn' => '978-602-1234-03-5',
                'publisher' => 'NasMedia Publishing',
                'year' => 2024,
                'pages_count' => 500,
                'excerpt' => 'Tafsir Al-Quran dengan pendekatan kontemporer dan kontekstual.',
                'description' => '<p>Tafsir komprehensif yang menghubungkan ayat-ayat Al-Quran dengan konteks kehidupan modern. Menjawab pertanyaan-pertanyaan umat di era digital.</p>',
                'price' => 185000,
                'sale_price' => 150000,
                'stock' => 40,
                'weight' => '600g',
                'is_featured' => true,
                'is_active' => true,
                'order' => 3,
            ],
            [
                'category_id' => 3,
                'title' => 'Senja di Kota Kenangan',
                'slug' => 'senja-di-kota-kenangan',
                'author' => 'Anisa Rahmawati',
                'isbn' => '978-602-1234-04-2',
                'publisher' => 'NasMedia Publishing',
                'year' => 2025,
                'pages_count' => 220,
                'excerpt' => 'Novel romantis berlatar kota tua yang penuh kenangan.',
                'description' => '<p>Sebuah kisah cinta yang mempertemukan dua jiwa di tengah kota tua yang sarat sejarah. Novel yang akan membuat Anda tertawa, menangis, dan jatuh cinta.</p>',
                'price' => 89000,
                'stock' => 60,
                'weight' => '250g',
                'is_featured' => true,
                'is_active' => true,
                'order' => 4,
            ],
            [
                'category_id' => 4,
                'title' => 'Strategi Bisnis Digital 5.0',
                'slug' => 'strategi-bisnis-digital-50',
                'author' => 'Ir. Denny Wijaya, MBA',
                'isbn' => '978-602-1234-05-9',
                'publisher' => 'NasMedia Publishing',
                'year' => 2025,
                'pages_count' => 300,
                'excerpt' => 'Panduan strategi bisnis di era digital dan AI.',
                'description' => '<p>Era digital 5.0 menuntut strategi bisnis yang adaptif. Buku ini mengupas tuntas cara membangun dan mengembangkan bisnis di era kecerdasan buatan.</p>',
                'price' => 135000,
                'sale_price' => 115000,
                'stock' => 45,
                'weight' => '380g',
                'is_featured' => true,
                'is_active' => true,
                'order' => 5,
            ],
            [
                'category_id' => 5,
                'title' => 'Petualangan Si Kecil Cerdas',
                'slug' => 'petualangan-si-kecil-cerdas',
                'author' => 'Ibu Ratna Sari',
                'isbn' => '978-602-1234-06-6',
                'publisher' => 'NasMedia Publishing',
                'year' => 2025,
                'pages_count' => 64,
                'excerpt' => 'Buku cerita bergambar untuk anak usia 4-8 tahun.',
                'description' => '<p>Buku cerita bergambar full color yang mengajarkan nilai-nilai kebaikan melalui petualangan seru Si Kecil Cerdas. Cocok untuk anak usia 4-8 tahun.</p>',
                'price' => 65000,
                'stock' => 80,
                'weight' => '200g',
                'is_featured' => false,
                'is_active' => true,
                'order' => 6,
            ],
        ];
        foreach ($books as $book) {
            Product::create($book);
        }

        // Articles
        $articles = [
            [
                'category_id' => 7,
                'user_id' => 1,
                'title' => '10 Tips Menulis Buku Pertama Anda',
                'slug' => '10-tips-menulis-buku-pertama-anda',
                'excerpt' => 'Panduan praktis bagi Anda yang ingin mulai menulis buku pertama. Dari menemukan ide hingga menyelesaikan naskah.',
                'content' => '<p>Menulis buku pertama bisa terasa menakutkan, tapi dengan panduan yang tepat, siapa pun bisa melakukannya. Berikut 10 tips yang akan membantu Anda.</p><h3>1. Temukan Ide yang Anda Sukai</h3><p>Pilih topik yang benar-benar Anda minati dan kuasai. Passion akan menjadi bahan bakar Anda selama proses penulisan.</p><h3>2. Buat Outline</h3><p>Sebelum mulai menulis, buatlah kerangka buku yang jelas. Ini akan menjadi peta jalan Anda.</p><h3>3. Tetapkan Target Harian</h3><p>Konsistensi adalah kunci. Tetapkan target menulis harian, misalnya 500-1000 kata per hari.</p><h3>4. Jangan Edit Sambil Menulis</h3><p>Tulis dulu, edit nanti. Proses editing yang bersamaan akan menghambat kreativitas Anda.</p><h3>5. Cari Mentor atau Komunitas</h3><p>Bergabunglah dengan komunitas penulis untuk mendapat dukungan dan feedback.</p>',
                'is_published' => true,
                'published_at' => now()->subDays(5),
                'views' => 245,
                'meta_title' => '10 Tips Menulis Buku Pertama - NasMedia Publishing',
                'meta_description' => 'Panduan praktis menulis buku pertama. Tips dari editor berpengalaman NasMedia Publishing.',
            ],
            [
                'category_id' => 8,
                'user_id' => 1,
                'title' => 'Tren Penerbitan Buku 2025: Digital vs Cetak',
                'slug' => 'tren-penerbitan-buku-2025',
                'excerpt' => 'Bagaimana industri penerbitan berevolusi di era digital? Apakah buku cetak masih relevan?',
                'content' => '<p>Industri penerbitan terus berevolusi di era digital. Meski buku digital semakin populer, buku cetak tetap memiliki tempat tersendiri di hati pembaca.</p><h3>Pertumbuhan E-Book</h3><p>Penjualan e-book meningkat 15% pada tahun 2024. Platform seperti Google Play Books dan Gramedia Digital menjadi pilihan utama.</p><h3>Kebangkitan Buku Cetak</h3><p>Menariknya, penjualan buku cetak justru meningkat 8% dibanding tahun sebelumnya. Pembaca masih menyukai sensasi membaca buku fisik.</p>',
                'is_published' => true,
                'published_at' => now()->subDays(3),
                'views' => 189,
                'meta_title' => 'Tren Penerbitan Buku 2025 - NasMedia Publishing',
                'meta_description' => 'Analisis tren penerbitan buku 2025. Digital vs cetak, mana yang lebih diminati?',
            ],
            [
                'category_id' => 9,
                'user_id' => 1,
                'title' => 'Review: Metodologi Penelitian Modern - Best Seller 2024',
                'slug' => 'review-metodologi-penelitian-modern',
                'excerpt' => 'Review mendalam buku best seller Metodologi Penelitian Modern karya Prof. Dr. Ahmad Suharto.',
                'content' => '<p>Buku "Metodologi Penelitian Modern" karya Prof. Dr. Ahmad Suharto menjadi salah satu buku referensi akademik terlaris sepanjang 2024.</p><h3>Kelebihan Buku</h3><ul><li>Bahasa yang mudah dipahami</li><li>Contoh-contoh praktis dan relevan</li><li>Dilengkapi tutorial software</li><li>Update dengan metode terkini</li></ul><h3>Untuk Siapa Buku Ini?</h3><p>Buku ini sangat cocok untuk mahasiswa S1, S2, S3, serta dosen yang membutuhkan referensi metodologi penelitian yang komprehensif.</p>',
                'is_published' => true,
                'published_at' => now()->subDays(1),
                'views' => 320,
                'meta_title' => 'Review Metodologi Penelitian Modern - NasMedia Publishing',
                'meta_description' => 'Review lengkap buku best seller Metodologi Penelitian Modern.',
            ],
        ];
        foreach ($articles as $article) {
            Article::create($article);
        }

        // Promos
        Promo::create([
            'title' => 'Diskon Buku Pendidikan 20%',
            'slug' => 'diskon-buku-pendidikan-20',
            'description' => 'Dapatkan diskon 20% untuk semua buku kategori Pendidikan. Promo berlaku hingga akhir bulan!',
            'content' => '<p>Dalam rangka mendukung pendidikan Indonesia, NasMedia memberikan diskon spesial 20% untuk semua buku kategori Pendidikan.</p>',
            'discount_percent' => 20,
            'promo_code' => 'EDU20',
            'start_date' => now(),
            'end_date' => now()->addMonth(),
            'is_active' => true,
            'order' => 1,
        ]);

        Promo::create([
            'title' => 'Beli 3 Gratis 1',
            'slug' => 'beli-3-gratis-1',
            'description' => 'Promo spesial! Beli 3 buku apapun gratis 1 buku pilihan. Berlaku untuk semua kategori.',
            'content' => '<p>Promo terbaik bulan ini! Beli 3 buku dari kategori apapun dan dapatkan 1 buku gratis pilihan Anda.</p>',
            'promo_code' => 'BELI3FREE1',
            'start_date' => now(),
            'end_date' => now()->addMonths(2),
            'is_active' => true,
            'order' => 2,
        ]);

        // Testimonials
        $testimonials = [
            [
                'name' => 'Dr. Rina Kartika',
                'position' => 'Dosen',
                'company' => 'Universitas Indonesia',
                'content' => 'NasMedia Publishing memberikan layanan penerbitan yang sangat profesional. Buku saya diterbitkan dengan kualitas cetak yang excellent dan distribusi yang luas.',
                'rating' => 5,
                'is_active' => true,
                'order' => 1,
            ],
            [
                'name' => 'Agus Hermawan',
                'position' => 'Penulis',
                'company' => 'Penulis Lepas',
                'content' => 'Proses penerbitan di NasMedia sangat transparan dan cepat. Editor yang berpengalaman membantu menyempurnakan naskah saya. Sangat direkomendasikan!',
                'rating' => 5,
                'is_active' => true,
                'order' => 2,
            ],
            [
                'name' => 'Siti Nurhaliza',
                'position' => 'Guru',
                'company' => 'SMA Negeri 1 Jakarta',
                'content' => 'Buku-buku pendidikan dari NasMedia sangat berkualitas dan sesuai kurikulum terbaru. Siswa-siswa saya sangat terbantu dengan materi yang disajikan.',
                'rating' => 5,
                'is_active' => true,
                'order' => 3,
            ],
            [
                'name' => 'Prof. Dr. Bambang Widodo',
                'position' => 'Profesor',
                'company' => 'Universitas Gadjah Mada',
                'content' => 'Saya sudah menerbitkan 5 buku di NasMedia dan selalu puas dengan hasilnya. Tim yang profesional dan komunikatif.',
                'rating' => 5,
                'is_active' => true,
                'order' => 4,
            ],
            [
                'name' => 'Maya Anggraini',
                'position' => 'Mahasiswa S3',
                'company' => 'Institut Teknologi Bandung',
                'content' => 'Disertasi saya diterbitkan menjadi buku referensi oleh NasMedia. Prosesnya mudah dan hasilnya sangat memuaskan. Terima kasih NasMedia!',
                'rating' => 4,
                'is_active' => true,
                'order' => 5,
            ],
        ];
        foreach ($testimonials as $testimonial) {
            Testimonial::create($testimonial);
        }
    }
}
