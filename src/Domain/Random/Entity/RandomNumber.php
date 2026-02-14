<?php
declare(strict_types=1);
namespace Domain\Random\Entity;

final class RandomNumber
{
    private ?int $id; // null пока не сохранён
    private int $value;

    private function __construct(?int $id, int $value)
    {
        $this->id = $id;
        $this->value = $value;
    }

    public static function create(int $value): self
    {
        return new self(null, $value); // id будет после save
    }

    public static function fromDatabase(int $id, int $value): self
    {
        return new self($id, $value);
    }

    public function id(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id; 
    }

    public function value(): int
    {
        return $this->value;
    }
}