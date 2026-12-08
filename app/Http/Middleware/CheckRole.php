<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;


class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();
        $role = $user->userRole?->role?->nama;

        if (!in_array($role, $roles)) {
            return match ($role) {
                'pembeli' => redirect()->route('pembeli.dashboard'),
                'admin' => redirect()->route('admin.dashboard'),
                default => redirect()->route('katalog')
            };
        }
        return $next($request);
    }
}
