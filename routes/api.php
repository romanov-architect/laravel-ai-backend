<?php

use Illuminate\Routing\Router;
use App\Http\Controllers\AIController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application.
|
*/

/** @var Router $router */
$router = app('router');

// Handle OPTIONS requests for CORS
$router->options('{any}', function () {
    return response('', 200)
        ->header('Access-Control-Allow-Origin', '*')
        ->header('Access-Control-Allow-Methods', 'POST, OPTIONS')
        ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization');
})->where('any', '.*');

$router->prefix('api')->group(function ($router) {
    $router->prefix('ai')->group(function ($router) {
        $router->post('/generate', [AIController::class, 'generate']);
    });
});

