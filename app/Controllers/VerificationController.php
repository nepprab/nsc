<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\VerificationToken;
use App\Services\EmailService;

class VerificationController
{
    /**
     * Show email verification page
     */
    public function showVerify(): void
    {
        view('auth/verify-email', [
            'pageTitle' => 'Verify Your Email - NSC',
            'csrfToken' => csrf_token(),
        ]);
    }

    /**
     * Verify email token and mark user as verified
     */
    public function verify(): void
    {
        $token = input('token');

        if (!$token) {
            abort('Verification token is required.', 400);
        }

        $tokenModel = new VerificationToken();
        $verificationToken = $tokenModel->findValid($token);

        if (!$verificationToken) {
            abort('Invalid or expired verification token.', 401);
        }

        $userId = $verificationToken['user_id'];
        $userModel = new User();

        // Mark email as verified
        $userModel->verifyEmail($userId);

        // Delete the token
        $tokenModel->deleteById($verificationToken['id']);

        // Log user in
        $_SESSION[config('auth')['session_user']] = $userId;

        jsonResponse([
            'message' => 'Email verified successfully!',
            'redirect' => '/dashboard'
        ]);
    }

    /**
     * Show resend verification email page
     */
    public function showResendForm(): void
    {
        view('auth/resend-verification', [
            'pageTitle' => 'Resend Verification Email - NSC',
            'csrfToken' => csrf_token(),
        ]);
    }

    /**
     * Resend verification email to user
     */
    public function resend(): void
    {
        $email = filter_var(input('email'), FILTER_VALIDATE_EMAIL);

        if (!$email) {
            abort('Valid email address is required.', 422);
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if (!$user) {
            abort('Email not found.', 404);
        }

        // Check if already verified
        if ($userModel->isEmailVerified($user['id'])) {
            abort('Email is already verified.', 400);
        }

        // Generate new token
        $tokenModel = new VerificationToken();
        $token = $tokenModel->create($user['id']);

        // Send verification email
        $emailService = new EmailService();
        if (!$emailService->sendVerificationEmail($user['email'], $user['name'], $token)) {
            abort('Failed to send verification email. Please try again later.', 500);
        }

        jsonResponse([
            'message' => 'Verification email sent! Please check your inbox.',
            'email' => $user['email']
        ]);
    }

    /**
     * Resend verification email to authenticated user
     */
    public function resendAuthenticated(): void
    {
        $userId = (int)$_SESSION[config('auth')['session_user']];

        $userModel = new User();
        $user = $userModel->find($userId);

        if (!$user) {
            abort('User not found.', 404);
        }

        // Check if already verified
        if ($userModel->isEmailVerified($userId)) {
            abort('Email is already verified.', 400);
        }

        // Generate new token
        $tokenModel = new VerificationToken();
        $token = $tokenModel->create($userId);

        // Send verification email
        $emailService = new EmailService();
        if (!$emailService->sendVerificationEmail($user['email'], $user['name'], $token)) {
            abort('Failed to send verification email. Please try again later.', 500);
        }

        jsonResponse([
            'message' => 'Verification email sent to ' . $user['email']
        ]);
    }
}
