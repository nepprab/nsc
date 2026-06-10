<?php

namespace App\Middleware;

class AuthMiddleware
{
    public function handle(): void
    {
        if (empty($_SESSION[config('auth')['session_user']])) {
            http_response_code(401);
            echo 'User authentication required.';
            exit;
        }
    }
}
