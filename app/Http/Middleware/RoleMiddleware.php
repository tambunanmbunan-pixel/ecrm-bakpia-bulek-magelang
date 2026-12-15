<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $request->user()) {
            $isInternalRoute = $request->is('admin', 'admin/*', 'owner', 'owner/*');

            return redirect()
                ->route($isInternalRoute ? 'staff.login' : 'login')
                ->with('error', 'Silakan masuk terlebih dahulu untuk mengakses halaman ini.');
        }

        if (! in_array($request->user()->role, $roles, true)) {
            $redirectRoute = match ($request->user()->role) {
                'admin' => 'admin.dashboard',
                'owner' => 'owner.dashboard',
                default => 'member.dashboard',
            };

            return redirect()
                ->route($redirectRoute)
                ->with('error', 'Akses ditolak. Anda tidak memiliki hak akses untuk halaman tersebut.');
        }

        return $next($request);
    }
}
