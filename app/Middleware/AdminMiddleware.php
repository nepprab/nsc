<?php

namespace App\Middleware;

use App\Models\Admin;

class AdminMiddleware
{
    public function handle(): void
    {
        if (empty($_SESSION[config('auth')['session_admin']])) {
            http_response_code(401);
            echo 'Admin authentication required.';
            exit;
        }

        $admin = (new Admin())->find((int)$_SESSION[config('auth')['session_admin']]);
        if (!$admin || !$admin['is_active']) {
            http_response_code(403);
            echo 'Inactive admin account.';
            exit;
        }
    }
}
