<?php

namespace Tests\Feature\Content;

use App\Models\User;
use App\Models\VisitorNote;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisitorNoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_visitor_note_waits_for_approval(): void
    {
        $day = now()->toDateString();
        $this->postJson('/api/portfolio/notes', ['day' => $day, 'text' => 'Great work!', 'color' => 'mint'])
            ->assertStatus(202);

        $this->assertDatabaseCount('visitor_notes', 1);
        $this->getJson('/api/portfolio/notes')->assertJsonPath('data', []);

        VisitorNote::first()->update(['approved_at' => now()]);
        $this->getJson('/api/portfolio/notes')->assertJsonPath("data.$day.text", 'Great work!');
    }

    public function test_links_and_bots_are_turned_away(): void
    {
        $day = now()->toDateString();
        $this->postJson('/api/portfolio/notes', ['day' => $day, 'text' => 'visit https://spam.example'])
            ->assertUnprocessable();
        $this->postJson('/api/portfolio/notes', ['day' => $day, 'text' => 'hello', 'website' => 'x'])
            ->assertStatus(202);
        $this->assertDatabaseCount('visitor_notes', 0);
    }

    public function test_posting_is_rate_limited(): void
    {
        $day = now()->toDateString();
        $this->postJson('/api/portfolio/notes', ['day' => $day, 'text' => 'one'])->assertStatus(202);
        $this->postJson('/api/portfolio/notes', ['day' => $day, 'text' => 'two'])->assertStatus(202);
        $this->postJson('/api/portfolio/notes', ['day' => $day, 'text' => 'three'])->assertStatus(429);
    }

    public function test_admin_approves_and_deletes(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $note = VisitorNote::create(['day' => now()->toDateString(), 'text' => 'Hi']);

        $this->getJson('/api/visitor-notes')->assertUnauthorized();
        $this->actingAs($admin)->getJson('/api/visitor-notes?status=pending')->assertJsonPath('data.0.id', $note->id);
        $this->actingAs($admin)->putJson("/api/visitor-notes/{$note->id}", ['approved' => true])->assertOk();
        $this->assertNotNull($note->fresh()->approved_at);
        $this->actingAs($admin)->deleteJson("/api/visitor-notes/{$note->id}")->assertOk();
        $this->assertDatabaseCount('visitor_notes', 0);
    }
}
