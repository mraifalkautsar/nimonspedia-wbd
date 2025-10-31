<?php
namespace Core;
class Router
{
    protected array $routes = [];

    public function get(string $path, callable|array $callback): void
    {
        $this->routes["get"][$path] = $callback;
    }

    public function post(string $path, callable|array $callback): void
    {
        $this->routes["post"][$path] = $callback;
    }

    public function resolve(): void
    {
        $path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH) ?? "/";
        $method = strtolower($_SERVER["REQUEST_METHOD"]);

        if (isset($this->routes[$method])) {
            foreach ($this->routes[$method] as $routePath => $callback) {
                $pattern = preg_replace('/\\\{[a-zA-Z0-9_]+\\\}/', '([a-zA-Z0-9_]+)', preg_quote($routePath, '/'));
                $pattern = '/^' . $pattern . '$/';

                if (preg_match($pattern, $path, $matches)) {
                    array_shift($matches);
                    $params = $matches;

                    if (is_array($callback)) {
                        $controller = new ($callback[0])();
                        call_user_func_array([$controller, $callback[1]], $params);
                    } else {
                        call_user_func_array($callback, $params);
                    }
                    return;
                }
            }
        }

        // Handle 404 Not Found
        http_response_code(404);
        echo "404 Not Found";
    }
}
