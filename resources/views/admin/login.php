<section class="page-panel auth-panel">
    <div class="page-head">
        <div>
            <p class="eyebrow">Admin access</p>
            <h1>Admin login</h1>
            <p class="subtitle">Access the management portal for bookings, payments, courts, and reports.</p>
        </div>
    </div>
    <div class="auth-card-wrapper">
        <form id="admin-login-form" class="form-card ajax-form" action="/admin/login" method="post" data-redirect="/admin/dashboard">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken) ?>">
            <label>Email
                <input type="email" name="email" placeholder="admin@example.com" required>
            </label>
            <label>Password
                <input type="password" name="password" placeholder="••••••••" required>
            </label>
            <button type="submit" class="button">Sign in</button>
        </form>
    </div>
    <div class="form-footer">
        <span>Back to</span>
        <a href="/">User login</a>
    </div>
</section>
