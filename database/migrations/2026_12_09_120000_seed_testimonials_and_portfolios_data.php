<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        // 1. Bersihkan data lama testimoni & masukkan 15 data testimoni realistis
        DB::table('testimonials')->delete();

        $testimonials = [
            [
                'client_name' => 'Hendra Wijaya',
                'client_position' => 'Direktur Operasional',
                'client_company' => 'PT. Raden Ampel',
                'content' => 'Awalnya kami ragu bikin company profile karena materi dari kantor masih berantakan. Tim AlfaCorp sabar banget bantu merapikan alur informasinya sampai website jadi dan langsung dipakai buat ikut tender.',
                'rating' => 5,
            ],
            [
                'client_name' => 'Siti Nurhaliza',
                'client_position' => 'Owner',
                'client_company' => 'Dapur Mbok Siti',
                'content' => 'Pengerjaannya sesuai jadwal yang dijanjikan di awal. Sekarang pelanggan dari luar kota lebih gampang lihat menu catering dan langsung chat ke WhatsApp admin tanpa tanya-tanya ulang.',
                'rating' => 5,
            ],
            [
                'client_name' => 'Bagus Prasetyo',
                'client_position' => 'Manajer Logistik',
                'client_company' => 'PT. Surya Nusantara Logistik',
                'content' => 'Fitur cek rute dan formulir penawaran kargo sangat membantu tim sales kami. Kalau ada revisi kecil setelah launch, respon support-nya juga cepat dan nggak bertele-tele.',
                'rating' => 5,
            ],
            [
                'client_name' => 'dr. Ratna Kusuma',
                'client_position' => 'Kepala Klinik',
                'client_company' => 'Klinik Utama Medika Sehat',
                'content' => 'Pasien sekarang bisa cek jadwal praktik dokter dari HP sebelum datang, jadi antrean di loket jauh lebih tertib. Tampilannya bersih dan mudah dibaca untuk pasien yang sudah berumur sekalipun.',
                'rating' => 5,
            ],
            [
                'client_name' => 'Rizky Ramadhan',
                'client_position' => 'Co-Founder',
                'client_company' => 'Kopi Senja Roastery',
                'content' => 'Desainnya pas sama karakter brand kami. Sempat ada penyesuaian di halaman katalog biji kopi supaya lebih ringan dibuka di HP, dan tim langsung eksekusi di hari yang sama.',
                'rating' => 5,
            ],
            [
                'client_name' => 'Arief Budiman',
                'client_position' => 'Kepala Bagian IT',
                'client_company' => 'BPR Artha Mandiri',
                'content' => 'Kami butuh vendor yang paham standar keamanan dasar dan rapi secara dokumentasi. Sejauh ini kerja sama dengan AlfaCorp berjalan lancar dan komunikasinya enak diajak diskusi teknis.',
                'rating' => 4,
            ],
            [
                'client_name' => 'Dewi Anggraini',
                'client_position' => 'Marketing Manager',
                'client_company' => 'CV. Karya Jati Probolinggo',
                'content' => 'Setelah katalog online kami live, buyer dari Bali dan Jakarta mulai sering minta penawaran lewat form website. Foto produk furnitur juga tampil tajam dan nggak berat waktu di-scroll.',
                'rating' => 5,
            ],
            [
                'client_name' => 'Fajar Maulana',
                'client_position' => 'Supervisor Lapangan',
                'client_company' => 'CV. Mitra Bangun Perkasa',
                'content' => 'Aplikasi absensi mobile-nya kepake banget buat pantau tim teknisi di luar kantor. Nggak perlu lagi rekap manual lewat grup WA setiap akhir bulan, tinggal tarik laporan saja.',
                'rating' => 5,
            ],
            [
                'client_name' => 'Yuniarti Hasanah',
                'client_position' => 'Kepala Tata Usaha',
                'client_company' => 'SMK Harapan Bangsa',
                'content' => 'Website sekolah kami sekarang jauh lebih informatif buat wali murid baru. Pengumuman PPDB bisa kami update sendiri lewat dashboard admin tanpa harus minta tolong orang IT terus.',
                'rating' => 5,
            ],
            [
                'client_name' => 'Dimas Setiawan',
                'client_position' => 'Pemilik Usaha',
                'client_company' => 'Toko Bangunan Sumber Rejeki',
                'content' => 'Pakai aplikasi kasir dan stok gudang dari AlfaCorp bikin selisih barang berkurang drastis. Kasir baru juga cepat paham karena tampilannya nggak membingungkan.',
                'rating' => 5,
            ],
            [
                'client_name' => 'Nadia Putri Lestari',
                'client_position' => 'Brand Lead',
                'client_company' => 'Lestari Skincare Official',
                'content' => 'Suka sama detail animasi dan kerapian layout-nya di layar HP. Traffic dari iklan Instagram jadi lebih betah baca profil produk sebelum klik tombol beli.',
                'rating' => 5,
            ],
            [
                'client_name' => 'Wahyu Hidayat',
                'client_position' => 'General Manager',
                'client_company' => 'Hotel Bromo Indah',
                'content' => 'Tampilan profil kamar dan galeri fasilitas terlihat jauh lebih meyakinkan untuk tamu korporat. Proses training admin kami untuk ganti promo bulanan juga dibimbing sampai bisa.',
                'rating' => 4,
            ],
            [
                'client_name' => 'Eko Santoso',
                'client_position' => 'Direktur',
                'client_company' => 'PT. Bintang Timur Teknik',
                'content' => 'Sudah dua kali mempercayakan pembaruan sistem internal ke AlfaCorp. Yang paling terasa adalah kejujuran estimasi waktu, kalau memang butuh 3 minggu ya selesai di minggu ketiga.',
                'rating' => 5,
            ],
            [
                'client_name' => 'Mega Puspita',
                'client_position' => 'HR & GA Lead',
                'client_company' => 'PT. Pangan Sejahtera Abadi',
                'content' => 'Proses pengajuan cuti dan lembur karyawan sekarang rapi tercatat di sistem. Tim HR nggak kewalahan lagi nyocokin data absen dari 3 cabang pabrik yang berbeda.',
                'rating' => 5,
            ],
            [
                'client_name' => 'Taufik Hidayatullah',
                'client_position' => 'Pengelola',
                'client_company' => 'Koperasi Tani Makmur',
                'content' => 'Harga masih masuk akal untuk skala koperasi daerah, tapi kualitas tampilannya sudah seperti perusahaan besar. Pengurus lain juga gampang pakai halaman adminnya.',
                'rating' => 5,
            ],
        ];

        foreach ($testimonials as $index => $item) {
            DB::table('testimonials')->insert([
                'client_name' => $item['client_name'],
                'client_position' => $item['client_position'],
                'client_company' => $item['client_company'],
                'client_photo' => null,
                'content' => $item['content'],
                'rating' => $item['rating'],
                'is_active' => true,
                'sort_order' => $index + 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 2. Bersihkan data lama portfolio & kategori, lalu buat tepat 3 kategori: Website, Mobile, Desktop
        DB::table('portfolio_images')->delete();
        DB::table('portfolios')->delete();
        DB::table('portfolio_categories')->delete();

        $websiteCatId = DB::table('portfolio_categories')->insertGetId([
            'name' => 'Website',
            'slug' => 'website',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $mobileCatId = DB::table('portfolio_categories')->insertGetId([
            'name' => 'Mobile',
            'slug' => 'mobile',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $desktopCatId = DB::table('portfolio_categories')->insertGetId([
            'name' => 'Desktop',
            'slug' => 'desktop',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 3. Masukkan 6 data portfolio (4 Website, 1 Mobile, 1 Desktop), masing-masing 5 screenshot halaman
        $portfolios = [
            [
                'portfolio_category_id' => $websiteCatId,
                'title' => 'Compro PT. Raden Ampel',
                'slug' => 'compro-pt-raden-ampel',
                'short_description' => 'Website company profile korporat untuk perusahaan konstruksi dan infrastruktur dengan katalog layanan, portofolio proyek lapangan, serta formulir pengajuan RAB online.',
                'full_description' => '<p>Pengembangan website company profile resmi <strong>PT. Raden Ampel</strong> yang dirancang untuk memperkuat kredibilitas perusahaan dalam mengikuti tender proyek konstruksi swasta maupun BUMN.</p><p>Dilengkapi dengan struktur informasi legalitas, sertifikasi K3, dokumentasi proyek terselesaikan, serta formulir permintaan penawaran yang terhubung langsung ke tim marketing.</p>',
                'thumbnail' => 'images/portfolios/compro-pt-raden-ampel/thumb.svg',
                'client_name' => 'PT. Raden Ampel',
                'project_url' => 'https://radenampel.co.id',
                'project_date' => '2026-02-15',
                'is_featured' => true,
                'sort_order' => 1,
                'captions' => [
                    'Halaman Beranda & Hero Perusahaan PT. Raden Ampel',
                    'Halaman Tentang Kami, Legalitas & Sertifikasi ISO/K3',
                    'Halaman Daftar Layanan Konstruksi & Manajemen Proyek',
                    'Halaman Galeri Proyek Infrastruktur Terselesaikan',
                    'Halaman Kontak & Formulir Pengajuan Penawaran RAB',
                ],
            ],
            [
                'portfolio_category_id' => $websiteCatId,
                'title' => 'Compro PT. Surya Nusantara Logistik',
                'slug' => 'compro-pt-surya-nusantara-logistik',
                'short_description' => 'Website profil perusahaan ekspedisi dan kargo nasional dengan fitur informasi cakupan rute, layanan cold chain, dan permintaan tarif pengiriman B2B.',
                'full_description' => '<p>Website resmi <strong>PT. Surya Nusantara Logistik</strong> dibangun untuk memudahkan klien korporat mengenal jaringan distribusi darat dan laut di seluruh Indonesia.</p><p>Menampilkan informasi armada, standar keamanan pengiriman berbasis GPS tracking, serta halaman pengajuan kerja sama distribusi rutin.</p>',
                'thumbnail' => 'images/portfolios/compro-pt-surya-nusantara-logistik/thumb.svg',
                'client_name' => 'PT. Surya Nusantara Logistik',
                'project_url' => 'https://suryanusantaralogistik.com',
                'project_date' => '2026-03-10',
                'is_featured' => true,
                'sort_order' => 2,
                'captions' => [
                    'Halaman Beranda & Ringkasan Layanan Pengiriman',
                    'Halaman Layanan Kargo Darat, Laut & Cold Chain',
                    'Halaman Cakupan Rute & Hub Distribusi Nasional',
                    'Halaman Armada & Standar Keamanan GPS Tracking',
                    'Halaman Permintaan Tarif Korporat & Kontak CS 24/7',
                ],
            ],
            [
                'portfolio_category_id' => $websiteCatId,
                'title' => 'Portal Klinik Utama Medika Sehat',
                'slug' => 'portal-klinik-utama-medika-sehat',
                'short_description' => 'Portal informasi layanan kesehatan keluarga yang memudahkan pasien melihat jadwal dokter spesialis, paket medical check up, dan pendaftaran antrean online.',
                'full_description' => '<p>Portal digital <strong>Klinik Utama Medika Sehat</strong> membantu pasien mengakses informasi poli spesialis, jadwal praktik dokter terkini, serta layanan pemeriksaan laboratorium dari perangkat mobile maupun desktop.</p><p>Dirancang dengan tipografi yang jelas dan alur pendaftaran yang sederhana untuk mengurangi waktu tunggu di loket.</p>',
                'thumbnail' => 'images/portfolios/portal-klinik-utama-medika-sehat/thumb.svg',
                'client_name' => 'Klinik Utama Medika Sehat',
                'project_url' => 'https://klinikmedikasehat.id',
                'project_date' => '2026-04-02',
                'is_featured' => true,
                'sort_order' => 3,
                'captions' => [
                    'Halaman Beranda & Akses Cepat Booking Dokter',
                    'Halaman Jadwal Praktik Dokter & Filter Poli Spesialis',
                    'Halaman Paket Layanan Medical Check Up & Lab',
                    'Halaman Fasilitas Klinik, Apotek & Ruang Tindakan',
                    'Halaman Pendaftaran Online & Peta Lokasi Klinik',
                ],
            ],
            [
                'portfolio_category_id' => $websiteCatId,
                'title' => 'Compro & Katalog CV. Karya Jati Probolinggo',
                'slug' => 'compro-cv-karya-jati-probolinggo',
                'short_description' => 'Website company profile dan katalog produk furnitur kayu jati kualitas ekspor dengan galeri detail finishing serta pemesanan grosir proyek hotel.',
                'full_description' => '<p>Website <strong>CV. Karya Jati Probolinggo</strong> menampilkan koleksi furnitur jati unggulan untuk pasar lokal maupun buyer ekspor.</p><p>Dilengkapi katalog per kategori ruangan, spesifikasi material kayu bersertifikat SVLK, dokumentasi workshop produksi, dan kanal konsultasi proyek interior.</p>',
                'thumbnail' => 'images/portfolios/compro-cv-karya-jati-probolinggo/thumb.svg',
                'client_name' => 'CV. Karya Jati Probolinggo',
                'project_url' => 'https://karyajatiprobolinggo.com',
                'project_date' => '2026-04-20',
                'is_featured' => false,
                'sort_order' => 4,
                'captions' => [
                    'Halaman Beranda & Koleksi Furnitur Unggulan',
                    'Halaman Katalog Produk Dining, Outdoor & Custom',
                    'Halaman Detail Produk, Dimensi & Opsi Finishing',
                    'Halaman Proses Produksi Workshop & Quality Control',
                    'Halaman Pemesanan Grosir & Konsultasi Ekspor',
                ],
            ],
            [
                'portfolio_category_id' => $mobileCatId,
                'title' => 'Aplikasi Absensi & Lapangan AlfaTrack',
                'slug' => 'aplikasi-absensi-lapangan-alfatrack',
                'short_description' => 'Aplikasi mobile Android dan iOS untuk presensi karyawan berbasis GPS geofencing, pengajuan cuti digital, serta pelaporan kunjungan tim sales lapangan.',
                'full_description' => '<p><strong>AlfaTrack</strong> adalah aplikasi mobile HR & operasional lapangan yang membantu perusahaan memantau kehadiran tim di kantor maupun proyek secara akurat.</p><p>Mendukung validasi selfie dan radius lokasi, anti fake-GPS, approval cuti/lembur berjenjang, serta sinkronisasi otomatis saat kembali terhubung ke internet.</p>',
                'thumbnail' => 'images/portfolios/aplikasi-absensi-lapangan-alfatrack/thumb.svg',
                'client_name' => 'CV. Mitra Bangun Perkasa',
                'project_url' => null,
                'project_date' => '2026-05-01',
                'is_featured' => true,
                'sort_order' => 5,
                'captions' => [
                    'Layar Beranda Shift & Status Kehadiran Harian',
                    'Layar Presensi GPS Geofencing & Verifikasi Selfie',
                    'Layar Pengajuan Cuti, Izin & Lembur Digital',
                    'Layar Laporan Kunjungan Sales & Dokumentasi Foto',
                    'Layar Rekap Kehadiran Bulanan & Slip Gaji PDF',
                ],
            ],
            [
                'portfolio_category_id' => $desktopCatId,
                'title' => 'Sistem Kasir & Inventori Gudang AlfaPOS',
                'slug' => 'sistem-kasir-inventori-alfapos',
                'short_description' => 'Aplikasi desktop kasir (POS) dan manajemen stok gudang multi-cabang dengan dukungan barcode scanner, cetak struk thermal, serta laporan laba rugi otomatis.',
                'full_description' => '<p><strong>AlfaPOS Desktop ERP</strong> dirancang untuk toko ritel, distributor, dan gudang dengan volume transaksi harian tinggi.</p><p>Bekerja responsif dengan shortcut keyboard, mendukung multi-metode pembayaran termasuk QRIS, peringatan stok minimum, manajemen purchase order supplier, hingga ekspor laporan keuangan Excel/PDF.</p>',
                'thumbnail' => 'images/portfolios/sistem-kasir-inventori-alfapos/thumb.svg',
                'client_name' => 'Toko Bangunan Sumber Rejeki',
                'project_url' => null,
                'project_date' => '2026-05-14',
                'is_featured' => true,
                'sort_order' => 6,
                'captions' => [
                    'Tampilan Dashboard Penjualan & Ringkasan Omzet Harian',
                    'Tampilan Layar Kasir Cepat (POS) & Scan Barcode',
                    'Tampilan Manajemen Stok Gudang & Mutasi Cabang',
                    'Tampilan Purchase Order & Hutang Supplier',
                    'Tampilan Laporan Laba Rugi, PPN & Audit Log Kasir',
                ],
            ],
        ];

        foreach ($portfolios as $portfolio) {
            $captions = $portfolio['captions'];
            $slug = $portfolio['slug'];
            unset($portfolio['captions']);

            $portfolioId = DB::table('portfolios')->insertGetId(array_merge($portfolio, [
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]));

            foreach ($captions as $idx => $caption) {
                $num = $idx + 1;
                DB::table('portfolio_images')->insert([
                    'portfolio_id' => $portfolioId,
                    'image_path' => "images/portfolios/{$slug}/ss-{$num}.svg",
                    'caption' => $caption,
                    'sort_order' => $num,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('portfolio_images')->delete();
        DB::table('portfolios')->delete();
        DB::table('portfolio_categories')->delete();
        DB::table('testimonials')->delete();
    }
};
