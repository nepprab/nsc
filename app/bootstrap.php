<?php

declare(strict_types=1);

// Load environment configuration first
require_once __DIR__ . '/Config/EnvLoader.php';
EnvLoader::load();

spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

session_start();

function config(string $key)
{
    static $loaded = [];
    if (isset($loaded[$key])) {
        return $loaded[$key];
    }
    $path = __DIR__ . '/../config/' . $key . '.php';
    if (!file_exists($path)) {
        throw new RuntimeException("Config file not found: {$key}");
    }
    return $loaded[$key] = require $path;
}

function db(): PDO
{
    static $pdo;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $config = config('database');
    $dsn = sprintf('%s:host=%s;port=%s;dbname=%s;charset=%s',
        $config['driver'],
        $config['host'],
        $config['port'],
        $config['database'],
        $config['charset']
    );
    $pdo = new PDO($dsn, $config['username'], $config['password'], $config['options']);
    return $pdo;
}

function input(string $key, $default = null)
{
    if (isset($_POST[$key])) {
        return trim($_POST[$key]);
    }
    if (isset($_GET[$key])) {
        return trim($_GET[$key]);
    }
    return $default;
}

function allInput(): array
{
    return array_merge($_GET, $_POST);
}

function jsonResponse($data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function view(string $name, array $data = []): void
{
    $viewFile = __DIR__ . '/../resources/views/' . str_replace('.', '/', $name) . '.php';
    if (!file_exists($viewFile)) {
        abort("View not found: {$name}", 500);
    }

    extract($data, EXTR_SKIP);
    ob_start();
    include $viewFile;
    $content = ob_get_clean();
    include __DIR__ . '/../resources/views/layout.php';
    exit;
}

function abort(string $message, int $status = 400): void
{
    jsonResponse(['error' => $message], $status);
}

function csrf_token(): string
{
    if (empty($_SESSION['nsc_csrf_token'])) {
        $_SESSION['nsc_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['nsc_csrf_token'];
}

function validateCsrfToken(?string $token): bool
{
    return is_string($token) && hash_equals($_SESSION['nsc_csrf_token'] ?? '', $token);
}

function getenv(string $key, $default = null)
{
    $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
    return $value !== false ? $value : $default;
}
