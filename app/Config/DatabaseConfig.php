<?php

namespace App\Config;

class DatabaseConfig
{
    public static function load()
    {
        $config = [
            'driver' => self::getEnv('DB_CONNECTION', 'mysql'),
            'host' => self::getEnv('DB_HOST', '127.0.0.1'),
            'port' => self::getEnv('DB_PORT', '3306'),
            'database' => self::getEnv('DB_DATABASE', 'laravel_ai'),
            'username' => self::getEnv('DB_USERNAME', 'root'),
            'password' => self::getEnv('DB_PASSWORD', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
        ];

        return $config;
    }

    protected static function getEnv(string $key, $default = null)
    {
        $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
        return $value !== false ? $value : $default;
    }
}

