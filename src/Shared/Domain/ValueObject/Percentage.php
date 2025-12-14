<?php

declare(strict_types=1);

namespace App\Shared\Domain\ValueObject;

final class Percentage
{
    private function __construct(private readonly int $percentageInBps)
    {
        if ($percentageInBps < 0) {
            throw new \InvalidArgumentException('Percentage cannot be negative.');
        }
    }

    public static function fromBps(int $bps): self
    {
        return new self($bps);
    }

    public function bps(): int
    {
        return $this->percentageInBps;
    }

    public function growthRatio(): array
    {
        return [10000 + $this->percentageInBps, 10000];
    }
}
