<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\News;
use App\Models\Publication;
use App\Models\Researcher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed();
    }

    public function test_home_page_displays_latest_content_and_statistics(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Institut Teknologi untuk Masa Depan Berkelanjutan')
            ->assertSee('Institut Teknologi Raih Penghargaan Riset Nasional')
            ->assertSee('Jadwal Ujian Tengah Semester Ganjil 2026/2027')
            ->assertSee('Teknik Informatika')
            ->assertSee('Perpustakaan Pusat')
            ->assertSee('Berita Terbaru');
    }

    public function test_news_index_lists_and_searches_articles(): void
    {
        $this->get(route('news.index'))
            ->assertOk()
            ->assertSee('Kabar &amp; Berita Kampus', false)
            ->assertSee('Institut Teknologi Raih Penghargaan Riset Nasional')
            ->assertSee('Kerja Sama Institut Teknologi dengan Industri Teknologi');

        $this->get(route('news.index', ['q' => 'Penghargaan']))
            ->assertOk()
            ->assertSee('Institut Teknologi Raih Penghargaan Riset Nasional')
            ->assertDontSee('Kerja Sama Institut Teknologi dengan Industri Teknologi');

        $this->get(route('news.index', ['q' => 'kata-yang-tidak-ada']))
            ->assertOk()
            ->assertSee('Berita tidak ditemukan');
    }

    public function test_news_detail_page_uses_slug_and_shows_content(): void
    {
        $news = News::query()->firstOrFail();

        $this->get('/berita/'.$news->slug)
            ->assertOk()
            ->assertSee($news->title)
            ->assertSee($news->content);
    }

    public function test_announcements_index_lists_searches_and_shows_detail(): void
    {
        $this->get(route('announcements.index'))
            ->assertOk()
            ->assertSee('Pengumuman Kampus')
            ->assertSee('Jadwal Ujian Tengah Semester Ganjil 2026/2027')
            ->assertSee('Batas Akhir Pengumpulan Proposal Penelitian Dosen');

        $this->get(route('announcements.index', ['q' => 'Proposal']))
            ->assertOk()
            ->assertSee('Batas Akhir Pengumpulan Proposal Penelitian Dosen')
            ->assertDontSee('Jadwal Ujian Tengah Semester Ganjil 2026/2027');

        $this->get(route('announcements.index', ['q' => 'kata-yang-tidak-ada']))
            ->assertOk()
            ->assertSee('Pengumuman tidak ditemukan');

        $announcement = Announcement::query()->firstOrFail();

        $this->get(route('announcements.show', $announcement))
            ->assertOk()
            ->assertSee($announcement->title)
            ->assertSee($announcement->content);
    }

    public function test_publications_index_supports_search_and_filters(): void
    {
        $this->get(route('publications.index'))
            ->assertOk()
            ->assertSee('Repositori Riset &amp; Publikasi Ilmiah', false)
            ->assertSee('Penerapan Deep Learning untuk Deteksi Penyakit Tanaman')
            ->assertSee('Buku Ajar Rekayasa Perangkat Lunak Modern')
            ->assertSee('Total Publikasi');

        $this->get(route('publications.index', ['q' => 'deep learning']))
            ->assertOk()
            ->assertSee('Penerapan Deep Learning untuk Deteksi Penyakit Tanaman')
            ->assertDontSee('Buku Ajar Rekayasa Perangkat Lunak Modern');

        $this->get(route('publications.index', ['q' => 'Siti Aminah']))
            ->assertOk()
            ->assertSee('Sistem Kendali Cerdas pada Pembangkit Listrik Tenaga Surya')
            ->assertDontSee('Penerapan Deep Learning untuk Deteksi Penyakit Tanaman');

        $this->get(route('publications.index', ['year' => '2025', 'type' => 'jurnal']))
            ->assertOk()
            ->assertSee('Penerapan Deep Learning untuk Deteksi Penyakit Tanaman')
            ->assertSee('Analisis Struktur Bangunan Tahan Gempa di Indonesia')
            ->assertDontSee('Sistem Kendali Cerdas pada Pembangkit Listrik Tenaga Surya')
            ->assertDontSee('Buku Ajar Rekayasa Perangkat Lunak Modern');

        $this->get(route('publications.index', ['q' => 'kata-yang-tidak-ada']))
            ->assertOk()
            ->assertSee('Tidak ada publikasi yang cocok')
            ->assertSee('Atur Ulang Pencarian &amp; Filter', false);
    }

    public function test_publications_index_paginates_results(): void
    {
        Publication::create([
            'title' => 'Publikasi Tambahan untuk Halaman Kedua',
            'year' => 2020,
            'type' => 'buku',
            'abstract' => 'Abstrak publikasi tambahan.',
            'keywords' => 'tambahan, halaman kedua',
            'url' => 'https://example.com/publikasi/6',
        ]);

        $this->get(route('publications.index'))
            ->assertOk()
            ->assertSee('Halaman 1 dari 2')
            ->assertDontSee('Publikasi Tambahan untuk Halaman Kedua');

        $this->get(route('publications.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Halaman 2 dari 2')
            ->assertSee('Publikasi Tambahan untuk Halaman Kedua')
            ->assertSee('Sebelumnya');
    }

    public function test_publication_detail_shows_metadata_and_authors(): void
    {
        $publication = Publication::query()
            ->where('title', 'Penerapan Deep Learning untuk Deteksi Penyakit Tanaman')
            ->firstOrFail();

        $this->get(route('publications.show', $publication))
            ->assertOk()
            ->assertSee($publication->title)
            ->assertSee('Dr. Budi Santoso')
            ->assertSee('Rina Kartika, M.Kom.')
            ->assertSee('Penelitian ini mengembangkan model convolutional neural network')
            ->assertSee('deep learning')
            ->assertSee('https://example.com/publikasi/1')
            ->assertSee('Salin Sitasi')
            ->assertSee('Informasi Bibliografi');

        $this->get('/riset-publikasi/99999')->assertNotFound();
    }

    public function test_researcher_profile_shows_expertise_and_publications(): void
    {
        $researcher = Researcher::query()
            ->where('name', 'Dr. Budi Santoso')
            ->firstOrFail();

        $this->get(route('researchers.show', $researcher))
            ->assertOk()
            ->assertSee('Dr. Budi Santoso')
            ->assertSee('0012345601')
            ->assertSee('Teknik Informatika')
            ->assertSee('Bidang Keahlian')
            ->assertSee('Kecerdasan Buatan')
            ->assertSee('Penerapan Deep Learning untuk Deteksi Penyakit Tanaman')
            ->assertSee('Klasifikasi Sentimen Ulasan Publik dengan Natural Language Processing')
            ->assertSee('Total Publikasi');

        $this->get('/dosen/99999')->assertNotFound();
    }
}
