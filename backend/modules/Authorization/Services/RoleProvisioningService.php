<?php

namespace Modules\Authorization\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Authorization\Models\Role;

final class RoleProvisioningService
{
    public function assign(string $actorId, string $targetId, string $roleKey, string $reason, Request $request): array
    {
        return DB::transaction(function () use ($actorId, $targetId, $roleKey, $reason, $request): array {
            if ($actorId === $targetId) {
                return ['status' => 'denied', 'code' => 403, 'message' => 'Administrators cannot change their own role assignments.'];
            }

            $target = DB::table('users')->where('id', $targetId)->lockForUpdate()->first();
            if (!$target) {
                return ['status' => 'not_found', 'code' => 404, 'message' => 'Target account not found.'];
            }

            $role = Role::query()->where('key', $roleKey)->lockForUpdate()->first();
            if (!$role) {
                return ['status' => 'not_found', 'code' => 404, 'message' => 'Role not found.'];
            }

            // Academy administrator elevation is reserved for the audited console bootstrap path.
            if ($roleKey === 'academy_admin') {
                return ['status' => 'denied', 'code' => 403, 'message' => 'Academy administrator elevation requires the controlled console bootstrap process.'];
            }

            $assignment = DB::table('user_roles')
                ->where('user_id', $targetId)
                ->where('role_id', $role->id)
                ->lockForUpdate()
                ->first();

            if ($assignment && $assignment->revoked_at === null) {
                return ['status' => 'conflict', 'code' => 409, 'message' => 'The target already has this role.'];
            }

            $now = now();
            if ($assignment) {
                DB::table('user_roles')->where('id', $assignment->id)->update([
                    'assigned_by' => $actorId,
                    'assigned_at' => $now,
                    'revoked_at' => null,
                    'updated_at' => $now,
                ]);
                $assignmentId = $assignment->id;
            } else {
                $assignmentId = (string) Str::uuid();
                DB::table('user_roles')->insert([
                    'id' => $assignmentId,
                    'user_id' => $targetId,
                    'role_id' => $role->id,
                    'assigned_by' => $actorId,
                    'assigned_at' => $now,
                    'revoked_at' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $this->audit($actorId, 'authorization.role.assigned', $targetId, [
                'roleKey' => $roleKey,
                'assignmentId' => $assignmentId,
                'reason' => $reason,
                'reinstated' => (bool) $assignment,
            ], $request);

            return ['status' => 'assigned', 'code' => 201, 'assignmentId' => $assignmentId];
        }, 3);
    }

    public function revoke(string $actorId, string $targetId, string $roleKey, string $reason, Request $request): array
    {
        return DB::transaction(function () use ($actorId, $targetId, $roleKey, $reason, $request): array {
            if ($actorId === $targetId) {
                return ['status' => 'denied', 'code' => 403, 'message' => 'Administrators cannot change their own role assignments.'];
            }

            $target = DB::table('users')->where('id', $targetId)->lockForUpdate()->first();
            if (!$target) {
                return ['status' => 'not_found', 'code' => 404, 'message' => 'Target account not found.'];
            }

            if ($roleKey === 'academy_admin') {
                return ['status' => 'denied', 'code' => 403, 'message' => 'Academy administrator removal requires the controlled console process.'];
            }

            $role = Role::query()->where('key', $roleKey)->lockForUpdate()->first();
            if (!$role) {
                return ['status' => 'not_found', 'code' => 404, 'message' => 'Role not found.'];
            }

            $assignment = DB::table('user_roles')
                ->where('user_id', $targetId)
                ->where('role_id', $role->id)
                ->whereNull('revoked_at')
                ->lockForUpdate()
                ->first();

            if (!$assignment) {
                return ['status' => 'conflict', 'code' => 409, 'message' => 'No active assignment exists for this role.'];
            }

            $now = now();
            DB::table('user_roles')->where('id', $assignment->id)->update([
                'revoked_at' => $now,
                'updated_at' => $now,
            ]);

            $this->audit($actorId, 'authorization.role.revoked', $targetId, [
                'roleKey' => $roleKey,
                'assignmentId' => $assignment->id,
                'reason' => $reason,
            ], $request);

            return ['status' => 'revoked', 'code' => 200, 'assignmentId' => $assignment->id];
        }, 3);
    }

    private function audit(string $actorId, string $eventType, string $targetId, array $metadata, Request $request): void
    {
        $key = (string) config('app.key');
        $ipHash = $request->ip() ? hash_hmac('sha256', $request->ip(), $key) : null;
        $metadata['userAgentSha256'] = $request->userAgent()
            ? hash('sha256', $request->userAgent())
            : null;
        $metadata['requestId'] = $request->headers->get('X-Request-Id');

        DB::table('audit_events')->insert([
            'id' => (string) Str::uuid(),
            'actor_user_id' => $actorId,
            'event_type' => $eventType,
            'subject_type' => 'user',
            'subject_id' => $targetId,
            'metadata' => json_encode($metadata, JSON_THROW_ON_ERROR),
            'ip_hash' => $ipHash,
            'occurred_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
