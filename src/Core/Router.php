<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

class Router
{
    private array $routes = [];

    public function add(string $method, string $path, callable|array $handler): void
    {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $path,
            'handler' => $handler,
        ];
    }

    public function dispatch(Request $request): ?string
    {
        $method = $request->getMethod();
        $uri = $request->getPath();

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            $pattern = $this->compilePattern($route['path']);
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches); 
                $request->setAttributes($matches);

                $handler = $route['handler'];

                if (is_array($handler) && class_exists($handler[0]) && method_exists($handler[0], $handler[1])) {
                    $controller = new $handler[0]();
                    return $controller->{$handler[1]}($request);
                }

                if (is_callable($handler)) {
                    return $handler($request);
                }

                throw new RuntimeException('Invalid route handler');
            }
        }

        http_response_code(404);
        return json_encode(['error' => 'Not Found']);
    }

    private function compilePattern(string $path): string
    {
        $path = preg_replace('/\{(\w+)\}/', '(?P<$1>[^/]+)', $path);
        return '#^' . $path . '$#';
    }
}