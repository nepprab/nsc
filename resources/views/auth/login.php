<section class="page-panel auth-panel">
    <div class="page-head">
        <div>
            <p class="eyebrow">Member access</p>
            <h1>Sign in</h1>
            <p class="subtitle">Access your bookings, courts, and rankings securely.</p>
        </div>
    </div>
    <div class="auth-card-wrapper">
        <form id="login-form" class="form-card ajax-form" action="/login" method="post" data-redirect="/dashboard">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken) ?>">
            <label>Email
                <input type="email" name="email" placeholder="you@example.com" required>
            </label>
            <label>Password
                <input type="password" name="password" placeholder="••••••••" required>
            </label>
            <button type="submit" class="button">Sign in</button>
        </form>
    </div>
    <div class="form-footer">
        <span>New to NSC?</span>
        <a href="/register">Create an account</a>
    </div>
</section>
