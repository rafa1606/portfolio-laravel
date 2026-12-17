<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_projects_endpoint_returns_json_list(): void
    {
        Project::factory()->count(2)->create();

        $this->getJson('/api/projects')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonStructure(['data' => ['*' => ['title', 'slug', 'summary', 'category', 'technologies']]]);
    }

    public function test_projects_endpoint_hides_draft_projects(): void
    {
        $terbit = Project::factory()->create();
        Project::factory()->draft()->create();

        $this->getJson('/api/projects')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', $terbit->slug);
    }

    public function test_project_detail_endpoint_finds_by_slug(): void
    {
        $project = Project::factory()->create();

        $this->getJson('/api/projects/' . $project->slug)
            ->assertOk()
            ->assertJsonPath('data.slug', $project->slug)
            ->assertJsonPath('data.title', $project->name);
    }

    public function test_draft_project_detail_endpoint_returns_404(): void
    {
        $draft = Project::factory()->draft()->create();

        $this->getJson('/api/projects/' . $draft->slug)->assertNotFound();
    }

    public function test_categories_endpoint_returns_json_with_project_count(): void
    {
        $category = Category::factory()->create();
        Project::factory()->count(2)->for($category)->create();

        $this->getJson('/api/categories')
            ->assertOk()
            ->assertJsonStructure(['data' => ['*' => ['id', 'name', 'slug', 'projects_count']]])
            ->assertJsonPath('data.0.projects_count', 2);
    }

    public function test_api_returns_429_after_60_requests_in_a_minute(): void
    {
        for ($i = 0; $i < 60; $i++) {
            $this->getJson('/api/categories')->assertOk();
        }

        $this->getJson('/api/categories')->assertStatus(429);
    }
}
