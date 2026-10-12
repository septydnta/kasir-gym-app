<?php

namespace App\Http\Middleware;

use App\Models\Member;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureMemberToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !($user instanceof Member)) {
            return response()->json([
                'message' => 'Unauthenticated. Sesi member tidak valid atau telah kedaluwarsa.',
                'data' => null,
            ], 401);
        }

        if (!$user->tokenCan('member')) {
            return response()->json([
                'message' => 'Forbidden. Token tidak memiliki izin akses member.',
                'data' => null,
            ], 403);
        }

        return $next($request);
    }
}
