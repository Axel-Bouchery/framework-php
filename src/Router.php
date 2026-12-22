<?php

declare(strict_types=1);

namespace App;

use RuntimeException;

class Router
{
    private array $routes = [];

    public function __construct(private ?Container $container = null)
    {
    }

    public function get(string $pattern, callable|array $handler): void
    {
        $this->addRoute('GET', $pattern, $handler);
    }

    public function post(string $pattern, callable|array $handler): void
    {
        $this->addRoute('POST', $pattern, $handler);
    }

    public function addRoute(string $method, string $pattern, callable|array $handler): void
    {
        $normalizedPattern = '/' . trim($pattern, '/');
        $normalizedPattern = $normalizedPattern === '/' ? '/' : rtrim($normalizedPattern, '/');

        $this->routes[] = [
            'method' => strtoupper($method),
            'pattern' => $normalizedPattern,
            'regex' => $this->compilePattern($normalizedPattern),
            'handler' => $handler,
        ];
    }

    public function resolve(Request $request): Response
    {
        $method = $request->getMethod();
        $path = $request->getPath();
        $allowedMethods = [];

        foreach ($this->routes as $route) {
            if (preg_match($route['regex'], $path, $matches) !== 1) {
                continue;
            }

            if ($route['method'] !== $method) {
                $allowedMethods[] = $route['method'];
                continue;
            }

            $params = [];
            foreach ($matches as $key => $value) {
                if (is_string($key)) {
                    $params[$key] = $value;
                }
            }

            $result = $this->invokeHandler($route['handler'], $request, $params);

            return $result instanceof Response ? $result : new Response((string) $result);
        }

        if ($allowedMethods !== []) {
            $allowHeader = implode(', ', array_unique($allowedMethods));

            return new Response(
                '405 Method Not Allowed',
                405,
                [
                    'Content-Type' => 'text/html; charset=UTF-8',
                    'Allow' => $allowHeader,
                ]
            );
        }

        return new Response('404 Not Found', 404);
    }

    private function invokeHandler(callable|array $handler, Request $request, array $params): mixed
    {
        if (is_array($handler)) {
            [$controllerClass, $action] = $handler;

            $controller = $this->container !== null && $this->container->has($controllerClass)
                ? $this->container->get($controllerClass)
                : new $controllerClass();

            if (!method_exists($controller, $action)) {
                throw new RuntimeException(sprintf('Methode "%s" introuvable dans %s.', $action, $controllerClass));
            }

            return $controller->{$action}($request, $params);
        }

        return $handler($request, $params);
    }

    private function compilePattern(string $pattern): string
    {
        $escaped = preg_replace('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', '(?P<$1>[^/]+)', $pattern);

        return '#^' . $escaped . '$#';
    }
}
