<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\VerificationToken;
use App\Services\EmailService;

class AuthController
{
    public function showLogin(): void
    {
        if (!empty($_SESSION[config('auth')['session_user']])) {
            header('Location: /dashboard');
            exit;
        }
        if (!empty($_SESSION[config('auth')['session_admin']])) {
            header('Location: /admin/dashboard');
            exit;
        }

        view('auth/login', [
            'pageTitle' => 'Member login - NSC',
            'csrfToken' => csrf_token(),
        ]);
    }

    public function showRegister(): void
    {
        if (!empty($_SESSION[config('auth')['session_user']])) {
            header('Location: /dashboard');
            exit;
        }
        if (!empty($_SESSION[config('auth')['session_admin']])) {
            header('Location: /admin/dashboard');
            exit;
        }

        view('auth/register', [
            'pageTitle' => 'Register - NSC',
            'csrfToken' => csrf_token(),
        ]);
    }

    public function register(): void
    {
        $name = input('name');
        $email = filter_var(input('email'), FILTER_VALIDATE_EMAIL);
        $password = input('password');

        if (!$name || !$email || !$password) {
            abort('Name, email, and password are required.', 422);
        }

        $userModel = new User();
        if ($userModel->findByEmail($email)) {
            abort('Email already registered.', 409);
        }

        $config = config('auth');
        $hashed = password_hash($password, $config['password_algo'], $config['password_options']);
        $userId = $userModel->create([
            'name' => $name,
            'email' => $email,
            'password' => $hashed,
        ]);

        // Generate verification token
        $tokenModel = new VerificationToken();
        $token = $tokenModel->create($userId);

        // Send verification email
        $emailService = new EmailService();
        $emailService->sendVerificationEmail($email, $name, $token);

        jsonResponse([
            'message' => 'Registration successful! Please check your email to verify your account.',
            'user_id' => $userId,
            'csrf_token' => csrf_token(),
            'redirect' => '/verify-email'
        ]);
    }

    public function login(): void
    {
        $email = filter_var(input('email'), FILTER_VALIDATE_EMAIL);
        $password = input('password');

        if (!$email || !$password) {
            abort('Valid email and password are required.', 422);
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);
        if (!$user || !password_verify($password, $user['password'])) {
            abort('Invalid credentials.', 401);
        }

        // Check if email is verified
        if (!$userModel->isEmailVerified($user['id'])) {
            abort('Please verify your email before logging in. Check your inbox for a verification link.', 403);
        }

        $_SESSION[config('auth')['session_user']] = $user['id'];
        jsonResponse([
            'message' => 'Logged in successfully.',
            'csrf_token' => csrf_token(),
            'redirect' => '/dashboard'
        ]);
    }

    public function logout(): void
    {
        unset($_SESSION[config('auth')['session_user']]);
        jsonResponse(['message' => 'User logged out.']);
    }
}
