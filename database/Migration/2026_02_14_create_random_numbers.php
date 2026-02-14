<?php

declare(strict_types=1);

require_once __DIR__ . '/../../vendor/autoload.php';

use Database\Migration\ColumnDTO;
use Database\Migration\MigrationTableDTO;
use Dotenv\Dotenv;
use Infrastructure\Config\DatabaseConfig;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../..');
$dotenv->safeLoad();

$config = DatabaseConfig::fromEnv();
$pdo = new \PDO(
    $config->dsn(),
    $config->user,
    $config->password,
    [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION],
);

$table = new MigrationTableDTO(
    name: 'random_numbers',
    columns: [
        new ColumnDTO(
            name: 'id',
            type: 'BIGSERIAL',
            nullable: false,
            primaryKey: true,
        ),
        new ColumnDTO(
            name: 'value',
            type: 'INT',
            nullable: false,
        ),
    ],
);

$pdo->exec($table->toSql());
echo "Migration 2026_02_14_create_random_numbers executed.\n";
