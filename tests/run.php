<?php

declare(strict_types=1);

/**
 * Tiny dependency-free test runner.
 * Loads every *Test.php file in this folder and runs each public method whose name starts with "test".
 * Usage: php tests/run.php
 */

require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/TestCase.php';

$passed = 0;
$failed = 0;

foreach (glob(__DIR__ . '/*Test.php') as $file) {
    require_once $file;
    $class = basename($file, '.php');
    foreach (get_class_methods($class) as $method) {
        if (!str_starts_with($method, 'test')) {
            continue;
        }
        $test = new $class();
        $test->setUp();
        try {
            $test->$method();
            $passed++;
            echo "  \u{2713} {$class}::{$method}\n";
        } catch (Throwable $e) {
            $failed++;
            echo "  \u{2717} {$class}::{$method}\n      " . $e->getMessage() . "\n";
        }
    }
}

echo "\n{$passed} passed, {$failed} failed\n";
exit($failed === 0 ? 0 : 1);
