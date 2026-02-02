<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // ยังไม่ login
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // ไม่ใช่ admin → ซ่อนหน้า (ไม่บอกว่ามี admin)
        if (!auth()->user()->isAdmin()) {
            abort(404);
        }

        return $next($request);
    }
}
