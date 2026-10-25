<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyMetaSignature
{
    public function handle(Request $request, Closure $next): Response
    {
        $header = (string) $request->header('X-Hub-Signature-256', '');

        if (! str_starts_with($header, 'sha256=')) {
            abort(401, 'Missing signature');
        }

        $appSecret = (string) config('instagram.app_secret');
        $expected = 'sha256='.hash_hmac('sha256', $request->getContent(), $appSecret);

        if (! hash_equals($expected, $header)) {
            logger()->warning('Invalid Instagram webhook signature', ['ip' => $request->ip()]);
            abort(401, 'Invalid signature');
        }

        return $next($request);
    }
}
