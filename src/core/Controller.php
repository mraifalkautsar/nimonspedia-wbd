<?php

namespace Core;

class Controller
{
    protected function view(string $viewName, array $data = []): void
    {
        foreach ($data as $key => $value) {
            $$key = $value;
        }

        $viewPath = __DIR__ . "/../Views/" . $viewName . ".php";

        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            // Handle view not found error, e.g., throw an exception or show a generic error page
            echo "Error: View file not found: " . $viewPath;
        }
    }
}
