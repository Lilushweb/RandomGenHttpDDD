<?php

declare(strict_types=1);
namespace Domain\Random\ValueObject;

final readonly class Range{
    public function __construct(
        public int $min,
        public int $max
    ) {
        if ($min > $max) {
            throw new \InvalidArgumentException('min must be less than or equal to max');
        }
    }
}