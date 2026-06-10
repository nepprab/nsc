<?php
/**
 * Email Verification Page
 * Shows pending verification state and provides token input
 */
?>

<section class="page-panel auth-panel">
    <div class="page-head">
        <div>
            <p class="eyebrow">Account activation</p>
            <h1>Verify email</h1>
            <p class="subtitle">Check your inbox for a verification link to activate your account.</p>
        </div>
    </div>
    
    <div class="auth-card-wrapper">
        <div class="card info-message-card" style="margin-bottom: 1.5rem; border-left: 3px solid var(--accent); background: rgba(94, 106, 210, 0.08); padding: 1.25rem;">
            <p style="margin: 0; font-size: 0.9rem; line-height: 1.6; color: var(--foreground-subtle);">
                <strong>We've sent a verification email</strong> to your registered email address. 
                Click the link in the email to verify your account and start booking courts.
            </p>
        </div>

        <form id="token-form" class="form-card ajax-form" data-redirect="/dashboard" method="POST" action="/verify-email">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
            <label>Or paste the verification code:
                <input type="text" name="token" placeholder="Enter verification code" style="font-family: monospace;" autocomplete="off" required>
            </label>
            <button type="submit" class="button" style="width: 100%;">Verify Email</button>
        </form>
    </div>

    <div class="form-footer" style="flex-direction: column; align-items: center; gap: 0.75rem; text-align: center; border-top: 1px solid var(--border-default); padding-top: 1.25rem;">
        <div>
            <span>Didn't receive the email?</span>
            <a href="/resend-verification">Resend verification email</a>
        </div>
        <div style="margin-top: 0.5rem;">
            <a href="/login" class="secondary-link" style="font-size: 0.85rem; color: var(--foreground-muted); text-decoration: none;">Back to Login</a>
        </div>
    </div>
</section>
