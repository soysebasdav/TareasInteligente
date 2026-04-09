<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    public function __construct(private readonly Container $container)
    {
    }

    public function get(string $path, array $handler, array $middleware = []): void
    {
        $this->routes['GET'][$path] = compact('handler', 'middleware');
    }

    public function post(string $path, array $handler, array $middleware = []): void
    {
        $this->routes['POST'][$path] = compact('handler', 'middleware');
    }

    public function dispatch(Request $request): void
    {
        $path = $request->route();
        $method = $request->method();

        $route = $this->routes[$method][$path] ?? null;

        if ($route === null) {
            ErrorHandler::renderHttpError(404, 'Página no encontrada', 'La ruta solicitada no existe o no está disponible en este módulo.');
        }

        foreach ($route['middleware'] as $middlewareClass) {
            $middleware = $this->container->get($middlewareClass);
            $middleware->handle($request);
        }

        [$controllerClass, $action] = $route['handler'];
        $controller = $this->container->get($controllerClass);
        $controller->{$action}($request);
    }
}
