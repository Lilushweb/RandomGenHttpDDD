<?php
declare(strict_types=1);
namespace Application\Random\UseCase;

use Domain\Random\Repository\RandomNumberRepository;
use Application\Random\DTO\RandomOutput;
final class GetRandomNumberById
{
    public function __construct(
        private RandomNumberRepository $repository
    ) {}

    public function execute(int $id): ?RandomOutput
    {
        $random = $this->repository->findById($id);

        if ($random === null) {
            return null;
        }

        return new RandomOutput(
            id: $random->id(),
            value: $random->value()
        );
    }
}