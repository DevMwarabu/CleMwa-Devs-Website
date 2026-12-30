<?php

namespace Tests\Feature\Hardening;

use App\Models\AuditLog;
use App\Models\Lead;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AttackSurfaceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        $this->seed(RolePermissionSeeder::class);
    }

    private function user(?string $role): User
    {
        $user = User::factory()->create();

        return $role ? $user->assignRole($role) : $user;
    }

    public function test_only_admins_manage_users(): void
    {
        foreach (['Viewer', 'editor', 'Operator', 'Monitoring Engineer', null] as $role) {
            $user = $this->user($role);
            $this->actingAs($user)->getJson('/api/users')->assertForbidden();
            $this->actingAs($user)->putJson("/api/users/{$user->id}", ['role' => 'Super Admin'])->assertForbidden();
            $this->actingAs($user)->postJson('/api/users', ['name' => 'X', 'email' => 'x@example.com', 'role' => 'admin'])->assertForbidden();
            $this->assertFalse($user->fresh()->hasRole('Super Admin'));
        }
        $this->actingAs($this->user('admin'))->getJson('/api/users')->assertOk();
    }

    public function test_viewers_read_content_but_cannot_change_it(): void
    {
        $lead = Lead::create(['name' => 'A', 'email' => 'a@example.com', 'message' => 'Hi', 'type' => 'inquiry', 'source' => 'Contact Page', 'status' => 'new']);
        $viewer = $this->user('Viewer');
        $this->actingAs($viewer)->getJson('/api/leads')->assertOk();
        $this->actingAs($viewer)->deleteJson("/api/leads/{$lead->id}")->assertForbidden();
        $this->actingAs($viewer)->postJson('/api/upload/image')->assertForbidden();
        $this->actingAs($viewer)->postJson('/api/presence/heartbeat', ['path' => '/dashboard'])->assertSuccessful();
        $this->actingAs($this->user('editor'))->deleteJson("/api/leads/{$lead->id}")->assertSuccessful();
    }

    public function test_an_upload_is_named_by_what_it_is(): void
    {
        Storage::fake('public');
        $gif = "GIF89a\x01\x00\x01\x00\x80\x00\x00\xff\xff\xff\x00\x00\x00!\xf9\x04\x01\x00\x00\x00\x00,\x00\x00\x00\x00\x01\x00\x01\x00\x00\x02\x02D\x01\x00;<script>alert(1)</script>";
        $sent = function (string $name, string $content): UploadedFile {
            file_put_contents($file = tempnam(sys_get_temp_dir(), 'up'), $content);

            return new UploadedFile($file, $name, null, null, true);
        };
        $path = $this->actingAs($this->user('admin'))->post('/api/upload/image', ['image' => $sent('page.html', $gif)], ['Accept' => 'application/json'])
            ->assertOk()->json('path');
        $this->assertStringEndsWith('.gif', $path);
        $this->post('/api/upload/image', ['image' => $sent('shell.php', '<?php echo 1;')], ['Accept' => 'application/json'])->assertStatus(422);
    }

    public function test_guessing_one_account_from_many_addresses_is_stopped_but_its_owner_still_gets_in(): void
    {
        $user = $this->user('admin');
        AuditLog::create(['action' => 'auth.login', 'resource' => 'User', 'resource_id' => $user->id, 'ip_address' => '10.9.9.9', 'result' => 'success']);

        for ($i = 1; $i <= 20; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => "10.0.0.{$i}"])->postJson('/api/login', ['email' => $user->email, 'password' => 'nope'])->assertStatus(422);
        }
        $this->withServerVariables(['REMOTE_ADDR' => '10.0.1.1'])->postJson('/api/login', ['email' => strtoupper($user->email), 'password' => 'password'])->assertStatus(429);
        $this->withServerVariables(['REMOTE_ADDR' => '10.9.9.9'])->postJson('/api/login', ['email' => $user->email, 'password' => 'password'])->assertOk();

        $this->assertNotNull($user->tokens()->first()->expires_at);
    }

    public function test_a_new_password_signs_other_devices_out(): void
    {
        $user = $this->user('editor');
        $user->createToken('old');
        $this->actingAs($this->user('admin'))->putJson("/api/users/{$user->id}", ['password' => 'A-new-Passw0rd-9'])->assertOk();
        $this->assertSame(0, $user->tokens()->count());
    }

    public function test_public_forms_are_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/newsletter/subscribe', ['email' => "a{$i}@example.com"])->assertOk();
        }
        $this->postJson('/contact', ['type' => 'inquiry', 'name' => 'A', 'email' => 'a@example.com', 'message' => 'Hi'])->assertStatus(429);
        Cache::flush();
        $this->postJson('/contact', ['type' => 'inquiry', 'name' => 'A', 'email' => 'a@example.com', 'message' => str_repeat('x', 5001)])->assertInvalid('message');
    }

    public function test_forgot_password_does_not_tell_which_emails_exist(): void
    {
        $this->post('/forgot-password', ['email' => 'nobody@example.com'])->assertSessionHasNoErrors()->assertSessionHas('status');
    }
}
