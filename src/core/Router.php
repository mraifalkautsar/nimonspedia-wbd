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

        $callback = $this->routes[$method][$path] ?? false;

        if ($callback === false) {
            // Handle 404 Not Found
            http_response_code(404);
            echo "404 Not Found";
            return;
        }

        if (is_array($callback)) {
            $controller = new ($callback[0])();
            call_user_func([$controller, $callback[1]]);
        } else {
            call_user_func($callback);
        }
    }
}
