<?php

namespace App\Http;

class Router
{
    private array $routes = [];

    public function get(string $pattern, callable $callback): void
    {
        $this->addRoute('GET', $pattern, $callback);
    }

    public function post(string $pattern, callable $callback): void
    {
        $this->addRoute('POST', $pattern, $callback);
    }

    public function put(string $pattern, callable $callback): void
    {
        $this->addRoute('PUT', $pattern, $callback);
    }

    public function delete(string $pattern, callable $callback): void
    {
        $this->addRoute('DELETE', $pattern, $callback);
    }

    private function addRoute(string $method, string $pattern, callable $callback): void
    {
        $regex = preg_replace('#\{[a-zA-Z_]+\}#', '([^/]+)', $pattern);
        $regex = '#^' . $regex . '$#';

        $this->routes[] = [
            'method' => $method,
            'regex'  => $regex,
            'callback' => $callback,
        ];
    }

    public function dispatch(string $method, string $uri): void
    {
        $uri = parse_url($uri, PHP_URL_PATH);
        $uri = rtrim($uri, '/');
        if ($uri === '') {
            $uri = '/';
        }
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
                }
                if (preg_match($route['regex'], $uri, $matches)) {
                array_shift($matches);
                call_user_func_array($route['callback'], $matches);
                return;
            }
        }

        Response::json(['error' => 'Ruta not found'], 404);
    }
}