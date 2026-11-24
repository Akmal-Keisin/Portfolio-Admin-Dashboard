<?php

namespace Tests\Feature\Api;

use App\Models\Admin;
use App\Models\Article;
use App\Models\Category;
use App\Models\Project;
use App\Models\TechStack;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArchiveTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_controls_public_article_visibility(): void
    {
        $admin = Admin::create(['name' => 'Editor', 'username' => 'editor', 'password' => 'secret']);
        $category = Category::create(['name' => 'Backend', 'slug' => 'backend', 'description' => 'Engineering']);
        $payload = [
            'category' => $category->id,
            'title' => 'Working with queues',
            'content' => Article::factory()->raw()['content'],
        ];
        $this->actingAs($admin, 'admin')->post(route('article.store'), $payload)->assertRedirect(route('article.index'));
        $article = Article::firstOrFail();
        $url = '/api/articles/'.$article->slug;
        $this->getJson($url)->assertNotFound();
        $this->getJson('/api/articles')->assertJsonCount(0, 'data');

        $this->put(route('article.update', $article), $payload + ['status' => 'published'])->assertRedirect(route('article.index'));
        $publishedAt = $article->refresh()->published_at;
        $this->assertNotNull($publishedAt);
        $this->getJson($url)->assertOk()->assertJsonPath('id', $article->id);
        Article::factory()->count(16)->sequence(fn ($sequence) => ['title' => 'Other article '.$sequence->index])->create(['author_id' => $admin->id, 'category_id' => $category->id]);
        $this->getJson('/api/articles?q=queues&category=Backend&include_filters=1')
            ->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.id', $article->id)->assertJsonPath('filters.0', 'Backend');

        $this->travel(1)->hour();
        $this->put(route('article.update', $article), $payload)->assertRedirect();
        $this->assertTrue($article->refresh()->published_at->equalTo($publishedAt));
        $this->put(route('article.update', $article), $payload + ['status' => 'archived'])->assertRedirect();
        $this->getJson($url)->assertNotFound();
        $this->getJson('/api/articles?q=queues')->assertJsonCount(0, 'data');
    }

    public function test_project_filters_and_featured_order_apply_before_pagination(): void
    {
        $stack = TechStack::factory()->create(['name' => 'Laravel']);
        $featured = Project::factory()->create(['status' => 'completed', 'featured' => true, 'title' => 'Payroll']);
        $featured->techStacks()->attach($stack);
        Project::factory()->count(16)->create(['status' => 'completed', 'featured' => false]);

        $this->getJson('/api/projects?sort=featured')->assertJsonPath('data.0.id', $featured->id);
        $this->getJson('/api/projects?q=PAY&stack=Laravel&include_filters=1')
            ->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.id', $featured->id)->assertJsonPath('filters.0', 'Laravel');
        $this->getJson('/api/projects?q=Payroll&stack=Go')->assertJsonPath('meta.total', 0);
    }
}
