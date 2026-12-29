<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class JobSecretMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $expected = (string) config('services.jobs.secret');
        $provided = (string) $request->header('X-Job-Secret');

        if ($expected === '' || !hash_equals($expected, $provided)) {
            return response()->json(['message' => 'Unauthorized job request'], 403);
        }

        return $next($request);
    }
}
