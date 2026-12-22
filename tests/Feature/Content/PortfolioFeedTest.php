<?php

namespace Tests\Feature\Content;

use App\Models\Project;
use App\Models\User;
use Database\Seeders\MwarabuPortfolioSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioFeedTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_feed_lists_only_portfolio_projects_in_order(): void
    {
        Project::create(['title' => 'Second', 'slug' => 'second', 'show_on_portfolio' => true, 'portfolio_order' => 2, 'description' => '<p>Two</p>']);
        Project::create(['title' => 'First', 'slug' => 'first', 'show_on_portfolio' => true, 'portfolio_order' => 1, 'portfolio_featured' => true, 'gallery' => ['/images/projects/first/01.webp']]);
        Project::create(['title' => 'Studio only', 'slug' => 'studio-only']);

        $response = $this->getJson('/api/portfolio/projects')->assertOk();

        $this->assertSame(['first', 'second'], array_column($response->json('data'), 'slug'));
        $this->assertTrue($response->json('data.0.featured'));
        $this->assertStringStartsWith('http', $response->json('data.0.shots.0'));
    }

    public function test_projects_hidden_from_the_site_stay_off_its_pages(): void
    {
        Project::create(['title' => 'University site', 'slug' => 'uni', 'show_on_site' => false, 'show_on_portfolio' => true]);

        $this->get('/projects/uni')->assertNotFound();
        $this->getJson('/api/portfolio/projects')->assertJsonPath('data.0.slug', 'uni');
    }

    public function test_admin_can_toggle_where_a_project_shows(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $project = Project::create(['title' => 'Toggle', 'slug' => 'toggle']);

        $this->actingAs($admin)->putJson("/api/projects/{$project->id}", [
            'title' => 'Toggle',
            'show_on_site' => false,
            'show_on_portfolio' => true,
            'portfolio_featured' => true,
            'portfolio_order' => 3,
        ])->assertOk();

        $project->refresh();
        $this->assertFalse($project->show_on_site);
        $this->assertTrue($project->show_on_portfolio);
        $this->assertSame(3, $project->portfolio_order);
    }

    public function test_seeder_keeps_university_work_off_the_site(): void
    {
        $this->seed(MwarabuPortfolioSeeder::class);

        $this->assertFalse(Project::where('slug', 'ouk-website')->value('show_on_site'));
        $this->assertTrue(Project::where('slug', 'magdala')->value('show_on_site'));
        $this->assertSame(4, Project::onPortfolio()->count());
        $this->assertSame(['ouk-website', 'clemwa-developers'], Project::onPortfolio()->where('portfolio_featured', true)->pluck('slug')->all());
    }
}
