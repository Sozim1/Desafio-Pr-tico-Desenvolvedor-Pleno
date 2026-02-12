<?php

namespace App\Http\Middleware;

use App\Support\CurrentStore;
use Closure;
use Illuminate\Http\Request;
use Spatie\Permission\PermissionRegistrar;

class SetCurrentStore
{
    /**
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        $storeId = $user?->store_id;

        CurrentStore::set($storeId);

        if ($storeId !== null) {
            app(PermissionRegistrar::class)->setPermissionsTeamId($storeId);
        }

        return $next($request);
    }
}
