<?php

use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
// (require_once __DIR__.'/../bootstrap/app.php')
//     ->handleRequest(Request::capture());

try {
    (require __DIR__.'/../bootstrap/app.php')->handle(
        Request::capture()
    )->send();
} catch (BindingResolutionException $e) {
    if (request()->is('api/*')) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode([
            'message' => $e->getMessage(),
            'code' => 500,
        ]);
        exit;
    }

    throw $e;
}
