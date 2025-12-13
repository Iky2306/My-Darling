<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CheckPetugasStatus
{
    public function handle($request, Closure $next)
    {
        $user = Auth::user();

        if ($user && $user->role === 'petugas' && $user->status === 'inactive') {

            if (!$request->routeIs('petugas.dashboard')) {

                if ($request->method() !== 'GET') {
                    abort(403, 'Akun Anda dinonaktifkan.');
                }

                return redirect()->route('petugas.dashboard')
                    ->with('warning', 'Akun Anda dinonaktifkan, hubungi admin.');
            }
        }

        return $next($request);
    }
}
