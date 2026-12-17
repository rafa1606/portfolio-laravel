<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_shows_featured_project(): void
    {
        Project::factory()->featured()->create(['name' => 'Project Unggulan Uji']);

        $this->get('/')->assertOk()->assertSee('Project Unggulan Uji');
    }

    public function test_home_hides_featured_project_that_is_still_draft(): void
    {
        Project::factory()->featured()->draft()->create(['name' => 'Unggulan Masih Draft']);

        $this->get('/')->assertOk()->assertDontSee('Unggulan Masih Draft');
    }

    public function test_projects_page_lists_only_published_projects(): void
    {
        Project::factory()->create(['name' => 'Project Terbit Uji']);
        Project::factory()->draft()->create(['name' => 'Project Draft Uji']);

        $this->get('/projects')
            ->assertOk()
            ->assertSee('Project Terbit Uji')
            ->assertDontSee('Project Draft Uji');
    }

    public function test_search_narrows_the_project_list(): void
    {
        Project::factory()->create(['name' => 'Aplikasi Kasir Uji']);
        Project::factory()->create(['name' => 'Chatbot Kampus Uji']);

        $this->get('/projects?search=Kasir')
            ->assertOk()
            ->assertSee('Aplikasi Kasir Uji')
            ->assertDontSee('Chatbot Kampus Uji');
    }

    public function test_category_filter_uses_the_category_slug(): void
    {
        $web = Category::factory()->create(['name' => 'Web Uji', 'slug' => 'web-uji']);
        $mobile = Category::factory()->create(['name' => 'Mobile Uji', 'slug' => 'mobile-uji']);
        Project::factory()->for($web)->create(['name' => 'Situs Web Uji']);
        Project::factory()->for($mobile)->create(['name' => 'Aplikasi Mobile Uji']);

        $this->get('/projects?category=web-uji')
            ->assertOk()
            ->assertSee('Situs Web Uji')
            ->assertDontSee('Aplikasi Mobile Uji');
    }

    public function test_technology_filter_only_shows_projects_with_that_technology(): void
    {
        $laravel = Technology::factory()->create(['name' => 'Laravel Uji', 'slug' => 'laravel-uji']);
        $dengan = Project::factory()->create(['name' => 'Pakai Laravel Uji']);
        $dengan->technologies()->attach($laravel);
        Project::factory()->create(['name' => 'Tanpa Teknologi Uji']);

        $this->get('/projects?technology=laravel-uji')
            ->assertOk()
            ->assertSee('Pakai Laravel Uji')
            ->assertDontSee('Tanpa Teknologi Uji');
    }

    public function test_pagination_keeps_the_search_parameter(): void
    {
        Project::factory()->count(10)->create(['short_description' => 'Deskripsi pagination uji']);

        $this->get('/projects?search=pagination')
            ->assertOk()
            ->assertSee('search=pagination&page=2');
    }

    public function test_project_detail_opens_by_slug_and_shows_domain_fields(): void
    {
        $project = Project::factory()->create([
            'name' => 'Detail Project Uji',
            'project_url' => 'https://example.com/demo',
            'repository_url' => 'https://example.com/repo',
        ]);

        $this->get('/projects/' . $project->slug)
            ->assertOk()
            ->assertSee('Detail Project Uji')
            ->assertSee('https://example.com/demo')
            ->assertSee('https://example.com/repo');
    }

    public function test_unknown_project_slug_returns_404(): void
    {
        $this->get('/projects/slug-yang-tidak-ada')->assertNotFound();
    }

    public function test_draft_project_detail_returns_404(): void
    {
        $draft = Project::factory()->draft()->create();

        $this->get('/projects/' . $draft->slug)->assertNotFound();
    }
}
