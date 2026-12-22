<?php

namespace Modules\Authorization\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class RequirePermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        if (!$user || !$user->hasPermission($permission)) {
            return response()->json([
                'error' => 'AUTH_PERMISSION_DENIED',
                'message' => 'The authenticated account does not have the required permission.',
            ], $user ? 403 : 401);
        }

        return $next($request);
    }
}
