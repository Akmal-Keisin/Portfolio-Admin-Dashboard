<?php

namespace Tests\Feature\Admin\Project;

use App\Models\Admin;
use App\Models\Project;
use App\Models\TechStack;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase;

    protected Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->admin = Admin::create([
            'name' => 'Admin User',
            'username' => 'admin',
            'password' => bcrypt('password'),
        ]);
    }

    public function test_admin_can_view_projects_index()
    {
        $this->actingAs($this->admin, 'admin')
            ->get(route('project.index'))
            ->assertStatus(200);
    }

    public function test_admin_can_view_create_project_page()
    {
        $this->actingAs($this->admin, 'admin')
            ->get(route('project.create'))
            ->assertStatus(200);
    }

    public function test_replacement_removes_the_previous_thumbnail_after_save(): void
    {
        $disk = Storage::fake('public');
        $previous = 'projects/old.jpg';
        $disk->put($previous, 'original thumbnail');
        $project = Project::factory()->create(['thumbnail' => $previous]);
        $this->actingAs($this->admin, 'admin')->post(route('project.update', $project), [
            'title' => $project->title,
            'description' => $project->description,
            'status' => 'completed',
            'featured' => true,
            'thumbnail' => UploadedFile::fake()->image('replacement.jpg'),
        ])->assertRedirect(route('project.index'));

        $disk->assertExists($project->fresh()->thumbnail);
        $disk->assertMissing($previous);
    }

    public function test_failed_thumbnail_replacement_preserves_the_previous_file(): void
    {
        $disk = Storage::fake('public');
        $previous = 'projects/old.jpg';
        $disk->put($previous, 'original thumbnail');
        $project = Project::factory()->create(['thumbnail' => $previous]);
        Project::updating(fn () => throw new \RuntimeException('Forced update failure'));

        $this->actingAs($this->admin, 'admin')->post(route('project.update', $project), [
            'title' => $project->title,
            'description' => $project->description,
            'status' => 'completed',
            'featured' => true,
            'thumbnail' => UploadedFile::fake()->image('replacement.jpg'),
        ])->assertServerError();

        $this->assertSame($previous, $project->fresh()->thumbnail);
        $this->assertSame([$previous], $disk->allFiles('projects'));
    }

    /*
    public function test_admin_can_store_project()
    {
        Storage::fake('public');
        $techStack = TechStack::factory()->create();

        $data = [
            'title' => 'Test Project',
            'description' => 'Test Description',
            'excerpt' => 'Test Excerpt',
            'status' => 'completed',
            'featured' => true,
            'thumbnail' => UploadedFile::fake()->create('thumbnail.jpg', 100),
            'tech_stacks' => [$techStack->id],
        ];

        $response = $this->actingAs($this->admin, 'admin')
            ->post(route('project.store'), $data);

        $response->assertRedirect(route('project.index'));

        $this->assertDatabaseHas('projects', [
            'title' => 'Test Project',
            'status' => 'completed',
            'featured' => 1,
        ]);

        $project = Project::first();
        $this->assertCount(1, $project->techStacks);
        $this->assertNotNull($project->thumbnail);
        Storage::disk('public')->assertExists($project->thumbnail);
    }

    public function test_admin_can_update_project()
    {
        Storage::fake('public');
        $project = Project::create([
            'title' => 'Old Title',
            'slug' => 'old-title',
            'description' => 'Old Description',
            'status' => 'ongoing',
            'featured' => false,
        ]);

        $data = [
            'title' => 'New Title',
            'description' => 'New Description',
            'status' => 'completed',
            'featured' => true,
        ];

        $response = $this->actingAs($this->admin, 'admin')
            ->post(route('project.update', $project), $data);

        $response->assertRedirect(route('project.index'));

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'title' => 'New Title',
            'status' => 'completed',
            'featured' => 1,
        ]);
    }

    public function test_admin_can_delete_project()
    {
        $project = Project::create([
            'title' => 'To Delete',
            'slug' => 'to-delete',
            'description' => 'Description',
            'status' => 'ongoing',
            'featured' => false,
        ]);

        $response = $this->actingAs($this->admin, 'admin')
            ->delete(route('project.destroy', $project));

        $response->assertRedirect(route('project.index'));
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    }
    */

    public function test_content_search_filters_projects_and_preserves_query_when_paginating(): void
    {
        Project::factory()->create(['title' => 'Payroll']);
        foreach (range(1, 11) as $number) {
            Project::factory()->create(['title' => "Reporting tool {$number}"]);
        }

        $this->actingAs($this->admin, 'admin')
            ->get(route('project.index', ['q' => 'report']))
            ->assertInertia(fn (Assert $page) => $page
                ->where('projects.meta.total', 11)
                ->has('projects.data', 10)
                ->where('projects.links.next', fn ($url) => str_contains($url, 'q=report'))
            );
    }
}
