<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    public function handle(
        Request $request,
        Closure $next,
        string $permission
    ): Response {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $permissions = config("permissions.{$user->role}", []);

        if (in_array('*', $permissions)) {
            return $next($request);
        }

        if (!in_array($permission, $permissions)) {
            return response()->json([
                'message' => 'Akses ditolak.',
            ], 403);
        }

        return $next($request);
    }
}
