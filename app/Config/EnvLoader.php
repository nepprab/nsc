<?php
/**
 * Environment Configuration Loader
 * Loads .env file and makes variables available via env() function
 */

class EnvLoader
{
    private static array $cache = [];
    private static bool $loaded = false;

    /**
     * Load .env file from root directory
     */
    public static function load(): void
    {
        if (self::$loaded) {
            return;
        }

        $envFile = dirname(__DIR__) . '/.env';
        
        if (!file_exists($envFile)) {
            // If .env doesn't exist, check for .env.example
            $exampleFile = dirname(__DIR__) . '/.env.example';
            if (file_exists($exampleFile)) {
                error_log('Warning: .env file not found. Using .env.example as fallback.');
                $envFile = $exampleFile;
            } else {
                error_log('Warning: No environment configuration files found.');
                self::$loaded = true;
                return;
            }
        }

        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        
        foreach ($lines as $line) {
            // Skip comments
            if (strpos(trim($line), '#') === 0) {
                continue;
            }

            // Parse KEY=VALUE
            if (strpos($line, '=') !== false) {
                [$key, $value] = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);
                
                // Remove quotes if present
                if ((str_starts_with($value, '"') && str_ends_with($value, '"')) ||
                    (str_starts_with($value, "'") && str_ends_with($value, "'"))) {
                    $value = substr($value, 1, -1);
                }

                self::$cache[$key] = $value;
                putenv("$key=$value");
            }
        }

        self::$loaded = true;
    }

    /**
     * Get environment variable
     */
    public static function get(string $key, $default = null)
    {
        self::load();
        return self::$cache[$key] ?? $_ENV[$key] ?? $_SERVER[$key] ?? $default;
    }
}

/**
 * Global env() function for easy access
 */
if (!function_exists('env')) {
    function env(string $key, $default = null)
    {
        return EnvLoader::get($key, $default);
    }
}
