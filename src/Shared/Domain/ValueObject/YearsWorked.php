<?php

namespace App\Shared\Domain\ValueObject;

final class YearsWorked
{
    public function __construct(private int $value)
    {
    }

    public static function between(\DateTimeImmutable $from, \DateTimeImmutable $to): self
    {
        $years = $from->diff($to)->y;
        return new self($years);
    }

    public function value(): int
    {
        return $this->value;
    }
}
