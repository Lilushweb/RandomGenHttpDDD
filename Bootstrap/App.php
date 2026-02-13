<?php
namespace Bootstrap;

use Presentation\Http\Router;

final class App
{
    private Container $container;

    public function __construct()
    {
        $this->container = new Container();
        $this->registerServices();
    }

    public function run(): void
    {
        $router = $this->container->get(Router::class);
        $router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
    }

    private function registerServices(): void
    {
        $this->container->set(Router::class, fn($c) =>
            new Router()
        );

        // тут регистрируем UseCase, Generator, Repository и т.д.
    }
}