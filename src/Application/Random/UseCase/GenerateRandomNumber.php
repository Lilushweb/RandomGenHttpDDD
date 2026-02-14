<?php
declare(strict_types=1);
namespace Application\Random\UseCase;

use Application\Random\DTO\CreateRandomInput;
use Application\Random\DTO\RandomOutput;
use Domain\Random\Entity\RandomNumber;
use Domain\Random\RandomNumberGeneratorInterface;
use Domain\Random\ValueObject\Range;
use Domain\Random\Repository\RandomNumberRepository;

final class GenerateRandomNumber
{
    public function __construct(
        private RandomNumberGeneratorInterface $generator,
        private RandomNumberRepository $repository
    ) {}

    public function execute(CreateRandomInput $input): RandomOutput
    {
        $range = new Range($input->min, $input->max);

        $value = $this->generator->generate($range);

        $random = RandomNumber::create($value);

        $this->repository->save($random);

        return new RandomOutput(
            id: $random->id(),
            value: $random->value()
        );
    }
}