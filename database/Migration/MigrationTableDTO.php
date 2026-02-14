<?php

declare(strict_types=1);

namespace Database\Migration;

final readonly class MigrationTableDTO
{
    /** @param array<ColumnDTO> $columns */
    public function __construct(
        public string $name,
        public array $columns,
    ) {}

    public function toSql(): string
    {
        $columnsSql = array_map(
            fn(ColumnDTO $col) => $col->toSql(),
            $this->columns,
        );

        return sprintf(
            'CREATE TABLE IF NOT EXISTS %s (%s)',
            $this->name,
            implode(', ', $columnsSql),
        );
    }
}
