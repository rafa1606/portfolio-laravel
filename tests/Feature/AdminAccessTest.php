<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_admin_pages(): void
    {
        foreach (['/admin/dashboard', '/admin/projects', '/admin/categories', '/admin/contacts'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_regular_user_gets_403_on_admin_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($user)->get('/admin/categories')->assertForbidden();
    }

    public function test_admin_dashboard_counts_unread_messages(): void
    {
        Contact::factory()->count(2)->create();
        Contact::factory()->create(['is_read' => true]);

        $this->actingAs($this->admin())->get('/admin/dashboard')
            ->assertOk()
            ->assertViewHas('unreadMessages', 2)
            ->assertViewHas('totalMessages', 3);
    }

    public function test_admin_can_open_project_list(): void
    {
        Project::factory()->create(['name' => 'Project Admin Uji']);

        $this->actingAs($this->admin())->get('/admin/projects')
            ->assertOk()
            ->assertSee('Project Admin Uji');
    }

    public function test_profile_page_requires_login(): void
    {
        $this->get('/profile-saya')->assertRedirect('/login');

        $user = User::factory()->create(['name' => 'Pengguna Uji']);

        $this->actingAs($user)->get('/profile-saya')
            ->assertOk()
            ->assertSee('Pengguna Uji');
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }
}
