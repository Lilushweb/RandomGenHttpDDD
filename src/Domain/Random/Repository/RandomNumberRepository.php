<?php
declare(strict_types=1);
namespace Domain\Random\Repository;

use Domain\Random\Entity\RandomNumber;

interface RandomNumberRepository
{
    public function save(RandomNumber $random): void;
    public function findById(int $id): ?RandomNumber;
}