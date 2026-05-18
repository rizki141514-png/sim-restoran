<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * Menerima satu atau lebih parameter role.
     * Contoh: middleware('role:admin') atau middleware('role:admin,kasir')
     *
     * @param  Closure(Request): (Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $userRole = auth()->user()->role;

        if (!in_array($userRole, $roles)) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Akses ditolak! Halaman ini hanya untuk role: ' . implode(', ', $roles) . '.');
        }

        return $next($request);
    }
}
