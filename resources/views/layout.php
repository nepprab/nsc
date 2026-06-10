<?php
$userId = $_SESSION[config('auth')['session_user']] ?? null;
$adminId = $_SESSION[config('auth')['session_admin']] ?? null;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars(csrf_token()) ?>">
    <title><?= htmlspecialchars($pageTitle ?? 'NSC Booking') ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<!-- Layered Ambient Background -->
<div class="bg-layer base-bg"></div>
<div class="bg-layer grid-overlay"></div>
<div class="bg-layer noise-overlay"></div>
<div class="bg-blobs">
    <div class="blob primary-blob"></div>
    <div class="blob secondary-blob"></div>
    <div class="blob tertiary-blob"></div>
</div>

<header class="site-header">
    <div class="container nav-container">
        <a class="brand" href="/">Namaste Sports Complex</a>
        <button type="button" class="menu-toggle" aria-expanded="false" aria-label="Toggle menu">Menu</button>
        <nav class="nav-links">
            <?php if ($adminId): ?>
                <a href="/admin/dashboard">Admin dashboard</a>
                <button type="button" class="link-button" data-logout-target="/admin/logout">Logout</button>
            <?php elseif ($userId): ?>
                <a href="/dashboard">Dashboard</a>
                <button type="button" class="link-button" data-logout-target="/logout">Logout</button>
            <?php else: ?>
                <a href="/login">Sign in</a>
                <a href="/register">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="page-shell container">
    <?= $content ?>
</main>
<footer class="site-footer">
    <div class="container">© <?= date('Y') ?> Namaste Sports Complex</div>
</footer>
<script>
    window.NSC = {
        csrfToken: '<?= htmlspecialchars(csrf_token()) ?>'
    };
</script>
<script src="/assets/app.js"></script>
</body>
</html>
