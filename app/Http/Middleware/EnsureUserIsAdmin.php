<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Сначала войдите в систему');
        }

        if (auth()->user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Доступ запрещён. Требуются права администратора.');
        }

        return $next($request);
    }
}
