<?php

// Serve static files as is when running with the PHP built-in web server
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($file)) {
        return false;
    }
}

include dirname(__DIR__) . '/vendor/autoload.php';

$config = include dirname(__DIR__) . '/config/Main.php';

(new \App\core\App())->run($config);
