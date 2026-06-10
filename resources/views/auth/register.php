<section class="page-panel auth-panel">
    <div class="page-head">
        <div>
            <p class="eyebrow">Create your account</p>
            <h1>Register</h1>
            <p class="subtitle">Start booking courts and managing schedules with your personal account.</p>
        </div>
    </div>
    <div class="auth-card-wrapper">
        <form id="register-form" class="form-card ajax-form" action="/register" method="post" data-redirect="/dashboard">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken) ?>">
            <label>Name
                <input type="text" name="name" placeholder="Your name" required>
            </label>
            <label>Email
                <input type="email" name="email" placeholder="you@example.com" required>
            </label>
            <label>Password
                <input type="password" name="password" placeholder="Create a password" required>
            </label>
            <button type="submit" class="button">Create account</button>
        </form>
    </div>
    <div class="form-footer">
        <span>Already have an account?</span>
        <a href="/">Sign in</a>
    </div>
</section>
