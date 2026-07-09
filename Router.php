<?php
/**
 * Router — Front Controller
 */
class Router {

    private array $routes = [];

    public function add(string $pattern, string $controller, string $action): void {
        $this->routes[$pattern] = ['controller' => $controller, 'action' => $action];
    }

    public function dispatch(string $uri): void {
        $basePath = parse_url(APP_URL, PHP_URL_PATH);
        if ($basePath && strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }

        $uri = trim(parse_url($uri, PHP_URL_PATH) ?? '', '/');

        foreach ($this->routes as $pattern => $route) {
            $regex = '#^' . $pattern . '$#i';
            if (preg_match($regex, $uri, $matches)) {
                array_shift($matches);
                $controllerName = $route['controller'];
                $action         = $route['action'];

                if (!class_exists($controllerName)) {
                    http_response_code(500);
                    die("<h3>Controller $controllerName not found.</h3>");
                }

                $controller = new $controllerName();
                if (!method_exists($controller, $action)) {
                    http_response_code(500);
                    die("<h3>Action $action not found in $controllerName.</h3>");
                }

                call_user_func_array([$controller, $action], $matches);
                return;
            }
        }

        http_response_code(404);
        require APP_ROOT . '/views/errors/404.php';
    }
}

// Route table 

$router = new Router();

// Auth
$router->add('',                        'DashboardController', 'index');
$router->add('dashboard',               'DashboardController', 'index');
$router->add('auth/login',              'AuthController',      'login');
$router->add('auth/register',           'AuthController',      'register');
$router->add('auth/logout',             'AuthController',      'logout');
$router->add('auth/forgot',             'AuthController',      'forgot');
$router->add('auth/reset/([a-f0-9]+)',  'AuthController',      'reset');

// Products
$router->add('products',                'ProductController',   'index');
$router->add('products/create',         'ProductController',   'create');
$router->add('products/(\d+)',          'ProductController',   'detail');
$router->add('products/(\d+)/edit',     'ProductController',   'edit');
$router->add('products/(\d+)/delete',   'ProductController',   'delete');

// Categories
$router->add('categories',              'CategoryController',  'index');
$router->add('categories/create',       'CategoryController',  'create');
$router->add('categories/(\d+)/edit',   'CategoryController',  'edit');
$router->add('categories/(\d+)/delete', 'CategoryController',  'delete');

// Sales
$router->add('sales',                   'SaleController',      'index');
$router->add('sales/new',               'SaleController',      'create');
$router->add('sales/(\d+)',             'SaleController',      'detail');

// Bookings
$router->add('bookings',                'BookingController',   'index');
$router->add('bookings/new',            'BookingController',   'create');
$router->add('bookings/(\d+)',          'BookingController',   'detail');
$router->add('bookings/(\d+)/cancel',   'BookingController',   'cancel');

// Users (admin only)
$router->add('users',                   'UserController',      'index');
$router->add('users/create',            'UserController',      'create');
$router->add('users/(\d+)/edit',        'UserController',      'edit');
$router->add('users/(\d+)/delete',      'UserController',      'delete');

// Reports (admin only)
$router->add('reports',                 'ReportController',    'index');

// Activity Logs (admin only)
$router->add('activity-logs', 'ActivityLogController', 'index');

return $router;