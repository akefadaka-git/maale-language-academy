<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class BackendApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_endpoint_returns_versioned_api_identity(): void
    {
        $this->getJson('/api/v1/health')->assertOk()->assertExactJson(['status' => 'ok', 'apiVersion' => 'v1']);
    }

    public function test_manifest_never_exposes_draft_or_approved_content(): void
    {
        $now = now();
        foreach ([['draft-package', 'draft'], ['approved-package', 'approved'], ['published-package', 'published']] as [$key, $status]) {
            DB::table('curriculum_packages')->insert([
                'id' => (string) Str::uuid(),
                'package_key' => $key,
                'version' => '1.0',
                'status' => $status,
                'language_metadata' => '[]',
                'content_sha256' => $status === 'published' ? str_repeat('a', 64) : null,
                'published_at' => $status === 'published' ? $now : null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $this->getJson('/api/v1/curriculum/manifest')
            ->assertOk()
            ->assertJsonCount(1, 'packages')
            ->assertJsonPath('packages.0.packageId', 'published-package');
    }

    public function test_sync_requires_authenticated_account(): void
    {
        $this->postJson('/api/v1/sync/operations', [])->assertUnauthorized();
    }

    public function test_account_cannot_sync_from_another_accounts_device(): void
    {
        $owner = User::query()->create(['id' => (string) Str::uuid(), 'name' => 'Owner']);
        $other = User::query()->create(['id' => (string) Str::uuid(), 'name' => 'Other']);
        $device = (string) Str::uuid();
        $this->grantLearnerSync($owner);
        DB::table('learner_devices')->insert([
            'id' => $device, 'user_id' => $other->id, 'platform' => 'android',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->actingAs($owner, 'sanctum')
            ->postJson('/api/v1/sync/operations', [
                'deviceId' => $device,
                'operations' => [[
                    'operationId' => (string) Str::uuid(), 'entityType' => 'progress',
                    'entityId' => 'lesson-1', 'operationType' => 'update',
                    'baseRevision' => 1, 'payload' => ['completionPercent' => 25],
                    'occurredAt' => now()->toISOString(),
                ]],
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('deviceId');
    }

    private function grantLearnerSync(User $user): void
    {
        $roleId = (string) Str::uuid();
        $permissionId = (string) Str::uuid();
        DB::table('roles')->insert([
            'id' => $roleId, 'key' => 'learner', 'name' => 'Learner',
            'is_system' => true, 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('permissions')->insert([
            'id' => $permissionId, 'key' => 'learner.sync', 'name' => 'Synchronize learner data',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('role_permission')->insert([
            'role_id' => $roleId, 'permission_id' => $permissionId,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $user->assignRole('learner');
    }

    public function test_unknown_certificate_identifier_is_not_found(): void
    {
        $this->getJson('/api/v1/certificates/01234567890123456789')->assertNotFound();
    }
}
