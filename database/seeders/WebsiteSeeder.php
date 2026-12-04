<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\MasterData\Teacher;
use App\Models\MasterData\Student;
use App\Models\Website\Advantage;
use App\Models\Website\Banner;
use App\Models\Website\Faq;
use App\Models\Website\Menu;
use App\Models\Website\Post;
use App\Models\Website\Achievement;
use App\Models\Website\Gallery;
use App\Models\Website\GalleryItem;
use App\Models\Alumni\Alumni;
use App\Models\System\Setting;
use Illuminate\Database\Seeder;

class WebsiteSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedMenus();
        $this->seedAdvantages();
        $this->seedBanners();
        $this->seedFaqs();
        $this->seedWebsiteSettings();

        if (Post::count() === 0) {
            $this->seedPosts();
        }
        if (Achievement::count() === 0) {
            $this->seedAchievements();
        }
        if (Gallery::count() === 0) {
            $this->seedGalleries();
        }
    }

    private function seedMenus(): void
    {
        $items = [
            ['nama' => 'Beranda', 'slug' => 'beranda', 'icon' => 'home', 'url' => '/', 'urutan' => 1],
            ['nama' => 'Profil', 'slug' => 'profil', 'icon' => 'building-office', 'url' => '#profil', 'urutan' => 2],
            ['nama' => 'Program', 'slug' => 'program', 'icon' => 'academic-cap', 'url' => '#program', 'urutan' => 3],
            ['nama' => 'Berita', 'slug' => 'berita', 'icon' => 'newspaper', 'url' => '/berita', 'urutan' => 4],
            ['nama' => 'Agenda', 'slug' => 'agenda', 'icon' => 'calendar', 'url' => '/agenda', 'urutan' => 5],
            ['nama' => 'Prestasi', 'slug' => 'prestasi', 'icon' => 'trophy', 'url' => '/prestasi', 'urutan' => 6],
            ['nama' => 'Galeri', 'slug' => 'galeri', 'icon' => 'photo', 'url' => '/galeri', 'urutan' => 7],
            ['nama' => 'PPDB', 'slug' => 'ppdb', 'icon' => 'clipboard-document-list', 'url' => '/ppdb', 'urutan' => 8],
            ['nama' => 'FAQ', 'slug' => 'faq', 'icon' => 'question-mark-circle', 'url' => '/faq', 'urutan' => 9],
        ];

        foreach ($items as $item) {
            Menu::firstOrCreate(['slug' => $item['slug']], $item);
        }
    }

    private function seedAdvantages(): void
    {
        $items = [
            ['icon' => 'academic-cap', 'judul' => 'Kurikulum Terpadu', 'deskripsi' => 'Kurikulum nasional diperkaya dengan muatan lokal dan internasional untuk menghasilkan lulusan berdaya saing global.', 'urutan' => 1],
            ['icon' => 'user-group', 'judul' => 'Guru Profesional', 'deskripsi' => 'Tenaga pengajar bersertifikasi dan berpengalaman di bidangnya, siap membimbing siswa meraih prestasi.', 'urutan' => 2],
            ['icon' => 'building-library', 'judul' => 'Fasilitas Modern', 'deskripsi' => 'Laboratorium komputer, perpustakaan digital, bengkel praktik, dan sarana olahraga yang lengkap dan modern.', 'urutan' => 3],
            ['icon' => 'briefcase', 'judul' => 'Link & Match', 'deskripsi' => 'Kerjasama dengan industri dan dunia usaha untuk program magang dan penyaluran kerja lulusan.', 'urutan' => 4],
            ['icon' => 'globe-alt', 'judul' => 'Digital Learning', 'deskripsi' => 'Platform pembelajaran digital dan sistem informasi akademik yang memudahkan proses belajar mengajar.', 'urutan' => 5],
            ['icon' => 'heart', 'judul' => 'Pendidikan Karakter', 'deskripsi' => 'Pembentukan karakter religius, mandiri, gotong royong, dan integritas melalui program pembiasaan harian.', 'urutan' => 6],
        ];

        foreach ($items as $item) {
            Advantage::firstOrCreate(['judul' => $item['judul']], $item);
        }
    }

    private function seedBanners(): void
    {
        $items = [
            [
                'judul' => 'Selamat Datang di SMK Bhina Sosial',
                'subjudul' => 'Mencetak Generasi Unggul, Berkarakter, dan Berdaya Saing Global',
                'deskripsi' => 'Sekolah Menengah Kejuruan dengan program unggulan yang siap membekali siswa dengan keterampilan abad 21.',
                'link' => '/ppdb',
                'tombol_teks' => 'Info PPDB',
                'gambar' => '',
                'urutan' => 1,
                'status' => 'published',
            ],
            [
                'judul' => 'Pendaftaran PPDB Tahun Ajaran Baru',
                'subjudul' => 'Segera Daftarkan Putra-Putri Anda',
                'deskripsi' => 'Penerimaan Peserta Didik Baru telah dibuka. Daftarkan segera dan raih masa depan cerah bersama SMK Bhina Sosial.',
                'link' => '/ppdb',
                'tombol_teks' => 'Daftar Sekarang',
                'gambar' => '',
                'urutan' => 2,
                'status' => 'published',
            ],
        ];

        foreach ($items as $item) {
            Banner::firstOrCreate(['judul' => $item['judul']], $item);
        }
    }

    private function seedFaqs(): void
    {
        $items = [
            [
                'pertanyaan' => 'Apa saja jurusan yang tersedia di SMK Bhina Sosial?',
                'jawaban' => 'SMK Bhina Sosial memiliki beberapa program keahlian unggulan yang dapat disesuaikan dengan minat dan bakat siswa. Informasi lengkap tentang jurusan dapat dilihat di halaman Program Keahlian.',
                'kategori' => 'Umum',
                'urutan' => 1,
            ],
            [
                'pertanyaan' => 'Bagaimana cara mendaftar PPDB?',
                'jawaban' => 'Pendaftaran PPDB dilakukan secara online melalui website resmi sekolah. Calon siswa dapat mengisi formulir pendaftaran di halaman PPDB dan mengunggah dokumen yang diperlukan.',
                'kategori' => 'PPDB',
                'urutan' => 2,
            ],
            [
                'pertanyaan' => 'Apakah sekolah menyediakan beasiswa?',
                'jawaban' => 'Ya, sekolah menyediakan program beasiswa bagi siswa berprestasi dan siswa kurang mampu. Informasi lebih lanjut dapat menghubungi bagian kesiswaan.',
                'kategori' => 'Umum',
                'urutan' => 3,
            ],
            [
                'pertanyaan' => 'Bagaimana sistem pembelajaran di SMK Bhina Sosial?',
                'jawaban' => 'Pembelajaran dilakukan dengan sistem blended learning, memadukan pembelajaran tatap muka dan digital. Siswa juga mengikuti program praktik kerja lapangan di industri mitra.',
                'kategori' => 'Akademik',
                'urutan' => 4,
            ],
            [
                'pertanyaan' => 'Apa saja ekstrakurikuler yang tersedia?',
                'jawaban' => 'Tersedia berbagai ekstrakurikuler seperti pramuka, paskibra, PMR, futsal, basket, voli, seni musik, teater, dan berbagai klub lainnya.',
                'kategori' => 'Kesiswaan',
                'urutan' => 5,
            ],
        ];

        foreach ($items as $item) {
            Faq::firstOrCreate(['pertanyaan' => $item['pertanyaan']], $item);
        }
    }

    private function seedWebsiteSettings(): void
    {
        $settings = [
            ['website_primary_color', '#2563eb', 'website'],
            ['website_secondary_color', '#7c3aed', 'website'],
            ['website_accent_color', '#06b6d4', 'website'],
            ['website_background', '#ffffff', 'website'],
            ['website_dark_mode', '0', 'website'],
        ];

        foreach ($settings as [$key, $value, $group]) {
            Setting::firstOrCreate(
                ['key' => $key],
                ['group' => $group, 'value' => $value]
            );
        }
    }

    private function seedPosts(): void
    {
        $authorId = \App\Models\User::first()?->id ?? 1;

        $items = [
            [
                'judul' => 'SMK Bhina Sosial Gelar Workshop Digital Marketing',
                'slug' => 'workshop-digital-marketing',
                'konten' => '<p>SMK Bhina Sosial menyelenggarakan workshop digital marketing bagi siswa kelas XII. Kegiatan ini bertujuan untuk membekali siswa dengan keterampilan pemasaran digital yang relevan dengan kebutuhan industri saat ini.</p>',
                'kategori' => 'Kegiatan',
                'author_id' => $authorId,
                'status' => 'published',
                'publish_at' => now()->subDays(2),
            ],
            [
                'judul' => 'Prestasi Gemilang di Olimpiade Sains Nasional',
                'slug' => 'prestasi-olimpiade-sains',
                'konten' => '<p>Siswa SMK Bhina Sosial berhasil meraih medali emas dalam Olimpiade Sains Nasional tingkat provinsi. Prestasi ini membuktikan kualitas pendidikan dan pembinaan yang diberikan sekolah.</p>',
                'kategori' => 'Prestasi',
                'author_id' => $authorId,
                'status' => 'published',
                'publish_at' => now()->subDays(5),
            ],
            [
                'judul' => 'Kunjungan Industri ke PT Teknologi Maju',
                'slug' => 'kunjungan-industri',
                'konten' => '<p>Sebanyak 50 siswa program keahlian Teknik Komputer dan Jaringan melakukan kunjungan industri ke PT Teknologi Maju. Kegiatan ini merupakan bagian dari program link and match dengan dunia industri.</p>',
                'kategori' => 'Kegiatan',
                'author_id' => $authorId,
                'status' => 'published',
                'publish_at' => now()->subDays(7),
            ],
        ];

        foreach ($items as $item) {
            Post::firstOrCreate(['slug' => $item['slug']], $item);
        }
    }

    private function seedAchievements(): void
    {
        $items = [
            ['judul' => 'Juara 1 Futsal Antar SMK', 'jenis' => 'Olahraga', 'tingkat' => 'Kota', 'tahun' => 2026, 'status' => 'published'],
            ['judul' => 'Medali Emas Olimpiade Matematika', 'jenis' => 'Akademik', 'tingkat' => 'Provinsi', 'tahun' => 2026, 'status' => 'published'],
            ['judul' => 'Juara 2 Debat Bahasa Inggris', 'jenis' => 'Akademik', 'tingkat' => 'Kota', 'tahun' => 2025, 'status' => 'published'],
            ['judul' => 'Juara 1 Paskibra Tingkat Kabupaten', 'jenis' => 'Non-Akademik', 'tingkat' => 'Kabupaten', 'tahun' => 2025, 'status' => 'published'],
            ['judul' => 'Best Innovation Web Design Competition', 'jenis' => 'Akademik', 'tingkat' => 'Nasional', 'tahun' => 2025, 'status' => 'published'],
        ];

        foreach ($items as $item) {
            Achievement::firstOrCreate(['judul' => $item['judul']], $item);
        }
    }

    private function seedGalleries(): void
    {
        $galleries = [
            ['judul' => 'Kegiatan Belajar Mengajar', 'status' => 'published'],
            ['judul' => 'Event dan Perlombaan', 'status' => 'published'],
        ];

        foreach ($galleries as $gallery) {
            Gallery::firstOrCreate(['judul' => $gallery['judul']], $gallery);
        }
    }
}
