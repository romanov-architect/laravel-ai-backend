<?php

use Illuminate\Container\Container;
use Illuminate\Events\Dispatcher;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Facade;
use Illuminate\Cache\Repository;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Cache\FileStore;
use Illuminate\Database\Capsule\Manager as Capsule;
use App\Config\DatabaseConfig;

// Load environment variables from .env file
if (file_exists(__DIR__.'/../.env')) {
    $lines = file(__DIR__.'/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        
        // Skip empty lines and comments
        if (empty($line) || strpos($line, '#') === 0) {
            continue;
        }
        
        // Skip lines without equals sign
        if (strpos($line, '=') === false) {
            continue;
        }
        
        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);
        
        // Remove quotes if present
        if ((substr($value, 0, 1) === '"' && substr($value, -1) === '"') ||
            (substr($value, 0, 1) === "'" && substr($value, -1) === "'")) {
            $value = substr($value, 1, -1);
        }
        
        $_ENV[$name] = $value;
        $_SERVER[$name] = $value;
        putenv("$name=$value");
    }
}

$container = new Container();
Facade::setFacadeApplication($container);

// Setup cache for rate limiting
$files = new Filesystem();
$storagePath = __DIR__.'/../storage';
$cachePath = $storagePath . '/framework/cache';
if (!is_dir($storagePath)) {
    mkdir($storagePath, 0755, true);
}
if (!is_dir($cachePath)) {
    mkdir($cachePath, 0755, true);
}
$cacheStore = new FileStore($files, $cachePath);
$cache = new Repository($cacheStore);

$container->singleton('cache', function () use ($cache) {
    return $cache;
});

$container->singleton('cache.store', function () use ($cache) {
    return $cache;
});

// Setup database connection
$dbConfig = DatabaseConfig::load();
$capsule = new Capsule;
$capsule->addConnection($dbConfig);
$capsule->setAsGlobal();
$capsule->bootEloquent();

$container->singleton('db', function () use ($capsule) {
    return $capsule->getDatabaseManager();
});

$events = new Dispatcher($container);
$router = new Router($events, $container);

// Bind router to container
$container->instance('router', $router);
$container->instance('events', $events);

// Load service providers
$providers = [
    \App\Providers\AppServiceProvider::class,
];

foreach ($providers as $provider) {
    $instance = new $provider($container);
    $instance->register();
    $instance->boot();
}

// Load routes after service providers
require __DIR__.'/../routes/api.php';

return $container;
