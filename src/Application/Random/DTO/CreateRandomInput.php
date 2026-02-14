<?php

declare(strict_types=1);

namespace Application\Random\DTO;

final readonly class CreateRandomInput
{
    public function __construct(
        public int $min,
        public int $max
    ) {}
}
