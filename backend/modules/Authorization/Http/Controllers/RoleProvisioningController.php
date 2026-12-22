<?php

namespace Modules\Authorization\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Authorization\Services\RoleProvisioningService;

final class RoleProvisioningController
{
    public function assign(Request $request, string $userId, RoleProvisioningService $provisioner): JsonResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'string', 'max:80', 'regex:/^[a-z][a-z0-9_]*$/'],
            'reason' => ['required', 'string', 'min:10', 'max:500'],
        ]);

        $result = $provisioner->assign(
            (string) $request->user()->getKey(),
            $userId,
            $validated['role'],
            trim($validated['reason']),
            $request
        );

        return $this->respond($result);
    }

    public function revoke(Request $request, string $userId, string $roleKey, RoleProvisioningService $provisioner): JsonResponse
    {
        if (!preg_match('/^[a-z][a-z0-9_]{0,79}$/', $roleKey)) {
            throw ValidationException::withMessages(['role' => 'The role key format is invalid.']);
        }

        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:10', 'max:500'],
        ]);

        $result = $provisioner->revoke(
            (string) $request->user()->getKey(),
            $userId,
            $roleKey,
            trim($validated['reason']),
            $request
        );

        return $this->respond($result);
    }

    private function respond(array $result): JsonResponse
    {
        $status = (int) $result['code'];
        unset($result['code']);
        return response()->json($result, $status);
    }
}
