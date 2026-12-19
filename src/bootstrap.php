<?php

declare(strict_types=1);

/**
 * Minimal PSR-4 style autoloader for the App\ namespace.
 * Keeps the project dependency-free so it runs on a plain XAMPP install.
 */
spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }
    $path = __DIR__ . '/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($path)) {
        require $path;
    }
});
