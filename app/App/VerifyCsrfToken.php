<?php

namespace App\App;

use Closure;

final class VerifyCsrfToken implements Middleware
{
    public function __construct(private readonly Session $session) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE', 'QUERY'], true)) {
            $token = (string) ($request->input('_token') ?? $request->getHeaderLine('X-CSRF-TOKEN'));

            if (!hash_equals($this->session->token(), $token)) {
                throw new HttpException(419, 'Page expirée (jeton CSRF invalide)');
            }
        }

        return $next($request);
    }
}
