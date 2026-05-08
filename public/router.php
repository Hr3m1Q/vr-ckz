<?php

declare(strict_types=1);

// Let the built-in server serve existing files directly.
if (PHP_SAPI === 'cli-server') {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $file = __DIR__ . $path;

    if ($path !== null && is_file($file)) {
        return false;
    }
}

require __DIR__ . '/index.php';

