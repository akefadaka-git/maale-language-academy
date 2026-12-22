<?php

namespace Modules\Authorization\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

final class RoleCatalogController
{
    public function __invoke(): JsonResponse
    {
        $roles = DB::table('roles')
            ->orderBy('key')
            ->get(['key', 'name', 'description'])
            ->map(fn (object $role): array => [
                'key' => $role->key,
                'name' => $role->name,
                'description' => $role->description,
            ]);

        return response()->json(['roles' => $roles]);
    }
}
