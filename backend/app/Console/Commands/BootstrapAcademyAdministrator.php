<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class BootstrapAcademyAdministrator extends Command
{
    protected $signature = 'academy:authorization:bootstrap-admin {userId : Existing Academy user UUID} {--confirm : Confirm this privileged one-time bootstrap}';
    protected $description = 'Grant the first Academy administrator role through a controlled, audited console operation.';

    public function handle(): int
    {
        if (!$this->option('confirm')) {
            $this->error('Refusing to bootstrap an administrator without --confirm.');
            return self::FAILURE;
        }

        $userId = (string) $this->argument('userId');
        return DB::transaction(function () use ($userId): int {
            $user = DB::table('users')->where('id', $userId)->lockForUpdate()->first();
            if (!$user) {
                $this->error('Target user does not exist.');
                return self::FAILURE;
            }

            $role = DB::table('roles')->where('key', 'academy_admin')->lockForUpdate()->first();
            if (!$role) {
                $this->error('Run the authorization catalog seeder before bootstrap.');
                return self::FAILURE;
            }

            $existingAdmin = DB::table('user_roles')
                ->where('role_id', $role->id)
                ->whereNull('revoked_at')
                ->exists();
            if ($existingAdmin) {
                $this->error('An active Academy administrator already exists; bootstrap is one-time only.');
                return self::FAILURE;
            }

            $now = now();
            $assignmentId = (string) Str::uuid();
            DB::table('user_roles')->insert([
                'id' => $assignmentId,
                'user_id' => $userId,
                'role_id' => $role->id,
                'assigned_by' => null,
                'assigned_at' => $now,
                'revoked_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('audit_events')->insert([
                'id' => (string) Str::uuid(),
                'actor_user_id' => null,
                'event_type' => 'authorization.role.bootstrap_admin',
                'subject_type' => 'user',
                'subject_id' => $userId,
                'metadata' => json_encode([
                    'roleKey' => 'academy_admin',
                    'assignmentId' => $assignmentId,
                    'actorType' => 'authorized_console_operator',
                    'reason' => 'One-time initial administrator bootstrap.',
                ], JSON_THROW_ON_ERROR),
                'ip_hash' => null,
                'occurred_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $this->info('Initial Academy administrator assigned and audit event recorded.');
            return self::SUCCESS;
        }, 3);
    }
}
