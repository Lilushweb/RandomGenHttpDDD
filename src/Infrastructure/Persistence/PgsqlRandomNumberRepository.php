<?php
declare(strict_types=1);
namespace Infrastructure\Persistence;

use Domain\Random\Entity\RandomNumber;
use Domain\Random\Repository\RandomNumberRepository;

final class PgsqlRandomNumberRepository implements RandomNumberRepository
{
    public function __construct(private \PDO $pdo) {}

    public function save(RandomNumber $random): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO random_numbers (value) VALUES (:value) RETURNING id'
        );
        $stmt->execute([':value' => $random->value()]);
        $random->setId((int)$stmt->fetchColumn());
    }

    public function findById(int $id): ?RandomNumber
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM random_numbers WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return RandomNumber::fromDatabase((int)$row['id'], (int)$row['value']);
    }
}