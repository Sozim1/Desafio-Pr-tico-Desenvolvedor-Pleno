<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SuperAdmin
{
    /**
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => 'Nao autorizado'], 401);
        }

        $emails = array_filter(array_map('trim', explode(',', (string) env('SUPER_ADMIN_EMAILS', ''))));

        if (empty($emails) || ! in_array($user->email, $emails, true)) {
            return response()->json(['message' => 'Acesso restrito'], 403);
        }

        return $next($request);
    }
}
