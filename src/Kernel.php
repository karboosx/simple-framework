<?php

namespace SimpleFramework;

use SimpleFramework\Http\Request;
use SimpleFramework\Http\Response;
use SimpleFramework\Routing\Router;

class Kernel
{
    public function handle(Request $request): Response
    {
        // Build DI container
        $container = new Container();
        $configurator = require __DIR__ . '/../config/services.php';
        $configurator($container);

        // Build router and load routes
        $router = new Router();
        $routeLoader = require __DIR__ . '/../config/routes.php';
        $routeLoader($router);

        // Find matching route
        $matchedRoute = $router->match($request);

        if (!$matchedRoute) {
            return new Response('Not Found', 404);
        }

        // Create controller
        $controller = $container->build($matchedRoute->route->controller);

        // Check if method exists
        if (!method_exists($controller, $matchedRoute->route->action)) {
            return new Response('Method not found', 404);
        }

        // Execute controller
        $response = $controller->{$matchedRoute->route->action}($request, $matchedRoute->parameters);

        // Ensure response is a Response object
        if (!$response instanceof Response) {
            return new Response('Controller must return a Response', 500);
        }

        return $response;
    }
}

