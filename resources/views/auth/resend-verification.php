<?php
/**
 * Resend Verification Email Page
 * Allows users to request another verification email
 */
?>

<section class="page-panel auth-panel">
    <div class="page-head">
        <div>
            <p class="eyebrow">Verification assistance</p>
            <h1>Resend verification</h1>
            <p class="subtitle">Enter your email address to receive a new verification link.</p>
        </div>
    </div>
    <div class="auth-card-wrapper">
        <form id="resend-form" class="form-card ajax-form" method="POST" action="/resend-verification">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
            <label>Email Address
                <input type="email" name="email" placeholder="you@example.com" required>
            </label>
            <button type="submit" class="button" style="width: 100%;">Send verification email</button>
        </form>
    </div>
    <div class="form-footer">
        <span>Remember your password?</span>
        <a href="/login">Login here →</a>
    </div>
</section>
