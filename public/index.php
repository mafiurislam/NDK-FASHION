<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Hostinger zero-SSH first-run bootstrap: ensure directories, .env + APP_KEY, and SQLite seed DB exist
$basePath = dirname(__DIR__);
$bootstrapMarker = $basePath.'/storage/framework/.bootstrapped';
$envPath = $basePath.'/.env';
$sqlitePath = $basePath.'/database/database.sqlite';

if (! is_file($bootstrapMarker) || ! is_file($envPath) || ! is_file($sqlitePath)) {
    $requiredDirs = [
        $basePath.'/bootstrap/cache',
        $basePath.'/storage/app/private',
        $basePath.'/storage/app/public',
        $basePath.'/storage/framework/cache/data',
        $basePath.'/storage/framework/cache/locks',
        $basePath.'/storage/framework/sessions',
        $basePath.'/storage/framework/testing',
        $basePath.'/storage/framework/views',
        $basePath.'/storage/logs',
        $basePath.'/public/uploads/products',
        $basePath.'/public/uploads/banners',
        $basePath.'/public/uploads/brands',
        $basePath.'/public/uploads/categories',
        $basePath.'/public/uploads/branding',
    ];

    foreach ($requiredDirs as $dir) {
        if (! is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
    }

    if (! is_file($envPath) && is_file($basePath.'/.env.example')) {
        @copy($basePath.'/.env.example', $envPath);
        @chmod($envPath, 0640);
    }

    if (is_file($envPath) && is_writable($envPath)) {
        $envContents = @file_get_contents($envPath);

        if (is_string($envContents)) {
            $updated = false;

            if (preg_match('/^APP_KEY=\s*$/m', $envContents) === 1) {
                $generatedKey = 'base64:'.base64_encode(random_bytes(32));
                $envContents = (string) preg_replace('/^APP_KEY=\s*$/m', 'APP_KEY='.$generatedKey, $envContents, 1);
                $updated = true;
            }

            $host = $_SERVER['HTTP_HOST'] ?? '';
            if (is_string($host) && $host !== '' && preg_match('/^[a-zA-Z0-9.\-:]+$/', $host) === 1 && str_contains($envContents, 'APP_URL=https://yourdomain.com')) {
                $isHttps = (! empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
                    || ((string) ($_SERVER['SERVER_PORT'] ?? '') === '443');
                $scheme = $isHttps ? 'https' : 'http';
                $envContents = str_replace('APP_URL=https://yourdomain.com', 'APP_URL='.$scheme.'://'.$host, $envContents);
                $updated = true;
            }

            if ($updated) {
                @file_put_contents($envPath, $envContents, LOCK_EX);
            }
        }
    }

    if (! is_file($sqlitePath) && is_file($basePath.'/database/database.sqlite.seed')) {
        @copy($basePath.'/database/database.sqlite.seed', $sqlitePath);
        @chmod($sqlitePath, 0664);
    }

    if (is_file($envPath) && is_file($sqlitePath)) {
        @file_put_contents($bootstrapMarker, (string) time());
    }
}

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
