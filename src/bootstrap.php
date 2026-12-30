<?php
declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    $prefix = 'Argal\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $rel = str_replace('\\', DIRECTORY_SEPARATOR, substr($class, strlen($prefix)));
    $file = __DIR__ . DIRECTORY_SEPARATOR . $rel . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

Argal\Env::load(dirname(__DIR__) . '/.env');
