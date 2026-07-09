<?php
/**
 * public/index.php — Application Entry Point
 * The web server's document root is set to /public.
 * Every request is rewritten here by .htaccess.
 */

// Bootstrap 
require_once dirname(__DIR__) . '/config/config.php';

//  Autoloader 
spl_autoload_register(function (string $className): void {
    $dirs = [
        APP_ROOT . '/classes/core/',
        APP_ROOT . '/classes/models/',
        APP_ROOT . '/classes/controllers/',
        APP_ROOT . '/classes/helpers/',
    ];
    foreach ($dirs as $dir) {
        $file = $dir . $className . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

//  Load router and dispatch 
$router = require_once APP_ROOT . '/Router.php';
$router->dispatch($_SERVER['REQUEST_URI']);
