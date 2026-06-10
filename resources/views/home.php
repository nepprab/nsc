<section class="page-panel home-panel">
    <div class="page-head">
        <div>
            <p class="eyebrow">Welcome to NSC</p>
            <h1>Book courts, manage teams, and track your matches.</h1>
            <p class="subtitle">The customer portal for Namaste Sports Complex, built for fast futsal reservations, team schedules, and rankings.</p>
            <?php if (empty($_SESSION[config('auth')['session_user']]) && empty($_SESSION[config('auth')['session_admin']])): ?>
                <div class="hero-actions">
                    <a class="button" href="/login">Sign in</a>
                    <a class="button secondary" href="/register">Create account</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="feature-grid">
        <div class="feature-card">
            <h2>Fast court booking</h2>
            <p>Reserve your favorite court in seconds and view available time slots with live pricing.</p>
        </div>
        <div class="feature-card">
            <h2>Team & match hub</h2>
            <p>Follow team standings, track upcoming fixtures, and stay on top of league results.</p>
        </div>
        <div class="feature-card">
            <h2>Secure offline payments</h2>
            <p>Upload payment details safely and let the admin verify them from a separate management portal.</p>
        </div>
    </div>
</section>
<section class="page-panel quick-start-panel">
    <div class="page-head">
        <div>
            <p class="eyebrow">Customer first</p>
            <h2>Start your booking journey</h2>
            <p class="subtitle">Sign in or register to reserve courts, view schedules, and follow team standings.</p>
        </div>
    </div>
</section>
