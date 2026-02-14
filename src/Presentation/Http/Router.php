<?php
declare(strict_types=1);

namespace Presentation\Http;

final class Router
{
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, callable $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    public function put(string $path, callable $handler): void
    {
        $this->add('PUT', $path, $handler);
    }

    public function delete(string $path, callable $handler): void
    {
        $this->add('DELETE', $path, $handler);
    }

     private function add(string $method, string $path, callable $handler): void
    {
        $path = $this->normalize($path);

        $pattern = $this->convertToRegex($path);

        $this->routes[] = [
            'method' => $method,
            'pattern' => $pattern,
            'handler' => $handler,
            'original' => $path,
        ];
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = $this->normalize(parse_url($uri, PHP_URL_PATH));

        $allowedMethods = [];

        foreach ($this->routes as $route) {
            if (preg_match($route['pattern'], $path, $matches)) {

                if ($route['method'] !== $method) {
                    $allowedMethods[] = $route['method'];
                    continue;
                }

                array_shift($matches); 

                ($route['handler'])(...$matches);
                return;
            }
        }

        if (!empty($allowedMethods)) {
            http_response_code(405);
            header('Allow: ' . implode(', ', $allowedMethods));
            echo json_encode(['error' => 'Method Not Allowed']);
            return;
        }

        http_response_code(404);
        echo json_encode(['error' => 'Not Found']);
    }

    private function convertToRegex(string $path): string
    {
        // /users/{id} → /users/([^/]+)
        $pattern = preg_replace('#\{[\w]+\}#', '([^/]+)', $path);

        return '#^' . $pattern . '$#';
    }

    private function normalize(string $path): string
    {
        return rtrim($path, '/') ?: '/';
    }
}