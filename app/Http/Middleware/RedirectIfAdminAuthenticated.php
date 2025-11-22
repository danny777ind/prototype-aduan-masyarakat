<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfAdminAuthenticated
{
    public function handle($request, Closure $next)
    {
        // Jika sudah login dan role nya admin → redirect ke dashboard
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('admin.report');
        }

        // Jika user biasa → tidak boleh akses login admin
        if (Auth::check() && Auth::user()->role === 'user') {
            return abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
