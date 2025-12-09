<?php

use SimpleFramework\Routing\Route;
use SimpleFramework\Routing\Router;
use SimpleFramework\Controller\HomeController;
use SimpleFramework\Controller\UserController;
use SimpleFramework\Controller\PostController;

return function (Router $router) {
    // Static routes
    $router->addRoute(new Route('/', 'GET', HomeController::class, 'index'));
    $router->addRoute(new Route('/about', 'GET', HomeController::class, 'about'));

    // Dynamic routes
    $router->addRoute(new Route('/users', 'GET', UserController::class, 'list'));
    $router->addRoute(new Route('/users/{id}', 'GET', UserController::class, 'show'));
    $router->addRoute(new Route('/posts', 'GET', PostController::class, 'list'));
    $router->addRoute(new Route('/posts/{slug}', 'GET', PostController::class, 'show'));
};

