<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Rol
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        abort_unless($request->user()->puede(...$roles), 403);

        return $next($request);
    }
}