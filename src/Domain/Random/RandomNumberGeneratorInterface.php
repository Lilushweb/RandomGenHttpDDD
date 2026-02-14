<?php

declare(strict_types=1);

namespace Domain\Random;

use Domain\Random\ValueObject\Range;

interface RandomNumberGeneratorInterface
{
    public function generate(Range $range): int;

    public function driverName(): string;
}
