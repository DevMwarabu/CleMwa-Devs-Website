<?php

namespace Tests\Feature\Personal;

use App\Models\PersonalDocument;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PersonalDocumentTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    private User $other;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->owner = User::factory()->create()->assignRole('admin');
        $this->other = User::factory()->create()->assignRole('Super Admin');
        PersonalDocument::create(['user_id' => $this->owner->id, 'slug' => 'one', 'content' => ['kind' => 'note', 'text' => 'secret words']]);
    }

    private function save(User $user, array $content, int $version = 1)
    {
        return $this->actingAs($user)->putJson('/api/my-documents/one', ['version' => $version, 'content' => json_encode($content)]);
    }

    public function test_only_the_owner_sees_a_document(): void
    {
        $this->getJson('/api/my-documents')->assertUnauthorized();
        $this->putJson('/api/my-documents/one', [])->assertUnauthorized();
        $this->actingAs($this->owner)->getJson('/api/my-documents')->assertOk()->assertJsonCount(1)->assertJsonPath('0.content.text', 'secret words');
        $this->actingAs($this->other)->getJson('/api/my-documents')->assertOk()->assertJsonCount(0);
        $this->save($this->other, ['kind' => 'note'])->assertNotFound();
    }

    public function test_the_menu_entry_is_for_the_owner_only(): void
    {
        $this->actingAs($this->owner)->getJson('/api/user')->assertJsonPath('has_documents', true);
        $this->actingAs($this->other)->getJson('/api/user')->assertJsonPath('has_documents', false);
    }

    public function test_it_is_stored_encrypted(): void
    {
        $this->assertStringNotContainsString('secret', DB::table('personal_documents')->value('content'));
    }

    public function test_changes_are_saved_as_written(): void
    {
        $this->save($this->owner, ['kind' => 'note', 'text' => ' spaces ', 'empty' => ''])->assertOk()->assertJsonPath('version', 2);
        $this->assertSame(['kind' => 'note', 'text' => ' spaces ', 'empty' => ''], PersonalDocument::first()->content);
    }

    public function test_an_older_window_does_not_overwrite_newer_changes(): void
    {
        $this->save($this->owner, ['kind' => 'note', 'text' => 'new'])->assertOk();
        $this->save($this->owner, ['kind' => 'note', 'text' => 'old'])->assertConflict()->assertJsonPath('content.text', 'new')->assertJsonPath('version', 2);
        $this->assertSame('new', PersonalDocument::first()->content['text']);
    }

    public function test_something_that_is_not_the_document_is_refused(): void
    {
        $this->save($this->owner, ['kind' => 'other'])->assertUnprocessable();
        $this->actingAs($this->owner)->putJson('/api/my-documents/one', ['version' => 1, 'content' => 'not json'])->assertUnprocessable();
    }
}
