<?php

declare(strict_types=1);

namespace Domain\Random;

use Domain\Random\ValueObject\Range;

final class RandomNumberGenerator
{
    public function generate(Range $range): int
    {
        return random_int($range->min, $range->max);
    }
}
