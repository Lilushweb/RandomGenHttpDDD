<?php

declare(strict_types=1);

namespace Database\Migration;

final readonly class ColumnDTO
{
    public function __construct(
        public string $name,
        public string $type,
        public bool $nullable = true,
        public ?string $default = null,
        public bool $primaryKey = false,
    ) {}

    public function toSql(): string
    {
        $parts = [$this->name, $this->type];

        if (!$this->nullable) {
            $parts[] = 'NOT NULL';
        }

        if ($this->default !== null) {
            $parts[] = 'DEFAULT ' . $this->default;
        }

        if ($this->primaryKey) {
            $parts[] = 'PRIMARY KEY';
        }

        return implode(' ', array_filter($parts));
    }
}
