<?php

final class Router
{
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }

    public function post(string $path, callable $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }

    public function put(string $path, callable $handler): void
    {
        $this->addRoute('PUT', $path, $handler);
    }

    public function delete(string $path, callable $handler): void
    {
        $this->addRoute('DELETE', $path, $handler);
    }

    private function addRoute(string $method, string $path, callable $handler): void
    {
        $path = $this->normalize($path);

        $this->routes[$path][$method] = $handler;
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = $this->normalize(parse_url($uri, PHP_URL_PATH));

        if (!isset($this->routes[$path])) {
            $this->notFound();
            return;
        }

        if (!isset($this->routes[$path][$method])) {
            $this->methodNotAllowed($path);
            return;
        }

        ($this->routes[$path][$method])();
    }

    private function normalize(string $path): string
    {
        return rtrim($path, '/') ?: '/';
    }

    private function notFound(): void
    {
        http_response_code(404);
        echo json_encode(['error' => 'Not Found']);
    }

    private function methodNotAllowed(string $path): void
    {
        http_response_code(405);

        $allowed = array_keys($this->routes[$path]);
        header('Allow: ' . implode(', ', $allowed));

        echo json_encode(['error' => 'Method Not Allowed']);
    }
}