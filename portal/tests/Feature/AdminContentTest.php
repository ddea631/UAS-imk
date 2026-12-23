<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Publication;
use App\Models\Researcher;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed();
        $this->actingAs($this->adminUser());
    }

    public function test_dashboard_shows_data_counts_and_recent_publications(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('counts', [
                'news' => 3,
                'announcements' => 2,
                'publications' => 5,
                'researchers' => 4,
                'studyPrograms' => 4,
                'facilities' => 3,
            ])
            ->assertSee('Dasbor Ringkasan Data')
            ->assertSee('Klasifikasi Sentimen Ulasan Publik dengan Natural Language Processing')
            ->assertSee('Total Publikasi');
    }

    public function test_admin_crud_pages_render_successfully(): void
    {
        $pages = [
            route('admin.dashboard'),
            route('admin.settings.edit'),
            route('admin.news.index'),
            route('admin.news.create'),
            route('admin.news.edit', News::query()->firstOrFail()),
            route('admin.announcements.index'),
            route('admin.announcements.create'),
            route('admin.announcements.edit', Announcement::query()->firstOrFail()),
            route('admin.study-programs.index'),
            route('admin.study-programs.create'),
            route('admin.study-programs.edit', StudyProgram::query()->firstOrFail()),
            route('admin.facilities.index'),
            route('admin.facilities.create'),
            route('admin.facilities.edit', Facility::query()->firstOrFail()),
            route('admin.researchers.index'),
            route('admin.researchers.create'),
            route('admin.researchers.edit', Researcher::query()->firstOrFail()),
            route('admin.publications.index'),
            route('admin.publications.create'),
            route('admin.publications.edit', Publication::query()->firstOrFail()),
        ];

        foreach ($pages as $url) {
            $this->get($url)->assertOk();
        }

        $this->get(route('admin.news.index'))
            ->assertOk()
            ->assertSee('return confirm(', false);
    }

    public function test_news_can_be_created_updated_and_deleted(): void
    {
        $this->post(route('admin.news.store'), [
            'title' => 'Berita Baru Kampus',
            'slug' => '',
            'content' => 'Isi berita baru kampus yang lengkap.',
            'image_url' => 'https://example.com/gambar.jpg',
            'published_at' => '2026-12-20 10:00:00',
        ])
            ->assertRedirect(route('admin.news.index'))
            ->assertSessionHas('success');

        $news = News::query()->where('slug', 'berita-baru-kampus')->firstOrFail();

        $this->put(route('admin.news.update', $news), [
            'title' => 'Berita Baru Kampus Diperbarui',
            'slug' => '',
            'content' => 'Isi berita yang sudah diperbarui.',
            'image_url' => '/images/berita.jpg',
            'published_at' => '2026-12-21 09:00:00',
        ])
            ->assertRedirect(route('admin.news.index'))
            ->assertSessionHas('success');

        $news->refresh();

        $this->assertSame('berita-baru-kampus-diperbarui', $news->slug);
        $this->assertSame('Isi berita yang sudah diperbarui.', $news->content);

        $this->delete(route('admin.news.destroy', $news))
            ->assertRedirect(route('admin.news.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('news', ['id' => $news->id]);
    }

    public function test_news_validation_rejects_invalid_input(): void
    {
        $before = News::count();

        $this->post(route('admin.news.store'), [
            'title' => '',
            'content' => '',
            'image_url' => 'javascript:alert(1)',
        ])->assertSessionHasErrors(['title', 'content', 'image_url']);

        $this->assertSame($before, News::count());
    }

    public function test_announcement_can_be_created_updated_and_deleted(): void
    {
        $this->post(route('admin.announcements.store'), [
            'title' => 'Pengumuman Baru Kampus',
            'content' => 'Isi pengumuman baru untuk seluruh mahasiswa.',
            'published_at' => '2026-12-20 08:00:00',
        ])
            ->assertRedirect(route('admin.announcements.index'))
            ->assertSessionHas('success');

        $announcement = Announcement::query()->where('title', 'Pengumuman Baru Kampus')->firstOrFail();

        $this->put(route('admin.announcements.update', $announcement), [
            'title' => 'Pengumuman Baru Kampus Diperbarui',
            'content' => 'Isi pengumuman yang sudah diperbarui.',
            'published_at' => null,
        ])
            ->assertRedirect(route('admin.announcements.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('announcements', [
            'id' => $announcement->id,
            'title' => 'Pengumuman Baru Kampus Diperbarui',
        ]);

        $this->delete(route('admin.announcements.destroy', $announcement))
            ->assertRedirect(route('admin.announcements.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
    }

    public function test_study_program_can_be_created_updated_and_deleted(): void
    {
        $this->post(route('admin.study-programs.store'), [
            'name' => '',
            'level' => 'S9',
        ])->assertSessionHasErrors(['name', 'level']);

        $this->post(route('admin.study-programs.store'), [
            'name' => 'Sistem Informasi',
            'level' => 'S1',
            'description' => 'Program studi sistem informasi.',
        ])
            ->assertRedirect(route('admin.study-programs.index'))
            ->assertSessionHas('success');

        $program = StudyProgram::query()->where('name', 'Sistem Informasi')->firstOrFail();

        $this->put(route('admin.study-programs.update', $program), [
            'name' => 'Sistem Informasi',
            'level' => 'S2',
            'description' => 'Program studi sistem informasi jenjang magister.',
        ])
            ->assertRedirect(route('admin.study-programs.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('study_programs', [
            'id' => $program->id,
            'level' => 'S2',
        ]);

        $this->delete(route('admin.study-programs.destroy', $program))
            ->assertRedirect(route('admin.study-programs.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);
    }

    public function test_facility_can_be_created_updated_and_deleted(): void
    {
        $this->post(route('admin.facilities.store'), [
            'name' => '',
            'image_url' => 'javascript:alert(1)',
        ])->assertSessionHasErrors(['name', 'image_url']);

        $this->post(route('admin.facilities.store'), [
            'name' => 'Laboratorium Jaringan',
            'description' => 'Laboratorium untuk praktikum jaringan komputer.',
            'image_url' => '/images/fasilitas-jaringan.jpg',
        ])
            ->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHas('success');

        $facility = Facility::query()->where('name', 'Laboratorium Jaringan')->firstOrFail();

        $this->put(route('admin.facilities.update', $facility), [
            'name' => 'Laboratorium Jaringan Komputer',
            'description' => 'Laboratorium jaringan komputer yang telah diperbarui.',
            'image_url' => 'https://example.com/fasilitas.jpg',
        ])
            ->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('facilities', [
            'id' => $facility->id,
            'name' => 'Laboratorium Jaringan Komputer',
        ]);

        $this->delete(route('admin.facilities.destroy', $facility))
            ->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
    }

    public function test_researcher_can_be_created_updated_and_deleted(): void
    {
        $program = StudyProgram::query()->firstOrFail();

        $this->post(route('admin.researchers.store'), [
            'name' => 'Dosen Duplikat',
            'nidn' => '0012345601',
        ])->assertSessionHasErrors('nidn');

        $this->post(route('admin.researchers.store'), [
            'name' => 'Dr. Dosen Baru',
            'nidn' => '0099999999',
            'study_program_id' => $program->id,
            'expertise' => 'Kecerdasan Buatan',
            'photo_url' => 'https://example.com/dosen.jpg',
        ])
            ->assertRedirect(route('admin.researchers.index'))
            ->assertSessionHas('success');

        $researcher = Researcher::query()->where('nidn', '0099999999')->firstOrFail();

        $this->put(route('admin.researchers.update', $researcher), [
            'name' => 'Prof. Dosen Baru',
            'nidn' => '0099999999',
            'study_program_id' => $program->id,
            'expertise' => 'Rekayasa Perangkat Lunak',
            'photo_url' => '/images/dosen.jpg',
        ])
            ->assertRedirect(route('admin.researchers.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('researchers', [
            'id' => $researcher->id,
            'name' => 'Prof. Dosen Baru',
        ]);

        $this->delete(route('admin.researchers.destroy', $researcher))
            ->assertRedirect(route('admin.researchers.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('researchers', ['id' => $researcher->id]);
    }

    public function test_publication_can_be_created_with_multiple_authors_and_updated(): void
    {
        $firstAuthor = Researcher::query()->orderBy('id')->firstOrFail();
        $secondAuthor = Researcher::query()->orderBy('id')->skip(1)->firstOrFail();

        $this->post(route('admin.publications.store'), [
            'title' => 'Publikasi Tanpa Penulis',
            'year' => 2026,
            'type' => 'jurnal',
        ])->assertSessionHasErrors('researchers');

        $this->post(route('admin.publications.store'), [
            'title' => 'Publikasi Kolaborasi Baru',
            'year' => 2026,
            'type' => 'jurnal',
            'abstract' => 'Abstrak publikasi kolaborasi baru.',
            'keywords' => 'kolaborasi, riset',
            'url' => 'https://example.com/publikasi/baru',
            'researchers' => [$firstAuthor->id, $secondAuthor->id],
        ])
            ->assertRedirect(route('admin.publications.index'))
            ->assertSessionHas('success');

        $publication = Publication::query()->where('title', 'Publikasi Kolaborasi Baru')->firstOrFail();

        $this->assertDatabaseHas('publication_researcher', [
            'publication_id' => $publication->id,
            'researcher_id' => $firstAuthor->id,
        ]);
        $this->assertDatabaseHas('publication_researcher', [
            'publication_id' => $publication->id,
            'researcher_id' => $secondAuthor->id,
        ]);

        $this->put(route('admin.publications.update', $publication), [
            'title' => 'Publikasi Kolaborasi Baru Diperbarui',
            'year' => 2026,
            'type' => 'prosiding',
            'abstract' => 'Abstrak publikasi yang sudah diperbarui.',
            'keywords' => 'kolaborasi, prosiding',
            'url' => 'https://example.com/publikasi/baru',
            'researchers' => [$secondAuthor->id],
        ])
            ->assertRedirect(route('admin.publications.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('publication_researcher', [
            'publication_id' => $publication->id,
            'researcher_id' => $firstAuthor->id,
        ]);
        $this->assertDatabaseHas('publication_researcher', [
            'publication_id' => $publication->id,
            'researcher_id' => $secondAuthor->id,
        ]);

        $this->delete(route('admin.publications.destroy', $publication))
            ->assertRedirect(route('admin.publications.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('publications', ['id' => $publication->id]);
        $this->assertDatabaseMissing('publication_researcher', [
            'publication_id' => $publication->id,
        ]);
    }

    public function test_settings_can_be_updated(): void
    {
        $this->put(route('admin.settings.update'), [
            'hero_title' => '',
            'hero_subtitle' => '',
            'rector_welcome' => '',
            'vision' => '',
            'mission' => '',
        ])->assertSessionHasErrors([
            'hero_title',
            'hero_subtitle',
            'rector_welcome',
            'vision',
            'mission',
        ]);

        $this->put(route('admin.settings.update'), [
            'hero_title' => 'Judul Hero Baru',
            'hero_subtitle' => 'Subjudul hero baru.',
            'rector_welcome' => 'Sambutan rektor yang baru.',
            'vision' => 'Visi institut yang baru.',
            'mission' => 'Misi pertama.'."\n".'Misi kedua.',
        ])
            ->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('settings', [
            'key' => 'hero_title',
            'value' => 'Judul Hero Baru',
        ]);
        $this->assertDatabaseHas('settings', [
            'key' => 'mission',
            'value' => 'Misi pertama.'."\n".'Misi kedua.',
        ]);

        $this->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('Judul Hero Baru')
            ->assertSee('Sambutan rektor yang baru.');
    }

    private function adminUser(): User
    {
        return User::query()
            ->where('email', env('ADMIN_EMAIL'))
            ->firstOrFail();
    }
}
