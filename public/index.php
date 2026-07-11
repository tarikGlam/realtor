<?php








/**
 * Laravel 12 - public/index.php
 * রাখার জায়গা: public_html/public/index.php
 *
 * এটি Laravel-এর standard entry point।
 * Laravel install করার পর এই ফাইলটি auto-generate হয়,
 * কিন্তু Hostinger-এ manually replace করতে হতে পারে।
 */

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Maintenance mode check
if (file_exists($maintenance = __DIR__ . '/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Composer autoloader
require __DIR__ . '/../vendor/autoload.php';

// Laravel application bootstrap
$app = require_once __DIR__ . '/../bootstrap/app.php';

// HTTP request handle করো
$app->handleRequest(Request::capture());