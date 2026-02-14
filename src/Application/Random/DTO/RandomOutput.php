<?php
declare(strict_types=1);

namespace Application\Random\DTO;

final readonly class RandomOutput
{
    public function __construct(
        public int $id,
        public int $value
    ) {}
}
