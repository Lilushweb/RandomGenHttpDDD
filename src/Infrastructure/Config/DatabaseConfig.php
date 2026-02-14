<?php

declare(strict_types=1);

namespace Infrastructure\Config;

final readonly class DatabaseConfig
{
    public function __construct(
        public string $host,
        public int $port,
        public string $name,
        public string $user,
        public string $password,
    ) {}

    public static function fromEnv(): self
    {
        return new self(
            host: $_ENV['DB_HOST'] ?? 'localhost',
            port: (int) ($_ENV['DB_PORT'] ?? 5432),
            name: $_ENV['DB_NAME'] ?? 'randomdb',
            user: $_ENV['DB_USER'] ?? 'randomuser',
            password: $_ENV['DB_PASS'] ?? 'randompass',
        );
    }

    public function dsn(): string
    {
        return sprintf(
            'pgsql:host=%s;port=%d;dbname=%s',
            $this->host,
            $this->port,
            $this->name,
        );
    }
}
