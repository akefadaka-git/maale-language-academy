<?php

namespace Modules\Authorization\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class AuthorizationSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'learner.sync' => ['Synchronize learner data', 'Submit account-owned offline changes.'],
            'learner.progress.read' => ['Read learner progress', 'Read the authenticated learner progress.'],
            'content.review' => ['Review curriculum content', 'Submit specialist content review decisions.'],
            'content.publish' => ['Publish curriculum content', 'Approve and publish reviewed curriculum versions.'],
            'authorization.roles.read' => ['Read role catalog', 'View the Academy role catalog.'],
            'authorization.roles.assign' => ['Assign roles', 'Grant and revoke role assignments.'],
            'audit.read' => ['Read audit events', 'View authorized security and governance audit records.'],
        ];

        $permissionIds = [];
        foreach ($permissions as $key => [$name, $description]) {
            $existing = DB::table('permissions')->where('key', $key)->first();
            $permissionIds[$key] = $existing->id ?? (string) Str::uuid();
            DB::table('permissions')->updateOrInsert(
                ['key' => $key],
                ['id' => $permissionIds[$key], 'name' => $name, 'description' => $description, 'updated_at' => now(), 'created_at' => $existing->created_at ?? now()]
            );
        }

        $roles = [
            'learner' => ['Learner', 'Standard account holder', ['learner.sync', 'learner.progress.read']],
            'content_reviewer' => ['Content reviewer', 'Reviews linguistic and instructional content', ['content.review']],
            'content_publisher' => ['Content publisher', 'Publishes content after required approval', ['content.publish']],
            'academy_admin' => ['Academy administrator', 'Manages authorization and governance access', ['authorization.roles.read', 'authorization.roles.assign', 'audit.read']],
        ];

        foreach ($roles as $key => [$name, $description, $grants]) {
            $existing = DB::table('roles')->where('key', $key)->first();
            $roleId = $existing->id ?? (string) Str::uuid();
            DB::table('roles')->updateOrInsert(
                ['key' => $key],
                ['id' => $roleId, 'name' => $name, 'description' => $description, 'is_system' => true, 'updated_at' => now(), 'created_at' => $existing->created_at ?? now()]
            );

            foreach ($grants as $permissionKey) {
                DB::table('role_permission')->updateOrInsert(
                    ['role_id' => $roleId, 'permission_id' => $permissionIds[$permissionKey]],
                    ['created_at' => now(), 'updated_at' => now()]
                );
            }
        }
    }
}
