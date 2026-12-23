<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed();
    }

    public function test_guests_are_redirected_from_admin_pages_to_login(): void
    {
        $protectedPages = [
            route('admin.dashboard'),
            route('admin.settings.edit'),
            route('admin.news.index'),
            route('admin.news.create'),
            route('admin.announcements.index'),
            route('admin.announcements.create'),
            route('admin.study-programs.index'),
            route('admin.study-programs.create'),
            route('admin.facilities.index'),
            route('admin.facilities.create'),
            route('admin.researchers.index'),
            route('admin.researchers.create'),
            route('admin.publications.index'),
            route('admin.publications.create'),
        ];

        foreach ($protectedPages as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }

        $this->post(route('admin.logout'))->assertRedirect(route('login'));
    }

    public function test_login_page_is_accessible_and_public_portal_links_point_to_login(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk Admin');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('login'))
            ->assertSee('Portal Admin');
    }

    public function test_public_registration_is_not_available(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', [
            'name' => 'Pengguna Baru',
            'email' => 'pengguna@example.test',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertNotFound();
    }

    public function test_admin_can_login_with_valid_credentials(): void
    {
        $admin = $this->adminUser();

        $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => env('ADMIN_PASSWORD'),
        ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('success');

        $this->assertAuthenticatedAs($admin);
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        $this->post(route('admin.login.store'), [
            'email' => $this->adminUser()->email,
            'password' => 'kata-sandi-salah',
        ])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_authenticated_admin_is_redirected_away_from_login_page(): void
    {
        $this->actingAs($this->adminUser())
            ->get(route('login'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_can_logout(): void
    {
        $this->actingAs($this->adminUser())
            ->post(route('admin.logout'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('status');

        $this->assertGuest();
    }

    private function adminUser(): User
    {
        return User::query()
            ->where('email', env('ADMIN_EMAIL'))
            ->firstOrFail();
    }
}
