<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $guard = $role === 'admin' ? 'admin' : 'web';
        $user = Auth::guard($guard)->user();

        if (!$user) {
            return response()->json(['message' => 'অনুগ্রহ করে আবার লগইন করুন।'], 401);
        }

        if ($user->trashed()) {
            Auth::guard($guard)->logout();
            return response()->json(['message' => 'আপনার অ্যাকাউন্টটি বন্ধ করা হয়েছে।'], 403);
        }

        if ($user->role !== $role) {
            return response()->json(['message' => 'এই কাজটি করার অনুমতি আপনার নেই।'], 403);
        }

        Auth::shouldUse($guard);
        return $next($request);
    }
}
