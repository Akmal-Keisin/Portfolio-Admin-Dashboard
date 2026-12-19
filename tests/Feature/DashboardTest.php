<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Article;
use App\Models\Category;
use App\Models\Message;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page()
    {
        $response = $this->get(route('dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_admins_can_visit_the_dashboard()
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'username' => 'admin',
            'password' => bcrypt('password'),
        ]);

        $this->actingAs($admin, 'admin');

        $response = $this->get(route('dashboard'));
        $response->assertOk();
    }

    public function test_overview_orders_edits_and_excludes_archived_messages(): void
    {
        $admin = Admin::create(['name' => 'Editor', 'username' => 'editor', 'password' => 'password']);
        $category = Category::create(['name' => 'Tools', 'slug' => 'tools', 'description' => 'Developer tools']);
        $article = Article::factory()->create([
            'author_id' => $admin->id,
            'category_id' => $category->id,
            'updated_at' => now()->subDay(),
        ]);
        $project = Project::factory()->create();
        Message::factory()->create(['status' => 'archived']);
        Message::factory()->create(['is_read' => true]);
        $unread = Message::factory()->create();

        $this->actingAs($admin, 'admin')->get(route('dashboard'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/dashboard/Index')
                ->where('counts.articles', 1)
                ->where('counts.projects', 1)
                ->where('counts.unread', 1)
                ->has('edits', 2)
                ->where('edits.0.slug', $project->slug)
                ->where('edits.0.kind', 'project')
                ->where('edits.1.slug', $article->slug)
                ->has('inbox', 2)
                ->where('inbox.0.id', $unread->id)
                ->missing('inbox.0.message')
                ->missing('inbox.0.email')
            );
    }
}
