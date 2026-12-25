<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
if (file_exists(__DIR__.'/../vendor/autoload.php')) {
    require __DIR__.'/../vendor/autoload.php';
} elseif (file_exists(__DIR__.'/vendor/autoload.php')) {
    require __DIR__.'/vendor/autoload.php';
} else {
    http_response_code(503);
    echo '<!DOCTYPE html><html><body style="font-family:sans-serif; text-align:center; padding:3rem; background:#0a0b0e; color:#fff;"><h2 style="color:#d4af37;">Western Collection Backend</h2><p>Initializing framework...</p></body></html>';
    exit;
}

// Bootstrap Laravel and handle the request...
$app = file_exists(__DIR__.'/../bootstrap/app.php')
    ? require_once __DIR__.'/../bootstrap/app.php'
    : require_once __DIR__.'/bootstrap/app.php';

$app->handleRequest(Request::capture());
