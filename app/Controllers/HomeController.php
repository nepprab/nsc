<?php

namespace App\Controllers;

class HomeController
{
    public function index(): void
    {
        if (!empty($_SESSION[config('auth')['session_user']])) {
            header('Location: /dashboard');
            exit;
        }

        if (!empty($_SESSION[config('auth')['session_admin']])) {
            header('Location: /admin/dashboard');
            exit;
        }

        view('home', [
            'pageTitle' => 'Namaste Sports Complex',
            'csrfToken' => csrf_token(),
        ]);
    }
}
