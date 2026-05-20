<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->session()->get('admin_user_id')) {
            return redirect()->route('admin.login')->with('failed', 'Silakan login sebagai admin.');
        }

        return $next($request);
    }
}
