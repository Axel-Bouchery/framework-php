<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/src/helpers.php';

spl_autoload_register(static function (string $class): void {
    $prefixes = [
        'App\\' => dirname(__DIR__) . '/src/',
        'Controllers\\' => dirname(__DIR__) . '/app/Controllers/',
        'Models\\' => dirname(__DIR__) . '/app/Models/',
    ];

    foreach ($prefixes as $prefix => $baseDir) {
        if (!str_starts_with($class, $prefix)) {
            continue;
        }

        $relativeClass = substr($class, strlen($prefix));
        $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

        if (is_file($file)) {
            require_once $file;
        }
    }
});
