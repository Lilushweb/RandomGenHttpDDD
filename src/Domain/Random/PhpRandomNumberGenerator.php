<?php

declare(strict_types=1);

namespace Domain\Random;

use Domain\Random\ValueObject\Range;

final class PhpRandomNumberGenerator implements RandomNumberGeneratorInterface
{
    public function generate(Range $range): int
    {
        return random_int($range->min, $range->max);
    }

    public function driverName(): string
    {
        return 'php';
    }
}
