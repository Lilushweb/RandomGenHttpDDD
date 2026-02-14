<?php

use Bootstrap\Container;
use Presentation\Http\Controller\RandomController;
use Presentation\Http\Router;

return function(Router $router, Container $container) {
    $router->get('/random/{id}', function(string $id) use ($container) {
        $controller = $container->get(RandomController::class);
        $controller->show($id);
    });
    $router->post('/random', function() use ($container) {
        $controller = $container->get(RandomController::class);
        $controller->create();
    });
};