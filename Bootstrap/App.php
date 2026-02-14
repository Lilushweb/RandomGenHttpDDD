<?php
namespace Bootstrap;

use Presentation\Http\Router;
use Domain\Random\RandomNumberGenerator;
use Domain\Random\Repository\RandomNumberRepository;
use Infrastructure\Persistence\PgsqlRandomNumberRepository;
use Application\Random\UseCase\GenerateRandomNumber;
use Application\Random\UseCase\GetRandomNumberById;
use Presentation\Http\Controller\RandomController;
use Infrastructure\Config\DatabaseConfig;

final class App
{
    private Container $container;

    public function __construct()
    {
        $this->container = new Container();
        $this->registerServices();
        $this->registerRoutes();
    }

    public function run(): void
    {
        $router = $this->container->get(Router::class);
        $router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
    }

    private function registerServices(): void
    {
        $this->container->set(Router::class, fn($c) => new Router());

        // PDO
        $this->container->set('pdo', fn($c) => $this->createPdo());


        // Репозиторий
        $this->container->set(RandomNumberRepository::class, fn($c) =>
            new PgsqlRandomNumberRepository($c->get('pdo'))
        );

        // Генератор
        $this->container->set(RandomNumberGenerator::class, fn($c) =>
            new RandomNumberGenerator()
        );

        // UseCase
        $this->container->set(GenerateRandomNumber::class, fn($c) =>
            new GenerateRandomNumber(
                $c->get(RandomNumberGenerator::class),
                $c->get(RandomNumberRepository::class)
            )
        );
        $this->container->set(GetRandomNumberById::class, fn($c) =>
            new GetRandomNumberById(
                $c->get(RandomNumberRepository::class)
            )
        );

        // Контроллер
        $this->container->set(RandomController::class, fn($c) =>
            new RandomController(
                $c->get(GenerateRandomNumber::class),
                $c->get(GetRandomNumberById::class)
            )
        );
    }
    private function createPdo(): \PDO
    {
        $config = DatabaseConfig::fromEnv();
        return new \PDO(
            $config->dsn(),
            $config->user,
            $config->password,
            [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION],
        );
    }

    private function registerRoutes(): void
    {
        $routes = require __DIR__ . '/routes.php';
        $router = $this->container->get(Router::class);
        $routes($router, $this->container);
    }
}