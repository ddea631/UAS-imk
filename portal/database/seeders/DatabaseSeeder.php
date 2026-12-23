<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Publication;
use App\Models\Researcher;
use App\Models\Setting;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! $email || ! $password) {
            throw new RuntimeException('ADMIN_EMAIL dan ADMIN_PASSWORD harus diisi di .env');
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Administrator',
                'password' => $password,
            ]
        );

        $programs = collect([
            ['name' => 'Teknik Informatika', 'level' => 'S1', 'description' => 'Program studi yang fokus pada rekayasa perangkat lunak, kecerdasan buatan, dan jaringan komputer.'],
            ['name' => 'Teknik Elektro', 'level' => 'S1', 'description' => 'Program studi yang mempelajari sistem tenaga listrik, elektronika, dan sistem kendali.'],
            ['name' => 'Teknik Sipil', 'level' => 'S1', 'description' => 'Program studi yang mempelajari perencanaan dan pembangunan infrastruktur.'],
            ['name' => 'Magister Teknik Informatika', 'level' => 'S2', 'description' => 'Program pascasarjana untuk pengembangan riset di bidang informatika.'],
        ])->map(fn (array $data) => StudyProgram::create($data));

        $researchers = collect([
            ['name' => 'Dr. Budi Santoso', 'nidn' => '0012345601', 'study_program_id' => $programs[0]->id, 'expertise' => 'Kecerdasan Buatan', 'photo_url' => 'https://i.pravatar.cc/300?img=11'],
            ['name' => 'Ir. Siti Aminah, M.T.', 'nidn' => '0012345602', 'study_program_id' => $programs[1]->id, 'expertise' => 'Sistem Kendali', 'photo_url' => 'https://i.pravatar.cc/300?img=5'],
            ['name' => 'Dr. Andi Wijaya', 'nidn' => '0012345603', 'study_program_id' => $programs[2]->id, 'expertise' => 'Struktur Bangunan', 'photo_url' => 'https://i.pravatar.cc/300?img=12'],
            ['name' => 'Rina Kartika, M.Kom.', 'nidn' => '0012345604', 'study_program_id' => $programs[0]->id, 'expertise' => 'Rekayasa Perangkat Lunak', 'photo_url' => 'https://i.pravatar.cc/300?img=9'],
        ])->map(fn (array $data) => Researcher::create($data));

        $news = [
            [
                'title' => 'Institut Teknologi Raih Penghargaan Riset Nasional',
                'slug' => 'institut-teknologi-raih-penghargaan-riset-nasional',
                'content' => 'Institut Teknologi kembali meraih penghargaan bergengsi di bidang riset nasional berkat dedikasi para dosen dan mahasiswa dalam menghasilkan inovasi yang bermanfaat bagi masyarakat.',
                'image_url' => 'https://picsum.photos/seed/news1/1200/600',
                'published_at' => Carbon::now()->subDays(2),
            ],
            [
                'title' => 'Pembukaan Pendaftaran Seminar Nasional Teknologi 2026',
                'slug' => 'pembukaan-pendaftaran-seminar-nasional-teknologi-2026',
                'content' => 'Seminar Nasional Teknologi 2026 akan diselenggarakan secara hybrid. Peserta dapat mengikuti sesi keynote, presentasi paper, dan diskusi panel bersama praktisi industri.',
                'image_url' => 'https://picsum.photos/seed/news2/1200/600',
                'published_at' => Carbon::now()->subDays(5),
            ],
            [
                'title' => 'Kerja Sama Institut Teknologi dengan Industri Teknologi',
                'slug' => 'kerja-sama-institut-teknologi-dengan-industri-teknologi',
                'content' => 'Penandatanganan nota kesepahaman dilakukan untuk memperkuat program magang mahasiswa serta kolaborasi penelitian terapan.',
                'image_url' => 'https://picsum.photos/seed/news3/1200/600',
                'published_at' => Carbon::now()->subDays(8),
            ],
        ];

        foreach ($news as $item) {
            News::create($item);
        }

        Announcement::create([
            'title' => 'Jadwal Ujian Tengah Semester Ganjil 2026/2027',
            'content' => 'Ujian Tengah Semester akan dilaksanakan pada 14 sampai 25 Oktober 2026. Mahasiswa diharapkan memeriksa jadwal masing-masing melalui portal akademik.',
            'published_at' => Carbon::now()->subDays(1),
        ]);

        Announcement::create([
            'title' => 'Batas Akhir Pengumpulan Proposal Penelitian Dosen',
            'content' => 'Proposal penelitian dosen untuk skema hibah internal tahun 2027 wajib diunggah paling lambat 30 November 2026.',
            'published_at' => Carbon::now()->subDays(4),
        ]);

        $publications = collect([
            ['title' => 'Penerapan Deep Learning untuk Deteksi Penyakit Tanaman', 'year' => 2025, 'type' => 'jurnal', 'abstract' => 'Penelitian ini mengembangkan model convolutional neural network untuk mendeteksi penyakit tanaman pangan dengan akurasi tinggi.', 'keywords' => 'deep learning, pertanian, citra digital', 'url' => 'https://example.com/publikasi/1'],
            ['title' => 'Sistem Kendali Cerdas pada Pembangkit Listrik Tenaga Surya', 'year' => 2024, 'type' => 'prosiding', 'abstract' => 'Makalah ini membahas perancangan sistem kendali berbasis fuzzy logic untuk meningkatkan efisiensi panel surya.', 'keywords' => 'kendali cerdas, energi surya, fuzzy logic', 'url' => 'https://example.com/publikasi/2'],
            ['title' => 'Buku Ajar Rekayasa Perangkat Lunak Modern', 'year' => 2023, 'type' => 'buku', 'abstract' => 'Buku ini membahas metodologi pengembangan perangkat lunak modern mulai dari analisis kebutuhan hingga pengujian.', 'keywords' => 'rekayasa perangkat lunak, metodologi, pengujian', 'url' => 'https://example.com/publikasi/3'],
            ['title' => 'Analisis Struktur Bangunan Tahan Gempa di Indonesia', 'year' => 2025, 'type' => 'jurnal', 'abstract' => 'Studi ini mengevaluasi kinerja struktur bangunan bertingkat terhadap beban gempa menggunakan analisis numerik.', 'keywords' => 'struktur, gempa, analisis numerik', 'url' => 'https://example.com/publikasi/4'],
            ['title' => 'Klasifikasi Sentimen Ulasan Publik dengan Natural Language Processing', 'year' => 2024, 'type' => 'jurnal', 'abstract' => 'Penelitian ini membandingkan beberapa algoritma klasifikasi teks untuk analisis sentimen ulasan pengguna.', 'keywords' => 'nlp, sentimen, klasifikasi', 'url' => 'https://example.com/publikasi/5'],
        ])->map(fn (array $data) => Publication::create($data));

        $publications[0]->researchers()->attach([$researchers[0]->id, $researchers[3]->id]);
        $publications[1]->researchers()->attach([$researchers[1]->id]);
        $publications[2]->researchers()->attach([$researchers[3]->id]);
        $publications[3]->researchers()->attach([$researchers[2]->id]);
        $publications[4]->researchers()->attach([$researchers[0]->id]);

        Facility::create([
            'name' => 'Perpustakaan Pusat',
            'description' => 'Perpustakaan dengan koleksi buku, jurnal, dan ruang baca yang nyaman.',
            'image_url' => '/images/facility_library.jpg',
        ]);
        Facility::create([
            'name' => 'Bengkel Fabrikasi Terpadu',
            'description' => 'Fasilitas mesin CNC 5-sumbu, pencetak 3D industri, dan ruang uji material untuk purwarupa mahasiswa.',
            'image_url' => '/images/facility_workshop.jpg',
        ]);
        Facility::create([
            'name' => 'Laboratorium Komputer',
            'description' => 'Laboratorium komputer dengan perangkat mutakhir untuk praktikum dan penelitian.',
            'image_url' => '/images/facility_lab_ai.jpg',
        ]);

        Setting::create([
            'key' => 'hero_title',
            'value' => 'Institut Teknologi untuk Masa Depan Berkelanjutan',
        ]);
        Setting::create([
            'key' => 'hero_subtitle',
            'value' => 'Mencetak lulusan unggul dan menghasilkan riset yang bermanfaat bagi masyarakat.',
        ]);
        Setting::create([
            'key' => 'rector_welcome',
            'value' => 'Selamat datang di Portal Institut Teknologi. Kami berkomitmen menyediakan pendidikan berkualitas serta mendorong penelitian yang inovatif dan relevan dengan kebutuhan bangsa.',
        ]);
        Setting::create([
            'key' => 'vision',
            'value' => 'Menjadi institut teknologi yang unggul dan berdaya saing global pada tahun 2035.',
        ]);
        Setting::create([
            'key' => 'mission',
            'value' => "Menyelenggarakan pendidikan berkualitas.\nMengembangkan penelitian yang inovatif.\nMelaksanakan pengabdian kepada masyarakat.",
        ]);
    }
}
