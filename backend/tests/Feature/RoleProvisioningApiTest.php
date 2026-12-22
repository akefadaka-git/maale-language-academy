<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;
use Tests\TestCase;

class RoleProvisioningApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_provisioning_requires_authentication_and_assignment_permission(): void
    {
        $target = $this->user('Target');
        $this->postJson("/api/v1/admin/users/{$target->id}/roles", [
            'role' => 'learner', 'reason' => 'Approved learner account creation',
        ])->assertUnauthorized();

        $actor = $this->user('Unprivileged');
        $this->actingAs($actor, 'sanctum')
            ->postJson("/api/v1/admin/users/{$target->id}/roles", [
                'role' => 'learner', 'reason' => 'Approved learner account creation',
            ])
            ->assertForbidden()
            ->assertJsonPath('error', 'AUTH_PERMISSION_DENIED');

        $this->assertDatabaseCount('user_roles', 0);
        $this->assertDatabaseCount('audit_events', 0);
    }

    public function test_grant_and_revoke_are_atomic_and_audited(): void
    {
        $actor = $this->authorizedActor();
        $target = $this->user('Target');
        $this->roleWithPermission('learner', 'learner.sync');

        $this->actingAs($actor, 'sanctum')
            ->withHeaders(['X-Request-Id' => 'rbac-test-request'])
            ->postJson("/api/v1/admin/users/{$target->id}/roles", [
                'role' => 'learner',
                'reason' => 'Approved onboarding for a new learner',
            ])
            ->assertCreated()
            ->assertJsonPath('status', 'assigned');

        $this->assertDatabaseHas('user_roles', [
            'user_id' => $target->id,
            'revoked_at' => null,
        ]);
        $this->assertTrue($target->fresh()->hasPermission('learner.sync'));
        $this->assertDatabaseHas('audit_events', [
            'actor_user_id' => $actor->id,
            'event_type' => 'authorization.role.assigned',
            'subject_id' => $target->id,
        ]);
        $grantAudit = DB::table('audit_events')
            ->where('event_type', 'authorization.role.assigned')
            ->first();
        $grantMetadata = json_decode($grantAudit->metadata, true);
        $this->assertSame('learner', $grantMetadata['roleKey']);
        $this->assertSame('rbac-test-request', $grantMetadata['requestId']);
        $this->assertNotEmpty($grantAudit->ip_hash);

        $this->actingAs($actor, 'sanctum')
            ->deleteJson("/api/v1/admin/users/{$target->id}/roles/learner", [
                'reason' => 'Learner account access is no longer required',
            ])
            ->assertOk()
            ->assertJsonPath('status', 'revoked');

        $this->assertFalse($target->fresh()->hasPermission('learner.sync'));
        $this->assertDatabaseHas('user_roles', [
            'user_id' => $target->id,
        ]);
        $this->assertSame(2, DB::table('audit_events')->count());
        $this->assertDatabaseHas('audit_events', [
            'actor_user_id' => $actor->id,
            'event_type' => 'authorization.role.revoked',
            'subject_id' => $target->id,
        ]);
    }

    public function test_duplicate_grant_returns_conflict_without_duplicate_audit(): void
    {
        $actor = $this->authorizedActor();
        $target = $this->user('Target');
        $this->roleWithPermission('learner');

        $payload = ['role' => 'learner', 'reason' => 'Approved learner role assignment'];
        $this->actingAs($actor, 'sanctum')
            ->postJson("/api/v1/admin/users/{$target->id}/roles", $payload)
            ->assertCreated();

        $this->actingAs($actor, 'sanctum')
            ->postJson("/api/v1/admin/users/{$target->id}/roles", $payload)
            ->assertStatus(409);

        $this->assertSame(1, DB::table('user_roles')->where('user_id', $target->id)->count());
        $this->assertSame(1, DB::table('audit_events')->count());
    }

    public function test_administrator_cannot_grant_or_revoke_own_role(): void
    {
        $actor = $this->authorizedActor();
        $this->roleWithPermission('learner');

        $this->actingAs($actor, 'sanctum')
            ->postJson("/api/v1/admin/users/{$actor->id}/roles", [
                'role' => 'learner', 'reason' => 'Self-assignment is not permitted',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('audit_events', 0);
    }

    public function test_academy_admin_role_is_reserved_for_one_time_console_bootstrap(): void
    {
        $actor = $this->authorizedActor();
        $target = $this->user('Target');
        $this->roleWithPermission('academy_admin');

        $this->actingAs($actor, 'sanctum')
            ->postJson("/api/v1/admin/users/{$target->id}/roles", [
                'role' => 'academy_admin', 'reason' => 'Attempted privilege elevation',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('user_roles', 1); // The actor's pre-existing provisioning role remains unchanged.
        $this->assertDatabaseCount('audit_events', 0);
    }

    public function test_missing_reason_is_rejected_before_any_write(): void
    {
        $actor = $this->authorizedActor();
        $target = $this->user('Target');
        $this->roleWithPermission('learner');

        $this->actingAs($actor, 'sanctum')
            ->postJson("/api/v1/admin/users/{$target->id}/roles", ['role' => 'learner'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('reason');

        $this->assertDatabaseCount('user_roles', 1); // Only the actor's pre-existing provisioning role exists.
        $this->assertDatabaseCount('audit_events', 0);
    }

    public function test_console_bootstrap_is_one_time_and_audited(): void
    {
        $target = $this->user('Initial administrator');
        $this->roleWithPermission('academy_admin', 'authorization.roles.assign');

        $this->assertSame(0, Artisan::call('academy:authorization:bootstrap-admin', [
            'userId' => $target->id, '--confirm' => true,
        ]));
        $this->assertDatabaseHas('user_roles', [
            'user_id' => $target->id,
            'revoked_at' => null,
        ]);
        $this->assertDatabaseHas('audit_events', [
            'event_type' => 'authorization.role.bootstrap_admin',
            'subject_id' => $target->id,
        ]);

        $second = $this->user('Second administrator');
        $this->assertSame(1, Artisan::call('academy:authorization:bootstrap-admin', [
            'userId' => $second->id, '--confirm' => true,
        ]));
        $this->assertDatabaseCount('user_roles', 1);
        $this->assertDatabaseCount('audit_events', 1);
    }

    private function authorizedActor(): User
    {
        $actor = $this->user('Authorized administrator');
        $this->roleWithPermission('provisioner_test', 'authorization.roles.assign');
        $actor->assignRole('provisioner_test');
        return $actor;
    }

    private function user(string $name): User
    {
        return User::query()->create([
            'id' => (string) Str::uuid(),
            'name' => $name,
        ]);
    }

    private function roleWithPermission(string $roleKey, ?string $permissionKey = null): void
    {
        $roleId = (string) Str::uuid();
        DB::table('roles')->insert([
            'id' => $roleId, 'key' => $roleKey, 'name' => $roleKey,
            'is_system' => in_array($roleKey, ['learner', 'academy_admin'], true),
            'created_at' => now(), 'updated_at' => now(),
        ]);

        if ($permissionKey) {
            $permissionId = (string) Str::uuid();
            DB::table('permissions')->insert([
                'id' => $permissionId, 'key' => $permissionKey, 'name' => $permissionKey,
                'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('role_permission')->insert([
                'role_id' => $roleId, 'permission_id' => $permissionId,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }
}
