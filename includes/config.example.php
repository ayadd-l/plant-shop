<?php
/**
 * Bloom Bazaar — Configuration Loader Example
 * Copy this file to config.php and create a .env file to configure your credentials.
 */

if (!function_exists('loadEnv')) {
    function loadEnv($path) {
        if (!file_exists($path)) {
            return;
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            // Trim leading/trailing whitespace
            $line = trim($line);

            // Skip empty lines and lines starting with '#'
            if (empty($line) || strpos($line, '#') === 0) {
                continue;
            }

            // Split by first equals sign
            $parts = explode('=', $line, 2);
            if (count($parts) === 2) {
                $key = trim($parts[0]);
                $value = trim($parts[1]);

                // Strip surrounding quotes
                $value = trim($value, '"\'');

                // Set env variables if not already set in system environment
                if (getenv($key) === false) {
                    putenv("{$key}={$value}");
                    $_ENV[$key] = $value;
                    $_SERVER[$key] = $value;
                }
            }
        }
    }
}

if (!function_exists('env')) {
    function env($key, $default = null) {
        $value = getenv($key);
        if ($value === false) {
            // Check $_ENV or $_SERVER as fallback
            if (isset($_ENV[$key])) {
                $value = $_ENV[$key];
            } elseif (isset($_SERVER[$key])) {
                $value = $_SERVER[$key];
            } else {
                return $default;
            }
        }
        
        // Convert string representations to actual boolean/null values
        switch (strtolower($value)) {
            case 'true':
            case '(true)':
                return true;
            case 'false':
            case '(false)':
                return false;
            case 'empty':
            case '(empty)':
                return '';
            case 'null':
            case '(null)':
                return null;
        }
        return $value;
    }
}

// Load .env file
loadEnv(dirname(__DIR__) . '/.env');

// Define database configuration constants using env() helper
define('DB_HOST', env('DB_HOST', 'localhost'));
define('DB_NAME', env('DB_NAME', 'myshop'));
define('DB_USER', env('DB_USER', 'root'));
define('DB_PASS', env('DB_PASS', ''));
define('DB_CHARSET', env('DB_CHARSET', 'utf8mb4'));

// Site settings
define('SITE_URL', env('SITE_URL', 'http://localhost/E-commerce-shop'));
define('SITE_NAME_EN', env('SITE_NAME_EN', 'Bloom Bazaar'));
define('SITE_NAME_AR', env('SITE_NAME_AR', 'سوق بلوم'));
define('SITE_NAME_KU', env('SITE_NAME_KU', 'بازاڕی خونچە'));
?>
