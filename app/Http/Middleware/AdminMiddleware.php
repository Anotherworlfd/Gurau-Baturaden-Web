<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isAdmin()) {
            return redirect()->route('login', ['mode' => 'admin'])
                ->with('error', 'Silakan masuk menggunakan akun admin Gurau Baturraden.');
        }

        return $next($request);
    }
}
