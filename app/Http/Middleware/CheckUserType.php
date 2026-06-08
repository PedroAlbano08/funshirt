<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserType
{
    public function handle(Request $request, Closure $next, string $type): Response
    {
        if (! $request->user()) {
            return redirect()->route('login');
        }

        if ($request->user()->user_type !== $type) {
            abort(403, 'Não tens permissão para aceder a esta página.');
        }

        return $next($request);
    }
}