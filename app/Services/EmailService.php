<?php

namespace App\Services;

class EmailService
{
    private string $fromEmail;
    private string $fromName;

    public function __construct()
    {
        $mailConfig = config('mail');
        $this->fromEmail = $mailConfig['from_email'] ?? 'noreply@nsc.local';
        $this->fromName = $mailConfig['from_name'] ?? 'NSC Booking System';
    }

    /**
     * Send email verification link to user
     */
    public function sendVerificationEmail(string $email, string $name, string $token): bool
    {
        $appUrl = $this->getAppUrl();
        $verificationUrl = $appUrl . '/verify-email?token=' . urlencode($token);

        $subject = 'Verify Your NSC Account Email';
        $message = $this->buildVerificationEmail($name, $verificationUrl);

        return $this->send($email, $subject, $message);
    }

    /**
     * Send password reset email
     */
    public function sendPasswordResetEmail(string $email, string $name, string $token): bool
    {
        $appUrl = $this->getAppUrl();
        $resetUrl = $appUrl . '/reset-password?token=' . urlencode($token);

        $subject = 'Reset Your NSC Account Password';
        $message = $this->buildPasswordResetEmail($name, $resetUrl);

        return $this->send($email, $subject, $message);
    }

    /**
     * Build verification email HTML
     */
    private function buildVerificationEmail(string $name, string $link): string
    {
        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 40px; border-radius: 8px; }
        .header { text-align: center; margin-bottom: 30px; }
        .logo { font-size: 24px; color: #00F5D4; font-weight: bold; }
        .content { line-height: 1.6; color: #333; }
        .button { display: inline-block; background: #00F5D4; color: #0F1115; padding: 12px 30px; border-radius: 6px; text-decoration: none; font-weight: bold; margin: 20px 0; }
        .footer { text-align: center; margin-top: 30px; color: #999; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">🏐 NSC</div>
            <p style="color: #8A94A6;">Namaste Sports Complex</p>
        </div>

        <div class="content">
            <p>Hi <strong>{$name}</strong>,</p>

            <p>Thank you for registering with NSC! To complete your account setup, please verify your email address by clicking the button below:</p>

            <div style="text-align: center;">
                <a href="{$link}" class="button">Verify Email Address</a>
            </div>

            <p style="color: #8A94A6; font-size: 12px;">Or copy and paste this link into your browser:</p>
            <p style="color: #8A94A6; font-size: 12px; word-break: break-all;">{$link}</p>

            <p style="color: #FF3860; margin-top: 20px;">This link expires in 24 hours.</p>

            <p style="margin-top: 30px;">If you didn't register for this account, please ignore this email.</p>
        </div>

        <div class="footer">
            <p>&copy; 2026 Namaste Sports Complex. All rights reserved.</p>
            <p>Futsal Booking & League Management Platform</p>
        </div>
    </div>
</body>
</html>
HTML;
    }

    /**
     * Build password reset email HTML
     */
    private function buildPasswordResetEmail(string $name, string $link): string
    {
        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 40px; border-radius: 8px; }
        .header { text-align: center; margin-bottom: 30px; }
        .logo { font-size: 24px; color: #00F5D4; font-weight: bold; }
        .content { line-height: 1.6; color: #333; }
        .button { display: inline-block; background: #00F5D4; color: #0F1115; padding: 12px 30px; border-radius: 6px; text-decoration: none; font-weight: bold; margin: 20px 0; }
        .footer { text-align: center; margin-top: 30px; color: #999; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">🏐 NSC</div>
            <p style="color: #8A94A6;">Namaste Sports Complex</p>
        </div>

        <div class="content">
            <p>Hi <strong>{$name}</strong>,</p>

            <p>We received a request to reset your password. Click the button below to create a new password:</p>

            <div style="text-align: center;">
                <a href="{$link}" class="button">Reset Password</a>
            </div>

            <p style="color: #8A94A6; font-size: 12px;">Or copy and paste this link into your browser:</p>
            <p style="color: #8A94A6; font-size: 12px; word-break: break-all;">{$link}</p>

            <p style="color: #FF3860; margin-top: 20px;">This link expires in 1 hour.</p>

            <p style="margin-top: 30px;">If you didn't request a password reset, please ignore this email.</p>
        </div>

        <div class="footer">
            <p>&copy; 2026 Namaste Sports Complex. All rights reserved.</p>
            <p>Futsal Booking & League Management Platform</p>
        </div>
    </div>
</body>
</html>
HTML;
    }

    /**
     * Send email using PHP mail() function
     * For production, consider using a service like SendGrid or AWS SES
     */
    private function send(string $to, string $subject, string $message): bool
    {
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "From: {$this->fromName} <{$this->fromEmail}>\r\n";
        $headers .= "Reply-To: {$this->fromEmail}\r\n";

        // In development, log emails instead of sending
        if (getenv('APP_ENV') === 'development') {
            error_log("Email to: {$to}\nSubject: {$subject}\n\n{$message}");
            return true;
        }

        return mail($to, $subject, $message, $headers);
    }

    /**
     * Get application base URL
     */
    private function getAppUrl(): string
    {
        $scheme = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
        return $scheme . '://' . $host;
    }
}
