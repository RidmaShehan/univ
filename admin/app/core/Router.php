<?php
/**
 * Router
 * 
 * Simple routing system for clean URLs
 */

namespace App\Core;

class Router
{
    private $routes = [];
    private $basePath;

    public function __construct($basePath = '')
    {
        $this->basePath = $basePath;
    }

    /**
     * Add route
     */
    public function add($method, $path, $handler)
    {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $this->basePath . $path,
            'handler' => $handler
        ];
    }

    /**
     * Add GET route
     */
    public function get($path, $handler)
    {
        $this->add('GET', $path, $handler);
    }

    /**
     * Add POST route
     */
    public function post($path, $handler)
    {
        $this->add('POST', $path, $handler);
    }

    /**
     * Dispatch request
     */
    public function dispatch()
    {
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        
        // Handle method override for PUT/DELETE
        if ($requestMethod === 'POST' && isset($_POST['_method'])) {
            $requestMethod = strtoupper($_POST['_method']);
        }

        // Remove base path from request URI
        if ($this->basePath && $this->basePath !== '/') {
            $basePath = rtrim($this->basePath, '/');
            if (strpos($requestUri, $basePath) === 0) {
                $requestUri = substr($requestUri, strlen($basePath));
            }
        }

        // Remove trailing slash (but keep root as '/')
        $requestUri = rtrim($requestUri, '/') ?: '/';

        foreach ($this->routes as $route) {
            if ($route['method'] !== $requestMethod) {
                continue;
            }

            $pattern = $this->convertToRegex($route['path']);
            
            if (preg_match($pattern, $requestUri, $matches)) {
                array_shift($matches); // Remove full match
                
                // Parse handler
                if (is_string($route['handler']) && strpos($route['handler'], '@') !== false) {
                    list($controller, $method) = explode('@', $route['handler']);
                    $controllerClass = "App\\Controllers\\{$controller}";
                    
                    if (class_exists($controllerClass)) {
                        $controllerInstance = new $controllerClass();
                        if (method_exists($controllerInstance, $method)) {
                            call_user_func_array([$controllerInstance, $method], $matches);
                            return;
                        }
                    }
                } elseif (is_callable($route['handler'])) {
                    call_user_func_array($route['handler'], $matches);
                    return;
                }
            }
        }

        // 404 Not Found
        http_response_code(404);
        echo "404 - Page Not Found";
    }

    /**
     * Convert route path to regex pattern
     */
    private function convertToRegex($path)
    {
        // Remove base path
        $path = str_replace($this->basePath, '', $path);
        
        // Escape forward slashes
        $pattern = str_replace('/', '\/', $path);
        
        // Convert {param} to regex
        $pattern = preg_replace('/\{(\w+)\}/', '([^\/]+)', $pattern);
        
        return '/^' . $pattern . '$/';
    }
}

