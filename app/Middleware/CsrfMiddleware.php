<?php

namespace App\Middleware;

class CsrfMiddleware
{
    public function handle(): void
    {
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['_csrf'] ?? null;
        if (!validateCsrfToken($token)) {
            abort('Invalid CSRF token.', 403);
        }
    }
}
