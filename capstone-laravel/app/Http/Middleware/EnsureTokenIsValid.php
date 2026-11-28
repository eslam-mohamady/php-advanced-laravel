<?php
// نفس فكرة الـ middleware بتاع نسختنا: طبقة بتفحص قبل ما توصل للكنترولر

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTokenIsValid
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->bearerToken() !== 'token-123') {
            return response()->json(['error' => 'ممنوع - سجّل دخول الأول'], 403);
        }

        return $next($request);
    }
}
