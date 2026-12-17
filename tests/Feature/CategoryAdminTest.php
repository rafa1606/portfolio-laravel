<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_category_with_slug(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/categories', ['name' => 'Data Science'])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', ['name' => 'Data Science', 'slug' => 'data-science']);
    }

    public function test_duplicate_category_name_is_rejected(): void
    {
        Category::factory()->create(['name' => 'Web Uji', 'slug' => 'web-uji']);

        $this->actingAs($this->admin())
            ->post('/admin/categories', ['name' => 'Web Uji'])
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('categories', 1);
    }

    public function test_renaming_a_category_refreshes_the_cached_dropdown(): void
    {
        $category = Category::factory()->create(['name' => 'Nama Lama', 'slug' => 'nama-lama']);

        // request pertama mengisi cache 'portfolio.categories'
        $this->get('/projects')->assertSee('Nama Lama');

        $this->actingAs($this->admin())
            ->put('/admin/categories/' . $category->id, ['name' => 'Nama Baru'])
            ->assertRedirect(route('admin.categories.index'));

        $this->get('/projects')
            ->assertSee('Nama Baru')
            ->assertDontSee('Nama Lama');
    }

    public function test_renaming_a_category_refreshes_featured_projects_on_home(): void
    {
        $category = Category::factory()->create(['name' => 'Kategori Lama', 'slug' => 'kategori-lama']);
        Project::factory()->for($category)->featured()->create();

        // request pertama mengisi cache 'portfolio.featured'
        $this->get('/')->assertSee('Kategori Lama');

        $this->actingAs($this->admin())
            ->put('/admin/categories/' . $category->id, ['name' => 'Kategori Baru']);

        $this->get('/')
            ->assertSee('Kategori Baru')
            ->assertDontSee('Kategori Lama');
    }

    public function test_category_that_is_still_used_cannot_be_deleted(): void
    {
        $category = Category::factory()->create();
        Project::factory()->for($category)->create();

        $this->actingAs($this->admin())
            ->delete('/admin/categories/' . $category->id)
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_empty_category_can_be_deleted(): void
    {
        $category = Category::factory()->create();

        $this->actingAs($this->admin())
            ->delete('/admin/categories/' . $category->id)
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }
}
