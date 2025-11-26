<?php
namespace App\Core;

class Router {
    private $routes = [];

    public function __construct() {
        $this->loadRoutes();
    }

    private function loadRoutes() {
        $modules = glob(__DIR__ . '/../Modules/*');
        foreach ($modules as $module) {
            $submodules = glob($module . '/*');
            if (is_dir($module)) {
                $this->loadModuleRoutes($module);
            }
            foreach ($submodules as $submodule) {
                if (is_dir($submodule)) {
                    $this->loadModuleRoutes($submodule);
                }
            }
        }
    }

    private function loadModuleRoutes($moduleDir) {
        $routesFile = $moduleDir . '/Routes/' . strtolower(basename($moduleDir)) . '.php';
        if (file_exists($routesFile)) {
            require $routesFile;
            foreach ($routes as $route => $handler) {
                $this->addRoute($route, $handler);
            }
        }
    }

    public function addRoute($route, $handler) {
        $this->routes[$route] = $handler;
    }

    public function route() {
        $requestUri = $_SERVER['REQUEST_URI'];
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $basePath = '/';
        $routePath = str_replace($basePath, '', $requestUri);
        $routePath = strtok($routePath, '?');

        $handler = $this->routes[$routePath] ?? null;

        if ($handler) {
            list($controllerName, $action) = explode('@', $handler);

            $unprotected_routes = ['/auth/login', '/auth/register'];

            if (!in_array($routePath, $unprotected_routes)) {
                $headers = getallheaders();
                if (!isset($headers['Authorization'])) {
                    Response::json(false, "Authorization header not found", null, 401);
                    return;
                }
                $token = str_replace('Bearer ', '', $headers['Authorization']);
                if (!Auth::verifyToken($token)) {
                    Response::json(false, "Invalid token", null, 401);
                    return;
                }
            }

            $controllerClass = $this->getControllerClass($controllerName);

            if (class_exists($controllerClass) && method_exists($controllerClass, $action)) {
                $controller = new $controllerClass();
                $controller->$action();
            } else {
                Response::json(false, "Action not found", null, 404);
            }
        } else {
            Response::json(false, "Route not found", null, 404);
        }
    }

    private function getControllerClass($controllerName) {
        $parts = explode('_', $controllerName);
        if (count($parts) === 2) {
            list($module, $submodule) = $parts;
            return "App\\Modules\\{$module}\\{$submodule}\\Controllers\\{$controllerName}";
        } else {
            return "App\\Modules\\{$controllerName}\\Controllers\\{$controllerName}";
        }
    }
}
?>