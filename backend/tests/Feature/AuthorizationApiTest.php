<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class AuthorizationApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_catalog_requires_authentication_and_specific_permission(): void
    {
        $this->getJson('/api/v1/admin/authorization/roles')->assertUnauthorized();

        $user = $this->user();
        $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/admin/authorization/roles')
            ->assertForbidden()
            ->assertJsonPath('error', 'AUTH_PERMISSION_DENIED');

        $this->grant($user, 'academy_admin_test', 'authorization.roles.read');
        $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/admin/authorization/roles')
            ->assertOk()
            ->assertJsonStructure(['roles']);
    }

    public function test_content_reviewer_cannot_access_publisher_queue(): void
    {
        $reviewer = $this->user();
        $this->grant($reviewer, 'reviewer_test', 'content.review');

        $this->actingAs($reviewer, 'sanctum')
            ->getJson('/api/v1/admin/curriculum/review-queue')
            ->assertOk()
            ->assertJsonStructure(['packages']);

        $this->actingAs($reviewer, 'sanctum')
            ->getJson('/api/v1/admin/curriculum/publication-queue')
            ->assertForbidden()
            ->assertJsonPath('error', 'AUTH_PERMISSION_DENIED');
    }

    public function test_publisher_does_not_automatically_receive_review_permission(): void
    {
        $publisher = $this->user();
        $this->grant($publisher, 'publisher_test', 'content.publish');

        $this->actingAs($publisher, 'sanctum')
            ->getJson('/api/v1/admin/curriculum/publication-queue')
            ->assertOk();

        $this->actingAs($publisher, 'sanctum')
            ->getJson('/api/v1/admin/curriculum/review-queue')
            ->assertForbidden();
    }

    public function test_revoked_role_assignment_no_longer_authorizes_requests(): void
    {
        $admin = $this->user();
        $this->grant($admin, 'admin_test', 'authorization.roles.read');

        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/authorization/roles')
            ->assertOk();

        $admin->revokeRole('admin_test');

        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/authorization/roles')
            ->assertForbidden();
    }

    public function test_sync_requires_explicit_learner_sync_permission(): void
    {
        $user = $this->user();

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/sync/operations', [])
            ->assertForbidden()
            ->assertJsonPath('error', 'AUTH_PERMISSION_DENIED');
    }

    private function user(): User
    {
        return User::query()->create([
            'id' => (string) Str::uuid(),
            'name' => 'Authorization test user',
        ]);
    }

    private function grant(User $user, string $roleKey, string $permissionKey): void
    {
        $roleId = DB::table('roles')->where('key', $roleKey)->value('id');
        if (!$roleId) {
            $roleId = (string) Str::uuid();
            DB::table('roles')->insert([
                'id' => $roleId, 'key' => $roleKey, 'name' => $roleKey,
                'is_system' => false, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        $permissionId = DB::table('permissions')->where('key', $permissionKey)->value('id');
        if (!$permissionId) {
            $permissionId = (string) Str::uuid();
            DB::table('permissions')->insert([
                'id' => $permissionId, 'key' => $permissionKey, 'name' => $permissionKey,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        DB::table('role_permission')->insertOrIgnore([
            'role_id' => $roleId, 'permission_id' => $permissionId,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $user->assignRole($roleKey);
    }
}
